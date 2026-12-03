<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Welcome\WelcomeController;
use App\Http\Controllers\Welcome\CartController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\PostsController;
use App\Http\Controllers\Admin\ThemeSettingController;
use App\Http\Controllers\Admin\MenusController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\EcommerceController;

Route::get('/',[WelcomeController::class,'index'])->name('index');

Route::get('/image-view',[WelcomeController::class,'imageView'])->name('imageView');
Route::get('/image/{template?}/{image?}',[WelcomeController::class,'imageView2'])->name('imageView2');
Route::get('/sitemap.xml',[WelcomeController::class,'siteMapXml'])->name('siteMapXml');
Route::get('/image-sitemap.xml',[WelcomeController::class,'imageSiteMapXml'])->name('imageSiteMapXml');
Route::get('/llms.txt',[WelcomeController::class,'llmsTxt'])->name('llmsTxt');
Route::get('/product.xml',[WelcomeController::class,'productFeedXml'])->name('productFeedXml');
Route::get('/search',[WelcomeController::class,'search'])->name('search');
Route::post('/contact-mail',[WelcomeController::class,'contactMail'])->name('contactMail');
Route::post('/subscribe',[WelcomeController::class,'subscribe'])->name('subscribe');

Route::get('/geo/filter/{id}',[WelcomeController::class,'geo_filter'])->name('geo_filter');
Route::get('/payments/filter/{id}',[WelcomeController::class,'payment_filter'])->name('payment_filter');


Route::get('/product-category/{slug}',[WelcomeController::class,'productCategory'])->name('productCategory');
Route::get('/product/{slug}',[WelcomeController::class,'productView'])->name('productView');

Route::get('/product-search',[WelcomeController::class,'productSearch'])->name('productSearch');

Route::get('/blog/category/{slug}',[WelcomeController::class,'blogCategory'])->name('blogCategory');
Route::get('/blog/author/{id}/{slug}',[WelcomeController::class,'blogAuthor'])->name('blogAuthor');
Route::get('/blog/tag/{slug}',[WelcomeController::class,'blogTag'])->name('blogTag');
Route::get('/blog/search',[WelcomeController::class,'blogSearch'])->name('blogSearch');
Route::get('/blog/{slug}',[WelcomeController::class,'blogView'])->name('blogView');

Route::post('/blog-comments/{id}',[WelcomeController::class,'blogComments'])->name('blogComments');

//Auth Route Start

Route::any('/login',[AuthController::class,'login'])->name('login')->middleware('throttle:10,1');
Route::any('/forgot-password',[AuthController::class,'forgotPassword'])->name('forgotPassword')->middleware('throttle:5,1');
Route::get('/reset-password/{token}',[AuthController::class,'resetPassword'])->name('resetPassword');
Route::post('/reset-password-check',[AuthController::class,'resetPasswordCheck'])->name('resetPasswordCheck')->middleware('throttle:5,1');
Route::any('/register',[AuthController::class,'register'])->name('register')->middleware('throttle:10,1');
Route::post('/log-out',[AuthController::class,'logout'])->name('logout');


// Contact-only site: cart, checkout and online ordering are switched off.
// These URLs send visitors to the Contact page (route names kept for old links).
Route::redirect('add-to-cart/{id}','/contact-us')->name('addToCart');
Route::redirect('change-to-cart/{product}/{type}','/contact-us')->name('changeToCart');
Route::redirect('select-delivery-area/{id}','/contact-us')->name('selectDeliveryArea');
Route::redirect('carts','/contact-us')->name('carts');
Route::redirect('checkout','/contact-us')->name('checkout');
Route::redirect('order-payment/{id}','/contact-us')->name('orderPayment');
Route::redirect('order-payment-send/{type}/{id}','/contact-us')->name('orderPaymentSend');
Route::any('OrderTrack',[CartController::class,'OrderTrack'])->name('OrderTrack');
Route::get('order-invoice/{invoice}',[CartController::class,'invoiceView'])->name('invoiceView');
Route::get('wishlist-compare/update/{id}/{type}',[CartController::class,'wishlistCompareUpdate'])->name('wishlistCompareUpdate');
Route::get('my-wishlist',[CartController::class,'myWishlist'])->name('myWishlist');
Route::get('my-compare',[CartController::class,'myCompare'])->name('myCompare');
Route::redirect('my-coupon-apply','/contact-us')->name('couponApply');
Route::redirect('order-now/{id}','/contact-us')->name('orderNow');

Route::get('/{slug}',[WelcomeController::class,'pageView'])->name('pageView');

//Customer Route Group Start

