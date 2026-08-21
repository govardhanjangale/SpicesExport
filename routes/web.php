<?php

use App\Http\Controllers\BannerController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PackedProductsController;
use App\Http\Controllers\ProductsController;
use App\Models\Banner;
use App\Models\Categories;
use App\Models\Contact;
use App\Models\Enquiry;
use App\Models\PackedProducts;
use App\Models\Products;
use Illuminate\Support\Facades\Route;
use Rinvex\Country\CountryLoader;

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



Route::get('login',function ()
{
    return view('admin.login');    
})->name('admin.login');


Route::middleware(['auth'])->group(function () {
Route::get('admin/dashboard',function ()
{
    $pcount = Products::count(); 
    $ecount = Enquiry::count(); 
    $ccount = Contact::count(); 
    $catcount = Categories::count(); 
    $bcount = Banner::count(); 
    $packcount = PackedProducts::count(); 
    $count=compact('pcount','ecount','ccount','catcount','bcount','packcount');
 
    return view('admin.dashboard',$count);    

})->middleware('auth');

Route::get('home',function ()
{
    $pcount = Products::count(); 
    $ecount = Enquiry::count(); 
    $ccount = Contact::count(); 
    $catcount = Categories::count(); 
    $bcount = Banner::count(); 
    $packcount = PackedProducts::count(); 
    $count=compact('pcount','ecount','ccount','catcount','bcount','packcount');
 
    return view('admin.dashboard',$count);    

})->middleware('auth');


//========================================= Category ======================================


 


Route::get('admin/banner',[BannerController::class,'index'])->name('admin.banner');
Route::get('admin/bannercreate',[BannerController::class,'create'])->name('admin.bannercreate');;
Route::post('admin/bannerstore',[BannerController::class,'store'])->name('admin.bannerstore');;
Route::get('admin/bannerview/{id}',[BannerController::class,'show'])->name('admin.bannerview');
Route::get('admin/banneredit/{id}',[BannerController::class,'edit'])->name('admin.banneredit');;
Route::put('admin/bannerupdate/{id}',[BannerController::class,'update'])->name('admin.bannerupdate');;
Route::get('admin/bannerdelete/{id}',[BannerController::class,'destroy'])->name('admin.bannerdelete');;

 

//=========================================Category End  ====================================


//========================================= Category ======================================


 


Route::get('admin/category',[CategoriesController::class,'index'])->name('admin.category');
Route::get('admin/createcategory',[CategoriesController::class,'create'])->name('admin.createcategory');;
Route::post('admin/storecategory',[CategoriesController::class,'store'])->name('admin.storecategory');;
Route::get('admin/viewcategory/{id}',[CategoriesController::class,'show'])->name('admin.viewcategory');
Route::get('admin/editcategory/{id}',[CategoriesController::class,'edit'])->name('admin.editcategory');;
Route::put('admin/updatecategory/{id}',[CategoriesController::class,'update'])->name('admin.updatecategory');;
Route::get('admin/deletecategory/{id}',[CategoriesController::class,'destroy'])->name('admin.deletecategory');;

 

//=========================================Category End  ====================================


//========================================= Category ======================================


 

Route::get('admin/product',[ProductsController::class,'index'])->name('admin.product');
Route::get('admin/addproduct',[ProductsController::class,'create'])->name('admin.addproduct');
Route::post('admin/saveProduct',[ProductsController::class,'store'])->name('admin.saveProduct');
Route::get('admin/viewProduct/{id}',[ProductsController::class,'show'])->name('admin.viewProduct');
Route::get('admin/editProduct/{id}',[ProductsController::class,'edit'])->name('admin.editProduct');
Route::put('admin/updateProduct/{id}',[ProductsController::class,'update'])->name('admin.updateProduct');
Route::get('admin/deleteProduct/{id}',[ProductsController::class,'destroy'])->name('admin.deleteProduct');

 

//=========================================Category End  ====================================


//========================================= Packed Product ======================================


 

Route::get('admin/packproduct',[PackedProductsController::class,'index'])->name('admin.packproduct');
Route::get('admin/addpackproduct',[PackedProductsController::class,'create'])->name('admin.addpackproduct');
Route::post('admin/savepackProduct',[PackedProductsController::class,'store'])->name('admin.savepackProduct');
Route::get('admin/viewpackProduct/{id}',[PackedProductsController::class,'show'])->name('admin.viewpackProduct');
Route::get('admin/editpackProduct/{id}',[PackedProductsController::class,'edit'])->name('admin.editpackProduct');
Route::put('admin/updatepackProduct/{id}',[PackedProductsController::class,'update'])->name('admin.updatepackProduct');
Route::get('admin/deletepackProduct/{id}',[PackedProductsController::class,'destroy'])->name('admin.deletepackProduct');

 

//=========================================Category End  ====================================

Route::get('admin/enquiry',[EnquiryController::class,'index'])->name('admin.enquiry');
Route::get('admin/contact',[ContactController::class,'index'])->name('admin.contact');

Route::get('admin/enquirydelete/{id}',[EnquiryController::class,'destroy'])->name('admin.enquirydelete');
Route::get('admin/contactdelete/{id}',[ContactController::class,'destroy'])->name('admin.contactdelete');

});






