<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Frontend\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\InstallController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [FrontendController::class, 'homepage'])->name('home');
Route::get('/listings/{view}', [FrontendController::class, 'listings'])->name('listings');
Route::get('/listing-details/{id}/{slug}', [FrontendController::class, 'listing_details'])->name('listing-details');
Route::get('/listing-filter', [FrontendController::class, 'listing_filter'])->name('listings-filter');
Route::get('/agent-details/{id}/{slug}', [FrontendController::class, 'agent_details'])->name('agent-details');

// map view
Route::get('/map-view', [FrontendController::class, 'map_view'])->name('map-view');

// subscribe to this page
Route::post('/subscribe', [FrontendController::class, 'subscribe'])->name('subscribe');
// add zoom link
Route::get('/zoom-link/{id}/{page}', [FrontendController::class, 'zoom_link'])->name('zoom-link');
Route::post('/zoom-link-post/{id}', [FrontendController::class, 'zoom_link_post'])->name('zoom-link-post');


// home page filter
Route::get('home-page-filter', [FrontendController::class, 'home_filter'])->name('home-page-filter');
Route::get('/new-cars', [FrontendController::class, 'new_cars'])->name('new-cars');
Route::get('/used-cars', [FrontendController::class, 'used_cars'])->name('used-cars');

// contact agent
Route::post('contact-agent', [FrontendController::class, 'contact_agent'])->name('contact-agent');

// appointment day to time filter
Route::get('appointment-day-time', [FrontendController::class, 'appointment_day_time'])->name('appointment-day-time');
Route::post('booking-appointment', [FrontendController::class, 'booking_appointment'])->name('booking-appointment');

Route::prefix('admin')->middleware('auth', 'admin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('admin/dashboard');  
    
    Route::get('admin-contact-agent/{id}', [AdminController::class, 'admin_contact_agent'])->name('admin-contact-agent');  
    Route::post('admin-contact-agent-post', [AdminController::class, 'admin_contact_agent_post'])->name('admin-contact-agent-post');  
});
Route::prefix('customer')->middleware('auth', 'customer', 'subscription')->group(function () {
    Route::controller(CustomerController::class)->group(function () {
        Route::get('create-listing', 'create_listing')->name('create-listing');
        Route::get('edit-listing/{id}', 'edit_listing')->name('edit-listing');
        Route::post('update-listing/{id}', 'update_listing')->name('update-listing');
        Route::get('schedules', 'appointment_schedules')->name('schedules');
        Route::get('create-schedule', 'create_schedule')->name('create-schedule');
        Route::post('schedule-post', 'schedule_post')->name('schedule-post');
        Route::get('edit-schedule/{id}', 'edit_schedule')->name('edit-schedule');
        Route::post('edit-schedule-post{id}', 'edit_schedule_post')->name('edit-schedule-post');
        Route::get('remove-schedule/{id}', 'remove_schedule')->name('remove-schedule');
        Route::get('change-status/{id}', 'change_status')->name('change-status');
        // listing features
        Route::get('add-feature/{id}', 'add_feature')->name('add-feature');
        Route::post('create-feature', 'create_feature')->name('create-feature');
        Route::get('delete-feature/{id}/{param1}', 'delete_feature')->name('delete-feature');
        Route::get('edit-feature/{id}', 'edit_feature')->name('edit-feature');
        Route::post('update-feature/{id}', 'update_feature')->name('update-feature');
        Route::get('sub-feature/{id}/{listing_id}', 'sub_feature')->name('sub-feature');
        Route::post('create-sub-feature/{id}', 'create_sub_feature')->name('create-sub-feature');
        // listing specification
        Route::get('add-specification/{id}', 'add_specification')->name('add-specification');
        Route::post('create-specification', 'create_specification')->name('create-specification');
        Route::get('edit-specification/{id}', 'edit_specification')->name('edit-specification');
        Route::post('update-specification/{id}', 'update_specification')->name('update-specification');
        Route::get('delete-specification/{id}/{param1}', 'delete_specification')->name('delete-specification');
        Route::get('sub-specification/{id}/{listing_id}', 'sub_specification')->name('sub-specification');
        Route::post('create-sub-specification/{id}', 'create_sub_specification')->name('create-sub-specification');
        // listing image
        Route::get('listing-image-delete/{id}/{image}', 'listing_image_delete')->name('listing-image-delete');
        Route::get('listing-active/{id}/{action}', 'listing_active')->name('listing-active');
        Route::get('listing-filter', 'listing_filter')->name('listing-filter');
        Route::get('remove-listing/{id}', 'remove_listing')->name('remove-listing');

        // cancel subscription
        Route::get('cancel-subscription/{id}', 'cancel_subscription')->name('cancel-subscription');
        Route::get('cancel-modal/{id}', 'cancel_modal')->name('cancel-modal');
    });

});

