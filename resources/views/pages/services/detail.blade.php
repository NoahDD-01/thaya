@extends('layouts.app')

@section('content')
<!--service content  -->
<div class="container  ">
    <div class="my-3">
        <h2 class="text-success fw-bold ">{{ $detail->title }}</h2>

        <hr class=" text-white">
        <div class="">
            <h6 class=" text-white " style=" font-size:18px">
                {{ $detail->sub_title }}
            </h6>
            <p class=" text-white " style=" font-size:18px">
                {{ $detail->description }}
            </p>
        </div>

        <!--new image gallery -->
        @if (count($images) > 1)
            <h3 class="text-center text-success fw-bold mb-2 ">
                Our Services
            </h3>
            {{-- new gallery --}}
            <div class="container galleryBackground">
                <div class="d-flex flex-wrap flex-col flex-md-row justify-content-center serviceGalleryContainer ">
                    @foreach ($images as $img)
                    <a href="{{ asset('assets/dbImg/services/'.$img) }}" target="_blank">
                    <div class="overflow-hidden galleryImageContainer ">
                        <img src="{{ asset('assets/dbImg/services/' . $img) }}" class="galleryImage zoom-in" alt="{{ $img }}">
                    </div>
                    </a>
                    @endforeach
                </div>
            </div>

        @elseif (count($images) == 1)
        <h3 class="text-center text-success fw-bold mt-4 mb-2 ">
            Our Service
        </h3>

        <div class="container p-1">
            <div class="d-flex flex-wrap justify-content-center serviceGalleryContainer ">
                <a href="{{ asset('assets/dbImg/services/'.$images[0]) }}" target="_blank">
                    <div class="m-1 overflow-hidden galleryImageContainer ">
                        <img src="{{ asset('assets/dbImg/services/' . $images[0]) }}" class="galleryImage zoom-in" alt="{{ $images[0] }}">
                    </div>
                </a>
            </div>
        </div>
        {{--  --}}
        @endif
        
    </div>
</div>
@endsection

@section('js')
<script type="module" src="{{ asset('assets/js/news.js') }}"></script>
<script type="module" src="{{ asset('assets/js/project.js') }}"></script>
@endsection
