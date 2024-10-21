<?php

use App\Http\Controllers\Admin\BrandCommissionController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ChildFooterController;
use App\Http\Controllers\Admin\ChildSubcategoryController;
use App\Http\Controllers\Admin\ConversationController;
use App\Http\Controllers\Admin\CreateProductController;
use App\Http\Controllers\Admin\CustomerMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FooterContentController;
use App\Http\Controllers\Admin\HeaderContentController;
use App\Http\Controllers\Admin\MainPageSeoController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ParentSubcategoryController;
use App\Http\Controllers\Admin\PrentFooterController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\TradeAssuranceCategory;
use App\Http\Controllers\Admin\TradeAssuranceContentController;
use App\Http\Controllers\Admin\UserManageController;
use App\Http\Controllers\Admin\WithdrawController as AdminWithdrawController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Front\ProductController;
use App\Http\Controllers\Front\RatingController;
use App\Http\Controllers\Front\WishlistController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginWithGoogleController;

use App\Http\Controllers\LoginWithFacebookController;
use App\Http\Controllers\LinkedinLoginController;
use App\Http\Controllers\GithubController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\RegisterSellerController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\RfqController;
use App\Http\Controllers\Seller\WithdrawController;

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

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Front\CartController;

// Route::middleware(['redirect.to.login','checkstatus'])->group(function () {
//     Route::get('/', [HomeController::class, 'index'])->name('home');
//     // other routes
// });
Route::get('/', [HomeController::class,'index'])->name('home');


// Route::get('/', function () {
//     return view('front.home');
// })->name('home');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('authorized/google', [LoginWithGoogleController::class, 'redirectToGoogle']);
Route::get('authorized/google/callback', [LoginWithGoogleController::class, 'handleGoogleCallback']);


Route::get('/redirect', [LoginWithFacebookController::class, 'redirectFacebook']);
Route::get('/callback', [LoginWithFacebookController::class, 'facebookCallback']);


Route::get('login/{provider}', [LinkedinLoginController::class, 'redirectToProvider']);
Route::get('{provider}/callback', [LinkedinLoginController::class, 'handleProviderCallback']);


Route::get('auth/github', [GithubController::class,'redirectToGithub'])->name('auth.github');
Route::get('auth/github/callback', [GithubController::class,'handleGithubCallback'] );


Route::get('seller/create',[RegisterSellerController::class,'index'])->name('seller.create');
Route::post('seller/store',[RegisterSellerController::class,'store'])->name('seller.store');



