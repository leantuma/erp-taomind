<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Models\AccountingEntry;
use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(): View
    {
        $expenses = Expense::query()->latest()->paginate(15);

        return view('expenses.index', compact('expenses'));
    }

    public function create(): View
    {
        return view('expenses.create');
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $expense = Expense::query()->create($request->validated());

        AccountingEntry::query()->create([
            'type' => 'expense',
            'category' => 'operating',
            'amount' => (string) $expense->amount,
            'description' => $expense->description ?? $expense->category,
            'reference_type' => $expense->getMorphClass(),
            'reference_id' => $expense->getKey(),
            'entry_date' => $expense->expense_date->toDateString(),
        ]);

        return redirect()->route('expenses.index')->with('status', __('Expense recorded.'));
    }

    public function show(Expense $expense): View
    {
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense): View
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(StoreExpenseRequest $request, Expense $expense): RedirectResponse
    {
        $expense->update($request->validated());

        return redirect()->route('expenses.index')->with('status', __('Expense updated.'));
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return redirect()->route('expenses.index')->with('status', __('Expense deleted.'));
    }
}
