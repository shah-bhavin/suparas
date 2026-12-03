<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StorefrontPageController extends Controller
{
    public function home(): View
    {
        $featuredVariants = ProductVariant::query()
            ->with(['product.category', 'product.brand'])
            ->where('is_active', true)
            ->whereHas('product', fn($q) => $q->where('is_active', true))
            ->latest('id')
            ->take(8)
            ->get();

        return view('home', [
            'title' => 'SUPARAS — Hardware & Building Materials',
            'featuredVariants' => $featuredVariants,
        ]);
    }

    public function productDetail(string $slug): View
    {
        $product = Product::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('storefront.product-detail', [
            'title' => $product->meta_title ?: ($product->name . ' | SUPARAS'),
            'product' => $product,
        ]);
    }

    public function catalogue(Request $request, ?string $slug = null): View
    {
        $activeCategory = $slug
            ? Category::query()->where('slug', $slug)->where('is_active', true)->first()
            : null;

        $query = ProductVariant::query()
            ->with(['product.category', 'product.brand'])
            ->where('is_active', true)
            ->whereHas('product', function ($q) use ($request, $slug) {
                $q->where('is_active', true);

                if ($slug) {
                    $q->whereHas('category', fn($cq) => $cq->where('slug', $slug));
                }

                if ($request->filled('q')) {
                    $term = trim((string) $request->get('q'));
                    $q->where(function ($pq) use ($term) {
                        $pq->where('name', 'like', "%{$term}%")
                            ->orWhere('product_code', 'like', "%{$term}%")
                            ->orWhereHas('variants', fn($vq) => $vq->where('sku', 'like', "%{$term}%")->orWhere('variant_name', 'like', "%{$term}%"));
                    });
                }
            });

        $variants = $query->paginate(24)->withQueryString();
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $brands = Brand::query()->where('is_active', true)->orderBy('name')->get();

        return view('storefront.catalogue', [
            'title' => ($activeCategory ? $activeCategory->name : 'Products') . ' | SUPARAS',
            'variants' => $variants,
            'categories' => $categories,
            'brands' => $brands,
            'activeCategory' => $activeCategory,
            'activeCategorySlug' => $slug,
        ]);
    }

    public function accountStatus(Request $request): View
    {
        $user = $request->user();

        return view('storefront.account-status', [
            'title' => 'Account & Order Status | SUPARAS',
            'user' => $user,
            'businessDetail' => $user?->businessDetail,
            'orders' => $user
                ? Order::query()->where('user_id', $user->id)->latest('id')->take(20)->get()
                : collect(),
        ]);
    }
}
