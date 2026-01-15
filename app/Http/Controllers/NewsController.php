<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Blogs;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreNewsRequest;
use App\Http\Requests\UpdateNewsRequest;

class NewsController extends Controller
{
    //newsDetail
    public function newsDetail($id)
    {
        $new = News::find($id);
        $images = json_decode($new->images);
        return view('pages.news-detail', compact('new', 'images'));
    }

    //index
    public function index()
    {
        $news = News::when('search', function ($query) {
            $query->where('news.title', 'like', '%' . request('search') . '%');
            $query->orWhere('news.paragraph', 'like', '%' . request('search') . '%');
        })
            ->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.news.index', compact('news'));
    }



    //create
    public function create()
    {
        return view('admin.news.create');
    }

    //store
    public function store(StoreNewsRequest $request)
    {
        DB::beginTransaction();

        try {
            $new = new News();
            $new->title = $request->title;
            $new->news_group = $request->news_group;
            $new->paragraph = $request->description;

            if ($request->hasFile('images')) {
                $images = [];

                foreach ($request->file('images') as $image) {
                    $imageName = uniqid() . '_' . $image->getClientOriginalName();
                    $image->move(public_path('assets/dbImg/news'), $imageName);
                    $images[] = $imageName;
                    // var_dump($images);
                }
                $new->images = json_encode($images);
                // dd($new->images);
                // return;
            }

            $new->save();

            DB::commit();

            return redirect()->route('news.index')->with('success', 'News created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            // dd($e);
            // Handle the exception as needed
            return redirect()->back()->with('error', 'Failed to create news');
        }
    }

    //edit
    public function edit($id)
    {
        $new = News::find($id);
        return view('admin.news.edit', compact('new'));
    }

    //update
    public function update($id, UpdateNewsRequest $request)
    {
        $new = News::find($id);
        DB::beginTransaction();
        try {
            if (!$new) {
                return redirect()->back()->with('error', 'News not found.');
            }
            // Update the news item
            $new->title = $request->title;
            $new->news_group = $request->news_group;
            $new->paragraph = $request->description;
            if ($request->hasFile('images')) {
                // Delete old images if they exist
                if (!empty($new->images)) {
                    $oldImages = json_decode($new->images, true);
                    if (is_array($oldImages)) {
                        foreach ($oldImages as $oldImg) {
                            $oldImgPath = public_path('assets/dbImg/news/' . $oldImg);
                            if (is_file($oldImgPath)) {
                                unlink($oldImgPath);
                            }
                        }
                    }
                }
                $images = [];
                foreach ($request->file('images') as $image) {
                    $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                    $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $originalName);
                    $fileName = Str::uuid() . '_' . $safeName . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('assets/dbImg/news'), $fileName);
                    $images[] = $fileName;
                }
                $new->images = json_encode($images);
            }
            $new->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update news: ' . $e->getMessage());
        }
        return redirect()->route('news.index')->with('success', 'News updated successfully.');
    }

    //destroy
    public function destroy($id)
    {
        $new = News::find($id);
        $oldImg = public_path('assets/dbImg/news/' . $new->image);
        if (file_exists($oldImg) && !empty($new->image)) {
            unlink($oldImg);
        }
        $new->delete();
        return redirect()->route('news.index')->with('success', 'News deleted successfully.');
    }
}
