@extends('layouts.app')

@section('content')
<!--service content  -->
<div class="container  ">
    <div class="my-3">
        <h2 class="text-success fw-bold ">{{ $detail->title }}</h2>
        <hr class=" text-white">
        <div class="">
            <h6 class=" text-white fw-semibold" style=" font-size:20px">
                {{ $detail->sub_title }}
            </h6>
            <p class=" text-white " style=" font-size:18px">
                {{ $detail->description }}
            </p>
        </div>
        
        <!--new feature-->
        <div class="my-5">
            <h2 class="text-center text-success fw-bold mb-4 ">
                Learn More About Our {{ $detail->title }} Services
            </h2>
            
            <!--cards-->
            <div class="container">
                <div class="row g-3 justify-content-md-center align-items-start">
                    <!--card 1-->
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <a href="https://thayaengineering.com/products/21" class=" text-decoration-none">
                            <div class="card bg-transparent p-3 shadow-sm" style="height: auto;">
                                <div class="overflow-hidden">
                                    <img src="{{ asset('assets/img/products/csw02_casement_window/csw02_2.bmp') }}" class="card-img-top" style=" width:100%; height:400px" alt="csw02">
                                </div>

                                <div class="card-body bg-success">
                                    <div class="d-flex justify-content-center align-items-center"  style="height: 3rem">
                                        <h5 class="card-title text-center mb-0 text-white px-2">Modern ThermalBreak Casement Window</h5>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                
                    <!--card 2-->
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <a href="https://thayaengineering.com/products/23" class=" text-decoration-none">
                            <div class="card bg-transparent p-3 shadow-sm" style="height: auto;" >
                                <div class="overflow-hidden">
                                    <img src="{{ asset('assets/img/products/csw04_casement_window/csw04_1.png') }}" class="card-img-top" style=" width:100%; height:400px" alt="csw_04">
                                </div>

                                <div class="card-body bg-success">
                                    <div class="d-flex justify-content-center align-items-center"  style="height: 3rem">
                                        <h5 class="card-title text-center mb-0 text-white px-2">Modern THAYA Casement Window</h5>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!--card 3-->
                    <div class="col-sm-12 col-md-6 col-lg-4">
                        <a href="https://thayaengineering.com/products/22" class=" text-decoration-none">
                            <div class="card bg-transparent p-3 shadow-sm" style="height: auto;" >
                                <div class="overflow-hidden">
                                    <img src="{{ asset('assets/img/products/csw03_casement_window/csw03_2.jpg') }}" class="card-img-top" style=" width:100%; height:400px" alt="csw_03">
                                </div>

                                <div class="card-body bg-success">
                                    <div class="d-flex justify-content-center align-items-center"  style="height: 3rem">
                                    <h5 class="card-title text-white p-2">Modern Smart Window</h5>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
        </div>

        <!--new image gallery -->
        <h3 class="text-center text-success fw-bold mb-2 ">
            Our Services
        </h3>
        {{-- new gallery --}}
        <div class="galleryBackground">
            <div class="d-flex flex-wrap flex-sm-column flex-md-row justify-content-center serviceGalleryContainer ">
                @foreach ($images as $img)
                <a href="{{ asset('assets/dbImg/services/'.$img) }}" target="_blank">
                <div class="m-1 overflow-hidden galleryImageContainer ">
                        <img src="{{ asset('assets/dbImg/services/' . $img) }}" class="galleryImage zoom-in" alt="{{ $img }}">
                    </div>
                </a>
                @endforeach
            </div>
        </div>  
    </div>
</div>
@endsection

@section('js')
<script type="module" src="{{ asset('assets/js/news.js') }}"></script>
<script type="module" src="{{ asset('assets/js/project.js') }}"></script>
@endsection
