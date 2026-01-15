@extends('layouts.app')

@section('content')
 <!--news content  -->
 <div class="container-fluid">
    <div class="text-center mt-3">
      <h5 class="text-success fw-bold fs-3">Architecture</h5>
    </div>
</div>

@endsection

@section('js')
<script type="module" src="{{ asset('assets/js/news.js') }}"></script>
@endsection
