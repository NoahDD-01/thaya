<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\AboutUs;
use App\Models\Blogs;
use App\Models\Category;
use App\Models\Products;
use App\Models\Projects;
use App\Models\Services;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RouteController extends Controller
{
    //about
    public function about()
    {
        $about = AboutUs::first();
        return view('pages.about', compact('about'));
    }

    //contact
    public function contact()
    {
        return view('pages.contact');
    }

    //news
    public function news()
    {
        $news = News::get();
        return view('pages.news', compact('news'));
    }

    //groupped news
    public function newsA()
    {
        $news = News::whereRaw("BINARY news_group = 'A'")->get();
        return view('pages.group-news', compact('news'));
    }

    public function newsB()
    {
        $news = News::whereRaw("BINARY news_group = 'B'")->get();
        return view('pages.group-news', compact('news'));
    }

    public function newsC()
    {
        $news = News::whereRaw("BINARY news_group = 'C'")->get();
        return view('pages.group-news', compact('news'));
    }


    //companyProfile
    public function companyProfile()
    {
        return view('pages.download.company-profile');
    }

    //technical
    public function technical()
    {
        return view('pages.download.technical');
    }

    //architecture
    public function architecture()
    {
        return view('pages.download.architecture');
    }

    //admin
    public function admin()
    {
        $categories = Category::get();
        $subCategories = SubCategory::get();
        $products = Products::get();
        $services = Services::get();
        $projects = Projects::get();
        $news = News::get();
        return view('admin.dashboard.index', compact('categories', 'subCategories', 'products', 'services', 'news', 'projects'));
    }

    //login
    public function login()
    {
        return view('admin.login');
    }

    // logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