//admin route
Route::middleware(['auth', 'admin', 'checkstatus'])->group(function (){


    //backup Controller
    Route::resource('backups','Admin\BackupController');
    Route::get('backups/download/{file_name}','Admin\BackupController@download')->name('backups.download');
    Route::post('backups/clean','Admin\BackupController@clean')->name('backups.clean');

    //Cache clear
    Route::post('admin/cache-clear','Admin\CacheController@cacheclear')->name('admin.cacheClear');

    //Admin login
    Route::get('/admin/dashboard',[DashboardController::class,'index'])->name('admin.dashboard');

    //admin Profile Information
    Route::get('admin/view-profile',[DashboardController::class,'viewProfile'])->name('admin.view.profile');
    Route::get('admin/view-profile-image',[DashboardController::class,'viewProfileImage'])->name('profile.image.upload');
    Route::get('admin/profile-info/edit/{id}',[DashboardController::class,'editProInfo'])->name('profile.information.edit');
    Route::put('admin/profile-info/update/{id}',[DashboardController::class,'updateProInfo'])->name('profile.information.update');
    Route::put('admin/profile-image/store',[DashboardController::class,'proImageStore'])->name('profile.image.store');

    // user
    Route::resource('user', 'Admin\UserController');
    Route::get('admin/vendor/delete/{id}', 'Admin\UserController@delete')->name('admin.vendor.delete');

    //Slider
    Route::get('admin/slider/create',[SliderController::class,'create'])->name('admin.slider.create');
    Route::post('admin/slider/store',[SliderController::class,'store'])->name('admin.slider.store');
    Route::get('admin/slider/list', [SliderController::class,'index'])->name('admin.slider.index');
    Route::get('admin/slider/edit/{id}',[SliderController::class,'edit'] )->name('admin.slider.edit');
    Route::put('admin/slider/update/{id}',[SliderController::class,'update'])->name('admin.slider.update');
    Route::get('admin/slider/delete/{id}',[SliderController::class,'deleteSlider'])->name('admin.slider.delete');

    //Trade Assurance
    Route::get('admin/TradeAssurance/category/create',[TradeAssuranceCategory::class,'create'])->name('admin.trade.category.create');
    Route::post('admin/TradeAssurance/category/store',[TradeAssuranceCategory::class,'store'])->name('admin.trade.category.store');
    Route::get('admin/TradeAssurance/category/list', [TradeAssuranceCategory::class,'index'])->name('admin.trade.category.index');
    Route::get('admin/TradeAssurance/category/edit/{id}',[TradeAssuranceCategory::class,'edit'] )->name('admin.trade.category.edit');
    Route::put('admin/TradeAssurance/category/update/{id}',[TradeAssuranceCategory::class,'update'])->name('admin.trade.category.update');
    Route::get('admin/TradeAssurance/category/delete/{id}',[TradeAssuranceCategory::class,'deleteSlider'])->name('admin.trade.category.delete');

    //Trade Assurance content-store
    Route::get('admin/tradeAssurance_footer_content/create',[TradeAssuranceContentController::class,'create'])->name('admin.trade_assurance_content.create');
    Route::post('admin/tradeAssurance_footer_content/store', [TradeAssuranceContentController::class,'store'])->name('admin.trade_assurance_content.store');
    Route::get('admin/tradeAssurance_footer_content/list',[TradeAssuranceContentController::class,'index'])->name('admin.trade_assurance_content.index');
    Route::get('admin/tradeAssurance_footer_content/edit/{id}', [TradeAssuranceContentController::class,'edit'])->name('admin.trade_assurance_content.edit');
    Route::put('admin/tradeAssurance_footer_content/update/{id}',[TradeAssuranceContentController::class,'update'])->name('admin.trade_assurance_content.update');
    Route::get('admin/tradeAssurance_footer_content/delete/{id}',[TradeAssuranceContentController::class,'delete'])->name('admin.trade_assurance_content.delete');

    //Category
    Route::get('admin/category/create',[CategoryController::class,'create'])->name('admin.category.create');
    Route::post('admin/category/store',[CategoryController::class,'store'])->name('admin.category.store');
    Route::get('admin/category/list', [CategoryController::class,'index'])->name('admin.category.index');
    Route::get('admin/category/edit/{id}',[CategoryController::class,'edit'] )->name('admin.category.edit');
    Route::put('admin/category/update/{id}',[CategoryController::class,'update'])->name('admin.category.update');
    Route::get('admin/category/delete/{id}',[CategoryController::class,'deleteCat'])->name('admin.category.delete');

    Route::post('/admin/category/update-status', [CategoryController::class,'updateStatus'])->name('admin.category.update-status');


            //parent-sub-Category
            Route::get('create/admin/parent-sub-category/',[ParentSubcategoryController::class,'view'])->name('admin.parent-sub-category');
            Route::get('admin/parent-sub-category/list',[ParentSubcategoryController::class,'index'])->name('admin.parent-sub-category.list');
            Route::post('store/admin/parent-sub-category/',[ParentSubcategoryController::class,'store'])->name('admin.parent-sub-category.store');
            Route::get('edit/admin/parent-sub-category/{id}',[ParentSubcategoryController::class,'edit'])->name('admin.parent-sub-category.edit');
            Route::post('update/admin/parent-sub-category/{id}',[ParentSubcategoryController::class,'update'])->name('admin.parent-sub-category.update');
            Route::get('delete/admin/parent-sub-category/{id}',[ParentSubcategoryController::class,'delete'])->name('admin.parent-sub-category.delete');
            Route::post('/admin/subcategory/update-status', [ParentSubcategoryController::class,'updateStatus'])->name('admin.subcategory.update-status');

                    //child-sub-Category
                    Route::get('create/admin/child-sub-category/',[ChildSubcategoryController::class,'view'])->name('admin.child-sub-category');
                    Route::get('admin/child-sub-category/list',[ChildSubcategoryController::class,'index'])->name('admin.child-sub-category.list');
                    Route::post('store/admin/child-sub-category/',[ChildSubcategoryController::class,'store'])->name('admin.child-sub-category.store');
                    Route::get('edit/admin/child-sub-category/{id}',[ChildSubcategoryController::class,'edit'])->name('admin.child-sub-category.edit');
                    Route::post('update/admin/child-sub-category/{id}',[ChildSubcategoryController::class,'update'])->name('admin.child-sub-category.update');
                    Route::get('delete/admin/child-sub-category/{id}',[ChildSubcategoryController::class,'delete'])->name('admin.child-sub-category.delete');

                //ajax parent category data fetch
                Route::get('/get/parent_sub_cat-list/{id}',[ChildSubcategoryController::class,'getSubCat']);

                //ajax child category data fetch
                Route::get('/get/child_sub_cat-list/{id}',[ChildSubcategoryController::class,'getChildSubCat']);

            Route::resource('admin/parent-sub-category', 'Admin\ParentSubCategoryController');
            // Route::get('admin/parent-sub-category/delete/{id}',[ParentSubcategoryController::class,'deleteParentSubCat'])->name('admin.parent-sub-category.delete');

            //child-sub-Category
            Route::resource('admin/child-sub-category', 'Admin\ParentSubCategoryController');
            Route::get('admin/child-sub-category/delete/{id}', [ChildSubcategoryController::class,'deleteChildSubCat'])->name('admin.child-sub-category.delete');


    //Advertisement-banner
    Route::resource('advertisement-banner', 'Admin\BannerController');
    Route::get('advertisement-banner/delete/{id}', 'Admin\BannerController@deleteBanner')->name('advertisement-banner.delete');

    //brand_commission
    Route::get('admin/sellerCommission/create',[BrandCommissionController::class,'create'])->name('admin.brandCommission.create');
    Route::post('admin/sellerCommission/store',[BrandCommissionController::class,'store'])->name('admin.brandCommission.store');
    Route::get('admin/sellerCommission/list', [BrandCommissionController::class,'index'])->name('admin.brandCommission.index');
    Route::get('admin/sellerCommission/edit/{id}',[BrandCommissionController::class,'edit'] )->name('admin.brandCommission.edit');
    Route::put('admin/sellerCommission/update/{id}',[BrandCommissionController::class,'update'])->name('admin.brandCommission.update');
    Route::put('admin/seller-commission/delete/{id}',[BrandCommissionController::class,'delete'])->name('admin.brandCommission.delete');


    //delivery_charge
    Route::resource('delivery_charge', 'Admin\DeliveryChargeController');
    Route::get('admin/delivery_charge/delete/{id}', 'Admin\DeliveryChargeController@delete')->name('admin.delivery_charge.delete');

    //Sub Category
    Route::resource('sub-category', 'Admin\SubCategoryController');

    //Campaign
    Route::resource('campaign', 'Admin\CampaignController');
    Route::get('admin/campaign/delete/{id}', 'Admin\CampaignController@delete')->name('admin.campaign.delete');


    //brands
    Route::resource('admin/Brand','Admin\CreateBrandController');
    Route::get('admin/Brand/destroy/{id}','Admin\CreateBrandController@delete')->name('admin.brand.delete');

    //Create new products
    Route::get('admin/products/create',[CreateProductController::class,'create'])->name('admin.products.create');
    Route::post('admin/products/store',[CreateProductController::class,'store'] )->name('admin.products.store');
    Route::get('admin/products/list',[CreateProductController::class,'index'] )->name('admin.products.index');
    Route::get('admin/products/edit/{id}',[CreateProductController::class,'edit'] )->name('admin.products.edit');
    Route::post('admin/products/update/{id}',[CreateProductController::class,'update'] )->name('admin.products.update');
    Route::get('admin/Products/delete/{id}',[CreateProductController::class,'delete'] )->name('admin.products.delete');
    Route::get('admin/Products/details/{id}', [CreateProductController::class,'details'])->name('admin.product.details');

    //subscriber view
    Route::get('subscriber','Admin\SubscriberController@index')->name('admin.subscriber');
    Route::get('send-message/subscriber/{id}','Admin\SubscriberController@show')->name('sendMessage.subscriber');
    Route::get('subscriber/delete/{id}','Admin\SubscriberController@delete')->name('delete.subscriber');
    Route::post( 'subscribe-send-email','Admin\SubscriberController@sendEmail')->name('subscriber.send.message');

    //brands approval
    Route::get('brand/approval','Admin\BrandController@index')->name('admin.brand.approval');
    Route::get('brand/edit/{id}','Admin\BrandController@edit')->name('admin.brand.edit');
    Route::put('brand/update/{id}','Admin\BrandController@update')->name('admin.brand.update');
    Route::get('brand/delete/{id}','Admin\BrandController@delete')->name('admin.brand.destroy');

    //products
    Route::get('product/approval','Admin\ProductController@index')->name('admin.product.approval');
    Route::get('product/edit/{id}','Admin\ProductController@edit')->name('admin.product.approval.edit');
    Route::put('product/update/{id}','Admin\ProductController@update')->name('admin.product.approval.update');
    Route::get('admin/products/delete/{id}', 'Admin\ProductController@delete')->name('admin.product.approval.delete');
    Route::get('admin/products/details/{id}', 'Admin\ProductController@details')->name('admin.product.approval.details');

    //Account Verification Approval
    Route::get('admin/Account-info/verification/list',[\App\Http\Controllers\Admin\VerificationController::class,'index'] )->name('admin.Account-info.verification.index');
    Route::get('admin/Account-info/verification/edit/{id}',[\App\Http\Controllers\Admin\VerificationController::class,'edit'] )->name('admin.Account-info.verification.edit');
    Route::post('admin/Account-info/verification/update/{id}',[\App\Http\Controllers\Admin\VerificationController::class,'update'] )->name('admin.Account-info.verification.update');

    //attributes
    Route::match(['get','post'], '/admin/add/attributes/{id}','Admin\AttributesController@addAttributes')->name('admin.add.attributes');
    Route::get('/admin/delete/attributes/{id}','Admin\AttributesController@deleteAttribute')->name('admin.delete.attributes');
    Route::get('/admin/edit/attributes/{id}','Admin\AttributesController@editAttribute')->name('admin.edit.attributes');
    Route::put('/admin/update/attributes/{id}','Admin\AttributesController@update')->name('admin.update.attribute');

    //stock Update
    Route::get('admin/stock/product/','Admin\CreateProductController@productList')->name('admin.stock.product');
    Route::get('admin/stock/edit/{id}','Admin\CreateProductController@stockEdit')->name('admin.stock.edit');
    Route::put('admin/stock/update/{id}','Admin\CreateProductController@stockUpdate')->name('admin.stock.update');

    //User Management

        // Add new user on admin panel
        Route::get('admin/user-list',[UserManageController::class,'userList'])->name('admin.userList');


        //customer manage
        Route::get('admin/customer/list',[UserManageController::class,'customerList'])->name('admin.customerList');
        Route::get('admin/customer/delete/{id}',[UserManageController::class,'customerDelete'])->name('admin.delete.customer');
        Route::get('admin/edit/customer/{id}',[UserManageController::class,'editCustomer'])->name('admin.editCustomer');
        Route::put('admin/update/customer/{id}',[UserManageController::class,'updateCustomer'])->name('admin.updateCustomer');


    //seller manage
        Route::get('admin/seller/list',[UserManageController::class,'sellerList'])->name('admin.sellerList');
        Route::get('admin/edit/seller/{id}',[UserManageController::class,'editSeller'])->name('admin.editSeller');
        Route::put('admin/update/seller/{id}',[UserManageController::class,'updateSeller'])->name('admin.updateSeller');
        Route::get('admin/seller/delete/{id}',[UserManageController::class,'sellerDelete'])->name('admin.delete.seller');

    //Coupons Route
    Route::match(['get','post'],'/admin/add-coupon','Admin\CouponsController@addCoupon')->name('add-coupon');
    Route::match(['get','post'],'/admin/view-coupons','Admin\CouponsController@viewCoupons')->name('view-coupons');
    Route::match(['get','post'],'/admin/edit-coupon/{id}','Admin\CouponsController@editCoupon')->name('edit-coupons');
    Route::get('/admin/delete-coupon/{id}','Admin\CouponsController@deleteCoupon')->name('delete-coupon');
    Route::post('/admin/update-coupon-status','Admin\CouponsController@updateStatus')->name('update-coupon-status');

    //customer Rating route
    Route::get('rating/approval','Admin\RatingController@index')->name('admin.rating.approval');
    Route::get('rating/edit/{id}','Admin\RatingController@edit')->name('admin.rating.edit');
    Route::get('rating/details/{id}','Admin\RatingController@details')->name('admin.rating.details');
    Route::put('rating/update/{id}','Admin\RatingController@update')->name('admin.rating.update');
    Route::get('rating/delete/{id}','Admin\RatingController@delete')->name('admin.rating.delete');

    //orderlist
    Route::get('admin/order-list',[AdminOrderController::class,'index'])->name('order.index');
    Route::get('admin/order/details/{id}',[AdminOrderController::class,'showDetails'])->name('admin.order.showDetails');
    Route::post('/send-bulk-orders', [AdminOrderController::class,'sendBulkOrders'])->name('send.bulk.orders');

    Route::get('/get-stores', [AdminOrderController::class,'getStores']);
    Route::get('/get-cities', [AdminOrderController::class,'getCities']);
    Route::get('/get-zones/{cityId}', [AdminOrderController::class,'getZones']);
    Route::get('/get-areas/{zoneId}', [AdminOrderController::class,'getAreas']);
    Route::post('/create-order', [AdminOrderController::class,'createOrder'])->name('create.order');

    //change status select with multiple
    Route::post('/orders/bulk-update', [AdminOrderController::class,'bulkUpdateOrderStatus'])->name('orders.bulk-update');





    // Server-side route or controller method for exporting orders
    Route::get('/admin/export-orders', [AdminOrderController::class,'exportOrders']);

    //Invoice
    Route::get('invoice/{id}', 'Admin\OrderController@invoice')->name('invoice');

    //Invoice pdf
    Route::get('pdf/{id}','Admin\OrderController@invoicePdf')->name('invoice-pdf');

    //Invoice print
    // Route::get('print/{id}','Admin\OrderController@invoicePrint')->name('seller.invoice-print');

    // Sales Report
    Route::get('daily/report','Admin\OrderController@dailyReport')->name('daily.report');
    Route::get('daily/report/details/{id}','Admin\OrderController@salesDetails')->name('admin.sales.details');
    Route::get('monthly/report','Admin\OrderController@monthlyReport')->name('monthly.report');
    Route::get('yearly/report','Admin\OrderController@yearlyReport')->name('yearly.report');

    //Parent Footer
    Route::get('admin/parent-footer/create',[PrentFooterController::class,'create'])->name('admin.parent_footer.create');
    Route::post('admin/parent-footer/store',[PrentFooterController::class,'store'])->name('admin.parent_footer.store');
    Route::get('admin/parent-footer/list',[PrentFooterController::class,'index'])->name('admin.parent_footer.index');
    Route::get('admin/parent-footer/edit/{id}',[PrentFooterController::class,'edit'] )->name('admin.parent_footer.edit');
    Route::put('admin/parent-footer/update/{id}',[PrentFooterController::class,'update'] )->name('admin.parent_footer.update');
    Route::get('admin/parent-footer/delete/{id}', [PrentFooterController::class,'delete'])->name('admin.parent_footer.delete');

    //Child Footer
    Route::get('admin/child-footer/create',[ChildFooterController::class,'create'])->name('admin.child_footer.create');
    Route::post('admin/child-footer/store',[ChildFooterController::class,'store'])->name('admin.child_footer.store');
    Route::get('admin/child-footer/list', [ChildFooterController::class,'index'])->name('admin.child_footer.index');
    Route::get('admin/child-footer/edit/{id}',[ChildFooterController::class,'edit'])->name('admin.child_footer.edit');
    Route::put('admin/child-footer/update/{id}',[ChildFooterController::class,'update'])->name('admin.child_footer.update');
    Route::get('admin/child-footer/delete/{id}', [ChildFooterController::class,'delete'])->name('admin.child_footer.delete');

    //content-store
    Route::get('admin/footer_content/create',[FooterContentController::class,'create'])->name('admin.footer_content.create');
    Route::post('admin/footer_content/store', [FooterContentController::class,'store'])->name('admin.footer_content.store');
    Route::get('admin/footer_content/list',[FooterContentController::class,'index'])->name('admin.footer_content.index');
    Route::get('admin/footer_content/edit/{id}', [FooterContentController::class,'edit'])->name('admin.footer_content.edit');
    Route::put('admin/footer_content/update/{id}',[FooterContentController::class,'update'])->name('admin.footer_content.update');
    Route::get('admin/footer_content/delete/{id}',[FooterContentController::class,'delete'])->name('admin.footer_content.delete');

    //header-content-store
    Route::get('admin/header_content/create', [HeaderContentController::class,'create'])->name('admin.header_content.create');
    Route::post('admin/header_content/store',[HeaderContentController::class,'store'] )->name('admin.header_content.store');
    Route::put('admin/header_content/update/{id}',[HeaderContentController::class,'update'])->name('admin.header_content.update');

        //main page seo
        Route::get('admin/mainPage_seo/create', [MainPageSeoController::class,'create'])->name('admin.mainPage_seo.create');
        Route::post('admin/mainPage_seo/store',[MainPageSeoController::class,'store'] )->name('admin.mainPage_seo.store');
        Route::put('admin/mainPage_seo/update/{id}',[MainPageSeoController::class,'update'])->name('admin.mainPage_seo.update');

    //Withdraw
    Route::get('admin/withdraw',[AdminWithdrawController::class,'index'])->name('withdraw.index');
    Route::get('admin/withdraw/edit/{id}',[AdminWithdrawController::class,'withdrawEdit'])->name('admin.withdrawl.edit');
    Route::post('admin/withdraw/update/{id}',[AdminWithdrawController::class,'withdrawUpdate'])->name('admin.withdrawl.update');
    Route::get('admin/withdraw/details/{id}',[AdminWithdrawController::class,'withdrawDetails'])->name('admin.withdrawl.details');


    //customer Message
    Route::get('admin/customer-message',[CustomerMessageController::class,'index'])->name('admin.customerMessage');
    Route::get('admin/send-message/customer/{id}',[CustomerMessageController::class,'show'])->name('admin.sendMessage.customer');
    Route::get('admin/message/details/{id}', [CustomerMessageController::class,'details'])->name('admin.customerMessage.details');
//    Route::get('customer/delete/{id}','Admin\CustomerMessageController@delete')->name('delete.customer.message');
    Route::post( 'admin/customer-send-email',[CustomerMessageController::class,'sendEmail'])->name('admin.customer.send.message');

    //conversation
    Route::get('admin/conversation',[ConversationController::class,'index'])->name('admin.conversation');
    Route::get('admin/conversation/{date}',[ConversationController::class,'show'])->name('admin.conversation.details');
});


