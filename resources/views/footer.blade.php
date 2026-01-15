<!-- footer  -->
<footer class=" bg-dark text-white py-4 prevent-select">
    <div class=" container">
        <div class="d-flex gap-4 flex-wrap justify-content-between px-3 ">
            <div class="">
                <img src="{{ asset('assets/img/logo.png') }}" class=" logo-mobile" alt="">
            </div>
            <a class="nav-link" aria-current="page" href="{{ asset('assets/img/iso.jpeg') }}" target="__blank">
                <img src="{{ asset('assets/img/iso.jpeg') }}" class=" iso-img" alt="">
            </a>
        </div>
        <div class=" d-flex flex-wrap gap-4 flex-column flex-md-row justify-content-md-between px-3 mt-5">
            <div class=" d-flex flex-md-column flex-wrap flex-row gap-4  justify-content-center justify-content-md-start">
                <a target="_self" class=" footer-items" aria-current="page" href="{{ route('home') }}">Home</a>
                <a target="_blank" class=" footer-items" aria-current="page" href="{{ route('about') }}">About Us</a>
                <a target="_blank" class=" footer-items" aria-current="page" href="{{ route('news') }}">News</a>
                <a target="_blank" class=" footer-items" aria-current="page" href="{{ route('contact') }}">Contact Us</a>
            </div>
            <div class="">
                <h5>Our Services</h5>
                <ul class=" list-unstyled mt-3">
                    @foreach ($serviceCategories as $serviceCategory)
                        <li>
                            <a target="_blank" class=" footer-items" href="{{ route('services', $serviceCategory->id) }}">{{ $serviceCategory->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="">
                <h5>Projects</h5>
                <ul class=" list-unstyled mt-3">
                    @foreach ($projectCategories as $projectCategory)
                        <li>
                            <a target="_blank" class=" footer-items" href="{{ route('project', $projectCategory->id) }}">{{ $projectCategory->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="">
                <h5>Products</h5>
                <ul class=" list-unstyled mt-3">
                    @foreach ($productsCategories as $productsCategory)
                        <li>
                            <a class=" footer-items" target="_blank"
                                href="{{ route('products', $productsCategory->id) }}">{{ $productsCategory->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class=" d-md-none d-lg-block">
                <h5>Download</h5>
                <ul class="list-unstyled mt-3 ">
                    <li><a target="_blank" class=" footer-items" href="{{ route('companyProfile') }}">Company Profile</a></li>
                    <li><a target="_blank" class=" footer-items" href="{{ route('technical') }}">Technical </a></li>
                    <li><a target="_blank" class=" footer-items" href="{{ route('architecture') }}">Architecture</a></li>
                </ul>
            </div>
        </div>
        <div class="social-links d-flex flex-wrap gap-4 justify-content-center" >
            <a target="_blank" href="https://www.facebook.com/thayaaluminium" class=" text-decoration-none  text-white fs-4">
                <i class="fa-brands fa-facebook"></i>
            </a>
            <a target="_blank" href="#" class=" text-decoration-none  text-white fs-4">
                <i class="fa-brands fa-youtube"></i>
            </a>
            <a target="_blank" href="#" class=" text-decoration-none  text-white fs-4">
                <i class="fa-brands fa-instagram"></i>
            </a>
        </div>
        <div class="d-flex flex-wrap text-center gap-4 justify-content-center justify-content-lg-between mt-3">
            <span>Copyright © {{ date('Y') }} THAYA Engineering. All rights reserved.</span>
            <div>
                <span class="text-success">Powered by </span><span class="yolo">Yolo Digital Myanmar</span>
            </div>
        </div>
    </div>
</footer>
