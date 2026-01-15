<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $links = ['header','footer'];
        foreach($links as $link){
            View::composer($link, function ($view) {
                $projectCategories = DB::table('sub_categories')->where('category_id',1)->get();
                $serviceCategories =  DB::table('sub_categories')->where('category_id',2)->get();
                $productsCategories =  DB::table('sub_categories')->where('category_id',3)->get();
                $view->with('projectCategories', $projectCategories)->with('serviceCategories', $serviceCategories)->with('productsCategories', $productsCategories);
            });
        }
        view()->composer('seo', function ($view) {
            $seo = DB::table('s_e_o_s')->first();
            $view->with('seo', $seo);
        });
        view()->composer('pages.contact', function ($view) {
            $contact = DB::table('contacts')->first();
            $view->with('contact', $contact);
        });

        Paginator::useBootstrapFive();
    }
}


