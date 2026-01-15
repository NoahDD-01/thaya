<?php

namespace App\Http\Controllers;

use App\Models\Services;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use App\Models\ServiceDetails;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;

class ServicesController extends Controller
{
    //services
    public function services($id)
    {
        $subCategory = SubCategory::find($id);
        $projects = Services::where('sub_category_id', $id)->get();
        $firstPhoto = Services::where('sub_category_id', $id)->first();
        return view('pages.services.service', compact('projects', 'subCategory', 'firstPhoto'));
    }

    //serviceDetail
    public function serviceDetail($id)
    {
        $detail = Services::find($id);
        $images = json_decode($detail->images);
        if ($id === '2') {
            return view('pages.services.casement_window_services', compact('detail', 'images'));
        } else if ($id === '4') {
            return view('pages.services.sliding_door_services', compact('detail', 'images'));
        } else if ($id === '5') {
            return view('pages.services.swing_sliding_door_services', compact('detail', 'images'));
        } else if ($id === '6') {
            return view('pages.services.folding_door_services', compact('detail', 'images'));
        } else if ($id === '12') {
            return view('pages.services.glass_handrail_services', compact('detail', 'images'));
        } else if ($id === '15') {
            return view('pages.products.csw03_casement_window');
        }
        return view('pages.services.detail', compact('detail', 'images'));
    }

    //index
    public function index()
    {
        $services = Services::when('search', function ($query) {
            $query->where('services.title', 'like', '%' . request('search') . '%');
            $query->orWhere('services.sub_title', 'like', '%' . request('search') . '%');
        })
            ->orderBy('created_at', 'desc')->paginate('10');
        return view('admin.services.index', compact('services'));
    }

    //create
    public function create()
    {
        $subCategories = SubCategory::where('category_id', 2)->get();
        return view('admin.services.create', compact('subCategories'));
    }

    //store
    public function store(StoreServiceRequest $request)
    {
        DB::beginTransaction();

        try {
            $service = new Services();
            $service->title = $request->title;
            $service->sub_title = $request->sub_title;
            $service->sub_category_id = $request->sub_category_id;
            $service->description = $request->description;

            if ($request->hasFile('image')) {
                $imageName = uniqid() . '_' . $request->image->getClientOriginalName();
                $request->image->move(public_path('assets/dbImg/services'), $imageName);
                $service->photo = $imageName;
            }

            if ($request->hasFile('images')) {
                $images = [];

                foreach ($request->file('images') as $image) {
                    $imageName = uniqid() . '_' . $image->getClientOriginalName();
                    $image->move(public_path('assets/dbImg/services'), $imageName);
                    $images[] = $imageName;
                }
                $service->images = json_encode($images);
            }

            $service->save();

            DB::commit();

            return redirect()->route('service.index')->with('success', 'Service created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            // Handle the exception as needed
            return redirect()->back()->with('error', 'Failed to create service');
        }
    }

    //edit
    public function edit($id)
    {
        $service = Services::find($id);
        $subCategories = SubCategory::where('category_id', 2)->get();
        return view('admin.services.edit', compact('service', 'subCategories'));
    }


    //update
    public function update(UpdateServiceRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $service = Services::find($id);
            $service->title = $request->title;
            $service->sub_title = $request->sub_title;
            $service->sub_category_id = $request->sub_category_id;
            $service->description = $request->description;

            if ($request->hasFile('image')) {
                $oldImg = public_path('assets/dbImg/services/' . $service->photo);
                if (file_exists($oldImg)) {
                    unlink($oldImg);
                }
                $imageName = uniqid() . '_' . $request->image->getClientOriginalName();
                $request->image->move(public_path('assets/dbImg/services'), $imageName);
                $service->photo = $imageName;
            }

            if ($request->hasFile('images')) {
                $oldImgs = json_decode($service->images);
                foreach ($oldImgs as $oldImg) {
                    $oldImgPath = public_path('assets/dbImg/services/' . $oldImg);
                    if (file_exists($oldImgPath)) {
                        unlink($oldImgPath);
                    }
                }
                $images = [];
                foreach ($request->file('images') as $image) {
                    $imageName = uniqid() . '_' . $image->getClientOriginalName();
                    $image->move(public_path('assets/dbImg/services'), $imageName);
                    $images[] = $imageName;
                }

                $service->images = json_encode($images);
            }
            $service->save();
            DB::commit();

            return redirect()->route('service.index')->with('success', 'Service updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            // Handle the exception as needed
            return redirect()->back()->with('error', 'Failed to update service');
        }
    }

    //destroy
    public function destroy($id)
    {
        $product = Services::find($id);
        $oldImg = public_path('assets/img/services/' . $product->photo);
        if (file_exists($oldImg)) {
            unlink($oldImg);
        }
        $product->delete();
        return redirect()->route('service.index')->with('success', 'Service deleted successfully');
    }
}
