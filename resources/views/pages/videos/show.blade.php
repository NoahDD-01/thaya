@extends('layouts.app')

@section('content')
    <div class="container-fluid text-white min-vh-100 py-4 mt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="ratio ratio-16x9 shadow-lg rounded-3 overflow-hidden bg-black">
                        <iframe src="https://www.youtube.com/embed/{{ $currentVideo->youtube_id }}?autoplay=1&mute=0&rel=0"
                            title="{{ $currentVideo->title }}" frameborder="0"
                            allow="autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    </div>

                    <div class="mt-4 text-black">
                        <h3 class="fw-bold">{{ $currentVideo->title }}</h3>
                        <div class="d-flex align-items-center gap-3 border-bottom border-secondary pb-3 mb-3">
                            <div>
                                <h6 class="mb-0 fw-bold ">Thaya Engineering</h6>
                            </div>
                        </div>

                        <div class="bg-secondary p-3 rounded-3">
                            <p class="mb-0 small" style="white-space: pre-line;">
                                {{ $currentVideo->description }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mt-4 mt-lg-0 ">
                    <div class="bg-success bg-opacity-55 rounded-4 p-3 border border-secondary border-opacity-50 shadow-lg">
                        <h6 class="fw-bold mb-4  d-flex align-items-center text-black">
                            <i class="fas fa-play-circle me-2 text-danger "></i> Up Next (နောက်ထပ်ဗီဒီယိုများ)
                        </h6>

                        <div class="playlist-container custom-scrollbar"
                            style="max-height: 75vh; overflow-y: auto; overflow-x: hidden;">
                            @foreach ($allVideos as $video)
                                <a href="{{ route('video.show', $video->id) }}"
                                    class="text-decoration-none text-black d-flex gap-2 mb-2 p-2 rounded-3 video-item-hover transition-all">

                                    {{-- Thumbnail Part --}}
                                    <div class="position-relative flex-shrink-0" style="width: 140px;">
                                        <img src="https://img.youtube.com/vi/{{ $video->youtube_id }}/mqdefault.jpg"
                                            class="img-fluid rounded-2 shadow" alt="{{ $video->title }}">
                                    </div>

                                    {{-- Info Part --}}
                                    <div class="flex-grow-1 overflow-hidden">
                                        <h6 class="small fw-bold mb-1 text-truncate-2"
                                            style="line-height: 1.4; font-size: 13px;">
                                            {{ $video->title }}
                                        </h6>
                                        <p class="text-secondary mb-0 text-black" style="font-size: 11px;">
                                            {{ $video->author_name ?? 'Thaya Engineering' }}
                                        </p>
                                        <div class="text-secondary mt-1 text-black" style="font-size: 10px;">
                                            <i class="fas fa-check-circle me-1"></i> Official Video
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-effect:hover {
            background: rgba(255, 255, 255, 0.1);
            transition: 0.3s;
        }

        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .playlist-container::-webkit-scrollbar {
            width: 5px;
        }

        .playlist-container::-webkit-scrollbar-thumb {
            background: #555;
            border-radius: 10px;
        }

        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .video-item-hover:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .transition-all {
            transition: all 0.3s ease;
        }

        /* YouTube Style Custom Scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #555;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #888;
        }
    </style>
@endsection
