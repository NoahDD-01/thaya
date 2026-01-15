@extends('layouts.app')

@section('content')
<!--news detail content  -->
<div class="container">
    <div class=" mt-4">
        <h3 class=" fw-bold text-warning">
            {{ $new->title }}
        </h3>
    <hr class=" text-white">
    </div>
    
    <div class="container">
        <div class="row g-3 mt-2 mb-4 align-items-start">
            @foreach ($images as $img)
                <div class="col-sm-12 col-md-6 col-lg-4">
                    <a href="{{ asset('assets/dbImg/news/'.$img) }}" target="_blink">
                    <img src="{{ asset('assets/dbImg/news/'.$img) }}" class=" detail-img" style=" width:100%; height:300px" alt="{{ $img }}">
                   </a>
                </div>
            @endforeach
        </div>
    </div>
    
    <div class="bg-light bg-opacity-50 rounded-4 p-3">
        <p class=" text-white fw-semibold fs-6">
            {!! $new->paragraph  !!}
        </p>
    </div>
    
    <div class=" d-flex align-items-center">
        <div class="ms-3 d-flex gap-3 align-items-center ">
            <div class=" text-white fs-5"><span>Share:</span> </div>
            <a href="#" class=" text-decoration-none ">
                <i class="bi bi-facebook text-white fs-2"></i>
            </a>
            <a href="#" class=" text-decoration-none ">
                <i class="bi bi-twitter text-white fs-2"></i>
            </a>
        </div>
    </div>
    <hr class=" text-white"/>
</div>
@endsection

@section('js')
<script type="module" src="{{ asset('assets/js/news.js') }}"></script>
@endsection
