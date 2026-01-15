<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreBlogsRequest;
use App\Http\Requests\UpdateBlogsRequest;
use App\Models\Blogs;
use Illuminate\Support\Facades\DB;


class BlogsController extends Controller
{
    //blogsDetail
    public function blogsDetail($id)
    {
        $blog = Blogs::find($id);
        return view('pages.blogs-detail', compact('blog'));
    }

    //index
    public function index()
    {

        $blogs = Blogs::when('search', function ($query) {
            $query->where('blogs.title', 'like', '%' . request('search') . '%');
            $query->orWhere('blogs.description', 'like', '%' . request('search') . '%');
        })
            ->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.blogs.index', compact('blogs'));
    }

    //create
    public function create()
    {
        return view('admin.blogs.create');
    }

    //store
    public function store(StoreBlogsRequest $request)
    {
        DB::beginTransaction();

        try {
            $blog = new Blogs();
            $blog->title = $request->title;
            $blog->description = $request->description;

            if ($request->hasFile('images')) {
                $images = [];

                foreach ($request->file('images') as $image) {
                    $imageName = uniqid() . '_' . $image->getClientOriginalName();
                    $image->move(public_path('assets/dbImg/blogs'), $imageName);
                    $images[] = $imageName;
                }
                $blog->images = json_encode($images);
            }

            $blog->save();

            DB::commit();

            return redirect()->route('blog.index')->with('success', 'Blog created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            // Handle the exception as needed
            return redirect()->back()->with('error', 'Failed to create blog');
        }
    }

    //edit
    public function edit($id)
    {
        $blog = Blogs::find($id);
        return view('admin.blogs.edit', compact('blog'));
    }

    //update
    public function update($id, UpdateBlogsRequest $request)
    {
        $blog = Blogs::find($id);
        $blog->title = $request->title;
        $blog->paragraph = $request->description;
        if ($request->hasFile('image')) {
            $oldImg = public_path('assets/dbImg/blogs/' . $blog->image);
            if (file_exists($oldImg)) {
                unlink($oldImg);
            }

            $image = $request->file('image');
            $image_name = uniqid() . "_" . $image->getClientOriginalName();
            $image->move(public_path('assets/dbImg/blogs'), $image_name);
            $blog->image = $image_name;
        }
        $blog->save();
        return redirect()->route('blogs.index')->with('success', 'Blogs updated successfully.');
    }

    //destroy
    public function destroy($id)
    {
        $blog = Blogs::find($id);
        $oldImg = public_path('assets/dbImg/blogs/' . $blog->image);
        if (file_exists($oldImg) && !empty($blog->image)) {
            unlink($oldImg);
        }
        $blog->delete();
        return redirect()->route('blogs.index')->with('success', 'Blogs deleted successfully.');
    }
}
