<?php

namespace App\Http\Controllers;

use App\Models\SEO;
use App\Http\Requests\StoreSEORequest;
use App\Http\Requests\UpdateSEORequest;

class SEOController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $seo = SEO::first();
        return view('admin.seo.index',compact('seo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSEORequest $request)
    {
        $seo = SEO::first();
        $seo->title  = $request->title;
        $seo->description  = $request->description;
        $seo->keywords  = $request->keywords;
        $seo->social_title  = $request->social_title;
        $seo->social_description  = $request->social_description;
        $seo->keywords  = $request->keywords;
        if($request->hasFile('image')){
            $oldImage = public_path('assets/dbImg/seo/'.$seo->image);
            if(file_exists($oldImage)){
                unlink($oldImage);
            }
            $image = request()->file('image');
            $imageName = uniqid().'.'.$image->getClientOriginalName();
            $image->move(public_path('assets/dbImg/seo'),$imageName);
            $seo->image = $imageName;
        }
        $seo->save();
        return redirect()->route('seo.index')->with('success','SEO Updated Successfully');

    }

    /**
     * Display the specified resource.
     */
    public function show(SEO $sEO)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SEO $sEO)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSEORequest $request, SEO $sEO)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SEO $sEO)
    {
        //
    }
}
