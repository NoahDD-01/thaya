<?php

use App\Models\AboutUs;
use App\Models\Products;
use App\Models\Services;
use App\Models\SubCategory;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SEOController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\AboutUsController;
use App\Http\Controllers\BlogGroupsController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\VideoCategoryController;

// Admin Guard သုံးထားရင် အောက်ပါအတိုင်း ရေးပါ
Route::resource('video-categories', VideoCategoryController::class);

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $subCategories = SubCategory::with('services')
        ->where('category_id', 2)
        ->get();
    $services = [];
    foreach ($subCategories as $subCategory) {
        if ($subCategory->services->isNotEmpty()) {
            $services[] = $subCategory->services->first();
        }
    }
    $products = Products::paginate(10);
    $about = AboutUs::first();
    return view('pages.home', compact('services', 'products', 'about'));
})->name('home');

Route::get('about', [RouteController::class, 'about'])->name('about');
Route::get('contact', [RouteController::class, 'contact'])->name('contact');
Route::get('profile', [RouteController::class, 'companyProfile'])->name('companyProfile');
Route::get('technical', [RouteController::class, 'technical'])->name('technical');
Route::get('architecture', [RouteController::class, 'architecture'])->name('architecture');

Route::prefix('projects')->group(function () {
    Route::get('/slide', [ProjectsController::class, 'slides'])->name('slides');
    Route::get('/{id}', [ProjectsController::class, 'project'])->name('project');
    Route::get('/detail/{id}', [ProjectsController::class, 'projectDetail'])->name('projectDetail');
});

Route::prefix('services')->group(function () {
    Route::get('/{id}', [ServicesController::class, 'services'])->name('services');
    Route::get('/detail/{id}', [ServicesController::class, 'serviceDetail'])->name('serviceDetail');
});

Route::prefix('products')->group(function () {
    Route::get('/{id}', [ProductsController::class, 'products'])->name('products');
});
Route::prefix('news')->group(function () {
    Route::get('/', [RouteController::class, 'news'])->name('news');
    Route::get('/a', [RouteController::class, 'newsA'])->name('newsA');
    Route::get('/b', [RouteController::class, 'newsB'])->name('newsB');
    Route::get('/c', [RouteController::class, 'newsC'])->name('newsC');
    Route::get('/{id}', [NewsController::class, 'newsDetail'])->name('newsDetail');
});

Route::get('/clear-cache', function () {
    $exitCode = Artisan::call('config:cache');
    return 'clear-cache DONE';
});

Route::get('/optimize', function () {
    $exitCode = Artisan::call('optimize:clear');
    return 'optimize DONE';
});

Route::get('/login', [RouteController::class, 'login'])->name('login');
Route::post('/logout', [RouteController::class, 'logout'])->name('logout');
Route::post('/login-user', [AuthController::class, 'login_user'])->name('login.user');

// --- User Routes Section ---
Route::prefix('videos')->group(function () {
    Route::get('/', [VideoController::class, 'index'])->name('video.index');
    Route::get('/watch/{id}', [VideoController::class, 'show'])->name('video.show');
});

