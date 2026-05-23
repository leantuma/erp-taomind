<?php

namespace App\Http\Controllers;

use App\Enums\JournalEntryStatus;
use App\Http\Requests\StoreJournalEntryRequest;
use App\Models\ChartAccount;
use App\Models\JournalEntry;
use App\Services\JournalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JournalEntryController extends Controller
{
    public function __construct(protected JournalService $journalService) {}

    public function index(): View
    {
        $entries = JournalEntry::query()
            ->with('lines.account')
            ->latest('entry_date')
            ->latest('id')
            ->paginate(20);

        return view('accounting.journal.index', compact('entries'));
    }

    public function create(): View
    {
        $accounts = ChartAccount::query()->postable()->orderBy('code')->get();

        return view('accounting.journal.create', compact('accounts'));
    }

    public function store(StoreJournalEntryRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $lines = array_map(function (array $line): array {
            $account = ChartAccount::query()->findOrFail($line['chart_account_id']);

            return [
                'account_code' => $account->code,
                'debit' => $line['debit'] ?? 0,
                'credit' => $line['credit'] ?? 0,
                'description' => $line['description'] ?? null,
            ];
        }, $data['lines']);

        $entry = $this->journalService->post(
            description: $data['description'],
            entryDate: $data['entry_date'],
            lines: $lines,
            notes: $data['notes'] ?? null,
        );

        return redirect()->route('accounting.journal.show', $entry)
            ->with('status', __('Journal entry posted.'));
    }

    public function show(JournalEntry $journalEntry): View
    {
        $journalEntry->load('lines.account');

        return view('accounting.journal.show', compact('journalEntry'));
    }

    public function cancel(JournalEntry $journalEntry): RedirectResponse
    {
        if ($journalEntry->status !== JournalEntryStatus::Posted) {
            return redirect()->route('accounting.journal.show', $journalEntry)
                ->withErrors(__('Only posted entries can be cancelled.'));
        }

        $journalEntry->update(['status' => JournalEntryStatus::Cancelled->value]);

        return redirect()->route('accounting.journal.show', $journalEntry)
            ->with('status', __('Journal entry cancelled.'));
    }
}