//Vendor route
Route::middleware(['auth', 'vendor','prevent-back-history','checkstatus'])->group(function (){

    //Seller Message
    Route::get('customer-message','Vendor\CustomerMessageController@index')->name('vendor.customerMessage');
    Route::get('send-message/customer/{id}','Vendor\CustomerMessageController@show')->name('sendMessage.customer');
    Route::get('message/details/{id}', 'Vendor\CustomerMessageController@details')->name('customerMessage.details');
    //    Route::get('customer/delete/{id}','Admin\CustomerMessageController@delete')->name('delete.customer.message');
    Route::post( 'customer-send-email','Vendor\CustomerMessageController@sendEmail')->name('customer.send.message');

    //Cache clear
    Route::post('vendor/cache-clear','Vendor\CacheController@cacheclear')->name('vendor.cacheClear');


    Route::resource('vendor/information', 'Vendor\InformationController');
    Route::get('vendor/dashboard',[\App\Http\Controllers\Seller\DashboardController::class,'index'])->name('seller.dashboard');

    //seller Profile Information
    Route::get('seller/view-profile',[\App\Http\Controllers\Seller\DashboardController::class,'viewProfile'])->name('seller.view.profile');
    Route::get('seller/view-profile-image',[\App\Http\Controllers\Seller\DashboardController::class,'viewProfileImage'])->name('seller.profile.image.upload');
    Route::get('seller/profile-info/edit/{id}',[\App\Http\Controllers\Seller\DashboardController::class,'editProInfo'])->name('seller.profile.information.edit');
    Route::put('seller/profile-info/update/{id}',[\App\Http\Controllers\Seller\DashboardController::class,'updateProInfo'])->name('seller.profile.information.update');
    Route::put('seller/profile-image/store',[\App\Http\Controllers\Seller\DashboardController::class,'proImageStore'])->name('seller.profile.image.store');

    //seller Account Setting
    Route::get('seller/Account-info',[\App\Http\Controllers\Seller\AccountSettingController::class,'editAccountInfo'])->name('seller.profile.information');
    Route::post('seller/Account-info/update/{id}',[\App\Http\Controllers\Seller\AccountSettingController::class,'updateAccountInfo'])->name('seller.account.information.update');

    //seller Account Verification
    Route::get('seller/Account-info/verification/create',[\App\Http\Controllers\Seller\VerificationController::class,'create'])->name('seller.Account-info.verification.create');
    Route::post('seller/Account-info/verification/store',[\App\Http\Controllers\Seller\VerificationController::class,'store'] )->name('seller.Account-info.verification.store');
    Route::get('seller/Account-info/verification/list',[\App\Http\Controllers\Seller\VerificationController::class,'index'] )->name('seller.Account-info.verification.index');
    Route::get('seller/Account-info/verification/edit/{id}',[\App\Http\Controllers\Seller\VerificationController::class,'edit'] )->name('seller.Account-info.verification.edit');
    Route::post('seller/Account-info/verification/update/{id}',[\App\Http\Controllers\Seller\VerificationController::class,'update'] )->name('seller.Account-info.verification.update');

    //seller Create new products
    Route::get('seller/products/create',[\App\Http\Controllers\Seller\ProductController::class,'create'])->name('seller.products.create');
    Route::post('seller/products/store',[\App\Http\Controllers\Seller\ProductController::class,'store'] )->name('seller.products.store');
    Route::get('seller/products/list',[\App\Http\Controllers\Seller\ProductController::class,'index'] )->name('seller.products.index');
    Route::get('seller/products/edit/{id}',[\App\Http\Controllers\Seller\ProductController::class,'edit'] )->name('seller.products.edit');
    Route::post('seller/products/update/{id}',[\App\Http\Controllers\Seller\ProductController::class,'update'] )->name('seller.products.update');
    Route::get('seller/Products/delete/{id}',[\App\Http\Controllers\Seller\ProductController::class,'delete'] )->name('seller.products.delete');
    Route::get('seller/Products/details/{id}', [\App\Http\Controllers\Seller\ProductController::class,'details'])->name('seller.product.details');

    //manual invoice
    Route::get('seller/invoice/product/list',[\App\Http\Controllers\Seller\DashboardController::class,'proList'] )->name('seller.invoice.product.list');

    //seller custom invoice
    Route::get('seller/create/custom/invoice',[\App\Http\Controllers\Seller\DashboardController::class,'createCustomInvoice'] )->name('selller.create.custom.invoice');
    Route::get('/get-products', [\App\Http\Controllers\Seller\DashboardController::class,'getvendorProducts'])->name('get.products');

    //order request
    Route::get('/request-order-list', [SellerOrderController::class, 'index'])->name('request.order.list');
    Route::get('/request-order-details/{id}', [SellerOrderController::class, 'details'])->name('request.order.details');
    Route::get('/create-invoice/{id}', [SellerOrderController::class, 'createInvoice'])->name('request.order.invoice');
    Route::get('/send-invoice/{id}', [SellerOrderController::class, 'sendInvoice'])->name('request.order.send.invoice');

    Route::post('/save-invoice-data',[SellerOrderController::class, 'saveInvoiceData']);


    //Invoice print
    Route::get('seller/print/{id}',[SellerOrderController::class, 'invoicePrint'])->name('seller.invoice_print');
    Route::get('/update-shipping/{id}', [SellerOrderController::class, 'updateShipping'])->name('shipping.update');

    //orderlist
    Route::get('seller/order-list',[\App\Http\Controllers\Seller\OrderController::class,'orderList'])->name('vendor.order.index');
    Route::get('seller/order/details/{id}',[App\Http\Controllers\Seller\OrderController::class,'showDetails'])->name('vendor.order.showDetails');
    Route::post('seller/order/{id}/{status}',[App\Http\Controllers\Seller\OrderController::class,'change_status'])->name('seller.order.change.status');

    //ajax parent category data fetch
    Route::get('/get/parent_sub_cat-list/{id}',[ChildSubcategoryController::class,'getSubCat']);

    //ajax child category data fetch
    Route::get('/get/child_sub_cat-list/{id}',[ChildSubcategoryController::class,'getChildSubCat']);

    //Campaign
    Route::get('vendor-campaign-list','Vendor\CampaignController@list')->name('vendor.campaign.list');
    Route::get('all-products','Vendor\CampaignController@allProducts')->name('vendor.campaign.allProduct');
    Route::get('add/campaign/{id}','Vendor\CampaignController@addcampaign')->name('vendor.add.campaign');
    Route::post('add/product/campaign/store','Vendor\CampaignController@addProductcampaign')->name('addProduct.campaign');
    Route::get('campaign/product/list','Vendor\CampaignController@campaignProList')->name('campaign.product.list');

    //products
    Route::resource('vendor/products', 'Vendor\ProductController');
    Route::get('vendor/products/delete/{id}', 'Vendor\ProductController@delete')->name('products.delete');
    Route::get('vendor/products/details/{id}', 'Vendor\ProductController@details')->name('vendor.product.details');

    //attributes
    Route::match(['get','post'], '/add/attributes/{id}','Vendor\AttributesController@addAttributes')->name('add.attributes');
    Route::get('/delete/attributes/{id}','Vendor\AttributesController@deleteAttribute')->name('delete.attributes');
    Route::get('/edit/attributes/{id}','Vendor\AttributesController@editAttribute')->name('edit.attributes');
    Route::put('/update/attributes/{id}','Vendor\AttributesController@update')->name('update.attribute');

    //    //Gallery Image
    //    Route::match(['get','post'], '/add/gallery-image/{id}','Vendor\GalleryImageController@addimage')->name('add.image');
    //    Route::get('/delete/gallery-image/{id}','Vendor\GalleryImageController@deleteimage')->name('delete.image');
    //    Route::get('/edit/gallery-image/{id}','Vendor\GalleryImageController@editimage')->name('edit.image');
    //    Route::put('/update/gallery-image/{id}','Vendor\GalleryImageController@update')->name('update.image');

    //stock Update
    Route::get('stock/product/','Vendor\ProductController@productList')->name('stock.product');
    Route::get('stock/edit/{id}','Vendor\ProductController@stockEdit')->name('stock.edit');
    Route::put('stock/update/{id}','Vendor\ProductController@stockUpdate')->name('stock.update');


    // Sales Report
    Route::get('vendor/daily/report','Vendor\OrderController@dailyReport')->name('vendor.daily.report');
    Route::get('vendor/monthly/report','Vendor\OrderController@monthlyReport')->name('vendor.monthly.report');
    Route::get('vendor/yearly/report','Vendor\OrderController@yearlyReport')->name('vendor.yearly.report');

     //withdraw
     Route::get('pay-out/info',[WithdrawController::class,'info'])->name('vendor.payout.info');
     Route::post('bank_info/store',[WithdrawController::class,'store'])->name('bank_info.store');
     Route::get('bank_info/edit/{id}',[WithdrawController::class,'edit'])->name('bank_info.edit');
     Route::post('bank_info/update/{id}',[WithdrawController::class,'update'])->name('bank_info.update');
     Route::get('withdraw/create',[WithdrawController::class,'withdrawCreate'])->name('vendor.withdrawl.create');
     Route::post('withdraw/store',[WithdrawController::class,'withdrawRequestStore'])->name('withdraw.request.store');
     Route::get('withdraw',[WithdrawController::class,'withdrawIndex'])->name('vendor.withdrawl.index');
     Route::get('withdraw/edit/{id}',[WithdrawController::class,'withdrawEdit'])->name('vendor.withdrawl.edit');
     Route::post('withdraw/update/{id}',[WithdrawController::class,'withdrawUpdate'])->name('vendor.withdrawl.update');
     Route::get('withdraw/details/{id}',[WithdrawController::class,'withdrawDetails'])->name('vendor.withdrawl.details');

     //seller Rfq
     Route::get('seller/rfq/index',[RfqController::class,'rfq_index'])->name('seller.rfq');
     Route::get('seller/rfq/details/{id}',[RfqController::class,'rfq_details'])->name('seller.rfq.details');
     Route::get('seller/rfq/bid/{id}',[RfqController::class,'rfq_bid'])->name('seller.rfq.bid');
     Route::post('seller/rfq/bid/store',[RfqController::class,'rfq_bid_store'])->name('seller.bid.store');

     //seller Bid List
     Route::get('seller/bid/index',[RfqController::class,'bid_index'])->name('seller.bid.list');
     Route::get('seller/bid/delete/{id}',[RfqController::class,'bid_delete'])->name('seller.bid.delete');

     //
     Route::post('/seller/request-order', [App\Http\Controllers\Seller\OrderController::class, 'requestOrder'])->name('seller.request.order')->middleware('web');

});



