<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::latest()->get();
        return response()->json($reviews);
    }

    // ✅ إنشاء ريفيو جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'review_ar'  => 'required|string',
            'review_en'  => 'required|string',
            'user_name'  => 'required|string|max:255',
            'user_job'   => 'nullable|string|max:255',
            'user_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'  => 'nullable|boolean',
            'rate'       => 'required|integer',
        ]);

        if ($request->hasFile('user_image')) {
            $file      = $request->file('user_image');
            $fileName  = time() . '.' . $file->extension();
            $path      = public_path('assets/reviews/image');

            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            $file->move($path, $fileName);

            $validated['user_image'] = asset('public/assets/reviews/image/' . $fileName);
        }

        $review = Review::create($validated);

        return response()->json([
            'message' => 'Review created successfully ✅',
            'data'    => $review
        ]);
    }


    // ✅ عرض ريفيو محدد
    public function show($id)
    {
        $review = Review::findOrFail($id);
        return response()->json($review);
    }

    // ✅ تعديل ريفيو
    public function update(Request $request, $id)
    {
        $review = Review::findOrFail($id);

        $validated = $request->validate([
            'review_ar'  => 'nullable|string',
            'review_en'  => 'nullable|string',
            'user_name'  => 'nullable|string|max:255',
            'user_job'   => 'nullable|string|max:255',
            'user_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'  => 'nullable|boolean',
            'rate'       => 'nullable|integer',
        ]);

        if ($request->hasFile('user_image')) {

            // ✅ حذف الصورة القديمة لو موجودة
            if ($review->user_image) {
                $oldPath = public_path(
                    str_replace(asset(''), '', $review->user_image)
                );

                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // ✅ رفع الصورة الجديدة
            $file     = $request->file('user_image');
            $fileName = time() . '.' . $file->extension();
            $path     = public_path('assets/reviews/image');

            if (!file_exists($path)) {
                mkdir($path, 0777, true);
            }

            $file->move($path, $fileName);

            // ✅ نفس طريقة store بالظبط
            $validated['user_image'] = asset('public/assets/reviews/image/' . $fileName);
        }

        $review->update($validated);

        return response()->json([
            'message' => 'Review updated successfully ✅',
            'data'    => $review
        ]);
    }


    // ✅ حذف ريفيو
    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        if ($review->user_image && file_exists(public_path($review->user_image))) {
            unlink(public_path($review->user_image));
        }

        $review->delete();
        return response()->json(['message' => 'Review deleted successfully 🗑️']);
    }
}
