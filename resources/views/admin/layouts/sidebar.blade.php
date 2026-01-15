<nav class="sidebar js-sidebar" id="sidebar">
    <div class="sidebar-content js-simplebar">
        <a class="sidebar-brand" href="{{ route('admin') }}">
            <span class="align-middle">THAYA Admin Control</span>
        </a>

        <ul class="sidebar-nav">
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::currentRouteName() == 'profile.index') active-class @endif"
                    href="{{ route('profile.index') }}">
                    <i class="align-middle " data-feather="sliders"></i>
                    <span class="align-middle">Profile Manage</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::currentRouteName() == 'admin') active-class @endif"
                    href="{{ route('admin') }}">
                    <i class="align-middle " data-feather="sliders"></i>
                    <span class="align-middle">Dashboard</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::currentRouteName() == 'category.index') active-class @endif"
                    href="{{ route('category.index') }}">
                    <i class="fa-solid fa-list"></i>
                    <span class="align-middle">Category</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::currentRouteName() == 'subCategories.index') active-class @endif"
                    href="{{ route('subCategories.index') }}">
                    <i class="fa-solid fa-list-check"></i>
                    <span class="align-middle">Sub Category</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::currentRouteName() == 'project.index') active-class @endif"
                    href="{{ route('project.index') }}">
                    <i class="fa-solid fa-diagram-project"></i>
                    <span class="align-middle">Projects</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::currentRouteName() == 'service.index') active-class @endif"
                    href="{{ route('service.index') }}">
                    <i class="fa-solid fa-layer-group"></i>
                    <span class="align-middle">Services</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::currentRouteName() == 'product.index') active-class @endif"
                    href="{{ route('product.index') }}">
                    <i class="fa-solid fa-dumpster-fire"></i>
                    <span class="align-middle">Products</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::currentRouteName() == 'news.index') active-class @endif"
                    href="{{ route('news.index') }}">
                    <i class="fa-solid fa-newspaper"></i>
                    <span class="align-middle">News and Blogs</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::currentRouteName() == 'contact.index') active-class @endif"
                    href="{{ route('contact.index') }}">
                    <i class="fa-solid fa-address-book"></i>
                    <span class="align-middle">Contact</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::currentRouteName() == 'aboutUs.index') active-class @endif"
                    href="{{ route('aboutUs.index') }}">
                    <i class="fa-solid fa-address-card"></i>
                    <span class="align-middle">About us</span>
                </a>
            </li>

            {{-- <li class="sidebar-header">
                Video Management
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::is('video-categories.*')) active-class @endif"
                    href="{{ route('video-categories.index') }}">
                    <i class="fa-solid fa-tags"></i>
                    <span class="align-middle">Video Categories</span>
                </a>
                <a href="{{ route('video-categories.index') }}">Category List</a>

                <a href="{{ route('video-categories.create') }}">Add New Category</a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::is('video.admin.index')) active-class @endif"
                    href="{{ route('video.admin.index') }}">
                    <i class="fa-solid fa-video"></i>
                    <span class="align-middle">Video List</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::is('video.create')) active-class @endif"
                    href="{{ route('video.create') }}">
                    <i class="fa-solid fa-circle-plus"></i>
                    <span class="align-middle">Add New Video</span>
                </a>
            </li> --}}
            <li class="sidebar-header">Video Management</li>

            <li class="sidebar-item @if (Route::is('video-categories.*')) active @endif">
                <a data-bs-target="#categories" data-bs-toggle="collapse" class="sidebar-link collapsed">
                    <i class="fa-solid fa-tags"></i> <span class="align-middle">Video Categories</span>
                </a>
                <ul id="categories"
                    class="sidebar-dropdown list-unstyled collapse @if (Route::is('video-categories.*')) show @endif"
                    data-bs-parent="#sidebar">
                    <li class="sidebar-item @if (Route::is('video-categories.index')) active @endif">
                        <a class="sidebar-link" href="{{ route('video-categories.index') }}">Category List</a>
                    </li>
                    <li class="sidebar-item @if (Route::is('video-categories.create')) active @endif">
                        <a class="sidebar-link" href="{{ route('video-categories.create') }}">Add New Category</a>
                    </li>
                </ul>
            </li>

            <li class="sidebar-item @if (Route::is('video.admin.index')) active @endif">
                <a class="sidebar-link" href="{{ route('video.admin.index') }}">
                    <i class="fa-solid fa-video"></i> <span class="align-middle">Video List</span>
                </a>
            </li>

            <li class="sidebar-item @if (Route::is('video.create')) active @endif">
                <a class="sidebar-link" href="{{ route('video.create') }}">
                    <i class="fa-solid fa-circle-plus"></i> <span class="align-middle">Add New Video</span>
                </a>
            </li>

            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::currentRouteName() == 'seo.index') active-class @endif"
                    href="{{ route('seo.index') }}">
                    <i class="fa-brands fa-searchengin"></i>
                    <span class="align-middle">SEO Manage</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a class="sidebar-link @if (Route::currentRouteName() == 'optimize') active-class @endif"
                    href="{{ route('optimize') }}">
                    <i class="fa-solid fa-broom"></i>
                    <span class="align-middle">Clear Cache</span>
                </a>
            </li>

            <li class="sidebar-header">
                ---
            </li>

            <li class="sidebar-item">
                <a class="sidebar-link" href="#">
                    <form action="{{ url('logout') }}" method="post">
                        @csrf
                        <span class="align-middle">
                            <button class="btn btn-transparent p-0 border-0">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span class="text-muted ms-2">Logout</span>
                            </button>
                        </span>
                    </form>
                </a>
            </li>
        </ul>
    </div>
</nav>