//Front route

Route::get('front/product/details/{id}',[ProductController::class,'details'])->name('front.product.details');
Route::post('/update-quantity', [ProductController::class, 'updateQuantity'])->name('update.quantity');
Route::post('/request-order', [OrderController::class, 'requestOrder'])->name('request.order')->middleware('web');

//add-to-cart
Route::post('/add-to-cart', [OrderController::class, 'addToCart'])->name('add-to-cart')->middleware('web');
Route::match(['get','post'], '/cart', [CartController::class, 'cart'])->name('Cart');
Route::delete('/cart/{id}', [CartController::class, 'delete'])->name('cart.delete');
//cart count ajax
Route::get('/cart-count', function () {
    return getCartCount();
});


//cartPayment
Route::get('cart/payment',[HomeController::class,'cartPayment'])->name('cartPayment');



Route::get('shop',[HomeController::class,'fetch_all_product'])->name('front.shop');
// web.php
Route::get('/filter-products',[HomeController::class,'filterProducts']);



Route::get('category-product/bulk/{categoryName}', [HomeController::class, 'fetch_category_product'])->name('category.product');
Route::get('sub-category-product/bulk/{categoryName}/{subCategoryName}',[HomeController::class,'fetch_sub_category_product'])->name('sub-category.product');
Route::match(['get','post'],'/search',[HomeController::class,'search'])->name('front.product.search');
Route::get('vendor-details/{id}',[HomeController::class,'vendorDetails'])->name('vendor.details');
Route::get('front/vendor/review/{id}',[HomeController::class,'vendorReview'])->name('front.vendor.review');
Route::get('/autoSearch', [HomeController::class, 'autocompleteSearch'])->name('autoSearch');

