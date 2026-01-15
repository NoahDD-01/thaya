<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Http\Requests\SubCategoryRequest;

class SubCategoryController extends Controller
{
    //index
    public function index(){
        $subCategories = SubCategory::orderBy('created_at','desc')->paginate('10');
        return view('admin.subcategory.index',compact("subCategories"));
    }


    //create
    public function create(){
        $categories = Category::orderBy('created_at','desc')->get();
        return view('admin.subcategory.create',compact('categories'));
    }

    //store
    public function store(SubCategoryRequest $request){
        // dd($request->all());
        $subCategory = new SubCategory();
        $subCategory->name = $request->name;
        $subCategory->category_id = $request->category_id;

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = uniqid().'_'.$image->getClientOriginalName();
            $image->move(public_path('assets/dbImg/banner-img'),$imageName);
            $subCategory->banner_img = $imageName;
        }
        $result = $subCategory->save();
        if($result == true){
            toastr()->success('Sub-Category Created successfully!');
            return redirect()->route('subCategories.index');
        }else{
            toastr()->error('Sub-Category not Created! error');
            return back()->with('error','Something went wrong');
        }
    }

    //edit
    public function edit($id){
        $subCategory = SubCategory::findOrFail($id);
        $categories = Category::get();
        return view('admin.subcategory.edit',compact('subCategory','categories'));
    }

    //update
    public function update(SubCategoryRequest $request,$id){
        $subCategory = SubCategory::findOrFail($id);
        $subCategory->name = $request->name;
        $subCategory->category_id = $request->category_id;

        if($request->hasFile('image')){
            $oldImg  = public_path('assets/dbImg/banner-img/'.$subCategory->banner_img);
            if(file_exists($oldImg) && $subCategory->banner_img != null){
                unlink($oldImg);
            }

            $image = $request->file('image');
            $imageName = uniqid().'_'.$image->getClientOriginalName();
            $image->move(public_path('assets/dbImg/banner-img'),$imageName);
            $subCategory->banner_img = $imageName;
        }
        $result = $subCategory->save();
        if($result == true){
            toastr()->success('Sub-Category Updated successfully!');
            return redirect()->route('subCategories.index');
        }else{
            toastr()->error('Sub-Category not Updated! error');
            return back()->with('error','Something went wrong');
        }
    }

    //destroy
    public function destroy($id){
        $subCategory = SubCategory::findOrFail($id);
        $oldImg  = public_path('assets/dbImg/banner-img/'.$subCategory->banner_img);
        if(file_exists($oldImg) && $subCategory->banner_img != null){
            unlink($oldImg);
        }
        $result = $subCategory->delete();
        if($result == true){
            toastr()->success('Sub-Category Deleted successfully!');
            return redirect()->route('subCategories.index');
        }else{
            toastr()->error('Sub-Category not Deleted! error');
            return back()->with('error','Something went wrong');
        }
    }
}
