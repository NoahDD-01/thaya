@extends('admin.layouts.app')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">
            <div class="mb-3">
                <h1 class="h3 d-inline align-middle">Profile Manage</h1>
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
                        <form action="{{ route('profile.store') }}" method="post" enctype="multipart/form-data"  class="container p-4">
                                @csrf
                                <div class="row mb-5">
                                    <div class="col">
                                        <div class="  mb-2">
                                            <img src="" class=" w-25" alt="">
                                        </div>
                                        <div class="form-input mb-2">
                                            <label for="name" class="card-title mb-1">Name</label>
                                            <input type="text" name="name" id="name" value="{{ old('name',$admin->name) }}"  class="form-control" >
                                            @error('name')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                        <div class="form-input mb-2">
                                            <label for="email" class="card-title mb-1">Email</label>
                                            <input type="email" name="email" id="email" value="{{ old('email',$admin->email) }}"  class="form-control" >
                                            @error('email')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between  ">
                                    <div class="">
                                        <button type="submit" class="btn btn-success float-end">Save</button>
                                    </div>
                                    <div class="">
                                        <a href="{{ route('profile.changePassword') }}"  class="btn btn-dark float-end">Change Password</a>
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
