<?php

use App\Models\Product;
use Livewire\Component;

new class extends Component
{
    /** @var array<int, array{product_id: string, quantity: string, unit_price: string}> */
    public array $lines = [];

    public function mount(): void
    {
        if ($this->lines === []) {
            $this->lines = [
                ['product_id' => '', 'quantity' => '1', 'unit_price' => ''],
            ];
        }
    }

    public function addLine(): void
    {
        $this->lines[] = ['product_id' => '', 'quantity' => '1', 'unit_price' => ''];
    }

    public function removeLine(int $index): void
    {
        unset($this->lines[$index]);
        $this->lines = array_values($this->lines);
        if ($this->lines === []) {
            $this->addLine();
        }
    }

    public function updatedLines(mixed $value, string $key): void
    {
        if (! str_contains($key, '.product_id')) {
            return;
        }

        $index = (int) explode('.', $key)[0];
        $productId = $this->lines[$index]['product_id'] ?? '';
        if ($productId === '') {
            return;
        }

        $product = Product::query()->find($productId);
        if ($product) {
            $this->lines[$index]['unit_price'] = (string) $product->sale_price;
        }
    }
};
?>

<div class="space-y-3">
    @php($products = \App\Models\Product::query()->active()->orderBy('name')->get())
    @foreach($lines as $index => $line)
        <div class="grid grid-cols-1 md:grid-cols-4 gap-2 items-end border-b border-gray-100 pb-3">
            <div>
                <label class="text-xs text-gray-500">{{ __('Product') }}</label>
                <select wire:model.live="lines.{{ $index }}.product_id" name="items[{{ $index }}][product_id]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    <option value="">{{ __('Select') }}</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs text-gray-500">{{ __('Quantity') }}</label>
                <input type="number" step="0.0001" wire:model="lines.{{ $index }}.quantity" name="items[{{ $index }}][quantity]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required />
            </div>
            <div>
                <label class="text-xs text-gray-500">{{ __('Unit price') }}</label>
                <input type="number" step="0.01" wire:model="lines.{{ $index }}.unit_price" name="items[{{ $index }}][unit_price]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" />
            </div>
            <div class="flex gap-2">
                <button type="button" wire:click="removeLine({{ $index }})" class="text-sm text-red-600">{{ __('Remove') }}</button>
            </div>
        </div>
    @endforeach
    <button type="button" wire:click="addLine" class="text-sm text-indigo-600">{{ __('Add line') }}</button>
</div>