Route::prefix('customer')->middleware('auth', 'customer')->group(function () {
    Route::get('account', [DashboardController::class, 'user_dashboard'])->name('customer/account');
    Route::controller(CustomerController::class)->group(function () {
        Route::get('my-listings', 'my_listings')->name('my-listings');

        Route::post('profile-update/{param1}', 'profile_update')->name('profile-update');
        Route::get('wishlist', 'wishlist_list')->name('wishlist');
        Route::get('toggle-wishlist/{id}', 'wishlist_toggle')->name('toggle-wishlist');
        Route::get('delete-wishlist/{id}', 'delete_wishlist')->name('delete-wishlist');
        // messages route
        Route::get('customer-contact-list', 'customer_contact_list')->name('customer-contact-list');
        Route::get('agent-contact-list', 'agent_contact_list')->name('agent-contact-list');
        Route::get('contact-agent-modal/{client_id}/{agent_id}', 'contact_agent_modal')->name('contact-agent-modal');
        Route::get('remove-contact/{id}', 'remove_contact')->name('remove-contact');
        Route::get('contact-reply/{client_id}', 'contact_reply')->name('contact-reply');
        Route::post('email-reply/{id}', 'email_reply')->name('email-reply');

        // appointments schedules
        Route::get('appointments/{user}', 'appointment_list')->name('appointments');
        Route::get('delete-appointment/{id}', 'delete_appointment')->name('delete-appointment');
        Route::get('following-agents', 'following_agent_list')->name('following-agents');
        Route::get('follow-agent/{id}', 'follow_agent')->name('follow-agent');
        Route::get('become-an-agent', 'become_an_agent')->name('become-an-agent');

        // subscription
        Route::get('subscription', 'subscription')->name('customer.subscription');

        Route::post('post-listing', 'post_listing')->name('post-listing');
        Route::get('countryWiseState/{id}', 'get_state')->name('countryWiseState');
        Route::get('stateWiseCity/{id}', 'stateWiseCity')->name('stateWiseCity');

        Route::get('review/{action}/{agent_id}/{review_id}', 'review')->name('review');
        Route::post('post-rating', 'post_rating')->name('post-rating');
        Route::get('edit-review/{id}/{star}', 'edit_review')->name('edit-review');
        Route::post('update-review/{id}', 'update_review')->name('update-review');

    });
});

// agent routes
Route::prefix('agent')->middleware('auth', 'customer')->group(function () {
  
    Route::get('dashboard', [DashboardController::class, 'user_dashboard'])->name('admin/dashboard');    
});


