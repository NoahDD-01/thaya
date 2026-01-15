@extends('layouts.app')

@section('content')
<!--aluminium content  -->
<div class="container-fluid">
    <div class="text-center mt-3">
        <h5 class="text-success fw-bold fs-3">
        @if($id == 19)
        <span>Aluminium</span>
        @elseif($id == 20)
        <span>Glass</span>
        @else($id == 21)
        <span>Swing and Slide Doors</span>
        @endif
        </h5>
    </div>
    <div class=" mb-5">
      @foreach ($products as $product)
      <div class="mt-3 mx-3 rounded-3">
        <div class="row  items-secondary">
          <div class="col-lg-3 p-3 ">
            <img
              src="{{ asset('assets/dbImg/products/'.$product->photo) }}"
              class="rounded-3 img-fluid product-img bg-secondary"
s              alt="{{ $product->title  }}"
            />
          </div>
          <div class="col-lg-8  p-4">
            <div class=" ">
              <h5 class="text-white">{{  $product->title }}</h5>
              <div class="">
                <p class=" ">
                  {!! html_entity_decode($product->description) !!}
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endforeach

    </div>
  </div>
@endsection

@section('js') 
<script type="module" src="{{ asset('assets/js/news.js') }}"></script>
@endsection