// Customer accounts are switched off (contact-only site). Old customer URLs
// send admins to Theme Setting and everyone else to the homepage.
$customerOff = fn () => auth()->check() && auth()->user()->admin
    ? redirect()->route('admin.themeSetting')
    : redirect()->route('index');

Route::group(['prefix'=>'customer', 'as'=>'customer.','middleware'=>['auth']], function() use ($customerOff){

Route::get('/dashboard',$customerOff)->name('dashboard');

Route::any('/profile',$customerOff)->name('profile');
Route::any('/change-password',$customerOff)->name('changePassword');

Route::get('/orders',$customerOff)->name('myOrders');
Route::get('/return-cancellations-orders',$customerOff)->name('returnCancellations');
Route::get('/orders-invoice/{invoice}',$customerOff)->name('orderDetails');
Route::get('/orders-pdf/{id}',$customerOff)->name('orderDetailsPDf');
Route::get('/orders-cancel/{id}',$customerOff)->name('orderCancel');
Route::post('/orders-cancel/post/{id}',$customerOff)->name('orderCancelPost');
Route::get('/orders-return/{id}',$customerOff)->name('orderReturn');
Route::post('/orders-return/post/{id}',$customerOff)->name('orderReturnPost');
Route::get('/my-reviews',$customerOff)->name('myReviews');
Route::get('/order-review/{id}',$customerOff)->name('orderReview');
Route::post('/order-review/post/{id}',$customerOff)->name('orderReviewPost');

Route::get('/my-balance',$customerOff)->name('myBalance');
Route::post('/add-balance',$customerOff)->name('addBalanceToWallet');


});








// Admin Route Group Start

