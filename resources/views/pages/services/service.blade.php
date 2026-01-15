  @extends('layouts.app')

  @section('content')
<!--service content  -->
<div class="container-fluid  ">
    <div class="text-center mt-4">
      <h5 class="text-success fw-bold fs-4">{{ $subCategory->name }}</h5>
    </div>
    <input type="hidden" id="firstPhoto" value="{{ $firstPhoto->photo }}">
    <div class="">
      <div class="mt-3 mx-md-3 ">
          <!-- d-flex flex-wrap gap-5-->
        <div class="container mb-4">
            <div class="row g-3 align-items-start">
          @foreach ($projects as $project)
          <div class="col-sm-12 col-md-6 col-lg-4 col-xl-4">
                <a href="{{ route('serviceDetail',$project->id) }}" class=" text-decoration-none">
                    <!--style="width: 21rem;"-->
                    <div class="card bg-transparent p-3 shadow-sm" style="height: auto;" >
                      <div class="overflow-hidden">
                        <img src="{{ asset('assets/dbImg/services/'.$project->photo) }}" class="card-img-top" style="height: 22rem; object-fit: cover; object-position: center center" alt="{{ $project->title }}">
                      </div>
                      
                        <div class="card-body bg-success" >
                          <div class="d-flex justify-content-center align-items-center"  style="height: 3rem">
                            <h5 class="card-title text-center mb-0 text-white px-2">{{ $project->title }}</h5>
                          </div>
                        </div>
                    </div>
                </a>
            </div>
          @endforeach
          </div>
        </div>
      </div>
  </div>
  @endsection


  @section('js')
  <script type="module" src="{{ asset('assets/js/news.js') }}"></script>
  @endsection
