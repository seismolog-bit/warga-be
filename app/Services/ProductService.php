<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    protected $repository;

    public function __construct(ProductRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAllProducts()
    {
        return $this->repository->all();
    }

    public function createProduct(array $data)
    {
        if (!isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        }
        
        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            $path = $data['image']->store('products', 'public');
            $data['image'] = $path;
        }

        return $this->repository->create($data);
    }

    public function updateProduct($id, array $data)
    {
        if (isset($data['name']) && !isset($data['slug'])) {
            $data['slug'] = Str::slug($data['name']) . '-' . uniqid();
        }

        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            $product = $this->repository->find($id);
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $data['image']->store('products', 'public');
            $data['image'] = $path;
        }

        return $this->repository->update($id, $data);
    }

    public function deleteProduct($id)
    {
        $product = $this->repository->find($id);
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        return $this->repository->delete($id);
    }
}
