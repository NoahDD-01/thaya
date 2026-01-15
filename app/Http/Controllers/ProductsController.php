<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductsController extends Controller
{
    //products
    public function products($id)
    {
        $products = Products::where('sub_category_id',$id)->get();
        if($id === '21'){
            return view('pages.products.csw02_casement_window');
        } else if($id === '22'){
            return view('pages.products.csw03_casement_window');
        } else if($id === '23'){
            return view('pages.products.csw04_casement_window');
        } else if($id === '24'){
            return view('pages.products.fld01_folding_door');
        } else if($id === '25'){
            return view('pages.products.hr03_handrail');
        } else if($id === '26'){
            return view('pages.products.sld01_slim_slide_door');
        } else if ($id === '27') {
            return view('pages.products.sld01_sliding_door');
        } else if ($id === '28') {
            return view('pages.products.ssd01_swing_sliding_door');
        } else if ($id === 'test') {
            return view('pages.products.testing');
        }
        return view('pages.products.products', compact('products', 'id'));
    }

    //index
    public function index(){
        $products = Products::when('search', function($query){
            $query->where('products.title','like','%'.request('search').'%');
        })
        ->orderBy('created_at','desc')->paginate('10');
        return view('admin.product.index',compact('products'));
    }

    //create
    public function create(){
        $subCategories = SubCategory::where('category_id',3)->get();
        return view('admin.product.create',compact('subCategories'));
    }

    //store
    public function store(ProductRequest $request){

        $product = new Products();
        $product->title = $request->title;
        $product->sub_category_id = $request->sub_category_id;
        $product->description = $request->description;
        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = uniqid().'.'.$image->getClientOriginalName();
            $image->move(public_path('assets/dbImg/products'),$imageName);
            $product->photo = $imageName;
        }
        $product->save();
        return redirect()->route('product.index')->with('success','Product created successfully');
    }

    //edit
    public function edit($id)
    {
        $product = Products::find($id);
        $subCategories = SubCategory::where('category_id',3)->get();
        return view('admin.product.edit',compact('product','subCategories'));
    }

    //update
    public function update($id,UpdateProductRequest $request){
        $product = Products::find($id);
        $product->title = $request->title;
        $product->sub_category_id = $request->sub_category_id;
        $product->description = $request->description;
        if($request->hasFile('image')){
            $oldImg = public_path('assets/dbImg/products/'.$product->photo);
            if(file_exists($oldImg)){
                unlink($oldImg);
            }
            $image = $request->file('image');
            $imageName = uniqid().'.'.$image->getClientOriginalName();
            $image->move(public_path('assets/dbImg/products'),$imageName);
            $product->photo = $imageName;
        }
        $product->save();
        return redirect()->route('product.index')->with('success','Product updated successfully');
    }

    //destroy
    public function destroy($id){
        $product = Products::find($id);
        $oldImg = public_path('assets/img/products/'.$product->photo);
        if(file_exists($oldImg)){
            unlink($oldImg);
        }
        $product->delete();
        return redirect()->route('product.index')->with('success','Product deleted successfully');
    }
}