Route::group(['prefix'=>'admin', 'as'=>'admin.','middleware'=>['auth','role:admin','permission']], function(){


// The admin dashboard is not used; Theme Setting is the admin home page.
Route::get('/dashboard',fn () => redirect()->route('admin.themeSetting'))->name('dashboard');
Route::any('/my-profile',[AdminController::class,'myProfile'])->name('myProfile');

// Medias Library Route
Route::get('/medias',[AdminController::class,'medies'])->name('medies');
Route::post('/medias/create',[AdminController::class,'mediesCreate'])->name('mediesCreate');
Route::match(['get','post'],'/medias/edit/{id}',[AdminController::class,'mediesEdit'])->name('mediesEdit');
Route::get('/medies/delete/{id}',[AdminController::class,'mediesDelete'])->name('mediesDelete');
// Medias Library Route End

//Page Management
Route::get('/pages',[AdminController::class,'pages'])->name('pages');
Route::any('/pages/{action}/{id?}',[AdminController::class,'pagesAction'])->name('pagesAction');
//Page Management End

// Posts Comments Route End
Route::get('/posts/comments/all',[PostsController::class,'postsCommentsAll'])->name('postsCommentsAll');
Route::get('/posts/comments/post/{id}',[PostsController::class,'postsComments'])->name('postsComments');
Route::any('/posts/comments/{action}/{id}',[PostsController::class,'postsCommentsAction'])->name('postsCommentsAction');
// Posts Comments Route End

// Posts Categories Route
Route::get('/posts/categories',[PostsController::class,'postsCategories'])->name('postsCategories');
Route::any('/posts/categories/{action}/{id?}',[PostsController::class,'postsCategoriesAction'])->name('postsCategoriesAction');
// Posts Categories Route End

// Posts Tags Route
Route::get('/posts/tags',[PostsController::class,'postsTags'])->name('postsTags');
Route::any('/posts/tags/{action}/{id?}',[PostsController::class,'postsTagsAction'])->name('postsTagsAction');
// Posts Tags Route End

// Posts Route
Route::get('/posts',[PostsController::class,'posts'])->name('posts');
Route::any('/posts/{action}/{id?}',[PostsController::class,'postsAction'])->name('postsAction');
// Posts Route End

// Ecommerce is switched off for this site (contact-only). These admin URLs
// now send the user back to the dashboard; route names are kept so old links don't break.
$ecommerceOff = fn () => redirect()->route('admin.themeSetting')->with('error', 'Ecommerce features are disabled on this site.');

//Ecommerce Mangement Start

// Products Categories Route
Route::get('/products/categories',$ecommerceOff)->name('productsCategories');
Route::any('/products/categories/{action}/{id?}',$ecommerceOff)->name('productsCategoriesAction');
// Products Categories Route End

// Products Tags Route
Route::get('/products/tags',$ecommerceOff)->name('productsTags');
Route::any('/products/tags/{action}/{id?}',$ecommerceOff)->name('productsTagsAction');
// Products Tags Route End

// Products Attributes Route
Route::get('/products/attributes',$ecommerceOff)->name('productsAttributes');
Route::any('/products/attributes/{action}/{id?}',$ecommerceOff)->name('productsAttributesAction');
Route::any('/products/attributes/item/{action}/{id}',$ecommerceOff)->name('productsAttributesItemAction');
// Products Attributes Route End


//Products Management
Route::get('/products',$ecommerceOff)->name('products');
Route::any('/products/{action}/{id?}',$ecommerceOff)->name('productsAction');
Route::any('/products/update/ajax/{column}/{id}',$ecommerceOff)->name('productsUpdateAjax');
//Products Management End

// Ecommerce Setting Route
Route::get('/ecommerce/coupons',$ecommerceOff)->name('ecommerceCoupons');
Route::any('/ecommerce/coupons/{action}/{id?}',$ecommerceOff)->name('ecommerceCouponsAction');
Route::any('/ecommerce/setting/{action}',$ecommerceOff)->name('ecommerceSetting');
// Ecommerce Setting Route End

// Order Management Route End
Route::get('/invoice/{id}',$ecommerceOff)->name('invoice');
Route::get('/orders/{status?}',$ecommerceOff)->name('orders');
Route::any('/orders-manage/{action}/{id}',$ecommerceOff)->name('ordersAction');
Route::get('/orders/manage/{id}',$ecommerceOff)->name('ordersManage');
Route::post('/orders/update/{id}',$ecommerceOff)->name('ordersManageUpdate');
Route::post('/orders/payments/{id}',$ecommerceOff)->name('ordersPaymentsUpdate');
Route::post('/orders/return/{id}',$ecommerceOff)->name('ordersReturnUpdate');
// Order Management Route End

// Accounts History Start
Route::any('/accounts/method/{action?}/{id?}',$ecommerceOff)->name('accountsMethod');


// Reports Route Start
Route::get('/reports/{type}',$ecommerceOff)->name('reportsAll');
// Reports Route End

// Clients Route
Route::get('/clients',$ecommerceOff)->name('clients');
Route::any('/clients/{action}/{id?}',$ecommerceOff)->name('clientsAction');
// Clients Route End

// Brands Route
Route::get('/brands',$ecommerceOff)->name('brands');
Route::any('/brands/{action}/{id?}',$ecommerceOff)->name('brandsAction');
// Brands Route End

// Slider Route
Route::get('/sliders',[AdminController::class,'sliders'])->name('sliders');
Route::any('/sliders/{action}/{id?}',[AdminController::class,'slidersAction'])->name('slidersAction');
Route::any('/sliders/slide/{action}/{id}',[AdminController::class,'slideAction'])->name('slideAction');
// Slider Route End

// Gallery Route
Route::get('/galleries',[AdminController::class,'galleries'])->name('galleries');
Route::any('/galleries/{action}/{id?}',[AdminController::class,'galleriesAction'])->name('galleriesAction');
// Gallery Route End


// Theme Route
// Homepage content: hero slider, product types, videos
Route::get('/theme-setting',[ThemeSettingController::class,'index'])->name('themeSetting');
Route::match(['get','post'],'/theme-setting/{action}/{id?}',[ThemeSettingController::class,'action'])->name('themeSettingAction');
// Theme Route End

// Menus Route
Route::get('/menus',[MenusController::class,'menus'])->name('menus');
Route::any('/menus/config/{action}/{id?}',[MenusController::class,'menusAction'])->name('menusAction');
Route::post('/menus/items/post/{id}',[MenusController::class,'menusItemsPost'])->name('menusItemsPost');
Route::any('/menus/items/{action}/{id}',[MenusController::class,'menusItemsAction'])->name('menusItemsAction');
// Menus Route End


//User Management
Route::get('/users/admin/',[AdminController::class,'usersAdmin'])->name('usersAdmin');
Route::any('/users/admin/{action}/{id?}',[AdminController::class,'usersAdminAction'])->name('usersAdminAction');

Route::get('/users/customer/',$ecommerceOff)->name('usersCustomer');
Route::any('/users/customer/{action}/{id?}',$ecommerceOff)->name('usersCustomerAction');

Route::get('/users/roles',[AdminController::class,'userRoles'])->name('userRoles');
Route::any('/users/roles/{action}/{id?}',[AdminController::class,'userRoleAction'])->name('userRoleAction');

Route::get('/subscribes',[AdminController::class,'subscribes'])->name('subscribes');

// Apps Setting
Route::get('/setting/{type}',[AdminController::class,'setting'])->name('setting');
Route::post('/setting/{type}/update',[AdminController::class,'settingUpdate'])->name('settingUpdate');







});




