<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Product::query();

            // فلترة حسب الفئة
            if ($request->has('category') && $request->category != 'all') {
                $query->where('category', $request->category);
            }

            // فلترة حسب نطاق السعر
            if ($request->has('min_price') && $request->has('max_price')) {
                $minPrice = (float) $request->min_price;
                $maxPrice = (float) $request->max_price;
                $query->whereBetween('price', [$minPrice, $maxPrice]);
            }

            $products = $query->orderBy('id', 'desc')->get();

            // إضافة المسار الكامل للصور ومعلومات إضافية
            $products->transform(function ($product) {
                if ($product->image) {
                    $product->image_url = asset('storage/' . $product->image);
                }

                // إضافة معلومات إضافية قد تحتاجها الواجهة
                $product->is_in_wishlist = false; // سيتم تحديثها من طرف العميل

                return $product;
            });

            return response()->json([
                'status' => true,
                'data' => $products,
                'total' => $products->count(),
                'filters_applied' => [
                    'category' => $request->category ?? 'all',
                    'min_price' => $request->min_price ?? 0,
                    'max_price' => $request->max_price ?? 30000
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error fetching products',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * دالة البحث المخصصة للـ Hero Section
     */
    public function heroSearch(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_name' => 'nullable|string|max:255',
                'price_range' => 'nullable|in:500,1000,3000,5000,11000'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            $query = Product::query();

            // البحث باسم المنتج أو الفئة
            if ($request->filled('product_name')) {
                $query->where(function($q) use ($request) {
                    $q->where('title', 'like', '%' . $request->product_name . '%')
                      ->orWhere('category', 'like', '%' . $request->product_name . '%');
                });
            }

            // فلترة حسب نطاق السعر
            if ($request->filled('price_range')) {
                $priceRange = $request->price_range;

                $priceRanges = [
                    '500' => [500, 990],
                    '1000' => [1000, 2900],
                    '3000' => [3000, 5000],
                    '5000' => [5000, 10000],
                    '11000' => [11000, 25000]
                ];

                if (isset($priceRanges[$priceRange])) {
                    $query->whereBetween('price', $priceRanges[$priceRange]);
                }
            }

            $products = $query->orderBy('id', 'desc')->get();

            // إضافة المسار الكامل للصور
            $products->transform(function ($product) {
                if ($product->image) {
                    $product->image_url = asset('storage/' . $product->image);
                }

                $product->is_in_wishlist = false;
                $product->is_saved = false;

                return $product;
            });

            return response()->json([
                'status' => true,
                'data' => $products,
                'total' => $products->count(),
                'search_params' => [
                    'product_name' => $request->product_name,
                    'price_range' => $request->price_range
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error searching products',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found',
                ], 404);
            }

            // إضافة المسار الكامل للصورة
            if ($product->image) {
                $product->image_url = asset('storage/' . $product->image);
            }

            // معلومات إضافية
            $product->is_in_wishlist = false; // سيتم تحديثها من طرف العميل
            $product->is_saved = false; // سيتم تحديثها من طرف العميل

            return response()->json([
                'status' => true,
                'data' => $product,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error fetching product',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            // رفع الصورة
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
            }

            $product = Product::create([
                'title' => $request->title,
                'category' => $request->category,
                'price' => $request->price,
                'description' => $request->description,
                'image' => $imagePath
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Product created successfully',
                'data' => $product,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error creating product',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found',
                ], 404);
            }

            $data = [
                'title' => $request->title,
                'category' => $request->category,
                'price' => $request->price,
                'description' => $request->description,
            ];

            // إذا تم رفع صورة جديدة
            if ($request->hasFile('image')) {
                // حذف الصورة القديمة إذا كانت موجودة
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }

                $data['image'] = $request->file('image')->store('products', 'public');
            }

            $product->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Product updated successfully',
                'data' => $product,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error updating product',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found',
                ], 404);
            }

            // حذف الصورة إذا كانت موجودة
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            return response()->json([
                'status' => true,
                'message' => 'Product deleted successfully',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error deleting product',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * جلب المنتجات حسب الفئة (للمنتجات ذات الصلة)
     */
    public function getByCategory($category)
    {
        try {
            $products = Product::where('category', $category)
                ->orderBy('id', 'desc')
                ->get();

            // إضافة المسار الكامل للصور
            $products->transform(function ($product) {
                if ($product->image) {
                    $product->image_url = asset('storage/' . $product->image);
                }
                return $product;
            });

            return response()->json([
                'status' => true,
                'data' => $products,
                'total' => $products->count(),
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error fetching products by category',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
