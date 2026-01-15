@extends('admin.layouts.app')
@section('content')
    <main class="content">
        <div class="container-fluid p-0">
            <div class="mb-3">
                <h1 class="h3 d-inline align-middle">SEO Manage</h1>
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
                        <form action="{{ route('seo.store') }}" method="post" enctype="multipart/form-data"  class="container p-4">
                                @csrf
                                <div class="row mb-5">
                                    <div class="col">
                                        <div class="">
                                            <img src="{{ asset('assets/dbImg/seo/'.$seo->image) }}" class=" w-25" alt="">
                                        </div>
                                        <div class="form-input mb-2">
                                            <label for="title" class="card-title mb-1">Title</label>
                                            <input type="text" name="title" id="title" value="{{ old('title',$seo->title) }}"  class="form-control" >
                                            @error('title')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <div class="form-input mb-2">
                                            <label for="description" class="card-title mb-1">Description</label>

                                            <textarea name="description" id="" class=" form-control" cols="30" rows="10">{{ old('description',$seo->description) }}</textarea>
                                            @error('description')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <div class="form-input mb-2">
                                            <label for="keywords" class="card-title mb-1">Keywords</label>
                                            <input type="text" name="keywords" id="keywords" value="{{ old('keywords',$seo->keywords) }}"  class="form-control" >
                                            @error('keywords')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <div class="form-input mb-2">
                                            <label for="social-title" class="card-title mb-1">Social Title</label>
                                            <input type="text" name="social_title" id="social-title" value="{{ old('social_title',$seo->social_title) }}"  class="form-control" >
                                            @error('social_title')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <div class="form-input mb-2">
                                            <label for="social-description" class="card-title mb-1">Social Description</label>
                                            <textarea name="social_description" id="" class=" form-control" cols="30" rows="10">{{ old('social_description',$seo->social_description) }}</textarea>
                                            @error('social_description')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <div class="form-input mb-2">
                                            <label for="file" class="card-title mb-1">Social Image</label>
                                            <input type="file" name="image" class="form-control" >
                                            <span class=" text-info my-2">Support Files - jpg,jpeg,png,webp</span>
                                            @error('image')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <button type="submit" class="btn btn-success float-end">Save</button>
                                    </div>
                                </div>
                        </form>
         s           </div>
                </div>
            </div>
        </div>
    </main>
@endsection
