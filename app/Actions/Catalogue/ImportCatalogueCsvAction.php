<?php

namespace App\Actions\Catalogue;

use App\Models\Brand;
use App\Models\Business;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class ImportCatalogueCsvAction
{
    /**
     * @return array{
     *   total_rows: int,
     *   imported_variants: int,
     *   skipped_rows: int,
     *   warnings: list<string>
     * }
     */
    public function execute(string $filePath, ?string $businessSlug = null): array
    {
        if (! is_file($filePath) || ! is_readable($filePath)) {
            throw new RuntimeException("CSV file not readable at path: {$filePath}");
        }

        $business = $businessSlug
            ? Business::query()->where('slug', $businessSlug)->first()
            : Business::query()->where('slug', 'suparas')->first() ?? Business::query()->first();

        if (! $business) {
            throw new RuntimeException('No target Business record found. Run SuparasSeeder or create a Business first.');
        }

        $warehouse = Warehouse::query()
            ->where('business_id', $business->id)
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('id')
            ->first();

        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            throw new RuntimeException("Unable to open CSV file: {$filePath}");
        }

        $totalRows = 0;
        $importedVariants = 0;
        $skippedRows = 0;
        $warnings = [];
        $headers = null;
        $lineNumber = 0;

        try {
            while (($row = fgetcsv($handle)) !== false) {
                $lineNumber++;

                // Skip completely empty lines
                if (count($row) === 1 && trim((string) ($row[0] ?? '')) === '') {
                    continue;
                }

                if ($headers === null) {
                    $headers = array_map(
                        fn ($col) => strtolower(trim((string) $col)),
                        $row
                    );

                    // Strip UTF-8 BOM if present on first header
                    if (! empty($headers[0])) {
                        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]) ?? $headers[0];
                    }

                    continue;
                }

                $totalRows++;
                $data = $this->mapRowToHeaders($headers, $row);

                $productName = trim((string) ($data['product_name'] ?? ''));
                $sku = strtoupper(trim((string) ($data['sku'] ?? '')));

                if ($productName === '' || $sku === '') {
                    $skippedRows++;
                    $warnings[] = "Line {$lineNumber}: skipped because product_name or sku is missing.";
                    continue;
                }

                $retailPriceRaw = $data['retail_price'] ?? null;
                $dealerPriceRaw = $data['dealer_price'] ?? null;

                if ($retailPriceRaw === null || $retailPriceRaw === '' || ! is_numeric($retailPriceRaw)) {
                    $skippedRows++;
                    $warnings[] = "Line {$lineNumber} ({$sku}): skipped because retail_price is invalid/missing.";
                    continue;
                }

                $retailPrice = round((float) $retailPriceRaw, 2);
                $dealerPrice = ($dealerPriceRaw !== null && $dealerPriceRaw !== '' && is_numeric($dealerPriceRaw))
                    ? round((float) $dealerPriceRaw, 2)
                    : $retailPrice;

                $mrp = (isset($data['mrp']) && $data['mrp'] !== '' && is_numeric($data['mrp']))
                    ? round((float) $data['mrp'], 2)
                    : max($retailPrice, $dealerPrice);

                $moq = max(1, (int) preg_replace('/\D+/', '', (string) ($data['moq'] ?? '1')) ?: 1);
                $stockQty = max(0, (int) preg_replace('/\D+/', '', (string) ($data['stock_qty'] ?? '0')));
                $packingUnit = trim((string) ($data['packing_unit'] ?? '')) ?: 'unit';
                $variantName = trim((string) ($data['variant_name'] ?? '')) ?: null;
                $productCode = trim((string) ($data['product_code'] ?? '')) ?: null;
                $categoryName = trim((string) ($data['category_name'] ?? ''));
                $brandName = trim((string) ($data['brand_name'] ?? ''));
                $shortDesc = trim((string) ($data['short_description'] ?? '')) ?: null;

                DB::transaction(function () use (
                    $business,
                    $warehouse,
                    $productName,
                    $productCode,
                    $categoryName,
                    $brandName,
                    $sku,
                    $variantName,
                    $mrp,
                    $retailPrice,
                    $dealerPrice,
                    $moq,
                    $packingUnit,
                    $stockQty,
                    $shortDesc,
                    &$importedVariants
                ): void {
                    $categoryId = null;
                    if ($categoryName !== '') {
                        $categorySlug = Str::slug($categoryName) ?: 'category-' . Str::lower(Str::random(6));
                        $category = Category::query()->updateOrCreate(
                            [
                                'business_id' => $business->id,
                                'slug' => $categorySlug,
                            ],
                            [
                                'name' => $categoryName,
                                'is_active' => true,
                            ]
                        );
                        $categoryId = $category->id;
                    }

                    $brandId = null;
                    if ($brandName !== '') {
                        $brandSlug = Str::slug($brandName) ?: 'brand-' . Str::lower(Str::random(6));
                        $brand = Brand::query()->updateOrCreate(
                            [
                                'business_id' => $business->id,
                                'slug' => $brandSlug,
                            ],
                            [
                                'name' => $brandName,
                                'is_active' => true,
                            ]
                        );
                        $brandId = $brand->id;
                    }

                    $productSlug = Str::slug($productName) ?: 'product-' . Str::lower(Str::random(6));

                    $product = Product::query()->updateOrCreate(
                        [
                            'business_id' => $business->id,
                            'slug' => $productSlug,
                        ],
                        [
                            'category_id' => $categoryId,
                            'brand_id' => $brandId,
                            'name' => $productName,
                            'product_code' => $productCode,
                            'short_description' => $shortDesc,
                            'base_mrp' => $mrp,
                            'is_active' => true,
                        ]
                    );

                    $variant = ProductVariant::query()->updateOrCreate(
                        [
                            'business_id' => $business->id,
                            'sku' => $sku,
                        ],
                        [
                            'product_id' => $product->id,
                            'variant_name' => $variantName,
                            'mrp' => $mrp,
                            'retail_price' => $retailPrice,
                            'dealer_price' => $dealerPrice,
                            'moq' => $moq,
                            'packing_unit' => $packingUnit,
                            'is_active' => true,
                        ]
                    );

                    if ($warehouse) {
                        WarehouseStock::query()->updateOrCreate(
                            [
                                'warehouse_id' => $warehouse->id,
                                'product_variant_id' => $variant->id,
                            ],
                            [
                                'available_qty' => $stockQty,
                                'low_stock_threshold' => min(10, max(1, (int) floor($stockQty * 0.15))),
                            ]
                        );
                    }

                    $importedVariants++;
                });
            }
        } finally {
            fclose($handle);
        }

        return [
            'total_rows' => $totalRows,
            'imported_variants' => $importedVariants,
            'skipped_rows' => $skippedRows,
            'warnings' => $warnings,
        ];
    }

    /**
     * @param  list<string>  $headers
     * @param  list<mixed>  $row
     * @return array<string, mixed>
     */
    private function mapRowToHeaders(array $headers, array $row): array
    {
        $mapped = [];
        foreach ($headers as $index => $key) {
            if ($key === '') {
                continue;
            }
            $mapped[$key] = $row[$index] ?? null;
        }

        return $mapped;
    }
}