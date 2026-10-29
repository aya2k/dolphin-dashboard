<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OurPro;
use Illuminate\Http\Request;

class OurProController extends Controller
{
    // ✅ عرض كل العناصر
    public function index()
    {
        $pros = OurPro::latest()->get();
        return response()->json($pros);
    }

    // ✅ إنشاء عنصر جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_en' => 'nullable|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

         $fileName = null;

        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->file('image')->extension();
            $destinationPath = public_path('assets/pros/image/');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $request->file('image')->move($destinationPath, $fileName);

            
            $validated['image'] = asset('public/assets/pros/image/' . $fileName);
        }

        $pro = OurPro::create($validated);

        return response()->json([
            'message' => 'Feature created successfully ✅',
            'data' => $pro,
        ]);
    }

    // ✅ عرض عنصر محدد
    public function show($id)
    {
        $pro = OurPro::findOrFail($id);
        return response()->json($pro);
    }

    // ✅ تعديل عنصر
    public function update(Request $request, $id)
    {
        $pro = OurPro::findOrFail($id);

        $validated = $request->validate([
            'title_en' => 'nullable|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {

        // ✅ حذف الصورة القديمة (لو موجودة)
        if ($pro->image) {
            // نرجع المسار الحقيقي في السيرفر من الرابط الكامل
            $oldImagePath = str_replace(url('/'), public_path(), $pro->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        // ✅ رفع الصورة الجديدة
        $fileName = time() . '.' . $request->file('image')->extension();
        $destinationPath = public_path('assets/pros/');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $request->file('image')->move($destinationPath, $fileName);

        // ✅ حفظ لينك فعلي يمكن فتحه في المتصفح
        $validated['image'] = asset('public/assets/pros/' . $fileName);
    }

        $pro->update($validated);

        return response()->json([
            'message' => 'Feature updated successfully ✅',
            'data' => $pro,
        ]);
    }

    // ✅ حذف عنصر
    public function destroy($id)
    {
        $pro = OurPro::findOrFail($id);

        if ($pro->image && file_exists(public_path($pro->image))) {
            unlink(public_path($pro->image));
        }

        $pro->delete();

        return response()->json(['message' => 'Feature deleted successfully 🗑️']);
    }
}
