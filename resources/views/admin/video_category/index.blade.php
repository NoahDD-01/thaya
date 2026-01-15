@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Video Categories</h4>
        {{-- List ပဲပြမှာဖြစ်လို့ အသစ်ထည့်ချင်ရင် Create Page ကို သွားဖို့ Button ထည့်ပေးထားပါတယ် --}}
        <a href="{{ route('video-categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i> Category အသစ်ထည့်ရန်
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm bg-white text-black">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 text-secondary">Categories စာရင်း</h6>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle">
                            <thead>
                                <tr class="text-secondary">
                                    <th style="width: 80px;">စဉ်</th>
                                    <th>အမည်</th>
                                    <th>ဗီဒီယိုအရေအတွက်</th>
                                    <th class="text-end">လုပ်ဆောင်ချက်</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $key => $cat)
                                <tr>
                                    <td class="text-secondary">{{ $key + 1 }}</td>
                                    <td>
                                        <span class="fw-bold">{{ $cat->name }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $cat->videos_count ?? $cat->videos()->count() }} ခု</span>
                                    </td>
                                    <td class="text-end">
                                        {{-- Edit Button (Prompt သုံးထားတဲ့ မူလ logic အတိုင်းထားပေးပါတယ်) --}}
                                        <button class="btn btn-sm btn-outline-info me-2" onclick="editCategory({{ $cat->id }}, '{{ $cat->name }}')">
                                            <i class="fas fa-edit"></i> ပြင်မည်
                                        </button>

                                        {{-- Delete Button --}}
                                        <form action="{{ route('video-categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('ဖျက်မှာ သေချာပါသလား? ဤ Category အောက်ရှိ ဗီဒီယိုများပါ ပျက်သွားပါမည်။')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i> ဖျက်မည်
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Category မရှိသေးပါ။</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Edit Function (JavaScript Prompt) --}}
<script>
    function editCategory(id, name) {
        let newName = prompt("Category အမည်အသစ် ရိုက်ထည့်ပါ:", name);
        if (newName && newName.trim() !== "" && newName !== name) {
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = `/video-categories/${id}`;
            form.innerHTML = `
                @csrf
                @method('PUT')
                <input type="hidden" name="name" value="${newName}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endsection
