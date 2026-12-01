<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::forSale()
            ->when($request->query('category'), fn ($q, $c) => $q->where('category', $c))
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('catalog.index', ['products' => $products]);
    }
}
