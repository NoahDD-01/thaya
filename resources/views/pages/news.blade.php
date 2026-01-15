@extends('layouts.app')

@section('content')
    <!--cards-->
    <div class="container my-2">
        <div class="text-center mt-3">
            <h5 class="text-success fw-bold fs-3">Categories</h5>
        </div>
        
        <div class="row g-3 justify-content-md-center align-items-start">
            <!--card 1-->
            <div class="col-sm-12 col-md-6 col-lg-4">
                <a href="{{ route('newsA') }}" class=" text-decoration-none">
                    <div class="card bg-transparent p-3 shadow-sm" style="height: 570px;">
                        <img src="{{ asset('assets/img/news/a_group_cover.jpg') }}" class=" detail-img" style=" width:100%; height:400px" alt="picture">
                        <!--group A-->
                        <div class="card-body bg-success text-center">
                            <h5 class="card-title text-white p-2"> အထပ်မြင့် အဆောက်အဦးများဆောက်လုပ်ရာတွင် သိထားသင့်သော အဓိက အကြောင်းအရာများ  </h5>
                        </div>
                    </div>
                </a>
            </div>
            <!--card 2-->
            <div class="col-sm-12 col-md-6 col-lg-4">
                <a href="{{ route('newsB') }}" class=" text-decoration-none">
                    <div class="card bg-transparent p-3 shadow-sm" style="height: 570px;">
                        <img src="{{ asset('assets/img/news/b_group_cover.jpg') }}" class=" detail-img" style=" width:100%; height:400px" alt="picture">
                        <!--Group B-->
                        <div class="card-body bg-success text-center">
                            <h5 class="card-title text-white p-2">မဖြစ်မနေသိထားသင့်သော Aluminium Product တွေရဲ့ Knowledge များအကြောင်း</h5>
                        </div>
                    </div>
                </a>
            </div>
            <!--card 3-->
            <div class="col-sm-12 col-md-6 col-lg-4">
                <a href="{{ route('newsC') }}" class=" text-decoration-none">
                    <div class="card bg-transparent p-3 shadow-sm" style="height: 570px;">
                        <img src="{{ asset('assets/img/news/c_group_cover.jpg') }}" class=" detail-img" style=" width:100%; height:400px" alt="picture">
                        <!--Group C-->
                        <div class="card-body bg-success text-center">
                            <h5 class="card-title text-white p-2">Aluminum နဲ့ ပက်သက်တဲ့  General Knowledge တွေအပြင် သိထားသင့်သောအချက်များ </h5>
                        </div>
                    </div>
                </a>
            </div>
            
            <!--more cards here-->

        </div>
    </div>

    <!--news content removed-->
    
    @endsection

    @section('js')
        <script type="module" src="{{ asset('assets/js/news.js') }}"></script>
    @endsection