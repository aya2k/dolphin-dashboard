<?php

namespace App\Http\Controllers\Api;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

class ServiceController extends Controller
{
    // 🟢 عرض كل الخدمات
    public function index()
    {
        return response()->json(Service::all());
    }

    // 🟢 إنشاء خدمة جديدة
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'image' => 'nullable|file|image',
            'rate' => 'nullable|integer',
            'views' => 'nullable|integer',

        ]);

          $fileName = null;

        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->file('image')->extension();
            $destinationPath = public_path('assets/services/image/');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $request->file('image')->move($destinationPath, $fileName);

            
            $validated['image'] = asset('public/assets/services/image/' . $fileName);
        }



        $service = Service::create($validated);

        return response()->json([
            'message' => 'Service created successfully ✅',
            'data' => $service
        ]);
    }

    // 🟢 عرض خدمة محددة
    public function show($id)
    {
        $service = Service::find($id);
        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }
        return response()->json($service);
    }

    // 🟢 تحديث خدمة
    public function update(Request $request, $id)
    {
        $service = Service::find($id);
        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_en' => 'nullable|string',
            'description_ar' => 'nullable|string',
            'image' => 'nullable|file|image',
            'rate' => 'nullable|integer',
            'views' => 'nullable|integer',

        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

         if ($request->hasFile('image')) {

        // ✅ حذف الصورة القديمة (لو موجودة)
        if ($service->image) {
            // نرجع المسار الحقيقي في السيرفر من الرابط الكامل
            $oldImagePath = str_replace(url('/'), public_path(), $service->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
        }

        // ✅ رفع الصورة الجديدة
        $fileName = time() . '.' . $request->file('image')->extension();
        $destinationPath = public_path('assets/services/');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        $request->file('image')->move($destinationPath, $fileName);

        // ✅ حفظ لينك فعلي يمكن فتحه في المتصفح
        $validated['image'] = asset('public/assets/services/' . $fileName);
    }

        $service->update($validated);

        return response()->json([
            'message' => 'Service updated successfully ✅',
            'data' => $service
        ]);
    }

    // 🟢 حذف خدمة
    public function destroy($id)
    {
        $service = Service::find($id);
        if (!$service) {
            return response()->json(['message' => 'Service not found'], 404);
        }

        $service->delete();

        return response()->json(['message' => 'Service deleted successfully ✅']);
    }
}
