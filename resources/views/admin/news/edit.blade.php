@extends('admin.layouts.app')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">
            <div class="mb-3">
                <h1 class="h3 d-inline align-middle">Create New & Blog</h1>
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
                        <form action="{{ route('news.update',$new->id) }}" method="post" enctype="multipart/form-data"  class="container p-4">
                                @csrf
                                <div class="row mb-5">
                                    <div class="col">
                                        <div class="  mb-2">
                                            <img src="{{ asset('assets/dbImg/news/'.$new->image) }}" class=" w-25" alt="">
                                        </div>

                                        <div class="form-input mb-2">
                                            <label for="title" class="card-title mb-1">Title</label>
                                            <input type="text" name="title" id="title" value="{{ old('title',$new->title) }}"  class="form-control" >
                                            @error('title')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <div class="form-input mb-2">
                                            <label for="news_group" class="card-title mb-1">Group</label>
                                            <select name="news_group" id="news_group" class="form-control">
                                                <option value="" disabled selected>Select an option</option>
                                                <option value="A" @selected(old('news_group',$new->news_group) == "A")>A</option>
                                                <option value="B" @selected(old('news_group',$new->news_group) == "B")>B</option>
                                                <option value="C" @selected(old('news_group',$new->news_group) == "C")>C</option>
                                            </select>
                                            {{-- <input type="text" name="group" id="group" value="{{ old('group') }}"  class="form-control" > --}}
                                            @error('news_group')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <!--<div class="form-input mb-2">-->
                                        <!--    <label for="file" class="card-title mb-1"> Image</label>-->
                                        <!--    <input type="file" name="image" class="form-control" >-->
                                        <!--    <span class=" text-info my-2">Support Files - jpg,jpeg,png,webp</span>-->
                                        <!--    @error('image')-->
                                        <!--        <small style="color:red">{{$message}}</small>-->
                                        <!--    @enderror-->
                                        <!--</div>-->
                                        
                                        <div class="form-input mb-2">
                                            <label for="file" class="card-title mb-1">Multiple Images</label>
                                            <input type="file" name="images[]" class="form-control"  multiple>
                                            <span class=" text-info my-2">Support Files - jpg,jpeg,png,webp</span>
                                            @error('images')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <div class="form-input mb-2">
                                            <label for="description" class="card-title mb-1">Description</label>
                                            <textarea name="description" id="description" cols="30" rows="10" class=" form-control">
                                                {{ old('description',$new->paragraph)  }}
                                            </textarea>
                                            @error('description')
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
                    </div>
                </div>
            </div>
        </div>
    </main>

    {{-- editor --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>

    <script>
       ClassicEditor
        .create(document.querySelector('#description'))
        .catch(error => {
            console.error(error);
        });
    </script>
@endsection
