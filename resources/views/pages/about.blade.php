@extends('layouts.app')

@section('content')
<!--about content  -->
<main class="">
      <section class=" " style=" height:80vh">

      </section>
      <section id="aboutPage" class=" bg-white ">
        <div class="container py-5">
            <div class="pb-4">
                <div class=" text-center">
                    <h4 class="  font-weight-bolder text-black fs-2 ">What Are We?</h4>
                </div>
                <div class=" mt-4 para-font-size text-center ">
                    <p>
                        {!! html_entity_decode($about->who_we_are) !!}
                    </p>
                </div>
            </div>
            <div class="py-4">
                <div class=" text-center">
                    <h4 class="  font-weight-bolder text-black fs-2 ">Management</h4>
                </div>
                <div class=" mt-4 para-font-size text-center">
                    <p>
                        {!! html_entity_decode($about->management) !!}
                    </p>
                </div>
            </div>
            <div class="py-4">
                <div class=" text-center">
                    <h4 class="  font-weight-bolder text-black fs-2 ">Our company Philosophy</h4>
                </div>
                <div class=" mt-4 para-font-size text-center">
                    <p>
                        {!! html_entity_decode($about->philosophy) !!}
                    </p>
                </div>
            </div>
            <div class="py-4">
                <div class=" text-center">
                    <h4 class="  font-weight-bolder text-black fs-2 ">Our Mission</h4>
                </div>
                <div class=" mt-4 para-font-size text-center">
                    <p>
                        {!! html_entity_decode($about->mission) !!}
                    </p>
                </div>
            </div>
            <div class="py-4">
                <div class=" text-center">
                    <h4 class="  font-weight-bolder text-black fs-2 ">Our vision</h4>
                </div>
                <div class=" mt-4 para-font-size text-center">
                    <p>
                        {!! html_entity_decode($about->vision) !!}
                    </p>
                </div>
            </div>
            <div class="py-4">
                <div class=" text-center">
                    <h4 class="  font-weight-bolder text-black fs-2 ">Our Objective</h4>
                </div>
                <div class=" mt-4 para-font-size text-center">
                    <p>
                        {!! html_entity_decode($about->objective) !!}
                    </p>
                </div>
            </div>
        </div>
      </section>
</main>
@endsection

@section('footer')
    {{-- @include('footer') --}}
@endsection

@section('js')
<script type="module" src="{{ asset('assets/js/about.js') }}"></script>
@endsection
