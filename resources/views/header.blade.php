<nav class="navbar navbar-expand-lg bg-light bg-opacity-75">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('assets/img/logo.png') }}" class="logo-mobile ms-1" alt="Logo">
        </a>
        <button class="navbar-toggler bg-dark" type="button" data-bs-toggle="collapse"
            data-bs-target="#mobileNavBar" aria-controls="mobileNavBar" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mobileNavBar">
            <ul class="navbar-nav ms-auto me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">About</a>
                </li>

                {{-- Projects --}}
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">Projects</a>
                    <ul class="dropdown-menu bg-warning text-capitalize text-center text-md-start">
                        @foreach ($projectCategories as $cat)
                            <li><a class="dropdown-item" href="{{ route('project', $cat->id) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </li>

                {{-- Products --}}
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">Products</a>
                    <ul class="dropdown-menu bg-warning text-capitalize text-center text-md-start">
                        @foreach ($productsCategories as $cat)
                            <li><a class="dropdown-item" href="{{ route('products', $cat->id) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </li>

                {{-- Services --}}
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">Services</a>
                    <ul class="dropdown-menu bg-warning text-capitalize text-center text-md-start">
                        @foreach ($serviceCategories as $cat)
                            <li><a class="dropdown-item" href="{{ route('services', $cat->id) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </li>

                {{-- Downloads --}}
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">Download</a>
                    <ul class="dropdown-menu bg-warning text-capitalize text-center text-md-start">
                        <li><a class="dropdown-item" href="https://thayaengineering.com/assets/download/THAYA%20ALUMINIUM%20COMPANY%20PROFILE.pdf" download>Company Profile</a></li>
                    </ul>
                </li>

                {{-- Media --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Media</a>
                    <ul class="dropdown-menu bg-warning text-capitalize text-center text-md-start">
                        <li><a class="dropdown-item" href="{{ route('news') }}">News</a></li>
                        <li><a class="dropdown-item" href="{{ route('video.index') }}">Videos</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                </li>
            </ul>

            {{-- ISO Image - Opens in new tab --}}
            <a class="nav-link d-lg-none d-xl-block" href="{{ asset('assets/img/iso.jpeg') }}" target="_blank">
                <img src="{{ asset('assets/img/iso.jpeg') }}" class="iso-img" alt="ISO Certification" style="height: 40px;">
            </a>
        </div>
    </div>
</nav>
