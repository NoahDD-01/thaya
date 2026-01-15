@extends('admin.layouts.app')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">
            <div class="mb-3">
                <h1 class="h3 d-inline align-middle">Create Blog Group</h1>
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
                        <form action="{{ route('blogs.store') }}" method="post" enctype="multipart/form-data"  class="container p-4">
                                @csrf
                                <div class="row mb-5">
                                    <div class="col">
                                        <div class="form-input mb-2">
                                            <label for="title" class="card-title mb-1">Title</label>
                                            <input type="text" name="title" id="title" value="{{ old('title') }}"  class="form-control" >
                                            @error('title')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                        
                                        <div class="form-input mb-2">
                                            <label for="file" class="card-title mb-1">Blog Photos</label>
                                            <input type="file" name="images[]" class="form-control"  multiple>
                                            <span class=" text-info my-2">Supported Files - jpg,jpeg,png,webp</span>
                                            @error('images')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>

                                        <div class="form-input mb-2">
                                            <label for="description" class="card-title mb-1">Description</label>
                                            <textarea name="description" id="editor" cols="30" rows="10" class=" form-control">
                                                {{ old('description')  }}
                                            </textarea>
                                            @error('description')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <button type="submit" class="btn btn-success float-end">Create</button>
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.ckeditor.com/4.20.2/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('#editor');
    </script>
    {{-- <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js"></script>
    <script>
        tinymce.init({ selector: '#editor' });
    </script> --}}
    
@endsection
