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
            <h1 class="h3 d-inline align-middle">Contact</h1>
            {{-- <a href="" class="btn btn-success btn-lg float-right"> Create <i
                    data-feather="plus"></i></a> --}}
        </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">address</th>
                    <th scope="col">phone</th>
                    <th scope="col">email</th>
                    <th scope="col">gmail</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{$contact->address}}</td>
                    <td>{{$contact->phone}}</td>
                    <td>{{$contact->email}}</td>
                    <td>{{$contact->gmail}}</td>
                    <td>
                        <a class="btn btn-outline-info"
                            data-bs-toggle="modal" data-bs-target="#editModal{{ $contact->id }}">
                            <i data-feather="edit"></i>
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>

        <!--Edit Modal -->
        <div class="modal fade" id="editModal{{ $contact->id }}" tabindex="-1"   aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h1 class="modal-title fs-5" >Edit Contact</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <form action="{{ route('contact.update',$contact->id) }}" method="POST">
                      @csrf
                      <div class="modal-body">
                          <div class=" form-group mb-3">
                            <label for="address">Address</label>
                            <input type="text" class=" form-control" value="{{ old('address',$contact->address) }}" name="address" id="address">
                            @error('address')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                          </div>

                          <div class=" form-group mb-3">
                            <label for="phone">Phone</label>
                            <input type="text" class=" form-control" value="{{ $contact->phone }}" name="phone" id="phone">
                            @error('phone')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                          </div>

                          <div class=" form-group mb-3">
                            <label for="email">Email</label>
                            <input type="email" class=" form-control" value="{{ old('email',$contact->email) }}" name="email" id="email">
                            @error('email')
                                <span class="text-danger">{{$message}}</span>
                            @enderror
                          </div>

                          <div class=" form-group mb-3">
                            <label for="gmail">Gmail</label>
                            <input type="gmail" class=" form-control" value="{{ old('gmail',$contact->gmail) }}" name="gmail" id="gmail">
                            @error('gmail')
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

        <div class="mb-3 d-flex justify-content-between">
           <div></div>
            <div class="float-right">

            </div>
        </div>
    </div>
</main>
@endsection
