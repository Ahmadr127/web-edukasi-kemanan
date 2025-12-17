<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        $json = '[]';
        $resourcePath = resource_path('data/products.json');
        if (file_exists($resourcePath)) {
            $json = file_get_contents($resourcePath);
        } elseif (Storage::disk('local')->exists('products.json')) {
            // fallback jika ada di storage local
            $json = Storage::disk('local')->get('products.json');
        }
        $products = json_decode($json, true) ?: [];
        return view('welcome', compact('products'));
    }

    public function show($slug)
    {
        $resourcePath = resource_path('data/products.json');
        $json = file_exists($resourcePath) ? file_get_contents($resourcePath) : '[]';
        $products = json_decode($json, true) ?: [];
        $product = collect($products)->firstWhere('slug', $slug);
        abort_if(!$product, 404);
        return view('product.detail', compact('product'));
    }
}
