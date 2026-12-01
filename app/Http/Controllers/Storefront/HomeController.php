<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredVariants = ProductVariant::query()
            ->with(['product.category'])
            ->where('is_active', true)
            ->whereHas('product', function ($query) {
                $query->where('is_active', true);
            })
            ->latest('id')
            ->take(8)
            ->get();

        return view('home', [
            'title' => 'SUPARAS — Hardware & Building Materials',
            'featuredVariants' => $featuredVariants,
        ]);
    }
}