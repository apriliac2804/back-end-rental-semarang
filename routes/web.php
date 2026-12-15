
<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/produk');
});

Route::get('/produk', function () {
    $products = Product::with('category')->get();

    return view('products.index', compact('products'));
});
