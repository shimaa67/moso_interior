<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReviewResource;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    /**
     * عرض جميع التقييمات النشطة
     */
    public function index()
    {
        try {
            $reviews = Review::active()->ordered()->get();
            return response()->json([
                'success' => true,
                'data' => ReviewResource::collection($reviews),
                'message' => 'تم جلب التقييمات بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب التقييمات'
            ], 500);
        }
    }

    /**
     * عرض جميع التقييمات (للوحة التحكم)
     */
    public function adminIndex()
    {
        try {
            $reviews = Review::ordered()->get();
            return response()->json([
                'success' => true,
                'data' => ReviewResource::collection($reviews),
                'message' => 'تم جلب جميع التقييمات بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب التقييمات'
            ], 500);
        }
    }

    /**
     * عرض تقييم محدد
     */
    public function show($id)
    {
        try {
            $review = Review::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => new ReviewResource($review),
                'message' => 'تم جلب التقييم بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'التقييم غير موجود'
            ], 404);
        }
    }

    /**
     * إنشاء تقييم جديد
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'review' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات غير صالحة',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $validator->validated();

            if ($request->hasFile('avatar')) {
                $path = $request->file('avatar')->store('avatars', 'public');
                $data['avatar'] = $path;
            }

            $review = Review::create($data);

            return response()->json([
                'success' => true,
                'data' => new ReviewResource($review),
                'message' => 'تم إنشاء التقييم بنجاح'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء إنشاء التقييم'
            ], 500);
        }
    }

    /**
     * تحديث تقييم
     */
    public function update(Request $request, $id)
    {
        try {
            $review = Review::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|required|string|max:255',
                'position' => 'sometimes|required|string|max:255',
                'review' => 'sometimes|required|string',
                'rating' => 'sometimes|required|integer|min:1|max:5',
                'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'is_active' => 'sometimes|boolean'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'بيانات غير صالحة',
                    'errors' => $validator->errors()
                ], 422);
            }

            $data = $validator->validated();

            if ($request->hasFile('avatar')) {
                // حذف الصورة القديمة
                if ($review->avatar) {
                    Storage::disk('public')->delete($review->avatar);
                }

                $path = $request->file('avatar')->store('avatars', 'public');
                $data['avatar'] = $path;
            }

            $review->update($data);

            return response()->json([
                'success' => true,
                'data' => new ReviewResource($review),
                'message' => 'تم تحديث التقييم بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'التقييم غير موجود'
            ], 404);
        }
    }

    /**
     * حذف تقييم
     */
    public function destroy($id)
    {
        try {
            $review = Review::findOrFail($id);

            // حذف الصورة إذا كانت موجودة
            if ($review->avatar) {
                Storage::disk('public')->delete($review->avatar);
            }

            $review->delete();

            return response()->json([
                'success' => true,
                'message' => 'تم حذف التقييم بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'التقييم غير موجود'
            ], 404);
        }
    }

    /**
     * تغيير حالة التقييم
     */
    public function toggleStatus($id)
    {
        try {
            $review = Review::findOrFail($id);
            $review->update(['is_active' => !$review->is_active]);

            return response()->json([
                'success' => true,
                'data' => new ReviewResource($review),
                'message' => 'تم تغيير حالة التقييم بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'التقييم غير موجود'
            ], 404);
        }
    }
}
