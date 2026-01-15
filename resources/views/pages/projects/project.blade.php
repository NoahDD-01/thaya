@extends('layouts.app')

@section('content')
    <!--project content  -->
    <div class="container-fluid ">
        <div class="mt-18 mt-md-16 px-5">
            <div class=" text-white text-uppercase">
                <h3>{{ $subCategory->name }}</h3>
            </div>
            <input type="hidden" id="bannerImg" value="{{ '/assets/dbImg/banner-img/'. $bannerImg }}">
            <div class="owl-carousel owl-container ">
                @foreach ($projects as $project)
                    <a href="{{ route('projectDetail', $project->id) }}" class=" text-decoration-none">
                        <div class=" p-2">
                            <div class="">
                                <h6 class=" text-uppercase text-white text-center">{{ $project->title }}</h6>
                                <img src="{{ asset('assets/dbImg/project/' . $project->photo) }}" class="carousel-img "
                                    alt="{{ $project->title }}">
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- arrow  -->
    <div class="slideControl d-flex justify-content-between">
        @php
            $url = \Request::url();
            $url = explode('/', $url);
            $urlNo = end($url);
            $projects = \App\Models\SubCategory::where('category_id',1)->get();
        @endphp
        <div class="position-absolute top-50">
            <a href="{{ route('project',$urlNo > 1 ? $urlNo - 1 : count($projects)) }}" class="previous-btn text-decoration-none text-white ms-2">
                <i class="bi bi-chevron-double-left fs-3"></i>
            </a>
        </div>
        <div class="position-absolute top-50 end-0">
            <a href="{{ route('project',$urlNo < count($projects)  ? $urlNo + 1 : 1) }}" class="next-btn text-decoration-none text-white me-2">
                <i class="bi bi-chevron-double-right fs-3"></i>
            </a>
        </div>
    </div>

@endsection

@section('js')
    <script type="module" src="{{ asset('assets/js/project.js') }}"></script>
@endsection