Route::prefix('admin')->middleware('admin_auth')->group(function () {
    Route::get('/', [RouteController::class, 'admin'])->name('admin');


    Route::prefix('video')->group(function () {
        Route::get('/', [VideoController::class, 'adminIndex'])->name('video.admin.index');
        Route::get('/create', [VideoController::class, 'create'])->name('video.create');
        Route::post('/store', [VideoController::class, 'store'])->name('video.store');
        Route::get('/edit/{id}', [VideoController::class, 'edit'])->name('video.edit');
        Route::put('/admin/video/update/{id}', [VideoController::class, 'update'])->name('video.update');
        Route::delete('/delete/{id}', [VideoController::class, 'destroy'])->name('video.destroy');
    });

    Route::prefix('category')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('category.index');
        Route::post('/store', [CategoryController::class, 'store'])->name('category.store');
        Route::post('/update/{id}', [CategoryController::class, 'update'])->name('category.update');
        Route::delete('/delete/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');
    });

    Route::prefix('sub-categories')->group(function () {
        Route::get('/', [SubCategoryController::class, 'index'])->name('subCategories.index');
        Route::get('/create', [SubCategoryController::class, 'create'])->name('subCategories.create');
        Route::post('/store', [SubCategoryController::class, 'store'])->name('subCategories.store');
        Route::get('/edit/{id}', [SubCategoryController::class, 'edit'])->name('subCategories.edit');
        Route::post('/update/{id}', [SubCategoryController::class, 'update'])->name('subCategories.update');
        Route::delete('/delete/{id}', [SubCategoryController::class, 'destroy'])->name('subCategories.destroy');
    });

    Route::prefix('project')->group(function () {
        Route::get('/', [ProjectsController::class, 'index'])->name('project.index');
        Route::post('/store', [ProjectsController::class, 'store'])->name('project.store');
        Route::get('/create', [ProjectsController::class, 'create'])->name('project.create');
        Route::get('/edit/{id}', [ProjectsController::class, 'edit'])->name('project.edit');
        Route::post('/update/{id}', [ProjectsController::class, 'update'])->name('project.update');
        Route::delete('/delete/{id}', [ProjectsController::class, 'destroy'])->name('project.destroy');
    });

    Route::prefix('service')->group(function () {
        Route::get('/', [ServicesController::class, 'index'])->name('service.index');
        Route::post('/store', [ServicesController::class, 'store'])->name('service.store');
        Route::get('/create', [ServicesController::class, 'create'])->name('service.create');
        Route::get('/edit/{id}', [ServicesController::class, 'edit'])->name('service.edit');
        Route::post('/update/{id}', [ServicesController::class, 'update'])->name('service.update');
        Route::delete('/delete/{id}', [ServicesController::class, 'destroy'])->name('service.destroy');
    });

    Route::prefix('product')->group(function () {
        Route::get('/', [ProductsController::class, 'index'])->name('product.index');
        Route::post('/store', [ProductsController::class, 'store'])->name('product.store');
        Route::get('/create', [ProductsController::class, 'create'])->name('product.create');
        Route::get('/edit/{id}', [ProductsController::class, 'edit'])->name('product.edit');
        Route::post('/update/{id}', [ProductsController::class, 'update'])->name('product.update');
        Route::delete('/delete/{id}', [ProductsController::class, 'destroy'])->name('product.destroy');
    });


    Route::prefix('news')->group(function () {
        Route::get('/', [NewsController::class, 'index'])->name('news.index');
        Route::post('/store', [NewsController::class, 'store'])->name('news.store');
        Route::get('/create', [NewsController::class, 'create'])->name('news.create');
        Route::get('/edit/{id}', [NewsController::class, 'edit'])->name('news.edit');
        Route::post('/update/{id}', [NewsController::class, 'update'])->name('news.update');
        Route::delete('/delete/{id}', [NewsController::class, 'destroy'])->name('news.destroy');
    });

    // Route::prefix('blog-groups')->group(function () {
    //     Route::get('/', [BlogGroupsController::class, 'index'])->name('blog-groups.index');
    //     Route::post('/store', [BlogGroupsController::class, 'store'])->name('blog-groups.store');
    //     Route::get('/create', [BlogGroupsController::class, 'create'])->name('blog-groups.create');
    //     Route::get('/edit/{id}', [BlogGroupsController::class, 'edit'])->name('blog-groups.edit');
    //     Route::post('/update/{id}', [BlogGroupsController::class, 'update'])->name('blog-groups.update');
    //     Route::delete('/delete/{id}', [BlogGroupsController::class, 'destroy'])->name('blog-groups.destroy');
    // });

    // Route::prefix('blogs')->group(function () {
    //     Route::get('/', [BlogsController::class, 'index'])->name('blogs.index');
    //     Route::post('/store', [BlogsController::class, 'store'])->name('blogs.store');
    //     Route::get('/create', [BlogsController::class, 'create'])->name('blogs.create');
    //     Route::get('/edit/{id}', [BlogsController::class, 'edit'])->name('blogs.edit');
    //     Route::post('/update/{id}', [BlogsController::class, 'update'])->name('blogs.update');
    //     Route::delete('/delete/{id}', [BlogsController::class, 'destroy'])->name('blogs.destroy');
    // });

    Route::prefix('contact')->group(function () {
        Route::get('/', [ContactController::class, 'index'])->name('contact.index');
        Route::post('/update/{id}', [ContactController::class, 'update'])->name('contact.update');
    });

    Route::prefix('about-us')->group(function () {
        Route::get('/', [AboutUsController::class, 'index'])->name('aboutUs.index');
        Route::post('/store', [AboutUsController::class, 'store'])->name('aboutUs.store');
    });

    Route::prefix('seo')->group(function () {
        Route::get('/', [SEOController::class, 'index'])->name('seo.index');
        Route::post('/store', [SEOController::class, 'store'])->name('seo.store');
    });

    Route::get('/optimize', function () {
        $exitCode = Artisan::call('optimize:clear');
        toastr()->success('Clear Cache Success');
        return redirect()->back();
    })->name('optimize');

    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
        Route::post('/store', [ProfileController::class, 'store'])->name('profile.store');
        Route::get('/password-change', [ProfileController::class, 'changePassword'])->name('profile.changePassword');
        Route::post('/password-update', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    });
});
