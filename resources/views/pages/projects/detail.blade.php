@extends('layouts.app')

@section('content')
    <div class="container-fluid ">
        <div class=" mt-19 mt-md-18 px-5">
            <div class=" text-white text-uppercase">
                <h4 class="project-title">{{ $project->title }}</h4>
            </div>
            <input type="hidden" id="firstPhoto" value="{{ asset('/assets/dbImg/project/'.$project->photo) }}">
        </div>
    </div>

    <!-- arrow  -->
    <div class="slideControl d-flex justify-content-between">
        @php
           $url = \Request::url();
            $url = explode('/', $url);
            $urlNo = end($url);
            // dd($urlNo);
            $projects = \App\Models\Projects::all();
        @endphp
        <div class="position-absolute top-50">
            <a href="{{ route('projectDetail',$urlNo > 1 ? $urlNo - 1 : count($projects)) }}" class="previous-btn text-decoration-none text-white ms-2">
                <i class="bi bi-chevron-double-left fs-3"></i>
            </a>
        </div>
        <div class="position-absolute top-50 end-0">
            <a href="{{ route('projectDetail',$urlNo < count($projects)  ? $urlNo + 1 : 1) }}" class="next-btn text-decoration-none text-white me-2">
                <i class="bi bi-chevron-double-right fs-3"></i>
            </a>
        </div>
    </div>
@endsection

@section('js')
<script type="module" src="{{ asset('assets/js/project-detail.js') }}"></script>
@endsection
