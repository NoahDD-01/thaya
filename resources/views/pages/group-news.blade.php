@extends('layouts.app')

@section('content')
@if ($news->isEmpty())
    <p class="text-white text-center font-bold fs-1">No news available in this group.</p>
@else
    <!--news content  -->
    <div class="container-fluid my-4">
        <div class="">
            <div class="">
                 @foreach ( $news as $new )
                @php
                    $image = null;
            
                    // Check if $new->images is not empty and decode the JSON string
                    if (!empty($new->images)) {
                        // Decode the JSON string into an array
                        $decodedImages = json_decode($new->images, true);
            
                        // Ensure that the decoded data is an array and has at least one image
                        $image = is_array($decodedImages) && isset($decodedImages[0]) ? $decodedImages[0] : null;
                    }
                @endphp 
                
                <div class="mt-3 mx-3">
                    <div class="d-flex flex-wrap  flex-md-nowrap align-items-center items-secondary">
                        <div class=" p-4">
                            @if ($image)
                                <img src="{{ asset('assets/dbImg/news/' . $image) }}" class="news-img" alt="{{ $image }}" />
                            @else
                                <img src="{{ asset('assets/dbImg/news/default.png') }}" class="news-img" alt="Default Image" />
                            @endif
                        </div>
                        <div class=" p-4">
                            <div class=" ">
                                <h5 class="text-white fw-bold">{{ $new->title }}</h5>
                                <div class="">
                                    <p class="fw-medium fs-5 ">
                                        {!! Str::substr($new->paragraph, 0, 300) . '....' !!}
                                    </p>
                                </div>
                                <div class=" mt-3">
                                    <a href="{{ route('newsDetail',$new->id) }}" class="readMoreBtn btn btn-success  px-4 py-2 rounded-0">Read More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endif
@endsection

    @section('js')
        <script type="module" src="{{ asset('assets/js/news.js') }}"></script>
    @endsection
