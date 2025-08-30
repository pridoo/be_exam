<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function fetch(Request $request)
    {
        $query = Product::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $products = $query->orderBy('date_time', 'desc')->paginate(10);

        return response()->json($products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'date_time' => 'required|date',
            'images.*' => 'nullable|image|max:2048',
        ]);

        $imagePaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('product_images', 'public');
                $imagePaths[] = Storage::url($path);
            }
        }

        $product = Product::create([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'date_time' => $request->date_time,
            'images' => $imagePaths,
        ]);

        return response()->json(['message' => 'Product created successfully', 'product' => $product]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
            'date_time' => 'required|date',
            'images.*' => 'nullable|image|max:2048',
            'removed_images' => 'nullable|array',
        ]);

        $product = Product::findOrFail($id);

        // Start with the existing images
        $imagePaths = $product->images ?? [];

        // Remove selected images if provided
        if ($request->has('removed_images')) {
            foreach ($request->removed_images as $img) {
                // Remove from disk
                $relativePath = str_replace('/storage/', '', $img);
                \Storage::disk('public')->delete($relativePath);
                // Remove from array
                $imagePaths = array_diff($imagePaths, [$img]);
            }
        }

        // Add new uploads (append)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('product_images', 'public');
                $imagePaths[] = \Storage::url($path);
            }
        }

        // Update product
        $product->update([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'date_time' => $request->date_time,
            'images' => array_values($imagePaths), // reindex para malinis
        ]);

        return response()->json(['message' => 'Product updated successfully', 'product' => $product]);
    }






    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->images && is_array($product->images)) {
            foreach ($product->images as $imageUrl) {
                $filePath = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
                Storage::disk('public')->delete($filePath);
            }
        }

        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }
}
