<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\VideoCategory;
use Illuminate\Http\Request;

class VideoCategoryController extends Controller
{
    // ၁။ List ပြခြင်း (Read)
    public function index() {
        $categories = VideoCategory::withCount('videos')->latest()->get();
        return view('admin.video_category.index', compact('categories'));
    }
    

    // ၂။ အသစ်သိမ်းခြင်း (Create)
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|unique:video_categories,name|max:255'
        ]);

        VideoCategory::create(['name' => $request->name]);
        return back()->with('success', 'Category အသစ် ထည့်သွင်းပြီးပါပြီ။');
    }
    // Category အသစ်ထည့်သည့် Form စာမျက်နှာကို ပြရန်
    public function create() {
        return view('admin.video_category.create');
    }

    // Category ပြင်ဆင်သည့် Form စာမျက်နှာကို ပြရန်
    public function edit($id) {
        $video_category = VideoCategory::findOrFail($id);
        return view('admin.video_category.edit', compact('video_category'));
    }

    // ၃။ ပြင်ဆင်ခြင်း (Update)
    public function update(Request $request, $id) {
        $category = VideoCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|max:255|unique:video_categories,name,' . $id
        ]);

        $category->update(['name' => $request->name]);
        return back()->with('success', 'Category အမည် ပြင်ဆင်ပြီးပါပြီ။');
    }

    // ၄။ ဖျက်သိမ်းခြင်း (Delete)
    public function destroy($id) {
        $category = VideoCategory::findOrFail($id);

        // ဤ Category အောက်မှာ ဗီဒီယိုရှိနေရင် ဖျက်ခွင့်မပေးပါ
        if ($category->videos()->count() > 0) {
            return back()->with('error', 'ဤ Category တွင် ဗီဒီယိုများ ရှိနေသဖြင့် ဖျက်၍မရပါ။');
        }

        $category->delete();
        return back()->with('success', 'Category ကို ဖျက်သိမ်းပြီးပါပြီ။');
    }
}
