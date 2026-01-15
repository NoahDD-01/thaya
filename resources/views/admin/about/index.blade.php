@extends('admin.layouts.app')

@section('content')
<main class="content">
    <div class="container-fluid p-0">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Fail!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="mb-3 d-flex justify-content-between">
            <h1 class="h3 d-inline align-middle">About Page Manage</h1>
        </div>


        <div class="mb-3 d-flex justify-content-between">
           <div>
            <form action="{{ route('aboutUs.store') }}"  method="POST">
                @csrf
                <div class=" form-group my-4">
                    <label for="who_are_we" class=" fs-4 font-weight-bolder text-black">What are we</label>
                    <textarea name="who_are_we" id="" class="summernote "   cols="30" rows="10">
                        {{ $aboutUs->who_we_are }}
                    </textarea>
                </div>
                <div class=" form-group my-4">
                    <label for="management" class=" fs-4 font-weight-bolder text-black">Management</label>
                    <textarea name="management" id="" class="summernote "   cols="30" rows="10">
                        {{ $aboutUs->management }}a
                    </textarea>
                </div>
                <div class=" form-group my-4">
                    <label for="philosophy" class=" fs-4 font-weight-bolder text-black">Philosophy</label>
                    <textarea name="philosophy" id="" class="summernote "   cols="30" rows="10">
                        {{ $aboutUs->philosophy }}
                    </textarea>
                </div>
                <div class=" form-group my-4">
                    <label for="mission" class=" fs-4 font-weight-bolder text-black">Mission</label>
                    <textarea name="mission" id="" class="summernote "   cols="30" rows="10">
                        {{ $aboutUs->mission }}
                    </textarea>
                </div>
                <div class=" form-group my-4">
                    <label for="vision" class=" fs-4 font-weight-bolder text-black">Vision</label>
                    <textarea name="vision" id="" class="summernote "   cols="30" rows="10">
                        {{ $aboutUs->vision }}
                    </textarea>
                </div>
                <div class=" form-group my-4">
                    <label for="objective" class=" fs-4 font-weight-bolder text-black">Objective</label>
                    <textarea name="objective" id="" class="summernote "   cols="30" rows="10">
                        {{ $aboutUs->objective }}
                    </textarea>
                </div>
                <button type="submit" class=" btn btn-info mt-3">
                    Save
                </button>
            </form>
           </div>
            <div class="float-right">

            </div>
        </div>
    </div>
</main>
@endsection

@section('js')
<script>
    $(document).ready(function() {
      $('.summernote').summernote({
        height: 300,
        width: 900,
      });
    });
</script>
@endsection
