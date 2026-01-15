<?php

namespace App\Http\Controllers;

use App\Models\BlogGroups;
use Illuminate\Http\Request;

class BlogGroupsController extends Controller
{
    //index
    public function index()
    {
        $blogs = BlogGroups::when('search', function ($query) {
            $query->where('blog_groups.title', 'like', '%' . request('search') . '%');
        })
            ->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.blogs.index', compact('blogs'));
    }
}
