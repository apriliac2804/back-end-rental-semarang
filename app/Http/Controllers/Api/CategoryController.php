<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = Category::withCount('products')
            ->orderBy('name')
            ->get();

        return $this->successResponse(
            data: CategoryResource::collection($categories),
            message: 'Daftar kategori berhasil diambil.',
        );
    }

    public function show(Category $category): JsonResponse
    {
        $category->loadCount('products');

        return $this->successResponse(
            data: new CategoryResource($category),
            message: 'Detail kategori berhasil diambil.',
        );
    }
}
