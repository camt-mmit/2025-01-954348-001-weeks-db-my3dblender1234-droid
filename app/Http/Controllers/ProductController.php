<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;


class ProductController extends Controller
{
    function list(): View
    {
        $product = Product::orderBy('code')->get();
        return view('products.list',[
            'products'=> $product,
        ]);
    }

    function view(string $productCode): View{
        $product = Product::where('code',$productCode)->firstOrFail();

        return view('products.view',[
            'product' => $product,
        ]);
    }
}
