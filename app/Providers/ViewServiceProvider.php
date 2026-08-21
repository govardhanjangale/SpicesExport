<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use App\Models\Products;
use Illuminate\Support\Facades\DB;


use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // View::composer('user.*', function ($view) {
        //     $view->with('products', Products::all());
        // });

        View::composer('user.*', function ($view) {

        $products = DB::table('products')
        ->join('categories', 'products.cat_id', '=', 'categories.id')
        ->select('products.*', 'categories.cat_name as category_name')
        ->get();

    $view->with('products', $products);
});
    } 
}