/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////


Route::get('/', function () 
{
    $banner=Banner::all();
    $packProduct=PackedProducts::all();
    
    $data=compact('banner','packProduct');
    return view('user.index',$data);
});

Route::get('aboutus', function () 
{
    
    return view('user.about');
});

Route::get('contactus', function () 
{
     
    return view('user.contact');
});

Route::get('about-us', function () 
{
    return view('user.aboutus');
});

Route::get('our-products/{id}', function ($id) 
{
    $ProductById = Products::find($id);
    $data=compact('ProductById');

    return view('user.ourproducts',$data);
});

Route::get('packed-products', function () 
{
    $packProduct = PackedProducts::all();
    $data=compact('packProduct');

    return view('user.packedproduct',$data);
});

Route::get('prod', function () 
{
    $packProduct = PackedProducts::all();
    $data=compact('packProduct');

    return view('user.prod',$data);
});

Route::get('contact-us', function () 
{
     
    $countries = countries(); 
    $data =compact('countries');
    return view('user.contactus',data: $data);
});

Route::get('product-enquiry', function () 
{
     
    $countries = countries(); 
    $data =compact('countries');
    return view('user.enquiry',data: $data);
});

Route::post('contactForm',[ContactController::class,'store'])->name('contactForm');
Route::post('enquiryForm',[EnquiryController::class,'store'])->name('enquiryForm');

Route::get('/blogs', function () { return view('user.blogs'); });
Route::get('blog/reliable-indian-spice-manufacturer-bulk-orders', function () { return view('user.blog.reliable-indian-spice-manufacturer-bulk-orders'); });
Route::get('blog/bulk-spice-buying-from-india', function () { return view('user.blog.bulk-spice-buying-from-india'); });
Route::get('blog/how-to-import-spices-from-india', function () { return view('user.blog.how-to-import-spices-from-india'); });
Route::get('blog/private-label-spice-manufacturing-india', function () { return view('user.blog.private-label-spice-manufacturing-india'); });
Route::get('blog/start-masala-brand-indian-oem-manufacturer', function () { return view('user.blog.start-masala-brand-indian-oem-manufacturer'); });
Route::get('blog/top-indian-spices-for-importers', function () { return view('user.blog.top-indian-spices-for-importers'); });
Route::get('blog/indian-spice-export-markets', function () { return view('user.blog.indian-spice-export-markets'); });
Route::get('blog/evaluate-indian-spice-supplier-before-bulk-order', function () { return view('user.blog.evaluate-indian-spice-supplier-before-bulk-order'); });
Route::get('blog/bulk-vs-private-label-vs-oem-spices', function () { return view('user.blog.bulk-vs-private-label-vs-oem-spices'); }); 