Route::prefix('admin')->controller(AdminController::class)->middleware('auth', 'admin')->group(function () {
    //Admin blog category
    Route::get('blog_category/list', 'blogCategoryList')->name('admin.blog_Category.list');
    Route::get('blog_category/create', 'createBlogCategory')->name('admin.create.blog_category');
    Route::post('blog_category_add', 'blogCategoryCreate')->name('admin.blog_category.create');
    Route::get('blog_category/edit/{id}', 'editBlogCategory')->name('admin.blog_category.edit');
    Route::post('blog_category/update/{id}', 'blogCategoryUpdate')->name('admin.blog_category.update');
    Route::get('blog_category/delete/{id}', 'blogCategoryDelete')->name('admin.blog_category.delete');
    
    //Admin blogs
    Route::get('blogs', 'blogList')->name('admin.blogs');
    Route::get('blogs/create', 'createBlogs')->name('admin.create.blogs');
    Route::post('blogs/add', 'blogsCreate')->name('admin.blogs.create');
    Route::get('blogs/edit/{id}', 'editBlog')->name('admin.blog.edit');
    Route::post('blog_edit/update/{id}', 'blogUpdate')->name('admin.blog.update');
    Route::get('blog_status/update/{id}/{status}', 'blogStatusUpdate')->name('admin.blog_status.update');
    Route::get('admin/blogs/delete/{id}', 'blogDelete')->name('admin.blog.delete');

    //State
    Route::get('states/add/modal', 'AddStatesModal')->name('admin.AddStatesModal');
    Route::post('states/add/modal/post', 'AddStatesModalPost')->name('admin.AddStatesModalPost');
    Route::get('states/edit/modal/{id}', 'EditStatesModal')->name('admin.EditStatesModal');
    Route::post('states/edit/modal/post', 'EditStatesModalPost')->name('admin.EditStatesModalPost');
    Route::get('states/delete/{id}', 'DeleteState')->name('admin.DeleteState');

    //city
    Route::get('cities/list', 'ListOfCities')->name('admin.cities');
    Route::get('cities/add/modal', 'AddCitiesModal')->name('admin.AddCitiesModal');
    Route::post('cities/add/modal/post', 'AddCitiesModalPost')->name('admin.AddCitiesModalPost');
    Route::get('cities/edit/modal/{id}', 'EditCitiesModal')->name('admin.EditCitiesModal');
    Route::post('cities/edit/modal/post', 'EditCitiesModalPost')->name('admin.EditCitiesModalPost');
    Route::get('cities/delete/{id}', 'DeleteCities')->name('admin.DeleteCities');
    Route::get('get_state/by_country',  'get_state_by_country')->name('get_state_by_country');

    // User - customer
    Route::get('customer', 'customerList')->name('admin.customer_list');
    Route::get('customer/create_modal', 'createCustomerModal')->name('admin.customer.open_modal');
    Route::post('customer/create', 'adminCustomerCreate')->name('admin.customer.create');
    Route::get('customer/edit_modal/{id}', 'editCustomerModal')->name('admin.customer.open_edit_modal');
    Route::post('customer/{id}', 'customerUpdate')->name('admin.customer.update');
    Route::get('customer/delete/{id}', 'adminCustomerDelete')->name('admin.customer.delete');
    Route::get('customer/to/agent/{id}', 'adminCustomerToAgent')->name('admin.customer.to.agent');
    Route::get('customer/pdf', 'customerPdfGenerate')->name('admin.customerPdfGenerate');

    // Admin Archive To User
    Route::get('customer/archive/{id}', 'adminCustomerArchive')->name('admin.customer.archive');
    Route::get('customer/activeUser/{id}', 'activateUser')->name('admin.customer.activeUser');

    // User - agent
    Route::get('agent', 'agentList')->name('admin.agent_list');
    Route::get('agent/edit_modal/{id}', 'editAgentModal')->name('admin.agent.edit_modal');
    Route::post('agent/{id}', 'agentUpdate')->name('admin.agent.update');
    Route::get('agent/delete/{id}', 'adminAgentDelete')->name('admin.agent.delete');
    Route::get('agent/ban/{id}', 'adminAgentBan')->name('admin.agent.ban');
    Route::get('agent/unban/{id}', 'adminAgentUnban')->name('admin.agent.unban');
    Route::get('agent/pdf', 'agentPdfGenerate')->name('admin.agentPdfGenerate');

    //SEO settings
    Route::get('settings/seo/{route?}', 'seoSettings')->name('admin.seo_settings');
    Route::any('seo/update/{route}', 'seoUpdate')->name('admin.seo.update');

    //Smtp settings routes
    Route::get('settings/smtp', 'smtpSettings')->name('admin.smtp_settings');
    Route::post('smtp/update', 'smtpUpdate')->name('admin.smtp.update');
    //System settings
    Route::get('settings/system', 'systemSettings')->name('admin.system_settings');
    Route::post('system/update', 'systemUpdate')->name('admin.system.update');
    // language setting
    Route::get('/language', 'language_setting_page')->name('admin/language'); // language setting page view
    Route::get('/create/language', 'create_language')->name('create/language'); // view create new language page
    Route::post('/store/language',  'store')->name('store/language'); // store/save new language
    Route::get('/edit/language/{name}',  'edit_language')->name('edit/language'); // edit language page view
    Route::post('/update/language/{name}',  'update_language')->name('update/language'); // update language
    Route::get('/edit/phrase/{name}',  'edit_phrase')->name('edit/phrase'); // edit language phrase page view
    Route::post('/update/phrase/',  'update_phrase')->name('update/phrase'); // update language phrase
    Route::get('/delete/language/{name}',  'delete_language')->name('delete/language'); // delete language

    //Package routes
    Route::get('package', 'adminPackage')->name('admin.package');
    Route::get('package/create', 'createPackage')->name('admin.create.package');
    Route::post('package_add', 'packageCreate')->name('admin.package.create');
    Route::get('package/{id}', 'editPackage')->name('admin.edit.package');
    Route::post('package/{id}', 'packageUpdate')->name('admin.package.update');

    // contact route
    Route::get('contact', 'contact_list')->name('admin.contact');
    Route::get('delete-contact/{id}', 'delete_contact')->name('admin.delete.contact');

    // listings 
    Route::get('listing-element', 'ListingType')->name('admin.listing.type');
    Route::get('listings', 'listings')->name('admin.listings');

    //Admin Contact settings
    Route::get('contact/settings', 'contactSettings')->name('admin.contact.settings');
    Route::post('contact/settings/update', 'contactSettingsUpdate')->name('admin.contact_settings.update');

    //FAQ
    Route::get('settings/faq', 'faqViews')->name('admin.faq_views');
    Route::get('settings/faq_add', 'faqAdd')->name('admin.faq_add');
    Route::post('settings/faq_create', 'faqCreate')->name('admin.faq_create');
    Route::get('settings/faq_edit/{id}', 'faqEdit')->name('admin.faq_edit');
    Route::post('settings/faq_update/{id}', 'faqUpdate')->name('admin.faq_update');
    Route::get('settings/faq/delete/{id}', 'faqDelete')->name('admin.faq.delete');

    
    //Website settings
    Route::get('settings/website', 'websiteSettings')->name('admin.website_settings');
    Route::post('website/update', 'websiteUpdate')->name('admin.website.update');
    Route::post('real_estate/update', 'realEstateUpdate')->name('admin.real_estate.update');
    Route::post('website/bannar/add', 'bannarImageAdd')->name('admin.website_bannar.add');
    Route::post('website/video-img', 'videoImageAdd')->name('admin.video_image');
    Route::post('website/logo/add', 'logoImageAdd')->name('admin.website_logo.add');

    Route::post('brand-logo', 'brand_logo')->name('brand-logo');
    Route::get('delete-logo', 'delete_logo')->name('delete-logo');

    // Route::get('add-car-type', 'add_listing_type')->name('admin.listing.type');
    Route::post('post-listing-element/{param1}', 'post_listing_element')->name('post-listing-element');
    Route::get('delete-element/{id}/{param1}', 'delete_element')->name('admin.deleteElement');
    Route::get('edit_element/{id}', 'edit_element')->name('admin.Editelement');
    Route::post('post-update-element/{id}/{param1}', 'update_element')->name('post-update-element');

});

