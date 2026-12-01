<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\QuantityPriceTier;
use App\Models\ServiceablePincode;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Database\Seeder;

class SuparasSeeder extends Seeder
{
    public function run(): void
    {
        $business = Business::firstOrCreate(
            ['slug' => 'suparas'],
            [
                'name' => 'SUPARAS',
                'legal_name' => 'SUPARAS Hardware & Fittings',
                'currency' => 'INR',
                'currency_symbol' => '₹',
                'city' => 'Vadodara',
                'state' => 'Gujarat',
                'is_active' => true,
            ]
        );

        $warehouse = Warehouse::firstOrCreate(
            ['business_id' => $business->id, 'code' => 'WH-MAIN'],
            [
                'name' => 'SUPARAS Main Warehouse',
                'city' => 'Vadodara',
                'state' => 'Gujarat',
                'is_default' => true,
                'is_active' => true,
            ]
        );

        $slidesCategory = Category::firstOrCreate(
            ['business_id' => $business->id, 'slug' => 'telescopic-slides'],
            [
                'name' => 'Drawer Slides',
                'description' => 'Telescopic & drawer slide fittings',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $product = Product::firstOrCreate(
            ['business_id' => $business->id, 'slug' => 'telescopic-drawer-slide'],
            [
                'category_id' => $slidesCategory->id,
                'name' => 'Telescopic Drawer Slide',
                'product_code' => 'SUP-TDS',
                'short_description' => 'Multi-size drawer slide variants with SKU, retail & dealer pricing.',
                'full_description' => 'Structured hardware product record supporting independent size/finish variants, MOQ, quantity tiers, and warehouse stock.',
                'specifications' => [
                    'Category' => 'Drawer Slides',
                    'Catalogue Reference' => '2026–27 MRP List',
                    'Pricing Currency' => 'INR (₹)',
                ],
                'is_featured' => true,
                'is_active' => true,
            ]
        );

        $variantsData = [
            ['sku' => 'SUP-TDS-10-ZP', 'name' => '10 inch • Zinc', 'mrp' => 240, 'retail' => 220, 'dealer' => 180, 'moq' => 1, 'stock' => 50],
            ['sku' => 'SUP-TDS-12-ZP', 'name' => '12 inch • Zinc', 'mrp' => 265, 'retail' => 240, 'dealer' => 195, 'moq' => 1, 'stock' => 80],
            ['sku' => 'SUP-TDS-16-BK', 'name' => '16 inch • Black', 'mrp' => 320, 'retail' => 295, 'dealer' => 240, 'moq' => 2, 'stock' => 35],
        ];

        foreach ($variantsData as $v) {
            $variant = ProductVariant::firstOrCreate(
                ['business_id' => $business->id, 'sku' => $v['sku']],
                [
                    'product_id' => $product->id,
                    'variant_name' => $v['name'],
                    'mrp' => $v['mrp'],
                    'retail_price' => $v['retail'],
                    'dealer_price' => $v['dealer'],
                    'moq' => $v['moq'],
                    'packing_unit' => 'pair',
                    'is_active' => true,
                ]
            );

            WarehouseStock::firstOrCreate(
                ['warehouse_id' => $warehouse->id, 'product_variant_id' => $variant->id],
                [
                    'available_qty' => $v['stock'],
                    'reserved_qty' => 0,
                    'low_stock_threshold' => 10,
                ]
            );

            QuantityPriceTier::firstOrCreate(
                [
                    'business_id' => $business->id,
                    'product_variant_id' => $variant->id,
                    'audience_type' => 'all',
                    'min_qty' => 25,
                ],
                [
                    'max_qty' => null,
                    'unit_price' => round($v['retail'] * 0.90, 2),
                    'is_active' => true,
                ]
            );
        }

        $zone = DeliveryZone::firstOrCreate(
            ['business_id' => $business->id, 'name' => 'Local Zone 1'],
            [
                'delivery_charge' => 50.00,
                'min_order_amount' => 500.00,
                'free_delivery_threshold' => 2500.00,
                'estimated_delivery_text' => 'Local zone delivery rules apply',
                'is_active' => true,
            ]
        );

        ServiceablePincode::firstOrCreate(
            ['business_id' => $business->id, 'pincode' => '390001'],
            [
                'delivery_zone_id' => $zone->id,
                'city' => 'Vadodara',
                'is_active' => true,
            ]
        );
    }
}