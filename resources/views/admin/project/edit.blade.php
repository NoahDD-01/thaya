@extends('admin.layouts.app')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">
            <div class="mb-3">
                <h1 class="h3 d-inline align-middle">Edit Project</h1>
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
                        <form action="{{ route('project.update',$project->id) }}" method="post" enctype="multipart/form-data"  class="container p-4">
                                @csrf
                                <div class="row mb-5">
                                    <div class="col">
                                        <div class="  mb-2">
                                            <img src="{{ asset('assets/dbImg/project/'.$project->photo) }}" class=" w-25" alt="">
                                        </div>

                                        <div class="form-input mb-2">
                                            <label for="title" class="card-title mb-1">Title</label>
                                            <input type="text" name="title" id="title" value="{{ old('title',$project->title) }}"  class="form-control" >
                                            @error('title')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <div class="form-input mb-2">
                                            <label for="file" class="card-title mb-1">Image</label>
                                            <input type="file" name="image" class="form-control" >
                                            <span class=" text-info my-2">Support Files - jpg,jpeg,png,webp</span>
                                            @error('image')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <select name="sub_category_id" class=" form-control mt-3" id="">
                                            <option value="" selected disabled>Choose Sub Category</option>
                                            @foreach ($subCategories as $subCategory)
                                                <option value="{{ $subCategory->id }}" @selected(old('sub_category_id',$project->subCategory->id) == $subCategory->id)>{{$subCategory->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <small style="color:red">{{$message}}</small>
                                        @enderror

                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <button type="submit" class="btn btn-success float-end">Save</button>
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
