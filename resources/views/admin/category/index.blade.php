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
            <h1 class="h3 d-inline align-middle">Category List</h1>
            <a type="button" class="btn btn-success btn-lg float-right" data-bs-toggle="modal" data-bs-target="#createModal"> Create <i
                    data-feather="plus" ></i></a>
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col" width="20%">#</th>
                    <th scope="col">name</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $key=>$category)
                <tr>
                    <td>{{($categories->currentPage() - 1) * 10 + $key + 1}}</td>
                    <td>{{$category->name}}</td>
                    <td>
                        <button type="button" class="btn btn-outline-info"
                        data-bs-toggle="modal" data-bs-target="#editModal{{ $category->id }}" >
                            <i data-feather="edit" ></i>
                        </button>
                        <button type="button" class="btn btn-outline-danger"
                        data-bs-toggle="modal" data-bs-target="#deleteModal{{ $category->id }}">
                            <i data-feather="trash"></i>
                        </button>
                    </td>
                </tr>

                <!--Edit Modal -->
                <div class="modal fade" id="editModal{{ $category->id }}" tabindex="-1"   aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h1 class="modal-title fs-5" >Edit Category</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <form action="{{ route('category.update',$category->id) }}" method="POST">
                              @csrf
                              <div class="modal-body">
                                  <div class=" form-group">
                                    <input type="text" class=" form-control" name="name"  placeholder="Enter Category Name" value="{{ $category->name }}">
                                    @error('name')
                                        <span class="text-danger">{{$message}}</span>
                                    @enderror
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                  <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                          </form>
                        </div>
                    </div>
                </div>

                <!--Delete Modal -->
                <div class="modal fade" id="deleteModal{{ $category->id }}" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h1 class="modal-title fs-5" id="exampleModalLabel">Delete Category</h1>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          Are you sure to delete this category?
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                          <form action="{{ route('category.destroy',$category->id) }}" method="post">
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

            <!--Create Modal -->
            <div class="modal fade" id="createModal" tabindex="-1"             aria-labelledby="createModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h1 class="modal-title fs-5" >Create Category</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('category.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class=" form-group">
                              <input type="text" class=" form-control" name="name"  placeholder="Enter Category Name" value="{{ old('name') }}">
                              @error('name')
                                  <span class="text-danger">{{$message}}</span>
                              @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Create</button>
                        </div>
                    </form>
                  </div>
                </div>
            </div>
        </table>
        <div class="float-end">
            {{$categories->links()}}
        </div>
        <div class="mb-3 d-flex justify-content-between">
           <div></div>
            <div class="float-right">

            </div>
        </div>
    </div>
</main>
@endsection
