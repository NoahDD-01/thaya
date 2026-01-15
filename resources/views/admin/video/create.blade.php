@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">ဗီဒီယိုအသစ် ထည့်သွင်းရန်</h5>
                    <a href="{{ route('video.admin.index') }}" class="btn btn-sm btn-light">Back</a>
                </div>
                <div class="card-body p-4">

                    {{-- Error Message ပြရန် --}}
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('video.store') }}" method="POST">
                        @csrf

                        {{-- Video Title --}}
                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">Video Title (ဗီဒီယိုခေါင်းစဉ်)</label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                                   placeholder="ဗီဒီယိုခေါင်းစဉ် ရိုက်ထည့်ပါ" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Dynamic Category Select Box --}}
                        <div class="mb-3">
                            <label for="video_category_id" class="form-label fw-bold">Category (ဗီဒီယိုအမျိုးအစား)</label>
                            <select name="video_category_id" id="video_category_id" class="form-select @error('video_category_id') is-invalid @enderror" required>
                                <option value="">အမျိုးအစား ရွေးချယ်ပါ</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('video_category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('video_category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- YouTube Video URL --}}
                        <div class="mb-3">
                            <label for="video_url" class="form-label fw-bold">YouTube Video Link (URL)</label>
                            <input type="url" name="video_url" id="video_url" class="form-control @error('video_url') is-invalid @enderror"
                                   placeholder="ဥပမာ - https://www.youtube.com/watch?v=..." value="{{ old('video_url') }}" required>
                            <div class="form-text text-muted small">YouTube မှ Share Link သို့မဟုတ် URL ကို ကူးယူထည့်သွင်းပါ။</div>
                            @error('video_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Video Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Description (ဗီဒီယိုအကြောင်းအရာ)</label>
                            <textarea name="description" id="description" rows="4"
                                      class="form-control" placeholder="ဗီဒီယိုအကြောင်း အသေးစိတ် ရေးနိုင်ပါသည်။">{{ old('description') }}</textarea>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold">
                                <i class="fas fa-save me-2"></i> Save Video (သိမ်းဆည်းမည်)
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
