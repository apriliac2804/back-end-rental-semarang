<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UploadProductImageRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Admin Product Controller — CRUD produk & upload foto katalog
 */
class ProductController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'in:available,unavailable'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $slug = Str::slug($validated['name']);
        if (Product::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::lower(Str::random(5));
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'price_per_day' => $validated['price_per_day'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? 'available',
            'image' => $imagePath,
        ]);

        return $this->successResponse(
            data: new ProductResource($product->load('category')),
            message: 'Produk berhasil ditambahkan.',
            statusCode: 201
        );
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['sometimes', 'integer', 'exists:categories,id'],
            'name' => ['sometimes', 'string', 'max:255'],
            'price_per_day' => ['sometimes', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:available,unavailable'],
        ]);

        if (isset($validated['name']) && $validated['name'] !== $product->name) {
            $slug = Str::slug($validated['name']);
            if (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug .= '-'.Str::lower(Str::random(5));
            }
            $validated['slug'] = $slug;
        }

        $product->update($validated);

        return $this->successResponse(
            data: new ProductResource($product->load('category')),
            message: 'Produk berhasil diperbarui.'
        );
    }

    public function destroy(Product $product): JsonResponse
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return $this->successResponse(message: 'Produk berhasil dihapus.');
    }

    /**
     * Upload atau ganti foto produk untuk katalog.
     * POST /api/v1/admin/products/{product}/image
     */
    public function uploadImage(UploadProductImageRequest $request, Product $product): JsonResponse
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $path = $request->file('image')->store('products', 'public');

        $product->update([
            'image' => $path,
        ]);

        return $this->successResponse(
            data: new ProductResource($product->load('category')),
            message: 'Foto produk berhasil diunggah.'
        );
    }
}