Route::post('/update-wish-list',[HomeController::class,'updateWishlist']);
Route::get('/wishlist',[WishlistController::class,'index'])->name('wishlist');
Route::post( 'delete-wishlist-product/{id}',[WishlistController::class,'delete'])->name('delete.wishlist.product');

Route::get('all-suppliers',[HomeController::class,'allVendors'])->name('all.vendors');
Route::get('category-vendor/{id}',[HomeController::class,'vendorsByCategory'])->name('category.vendor');


//product rating
Route::post('/rating-store',[RatingController::class,'addRating'])->name('rating.store');

//seller rating
Route::post('seller/rating-store',[RatingController::class,'addSellerRating'])->name('seller.rating.store');


//success route
Route::get('success/{order}',[HomeController::class,'success'])->name('success');
Route::get('cancel',[HomeController::class,'cancel'])->name('cancel');

//footer content
Route::get('Information/{id}',[HomeController::class,'footerContent'])->name('information');

//Trade Assurance content
Route::get('front/trade_assurance/{id}',[HomeController::class,'TradeAssuranceContent'])->name('front.trade_assurance.content');

//contact-us
Route::get('contact/us',[HomeController::class,'contactPage'])->name('contact');
Route::post('contact/us/store',[HomeController::class,'contactStore'])->name('contact.store');

