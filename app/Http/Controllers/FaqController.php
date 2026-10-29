<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    // عرض جميع الأسئلة
    public function index()
    {
        $faqs = Faq::latest()->get();
        return response()->json($faqs);
    }

    // إنشاء سؤال جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_ar' => 'required|string|max:255',
            'question_en' => 'required|string|max:255',
            'answer_ar' => 'required|string',
            'answer_en' => 'required|string',
        ]);

        $faq = Faq::create($validated);

        return response()->json([
            'message' => 'FAQ created successfully ✅',
            'data' => $faq
        ]);
    }

    // عرض سؤال واحد
    public function show($id)
    {
        $faq = Faq::findOrFail($id);
        return response()->json($faq);
    }

    // تعديل سؤال
    public function update(Request $request, $id)
    {
        $faq = Faq::findOrFail($id);

        $validated = $request->validate([
            'question_ar' => 'sometimes|required|string|max:255',
            'question_en' => 'sometimes|required|string|max:255',
            'answer_ar'   => 'sometimes|required|string',
            'answer_en'   => 'sometimes|required|string',
        ]);

        $faq->update($validated);

        return response()->json([
            'message' => 'FAQ updated successfully ✅',
            'data' => $faq
        ]);
    }



    // حذف سؤال
    public function destroy($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        return response()->json(['message' => 'FAQ deleted successfully 🗑️']);
    }
}
