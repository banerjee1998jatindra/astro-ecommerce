<?php

namespace App\Integrations;

class ProductService extends ApiClient
{
    public function products(array $query = [])
    {
        return $this->get('products', $query);
    }

    public function productDetails(string $slug)
    {
        return $this->get("product/details/{$slug}");
    }

    public function brands()
    {
        return $this->get('brands');
    }

    public function productsByBrand(string $slug)
    {
        return $this->get("brands-wise-products/{$slug}");
    }

    public function categories()
    {
        return $this->get('categories');
    }

    public function productsByCategory(string $slug)
    {
        return $this->get("categories-wise-products/{$slug}");
    }

    public function specialProducts(array $query = [])
    {
        return $this->get('special-products', $query);
    }

    public function homeProducts(array $query = [])
    {
        return $this->get('home-products', $query);
    }

    public function featuredProducts(array $query = [])
    {
        return $this->get('featured-products', $query);
    }

    public function bestSellingProducts(array $query = [])
    {
        return $this->get('best-selling-products', $query);
    }
}
