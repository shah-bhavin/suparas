<?php

namespace App\Livewire;

use App\Actions\Delivery\CheckPincodeServiceabilityAction;
use App\Actions\Enquiry\CreateEnquiryAction;
use App\Actions\Pricing\CalculateProductPriceAction;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProductDetailPage extends Component
{
    public Product $product;

    public ?int $selectedVariantId = null;

    public int $quantity = 1;

    public string $pincode = '';

    /** @var array<string, mixed>|null */
    public ?array $pincodeResult = null;

    public bool $showEnquiryModal = false;

    public string $enquiryName = '';

    public string $enquiryPhone = '';

    public string $enquiryEmail = '';

    public string $enquiryNotes = '';

    public ?string $createdEnquiryNumber = null;

    public ?string $whatsappUrl = null;

    public ?string $statusMessage = null;

    public function mount(Product $product): void
    {
        $this->product = $product->load([
            'category',
            'brand',
            'variants' => fn ($q) => $q->where('is_active', true)->with(['quantityTiers', 'warehouseStocks']),
        ]);

        $firstVariant = $this->product->variants->first();
        if ($firstVariant) {
            $this->selectedVariantId = $firstVariant->id;
            $this->quantity = max(1, (int) $firstVariant->moq);
        }

        if (Auth::check()) {
            $this->enquiryName = (string) Auth::user()->name;
            $this->enquiryEmail = (string) Auth::user()->email;
            $this->enquiryPhone = (string) (Auth::user()->phone ?? '');
        }
    }

    public function selectVariant(int $variantId): void
    {
        $variant = $this->product->variants->firstWhere('id', $variantId);
        if (! $variant) {
            return;
        }

        $this->selectedVariantId = $variant->id;
        $this->quantity = max(1, (int) $variant->moq);
        $this->statusMessage = null;
        $this->recalculatePincode();
    }

    public function stepQuantity(int $delta): void
    {
        $minQty = max(1, (int) ($this->getActiveVariantProperty()?->moq ?? 1));
        $this->quantity = max($minQty, $this->quantity + $delta);
        $this->recalculatePincode();
    }

    public function updatedQuantity(): void
    {
        $minQty = max(1, (int) ($this->getActiveVariantProperty()?->moq ?? 1));
        if ($this->quantity < $minQty) {
            $this->quantity = $minQty;
        }
        $this->recalculatePincode();
    }

    public function checkPincode(CheckPincodeServiceabilityAction $action): void
    {
        $this->validate([
            'pincode' => ['required', 'regex:/^[1-9][0-9]{5}$/'],
        ], [
            'pincode.required' => 'Please enter a 6-digit pincode.',
            'pincode.regex' => 'Enter a valid 6-digit Indian pincode.',
        ]);

        $subtotal = $this->getPriceBreakdownProperty()['line_subtotal'] ?? 0.0;
        $this->pincodeResult = $action->execute((int) $this->product->business_id, $this->pincode, (float) $subtotal);
    }

    private function recalculatePincode(): void
    {
        if (preg_match('/^[1-9][0-9]{5}$/', trim($this->pincode))) {
            $action = app(CheckPincodeServiceabilityAction::class);
            $subtotal = $this->getPriceBreakdownProperty()['line_subtotal'] ?? 0.0;
            $this->pincodeResult = $action->execute((int) $this->product->business_id, $this->pincode, (float) $subtotal);
        }
    }

    public function addToCart(CalculateProductPriceAction $priceAction): void
    {
        $variant = $this->getActiveVariantProperty();
        if (! $variant) {
            $this->statusMessage = 'No active variant available.';
            return;
        }

        $breakdown = $priceAction->execute($variant, max(1, $this->quantity), Auth::user());

        if (! $breakdown['moq_met']) {
            $this->statusMessage = "Minimum order quantity for {$variant->sku} is {$breakdown['moq']}.";
            return;
        }

        $cart = session()->get('suparas_cart', []);
        $key = $variant->sku;

        if (isset($cart[$key])) {
            $cart[$key]['qty'] = (int) $cart[$key]['qty'] + $breakdown['quantity'];
            $cart[$key]['price'] = $breakdown['applied_unit_price'];
            $cart[$key]['pricing_mode'] = $breakdown['pricing_mode'];
        } else {
            $cart[$key] = [
                'variant_id' => $variant->id,
                'sku' => $variant->sku,
                'name' => $this->product->name . ($variant->variant_name ? " ({$variant->variant_name})" : ''),
                'price' => $breakdown['applied_unit_price'],
                'pricing_mode' => $breakdown['pricing_mode'],
                'qty' => $breakdown['quantity'],
            ];
        }

        session()->put('suparas_cart', $cart);
        $this->statusMessage = "Added {$breakdown['quantity']} × {$variant->sku} to cart.";
        $this->dispatch('cart-updated');
    }

    public function submitEnquiry(CreateEnquiryAction $enquiryAction, bool $openWhatsapp = false): void
    {
        $this->validate([
            'enquiryName' => ['required', 'string', 'min:2', 'max:120'],
            'enquiryPhone' => ['required', 'string', 'min:7', 'max:25'],
            'enquiryEmail' => ['nullable', 'email', 'max:150'],
            'enquiryNotes' => ['nullable', 'string', 'max:1000'],
        ]);

        $variant = $this->getActiveVariantProperty();
        $qty = max(1, $this->quantity);

        $result = $enquiryAction->execute((int) $this->product->business_id, [
            'enquiry_type' => $openWhatsapp ? 'whatsapp' : 'product',
            'customer_name' => $this->enquiryName,
            'phone' => $this->enquiryPhone,
            'email' => $this->enquiryEmail ?: null,
            'pincode' => $this->pincode ?: null,
            'message' => $this->enquiryNotes ?: null,
            'items' => [
                [
                    'product_variant_id' => $variant?->id,
                    'sku' => $variant?->sku,
                    'product_name' => $this->product->name . ($variant?->variant_name ? " - {$variant->variant_name}" : ''),
                    'quantity' => $qty,
                ],
            ],
        ], Auth::user());

        $this->createdEnquiryNumber = $result['enquiry']->enquiry_number;
        $whatsappNumber = preg_replace('/\D+/', '', (string) ($this->product->business?->whatsapp_number ?? '919999999999'));
        $this->whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . rawurlencode($result['whatsapp_message']);
        $this->statusMessage = "Enquiry saved in database ({$this->createdEnquiryNumber}).";
    }

    public function getActiveVariantProperty(): ?ProductVariant
    {
        return $this->product->variants->firstWhere('id', $this->selectedVariantId)
            ?? $this->product->variants->first();
    }

    /** @return array<string, mixed> */
    public function getPriceBreakdownProperty(): array
    {
        $variant = $this->getActiveVariantProperty();
        if (! $variant) {
            return [
                'sku' => '',
                'quantity' => $this->quantity,
                'moq' => 1,
                'moq_met' => true,
                'pricing_mode' => 'retail',
                'is_approved_dealer' => false,
                'mrp' => 0.0,
                'retail_unit_price' => 0.0,
                'dealer_unit_price' => 0.0,
                'applied_unit_price' => 0.0,
                'line_subtotal' => 0.0,
            ];
        }

        return app(CalculateProductPriceAction::class)->execute($variant, max(1, $this->quantity), Auth::user());
    }

    public function getAvailableStockProperty(): int
    {
        $variant = $this->getActiveVariantProperty();
        if (! $variant) {
            return 0;
        }

        return (int) $variant->warehouseStocks->sum(fn ($s) => max(0, (int) $s->available_qty - (int) $s->reserved_qty));
    }

    public function render()
    {
        return view('livewire.product-detail-page', [
            'activeVariant' => $this->activeVariant,
            'breakdown' => $this->priceBreakdown,
            'availableStock' => $this->availableStock,
        ]);
    }
}