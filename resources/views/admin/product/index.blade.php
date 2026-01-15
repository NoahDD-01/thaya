@extends('admin.layouts.app')

@section('content')
<main class="content">
    <div class="container-fluid p-0">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Fail!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="mb-3 d-flex justify-content-between">
            <h1 class="h3 d-inline align-middle">Product List</h1>
            <a href="{{ route('product.create') }}" class="btn btn-success btn-lg float-right"> Create <i
                    data-feather="plus"></i></a>
        </div>
        <div class="mb-3 d-flex  justify-content-end">
            <form action="{{ route('product.index') }}" class=" d-flex" method="GET">
                @csrf
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Enter Search Keywords" class=" form-control ">
                <button type="submit" class="btn btn-dark">Search</button>
            </form>
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col" width="20%">#</th>
                    <th scope="col">title</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $key=>$product)
                <tr>
                    <td>{{ ($products->currentPage() - 1) * 10 + $key + 1  }}</td>
                    <td>{{$product->title}}</td>
                    <td>
                        <a class="btn btn-outline-info" href="{{ route('product.edit',$product->id) }}">
                            <i data-feather="edit"></i>
                        </a>
                        <a class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $product->id }}" >
                            <i data-feather="trash"></i>
                        </a>
                    </td>
                </tr>

                <!--Delete Modal -->
                <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Product</h1>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          Are you sure to delete this product?
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                          <form action="{{ route('product.destroy',$product->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Yes,Delete it</button>
                          </form>
                        </div>
                      </div>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
        <div class="float-end">
            {{$products->links()}}
        </div>
        <div class="mb-3 d-flex justify-content-between">
           <div></div>
            <div class="float-right">

            </div>
        </div>
    </div>
</main>
@endsection
