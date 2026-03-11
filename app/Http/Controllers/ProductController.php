<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Integrations\ProductService;

class ProductController extends Controller
{
    public function index(Request $request, ProductService $service)
    {
        $queryParams = $request->query();
        $products = $service->products($queryParams);
        $categories = $service->categories();
        $specialProducts = $service->specialProducts();
        $bestSellingProducts = $service->bestSellingProducts();
        return view('pages.products', compact('products','categories','specialProducts','bestSellingProducts'));
    }

    public function show($slug, ProductService $service)
    {
        $product = $service->productDetails($slug);
        return view('pages.product-details', compact('product'));
    }

    public function categoriesWiseProducts($slug, ProductService $service)
    {
        $product = $service->productsByCategory($slug);
        return response()->json($product );
    }
}
