@extends('layouts.app')

@section('content')
<!-- download profile section -->
<div class="container w-100 height-80 d-flex justify-content-center align-items-center">
    <div class="text-center">
      <h3 class="text-warning fw-bold fs-3">Wanna Learn More About Our Company?</h3>
      <h4 class="fs-4 text-success">Click the button below to download our company profile PDF.</h4>
      <a class="btn btn-success text-white"  href="https://thayaengineering.com/assets/download/THAYA%20ALUMINIUM%20COMPANY%20PROFILE.pdf" download role="button">Download PDF</a>
    </div>
</div>
@endsection

@section('js')
<script type="module" src="{{ asset('assets/js/news.js') }}"></script>
@endsection
