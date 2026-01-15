@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold">ဗီဒီယို စာရင်း</h4>
            <a href="{{ route('video.create') }}" class="btn btn-success">+ ဗီဒီယိုအသစ်ထည့်ရန်</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>စဉ်</th>
                                <th>Thumbnail</th>
                                <th>ခေါင်းစဉ်</th>
                                <th>အမျိုးအစား</th>
                                <th>လုပ်ဆောင်ချက်</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($videos as $key => $video)
                                <tr>
                                    <td>{{ $videos->firstItem() + $key }}</td> {{-- Pagination အတွက် စဉ် နံပါတ် မှန်အောင် --}}
                                    <td>
                                        <img src="https://img.youtube.com/vi/{{ $video->youtube_id }}/default.jpg"
                                            width="100" class="rounded shadow-sm">
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $video->title }}</div>
                                    </td>
                                    <td>

                                        @if ($video->category)
                                            <span class="badge bg-info text-dark">{{ $video->category->name }}</span>
                                        @else

                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('video.edit', $video->id) }}"
                                                class="btn btn-warning btn-sm text-white">
                                                <i class="fas fa-edit"></i> ပြင်မည်
                                            </a>

                                            <form action="{{ route('video.destroy', $video->id) }}" method="POST"
                                                onsubmit="return confirm('ဖျက်မှာ သေချာပါသလား?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i> ဖျက်မည်
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Pagination Links --}}
                    <div class="mt-3 d-flex justify-content-between align-items-center">
                        <div>
                            Showing {{ $videos->firstItem() }} to {{ $videos->lastItem() }} of {{ $videos->total() }}
                            results
                        </div>
                        <div>
                            {{ $videos->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