Route::controller(FrontendController::class)->group(function () {

    // contact page
    Route::get('pricing', 'pricing')->name('pricing');

    // contact page
    Route::get('contact', 'contact')->name('contact');
    Route::post('contact-massage', 'contact_massage')->name('contact-massage');
    
    // blog page
    Route::get('blogs', 'blogs')->name('blogs');
    Route::get('blog-details/{id}', 'blog_details')->name('blog-details');
    Route::get('search-blog', 'search_blog')->name('search-blog');
    Route::get('blog-category/{id}/{name}', 'blog_category')->name('blog-category');


    //Blog route
    Route::get('blog', 'blogList')->name('blogGrid');
    Route::get('blog_post/{slug}/{id}', 'blogDetails')->name('blogDetails');
});

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');

    return 'Application cache cleared';
});

Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'storage linked successfully';
});


//Installation routes
Route::controller(InstallController::class)->group(function () {

    Route::get('/', 'index');
    Route::get('install/step0', 'step0')->name('step0');
    Route::get('install/step1', 'step1')->name('step1');
    Route::get('install/step2', 'step2')->name('step2');
    Route::any('install/step3', 'step3')->name('step3');
    Route::get('install/step4', 'step4')->name('step4');
    Route::get('install/step4/{confirm_import}', 'confirmImport')->name('step4.confirm_import');
    Route::get('install/install', 'confirmInstall')->name('confirm_install');
    Route::post('install/validate', 'validatePurchaseCode')->name('install.validate');
    Route::any('install/finalizing_setup', 'finalizingSetup')->name('finalizing_setup');
    Route::get('install/success', 'success')->name('success');

});
//Installation routes





require __DIR__.'/auth.php';
