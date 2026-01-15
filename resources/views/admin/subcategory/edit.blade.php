@extends('admin.layouts.app')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">
            <div class="mb-3">
                <h1 class="h3 d-inline align-middle">Create Sub Categories</h1>
            </div>
            <div class="row">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <strong> {{session('success')}}</strong>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <strong>Error!</strong> {{session('error')}}
                    </div>
                @endif
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="bg-white shadow-sm rounded">
                        <form action="{{ route('subCategories.update',$subCategory->id) }}" method="post" enctype="multipart/form-data"  class="container p-4">
                                @csrf
                                <div class="row mb-5">
                                    <div class="col">
                                        <div class="">
                                            <img src="{{ asset('assets/dbImg/banner-img/'.$subCategory->banner_img) }}" class=" w-25"  alt="">
                                        </div>
                                        <div class="form-input mb-2">
                                            <label for="name" class="card-title mb-1">Name</label>
                                            <input type="text" name="name" id="name" value="{{ old('name',$subCategory->name) }}"  class="form-control" >
                                            @error('name')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <div class="form-input mb-2">
                                            <label for="file" class="card-title mb-1">Banner Image</label>
                                            <input type="file"  name="image" class="form-control" >
                                            <span class=" text-info my-2">Support Files - jpg,jpeg,png,webp</span>
                                            @error('image')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <select name="category_id" class=" form-control mt-3" id="">
                                            <option value="" selected disabled>Choose Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" @selected(old('category_id',$subCategory->category->id) === $category->id)>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <button class="btn btn-success float-end">Save</button>
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
