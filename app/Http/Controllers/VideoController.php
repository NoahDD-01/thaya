<?php

namespace App\Http\Controllers;

use App\Models\Video;
use App\Models\VideoCategory;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    /**
     * User Side: ဗီဒီယိုများအားလုံးကို Category filter ဖြင့် ပြသခြင်း
     */
    public function index(Request $request) {
        $query = Video::with('category'); // Relationship ကိုပါ တစ်ခါတည်း ဆွဲယူရန်

        if ($request->filled('category_id') && $request->category_id != 'All') {
            $query->where('video_category_id', $request->category_id);
        }

        $videos = $query->latest()->get();
        $categories = VideoCategory::all();

        return view('pages.videos.index', compact('videos', 'categories'));
    }

    /**
     * Admin Side: ဗီဒီယိုစာရင်းကို စီမံခန့်ခွဲရန် (Sidebar Link အတွက်)
     */
   public function adminIndex()
    {
        // get() အစား paginate(10) ကို သုံးပါ
        $videos = Video::with('category')->latest()->paginate(10);

        return view('admin.video.index', compact('videos'));
    }
        /**
     * Admin Side: ဗီဒီယိုအသစ်ထည့်သည့် Form
     */
    public function create() {
        $categories = VideoCategory::all(); // Dropdown အတွက် category များယူရန်
        return view('admin.video.create', compact('categories'));
    }

    /**
     * Admin Side: ဗီဒီယိုအသစ်ကို Database ထဲသိမ်းဆည်းခြင်း
     */
    public function store(Request $request) {
        $request->validate([
            'title' => 'required',
            'video_url' => 'required|url',
            'video_category_id' => 'required|exists:video_categories,id'
        ]);

        $url = $request->video_url;
        $youtubeId = null;

        // YouTube ID ကို Regex ဖြင့် ထုတ်ယူခြင်း
        if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/|youtube\.com/shorts/|youtube\.com/live/)([^"&?/ ]{11})%i', $url, $match)) {
            $youtubeId = trim($match[1]);
        } else {
            return back()->with('error', 'YouTube URL ပုံစံမှားနေပါသည်။');
        }

        Video::create([
            'title' => $request->title,
            'youtube_id' => $youtubeId,
            'description' => $request->description,
            'video_category_id' => $request->video_category_id,
        ]);

        return redirect()->route('video.admin.index')->with('success', 'ဗီဒီယိုအသစ် ထည့်သွင်းပြီးပါပြီ။');
    }

    /**
     * Admin Side: ဗီဒီယို ပြင်ဆင်သည့် Form
     */
    public function edit($id) {
        $video = Video::findOrFail($id);
        $categories = VideoCategory::all();
        return view('admin.video.edit', compact('video', 'categories'));
    }

    /**
     * Admin Side: ပြင်ဆင်ချက်များကို Update လုပ်ခြင်း
     */
    public function update(Request $request, $id) {
        $video = Video::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'video_category_id' => 'required|exists:video_categories,id'
        ]);

        $youtubeId = $video->youtube_id;
        if ($request->video_url) {
            if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $request->video_url, $match)) {
                $youtubeId = trim($match[1]);
            }
        }

        $video->update([
            'title' => $request->title,
            'youtube_id' => $youtubeId,
            'description' => $request->description,
            'video_category_id' => $request->video_category_id,
        ]);

        return redirect()->route('video.admin.index')->with('success', 'ပြင်ဆင်မှု အောင်မြင်ပါသည်။');
    }

    /**
     * Admin Side: ဗီဒီယိုကို ဖျက်သိမ်းခြင်း
     */
    public function destroy($id) {
        Video::findOrFail($id)->delete();
        return back()->with('success', 'Deleted Success');
    }

    /**
     * User Side: ဗီဒီယိုတစ်ခုချင်းစီ အသေးစိတ်ကြည့်ရှုခြင်း
     */
    public function show($id) {
        $currentVideo = Video::with('category')->findOrFail($id);
        $allVideos = Video::where('id', '!=', $id)->latest()->take(10)->get();
        return view('pages.videos.show', compact('currentVideo', 'allVideos'));
    }
}