//track order
Route::get('track-order',[HomeController::class,'trackOrderView'])->name('trackOrder');
Route::get('track/order/status',[HomeController::class,'trackOrder'])->name('track.order.search');

//store country in session

Route::post('/store-country', [HomeController::class,'storeCountry'])->name('store.country');

//normal search

Route::get('/product_search',[HomeController::class,'product_search'])->name('front.product.search');


//front customer account
Route::middleware(['auth','prevent-back-history','checkstatus'])->group(function (){

    Route::get('front/order/request',[HomeController::class,'orderRequest'])->name('front.order.request');
    Route::get('/invoice/{id}', [HomeController::class, 'seeInvoice'])->name('front.request.order.invoice');
    Route::get('print/{id}',[HomeController::class, 'invoicePrint'])->name('invoice-print');
    Route::get('/pay-now/{id}', [HomeController::class, 'payNow'])->name('pay.now');
    Route::get('front/orders',[HomeController::class,'orders'])->name('front.orders');
    Route::get('front/order/{id}', [HomeController::class, 'seeDetails'])->name('front.order.details');

    Route::get('front/rfq',[HomeController::class,'rfq'])->name('front.rfq.create');
    Route::post('front/rfq/store',[HomeController::class,'rfq_store'])->name('rfq.store');
    Route::get('front/index',[HomeController::class,'rfq_index'])->name('front.rfq');
    Route::get('rfq/edit/{rfq}',[HomeController::class,'rfq_edit'])->name('rfq.edit');
    Route::get('rfq/destroy/{id}', [HomeController::class, 'rfq_destroy'])->name('rfq.destroy');
    Route::post('rfq/update/{id}', [HomeController::class, 'rfq_update'])->name('front.rfq.update');

    //bid list
    Route::get('front/rfq/bid/{id}', [HomeController::class, 'rfq_bid_list'])->name('front.rfq.bid.list');


    Route::get('front/edit/account/{id}',[HomeController::class,'editAccount'])->name('front.account.edit');
    Route::post('front/update/account/{id}',[HomeController::class,'updateAccount'])->name('front.account.update');


    });

//Localaization
Route::get('locale/{lang}',[LocalizationController::class,'setLang'])->name('set.language');

require __DIR__.'/auth.php';
