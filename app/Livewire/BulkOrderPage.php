<?php

namespace App\Livewire;

use App\Actions\Enquiry\CreateEnquiryAction;
use App\Actions\Pricing\CalculateProductPriceAction;
use App\Models\Business;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class BulkOrderPage extends Component
{
    use WithFileUploads;

    public string $skuSearch = '';

    public int $addQty = 10;

    /** @var array<int, array<string, mixed>> */
    public array $rows = [];

    public $csvFile;

    /** @var list<string> */
    public array $importMessages = [];

    public string $customerName = '';

    public string $customerPhone = '';

    public string $customerEmail = '';

    public string $projectNotes = '';

    public ?string $createdEnquiryNumber = null;

    public ?string $statusMessage = null;

    public function mount(): void
    {
        if (Auth::check()) {
            $this->customerName = (string) Auth::user()->name;
            $this->customerEmail = (string) Auth::user()->email;
            $this->customerPhone = (string) (Auth::user()->phone ?? '');
        }
    }

    public function addBySku(CalculateProductPriceAction $priceAction): void
    {
        $term = trim($this->skuSearch);
        if ($term === '') {
            $this->statusMessage = 'Please enter a SKU or product name.';
            return;
        }

        $variant = ProductVariant::query()
            ->with(['product', 'quantityTiers'])
            ->where('is_active', true)
            ->where(function ($q) use ($term) {
                $q->where('sku', 'like', "%{$term}%")
                    ->orWhere('variant_name', 'like', "%{$term}%")
                    ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', "%{$term}%")->orWhere('product_code', 'like', "%{$term}%"));
            })
            ->first();

        if (! $variant) {
            $this->statusMessage = "No active variant found for \"{$term}\".";
            return;
        }

        $this->upsertRow($variant, max(1, $this->addQty), $priceAction);
        $this->skuSearch = '';
        $this->statusMessage = "Added {$variant->sku} to bulk list.";
    }

    public function updatedCsvFile(CalculateProductPriceAction $priceAction): void
    {
        $this->validate([
            'csvFile' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $this->importMessages = [];
        $path = $this->csvFile->getRealPath();
        if (! $path || ! is_readable($path)) {
            $this->importMessages[] = 'Unable to read uploaded CSV file.';
            return;
        }

        $handle = fopen($path, 'r');
        if ($handle === false) {
            $this->importMessages[] = 'Failed to open CSV stream.';
            return;
        }

        $lineNo = 0;
        $importedCount = 0;

        while (($data = fgetcsv($handle)) !== false) {
            $lineNo++;
            if (count($data) < 2) {
                continue;
            }

            $rawSku = trim((string) $data[0]);
            $rawQty = (int) preg_replace('/\D+/', '', (string) $data[1]);

            // Skip header row if present
            if ($lineNo === 1 && strcasecmp($rawSku, 'sku') === 0) {
                continue;
            }

            if ($rawSku === '' || $rawQty <= 0) {
                $this->importMessages[] = "Row {$lineNo}: skipped due to invalid SKU or quantity.";
                continue;
            }

            $variant = ProductVariant::query()
                ->with(['product', 'quantityTiers'])
                ->where('is_active', true)
                ->where('sku', $rawSku)
                ->first();

            if (! $variant) {
                $this->importMessages[] = "Row {$lineNo}: SKU \"{$rawSku}\" not found.";
                continue;
            }

            $this->upsertRow($variant, $rawQty, $priceAction);
            $importedCount++;
        }

        fclose($handle);
        $this->statusMessage = "Processed CSV: {$importedCount} line item(s) added/updated.";
    }

    public function updateRowQty(int $index, int $qty, CalculateProductPriceAction $priceAction): void
    {
        if (! isset($this->rows[$index])) {
            return;
        }

        $variant = ProductVariant::with(['product', 'quantityTiers'])->find($this->rows[$index]['variant_id']);
        if (! $variant) {
            return;
        }

        $breakdown = $priceAction->execute($variant, max(1, $qty), Auth::user());
        $this->rows[$index] = $this->buildRowPayload($variant, $breakdown);
    }

    public function removeRow(int $index): void
    {
        unset($this->rows[$index]);
        $this->rows = array_values($this->rows);
    }

    public function moveBulkRowsToCart(): void
    {
        if (empty($this->rows)) {
            $this->statusMessage = 'Bulk list is empty.';
            return;
        }

        $cart = session()->get('suparas_cart', []);
        foreach ($this->rows as $row) {
            $key = $row['sku'];
            $cart[$key] = [
                'variant_id' => $row['variant_id'],
                'sku' => $row['sku'],
                'name' => $row['name'],
                'price' => $row['applied_unit_price'],
                'pricing_mode' => $row['pricing_mode'],
                'qty' => (int) ($cart[$key]['qty'] ?? 0) + (int) $row['quantity'],
            ];
        }

        session()->put('suparas_cart', $cart);
        $this->statusMessage = 'Bulk items moved to cart.';
        $this->dispatch('cart-updated');
    }

    public function submitBulkEnquiry(CreateEnquiryAction $enquiryAction): void
    {
        $this->validate([
            'customerName' => ['required', 'string', 'min:2', 'max:120'],
            'customerPhone' => ['required', 'string', 'min:7', 'max:25'],
            'customerEmail' => ['nullable', 'email', 'max:150'],
            'projectNotes' => ['nullable', 'string', 'max:1500'],
        ]);

        if (empty($this->rows)) {
            $this->statusMessage = 'Add at least one SKU item before submitting a bulk enquiry.';
            return;
        }

        $businessId = (int) (Business::where('slug', 'suparas')->value('id') ?? 1);

        $items = array_map(fn (array $row) => [
            'product_variant_id' => $row['variant_id'],
            'sku' => $row['sku'],
            'product_name' => $row['name'],
            'quantity' => (int) $row['quantity'],
            'unit_price' => (float) $row['applied_unit_price'],
        ], $this->rows);

        $result = $enquiryAction->execute($businessId, [
            'enquiry_type' => 'bulk',
            'customer_name' => $this->customerName,
            'phone' => $this->customerPhone,
            'email' => $this->customerEmail ?: null,
            'message' => $this->projectNotes ?: 'Bulk order / BOQ request',
            'items' => $items,
        ], Auth::user());

        $this->createdEnquiryNumber = $result['enquiry']->enquiry_number;
        $this->statusMessage = "Bulk enquiry saved in database: {$this->createdEnquiryNumber}.";
    }

    private function upsertRow(ProductVariant $variant, int $qty, CalculateProductPriceAction $priceAction): void
    {
        $existingIndex = collect($this->rows)->search(fn (array $r) => $r['variant_id'] === $variant->id);
        $newQty = $existingIndex !== false ? ((int) $this->rows[$existingIndex]['quantity'] + $qty) : $qty;
        $breakdown = $priceAction->execute($variant, $newQty, Auth::user());
        $payload = $this->buildRowPayload($variant, $breakdown);

        if ($existingIndex !== false) {
            $this->rows[$existingIndex] = $payload;
        } else {
            $this->rows[] = $payload;
        }
    }

    /** @param array<string, mixed> $breakdown */
    private function buildRowPayload(ProductVariant $variant, array $breakdown): array
    {
        return [
            'variant_id' => $variant->id,
            'sku' => $variant->sku,
            'name' => ($variant->product?->name ?? 'Product') . ($variant->variant_name ? " ({$variant->variant_name})" : ''),
            'moq' => $breakdown['moq'],
            'moq_met' => $breakdown['moq_met'],
            'quantity' => $breakdown['quantity'],
            'retail_unit_price' => $breakdown['retail_unit_price'],
            'dealer_unit_price' => $breakdown['dealer_unit_price'],
            'applied_unit_price' => $breakdown['applied_unit_price'],
            'pricing_mode' => $breakdown['pricing_mode'],
            'line_subtotal' => $breakdown['line_subtotal'],
        ];
    }

    public function render()
    {
        $grandTotal = collect($this->rows)->sum('line_subtotal');

        return view('livewire.bulk-order-page', [
            'grandTotal' => $grandTotal,
        ]);
    }
}