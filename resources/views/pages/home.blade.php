@extends('layouts.app')
@push('css')
<style>
    #vegas-controls {
    position: absolute;
    top: 50%;
    left: 0;
    width: 100%;
    transform: translateY(-50%);
    z-index: 9999;
    pointer-events: none;
    }

    #vegas-controls button {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: auto;
        padding: 10px 20px;
        margin: 0 5px;
        font-size: 16px;
        background: rgba(10, 94, 30, 0.6);
        color: white;
        border: none;
        cursor: pointer;
        border-radius: 5px;
    }

    #vegas-prev {
        left: 30px;
    }

    #vegas-next {
        right: 30px;
    }
</style>
@endpush
@section('content')
    {{-- @include('arrow') --}}
    <main>
        <section id="hero" style="height: 85vh; position: relative;">
            <div id="vegas-controls">
                <button id="vegas-prev"><i class="bi bi-chevron-left"></i></button>
                <button id="vegas-next"><i class="bi bi-chevron-right"></i></button>
            </div>
        </section>
        <section id="about" class=" bg-white py-6 bg-opacity-100">
            <div class=" container ">
                <div class=" text-center">
                    <h4 class="  font-weight-bolder text-black fs-2 ">What We Are ?</h4>
                </div>
                <div class=" mt-5 para-font-size ">
                    <p>
                        {{ $about->who_we_are }}
                    </p>
                </div>
            </div>
        </section>
        <section id="services" class=" bg-white py-6 bg-opacity-100">
            <div class="container">
                <div class=" text-center">
                    <h4 class="  font-weight-bolder text-black fs-2">Our Services</h4>
                </div>
                <div class=" d-flex gap-4 flex-wrap justify-content-center mt-5">
                    @foreach ($services as $service)
                    <div class="card border-0 shadow-sm" style="width: 15rem;">
                        <img src="{{ asset('assets/dbImg/services/'.$service->photo) }}" class="card-img-top " style="height: 200px" alt="{{ $service->title  }}">
                        <div class="card-body">
                            <a href="{{ route('serviceDetail',$service->id) }}" class=" text-decoration-none text-dark card-hover-title" >
                                <h6 class="card-title text-center">{{ $service->title }}</h6>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
        <section id="products" class=" bg-white  py-6 bg-opacity-100">
            <div class=" container">
                <div class=" text-center">
                    <h4 class="  font-weight-bolder text-black fs-2 ">Our Products</h4>
                </div>
                <div class=" d-flex gap-4 flex-wrap justify-content-center mt-5">
                    @foreach ($products as $product)
                    <div class="card border-0 shadow-sm bg-transparent" style="width: 15rem;">
                        <img src="{{ asset('assets/dbImg/products/'.$product->photo) }}" class="card-img-top" style="height: 200px" alt="{{ $product->title }}" >
                        <div class="card-body">
                            <h6 class="card-title  text-center">{{ $product->title }}</h6>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="business-corner" class=" bg-white  py-6 bg-opacity-100">
            <div class=" container">
                <div class=" text-center">
                    <h4 class="  font-weight-bolder text-black fs-2 ">Business Corner</h4>
                </div>
                <div class=" d-flex flex-wrap gap-5  justify-content-center mt-4">
                    <div class="card border-0 shadow-sm bg-transparent" style="width: 15rem;">
                        <img src="{{ asset('assets/dbImg/products/'.$product->photo) }}" class="card-img-top" style="height: 200px" alt="{{ $product->title }}" >
                        <div class="card-body text-center">
                            <h6 class="card-title  text-center">Company Profile</h6>
                            <a href="https://thayaengineering.com/assets/download/THAYA%20ALUMINIUM%20COMPANY%20PROFILE.pdf" download class="btn btn-warning ">Download</a>
                        </div>
                    </div>

                    <!--<div class="card border-0 shadow-sm bg-transparent" style="width: 15rem;">-->
                    <!--    <img src="{{ asset('assets/dbImg/products/'.$product->photo) }}" class="card-img-top" style="height: 200px" alt="{{ $product->title }}" >-->
                    <!--    <div class="card-body text-center">-->
                    <!--        <h6 class="card-title  text-center">Technical</h6>-->
                    <!--        <a href="" download="" class=" btn btn-warning ">Download</a>-->
                    <!--    </div>-->
                    <!--</div>-->

                    <!--<div class="card border-0 shadow-sm bg-transparent" style="width: 15rem;">-->
                    <!--    <img src="{{ asset('assets/dbImg/products/'.$product->photo) }}" class="card-img-top" style="height: 200px" alt="{{ $product->title }}" >-->
                    <!--    <div class="card-body text-center">-->
                    <!--        <h6 class="card-title  text-center">Architecture</h6>-->
                    <!--        <a href="" download="" class=" btn btn-warning ">Download</a>-->
                    <!--    </div>-->
                    <!--</div>-->
                </div>
            </div>
        </section>
    </main>
@endsection

@section('footer')
    @include('footer')
@endsection

@section('js')
<script type="module" src="{{ asset('assets/js/home.js') }}"></script>
@endsection
