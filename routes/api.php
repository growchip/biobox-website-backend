<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\HomeController;
use App\Http\Controllers\API\MenuController;
use App\Http\Controllers\API\AboutController;
use App\Http\Controllers\API\ServiceController;
use App\Http\Controllers\API\ContactController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\HealthController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::get('/healthz', HealthController::class);

Route::prefix('v1')->group(function () {
    
    
    
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    
    // Route::middleware(['auth:api','cache.response'])->group( function () {
    
    //   Route::middleware(['verify.api.token' ,'cache.response'])->group( function () {  
           
        Route::get('products/category/{slug}', [HomeController::class, 'productListBySlug']);
        Route::get('products/type/{slug}', [HomeController::class, 'productListByTypeSlug']);
        Route::get('/products', [HomeController::class, 'productList']);
        

        Route::get('/our-products/product-types', [HomeController::class, 'ourProductTypeList']);
        Route::get('/our-products/call-us-now', [HomeController::class, 'callUsNowSection']);
        Route::get('/our-products/product-categories', [HomeController::class, 'ourProductCategoryList']);
        
        Route::get('/our-products-list/{slug1?}/{slug2?}', [HomeController::class, 'getProductsByCategoryType']);
        
        Route::get('/about-page/banner', [AboutController::class, 'getBanners']);
        Route::get('/about-page/second-section', [AboutController::class, 'secondSection']);
        Route::get('/about-page/third-section', [AboutController::class, 'thirdSection']);
        Route::get('/about-page/fourth-section', [AboutController::class, 'fourthSection']);
        Route::get('/about-page/fifth-section', [AboutController::class, 'fifthSection']);
        Route::get('/about-page/sixth-section', [AboutController::class, 'sixthSection']);
         Route::get('/about-page/our-products', [AboutController::class, 'getAboutProducts']);
        
        Route::get('menus', [MenusController::class, 'getAllMenus']);
        Route::get('/menus', [MenuController::class, 'getAllMenus']);
        Route::get('/footer-menu', [MenuController::class, 'footer_menu']);
        Route::get('/menus/{slug}', [MenuController::class, 'getMenuBySlug']);
        Route::get('/all-pages-banners', [MenuController::class, 'getallPagesBanner']);
        
        // ===================HOME PAGE========================
        Route::get('/hero-section/{alias}', [HomeController::class, 'heroSection']);
        Route::get('/about-section/{alias}', [HomeController::class, 'aboutSection']);
        
        Route::get('/statistics', [HomeController::class, 'getStatistics']);
        Route::get('/why-choose-us', [HomeController::class, 'whyChooseUs']);
        Route::get('/our-certifications', [HomeController::class, 'ourCertifications']);
        Route::get('/pcd-business-opportunity', [HomeController::class, 'pcdBusinessSection']);
        Route::get('/faq', [HomeController::class, 'getFaq']);
        Route::get('/testimonials', [HomeController::class, 'getTestimonial']);
        Route::get('/home/blogs', [HomeController::class, 'getBlogs']);
        Route::get('/home/our-products', [HomeController::class, 'getOurProducts']);
        Route::get('/home/our-products/{categorySlug}', [HomeController::class,'getOurProductsByCategories']);
        Route::get('/home/product-categories', [HomeController::class, 'categoryList']);
        Route::post('/subscription', [HomeController::class, 'subscription']);
        Route::get('/product-types', [HomeController::class, 'productTypeList']);
        
        // ===================HOME PAGE========================
       
  

        
        
        Route::get('/service-page/banner', [ServiceController::class, 'getBanners']);
        Route::get('/service-page/second-section', [ServiceController::class, 'secondSection']);
        Route::post('/enquiry-form', [ServiceController::class, 'enquiry_form']);
        
        
        Route::get('/contact-page/banner', [ContactController::class, 'getBanners']);
        Route::get('/contact-page/second-section', [ContactController::class, 'secondSection']);
        Route::get('/contact-page/third-section', [ContactController::class, 'thirdSection']);
        Route::post('/product-enquiry', [HomeController::class, 'product_enquiry']);
        Route::get('/our-products/{slug}', [HomeController::class, 'product_detail']);
        
        
        // });

});







