<?php

namespace App\Http\Controllers;

use App\Models\Projects;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Http\Requests\ProjectRequest;
use App\Http\Requests\UpdateProjectRequest;

class ProjectsController extends Controller
{
    //project
    public function project($id){
        $subCategory = SubCategory::find($id);
        $projects = Projects::where('sub_category_id',$id)->get();
        $bannerImg = $subCategory->banner_img;
        return view('pages.projects.project',compact('projects','subCategory','bannerImg'));
    }

    //slides
    public function slides(){
        return view('pages.projects.slide');
    }

    //projectDetail
    public function projectDetail($id){
        $project = Projects::find($id);
        return view('pages.projects.detail',compact('project'));
    }

    //index
    public function index()
    {
        $projects = Projects::when('search', function($query){
            $query->where('projects.title','like','%'.request('search').'%');
        })
        ->orderBy('created_at','desc')->paginate('10');
        $subCategories = SubCategory::where('category_id',1)->get();
        return view('admin.project.index',compact('projects','subCategories'));
    }

    //create
    public function create(){
        $subCategories = SubCategory::where('category_id',1)->get();
        return view('admin.project.create',compact('subCategories'));
    }

    //store
    public function store(ProjectRequest $request){
        $project = new Projects();
        $project->title = $request->title;
        $project->sub_category_id = $request->sub_category_id;

        if($request->hasFile('image')){
            $image = $request->file('image');
            $imageName = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('assets/dbImg/project'),$imageName);
            $project->photo = $imageName;
        }
        $project->save();
        return redirect()->route('project.index')->with('success','Project Created Successfully');
    }

    //edit
    public function edit($id){
        $project = Projects::find($id);
        $subCategories = SubCategory::where('category_id',1)->get();
        return view('admin.project.edit',compact('project','subCategories'));
    }

    //update
    public function update($id,UpdateProjectRequest $request){
        $project = Projects::find($id);
        $project->title = $request->title;
        $project->sub_category_id = $request->sub_category_id;

        if(request()->hasFile('image')){
            $oldImg = public_path('assets/dbImg/project/'.$project->photo);
            if(file_exists($oldImg)){
                unlink($oldImg);
            }

            $image = request()->file('image');
            $imageName = uniqid().'.'.$image->getClientOriginalName();
            $image->move(public_path('assets/dbImg/project'),$imageName);
            $project->photo = $imageName;
        }
        $project->save();
        return redirect()->route('project.index')->with('success','Project Updated Successfully');
    }

    //destroy
    public function destroy($id){
        $project = Projects::find($id);
        $oldImg = public_path('assets/dbImg/project/'.$project->photo);
        if(file_exists($oldImg)){
            unlink($oldImg);
        }
        $project->delete();
        return redirect()->route('project.index')->with('success','Project Deleted Successfully');
    }
}

