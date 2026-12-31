<?php

namespace App\Http\Controllers;

use App\Support\Products;
use Illuminate\View\View;

class ProductController extends Controller
{
    /** GET /produk: aplikasi siap pakai, dengan tombol minta demo lewat WhatsApp. */
    public function __invoke(): View
    {
        return view('products.index', ['products' => Products::all()]);
    }
}
