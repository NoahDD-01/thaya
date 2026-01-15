@extends('layouts.app')

@section('content')
<div class="container-fluid ">
    <div class="position-absolute  px-3 px-md-5" style="bottom:100px">
      <div class=" text-white text-uppercase">
        <h4 class="project-title"></h4>
      </div>
    </div>
  </div>
    @include('arrow')
@endsection

@section('js')
<script type="module" src="{{ asset('assets/js/slide.js') }}"></script>
@endsection
