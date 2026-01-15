<div class="nav-yellowBar d-none d-lg-block">&nbsp;</div>
<!-- nav bar  -->
<nav class="navbar navbar-expand-lg navbar-light  mt-0 mt-lg-4 ms-lg-5 text-white ">
    <div class="container-fluid  ">
        <div class="">
            <a class="navbar-brand d-lg-none " href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logo.png') }}" class="logo-mobile ms-1" alt="">
            </a>
        </div>

        <button class="navbar-toggler " type="button" data-bs-toggle="collapse" data-bs-target="#mobileNavBar"
            aria-controls="mobileNavBar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class=" logo d-none d-lg-block">
            <a href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logo.png') }}" class="thaya-logo " id="" alt="">
            </a>
        </div>
        <div class="collapse navbar-collapse  " id="mobileNavBar">
            <ul class="navbar-nav text-uppercase  mx-2 md:mx-0 bg-warning">
                <li class="nav-item  ">
                    <a class="nav-link " aria-current="page" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item  ">
                    <a class="nav-link " aria-current="page" href="{{ route('about') }}">About Us</a>
                </li>
                <li class="nav-item   dropdown ">
                    <a class="nav-link dropdown-btn" href="{{ route('slides', 1) }}" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Projects
                    </a>
                    <ul class="dropdown-menu bg-warning  text-capitalize text-center text-md-start">
                        @foreach ($projectCategories as $projectCategory)
                            <li><a class="dropdown-item"
                                    href="{{ route('project', $projectCategory->id) }}">{{ $projectCategory->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item   dropdown ">
                    <a class="nav-link dropdown-btn" href="{{ route('products', 19) }}" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Products
                    </a>
                    <ul class="dropdown-menu bg-warning text-capitalize text-center text-md-start">
                        @foreach ($productsCategories as $productsCategory)
                            <li><a class="dropdown-item"
                                    href="{{ route('products', $productsCategory->id) }}">{{ $productsCategory->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item   dropdown ">
                    <a class="nav-link dropdown-btn" href="{{ route('services', 9) }}" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Our Services
                    </a>
                    <ul class="dropdown-menu bg-warning text-capitalize text-center text-md-start">
                        @foreach ($serviceCategories as $serviceCategory)
                            <li><a class="dropdown-item"
                                    href="{{ route('services', $serviceCategory->id) }}">{{ $serviceCategory->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item   dropdown ">
                    <a class="nav-link dropdown-btn" href="{{ route('companyProfile') }}" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Download
                    </a>
                    <ul class="dropdown-menu bg-warning text-capitalize text-center text-md-start">
                        <li><a class="dropdown-item" href="{{ route('companyProfile') }}">Company Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('technical') }}">Technical </a></li>
                        <li><a class="dropdown-item" href="{{ route('architecture') }}">Architecture</a></li>
                    </ul>
                </li>
                <li class="nav-item  ">
                    <a class="nav-link " aria-current="page" href="{{ route('news') }}">News</a>
                </li>
                <li class="nav-item  ">
                    <a class="nav-link " aria-current="page" href="{{ route('contact') }}">Contact Us</a>
                </li>
            </ul>
        </div>
        <a class="nav-link " aria-current="page" href="#">
            <img src="{{ asset('assets/img/iso.jpeg') }}" class=" iso-img" alt="">
        </a>
    </div>
</nav>
