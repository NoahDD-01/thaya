@extends('admin.layouts.app')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">
            <div class="mb-3">
                <h1 class="h3 d-inline align-middle">Password Change</h1>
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
                        <form action="{{ route('profile.updatePassword') }}" method="post" enctype="multipart/form-data"  class="container p-4">
                                @csrf
                                <div class="row mb-5">
                                    <div class="col">
                                        <div class="  mb-2">
                                            <img src="" class=" w-25" alt="">
                                        </div>
                                        <div class="form-input mb-2">
                                            <label for="currentPw" class="card-title mb-1">Current Password</label>
                                            <input type="password" name="current_pw" id="currentPw" value="{{ old('current_pw') }}"  class="form-control" >
                                            @error('current_pw')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                        <div class="form-input mb-2">
                                            <label for="newPw" class="card-title mb-1">New Password</label>
                                            <input type="password" name="new_pw" id="newPw" value="{{ old('new_pw') }}"  class="form-control" >
                                            @error('new_pw')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                        <div class="form-input mb-2">
                                            <label for="confirmPw" class="card-title mb-1">Confirm New Password</label>
                                            <input type="password" name="confirm_pw" id="confirmPw" value="{{ old('confirm_pw') }}"  class="form-control" >
                                            @error('confirm_pw')
                                                <small style="color:red">{{$message}}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between  ">
                                    <div class="">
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
