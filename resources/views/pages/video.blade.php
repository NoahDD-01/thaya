@extends('layouts.app')

@section('video')
    <div class="container-fluid">
        <div class="fw-bold" style="text-shadow: 1px 1px 2px #fff;">

            <div class="row my-4">
                <div class="col-md-10 offset-md-1">
                    <h3>Video Gallery</h3>
                    <hr>
                </div>
            </div>

            <div class="row my-4">
                <div class="col-md-10 offset-md-1">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="p-3 bg-light rounded shadow-sm">
                                <span class="d-block mb-2">Video Title 1: Tutorial Name</span>
                                <div class="ratio ratio-16x9">
                                    <video controls class="rounded">
                                        <source src="{{ asset('assets/videos/sample1.mp4') }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <div class="p-3 bg-light rounded shadow-sm">
                                <span class="d-block mb-2">Video Title 2: YouTube Embed</span>
                                <div class="ratio ratio-16x9">
                                    <iframe src="https://www.youtube.com/embed/your-video-id"
                                            title="YouTube video" allowfullscreen class="rounded"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row my-4">
                <div class="col-md-5 offset-md-1">
                    <div>
                        <span class="">Category:</span>
                        <span class="">Educational Tutorials</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('js')
    <script type="module" src="{{ asset('assets/js/video.js') }}"></script>
@endsection
