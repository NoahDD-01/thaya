<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //index
    public function index(){
        $categories = Category::orderBy('created_at','desc')->paginate('10');
        return view('admin.category.index',compact("categories"));
    }

    //store
    public function store(Request $request){
        $request->validate([
            'name' => 'required|unique:categories,name',
        ]);
        $category = new Category();
        $category->name = $request->name;
        $result  =  $category->save();
        if($result == true){
            toastr()->success('Category Created successfully!');
            return redirect()->route('category.index');
        }else{
            return redirect()->back()->with('error','Something went wrong');
        }
    }

    //update
    public function update($id ,Request $request)
    {
        $request->validate([
            'name' => 'required|unique:categories,name,'.$id,
        ]);
        $category = Category::find($id);
        $category->name = $request->name;
        $result  =  $category->save();
        if($result == true){
            toastr()->success('Category Updated successfully!');
            return redirect()->route('category.index');
        }else{
            toastr()->error(' Category not Updated!');
            return redirect()->back()->with('error','Something went wrong');
        }
    }

    //destroy
    public function destroy($id){
        $category = Category::find($id);
        $result  =  $category->delete();
        if($result == true){
            toastr()->success('Category Deleted successfully!');
            return redirect()->route('category.index');
        }else{
            toastr()->error(' Category not Deleted!');
            return redirect()->back()->with('error','Something went wrong');
        }
    }
}
