@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex gap-2 mb-4 overflow-auto pb-2 no-scrollbar">
            @php
                $currentCatId = request('category_id', 'All');
            @endphp

            {{-- "All" Button --}}
            <a href="{{ route('video.index', ['category_id' => 'All']) }}"
                class="btn rounded-pill px-4 shadow-sm {{ $currentCatId == 'All' ? 'btn-success' : 'btn-light border' }}">
                All
            </a>

            {{-- Database မှ Category များ --}}
            @foreach ($categories as $cat)
                <a href="{{ route('video.index', ['category_id' => $cat->id]) }}"
                    class="btn rounded-pill px-4 shadow-sm {{ $currentCatId == $cat->id ? 'btn-success' : 'btn-light border' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>

        <div class="row g-4">
            @forelse($videos as $video)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="{{ route('video.show', $video->id) }}" class="text-decoration-none text-dark video-card">
                        <div class="card h-100 border-0 bg-transparent">
                            <div class="position-relative overflow-hidden rounded-4 shadow-sm bg-black"
                                style="aspect-ratio: 16/9;">
                                <img src="https://img.youtube.com/vi/{{ $video->youtube_id }}/maxresdefault.jpg"
                                    class="w-100 h-100" style="object-fit: cover;" alt="{{ $video->title }}">

                                <div
                                    class="position-absolute bottom-0 end-0 bg-black bg-opacity-75 text-white px-2 py-1 m-2 rounded small">
                                    <i class="fas fa-play small me-1"></i> Play
                                </div>
                            </div>

                            <div class="card-body px-0 pt-3">
                                <h6 class="fw-bold mb-1 text-truncate-2" style="font-size: 15px; line-height: 1.4;">
                                    {{ $video->title }}
                                </h6>
                                <p class="text-muted mb-0" style="font-size: 13px;">Thaya Engineering</p>

                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <small class="text-secondary" style="font-size: 12px;">
                                        {{ $video->created_at->diffForHumans() }}
                                    </small>
                                    <span class="badge bg-light text-dark border rounded-pill fw-normal mt-1"
                                        style="font-size: 10px;">
                                        {{-- Object ဖြစ်နေမှသာ name ကိုပြပါ၊ မဟုတ်လျှင် database ထဲက စာသားအတိုင်းပြပါ --}}
                                        @if ($video->category instanceof \App\Models\VideoCategory)
                                            {{ $video->category->name }}
                                        @else
                                            {{ $video->video_category_id ?? 'No Category' }}
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="text-secondary">
                        <i class="fas fa-video-slash fa-3x mb-3"></i>
                        <p>ရွေးချယ်ထားသော အမျိုးအစားတွင် ဗီဒီယို မရှိသေးပါ။</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <style>
        /* သင့်ရဲ့ မူလ Style အားလုံး ဒီမှာ ပြန်ထည့်ပေးပါ (Style တွေက အရမ်းလှပါတယ်) */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
            white-space: nowrap;
        }

        .video-card {
            display: block;
            transition: transform 0.2s ease-in-out;
        }

        .video-card:hover {
            transform: scale(1.02);
        }

        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endsection
