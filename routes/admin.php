<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();
Auth::routes(['register' => false, 'verify' => false]);

Route::get('/', function () {
    return redirect()->route('login');
});

// Social Login with google and facebook
Route::get('auth/redirect/{provider}', [App\Http\Controllers\Admin\SocialLoginController::class, 'redirectToProvider'])->name('redirectToProvider');
Route::get('auth/callback/{provider}', [App\Http\Controllers\Admin\SocialLoginController::class, 'handleProviderCallback']);

Route::group(['middleware' => ['auth'], 'as' => 'admin.', 'prefix' => 'admin'], function () {
    // Dashboard
    Route::get('dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('default_dashboard');

    // Roles
    Route::resource('role', App\Http\Controllers\Admin\RoleController::class);

    // Pages
    Route::put('page/status/{id}', [App\Http\Controllers\Admin\PageController::class, 'status'])->name('page.status');
    Route::resource('page', App\Http\Controllers\Admin\PageController::class);

    // Blog
    Route::put('blog/status/{id}', [App\Http\Controllers\Admin\BlogController::class, 'status'])->name('blog.status');
    Route::resource('blog', App\Http\Controllers\Admin\BlogController::class);
    Route::get('blog/remove-image/{id}', [App\Http\Controllers\Admin\BlogController::class, 'removeImage'])->name('blog.removeImage');

    // Category
    Route::post('category/update-orders', [App\Http\Controllers\Admin\CategoryController::class, 'updateOrders'])->name('category.update.orders');
    Route::resource('category', App\Http\Controllers\Admin\CategoryController::class);

    // Tags
    Route::put('tag/status/{id}', [App\Http\Controllers\Admin\TagController::class, 'status'])->name('tag.status');
    Route::resource('tag', App\Http\Controllers\Admin\TagController::class);

    // Users
    Route::put('user/status/{id}', [App\Http\Controllers\Admin\UserController::class, 'status'])->name('user.status');
    Route::resource('user', App\Http\Controllers\Admin\UserController::class);
    Route::get('user/remove-image/{id}', [App\Http\Controllers\Admin\UserController::class, 'removeImage'])->name('user.removeImage');

    // User_profile
     Route::get('edit-profile', [App\Http\Controllers\Admin\UserController::class, 'editProfile'])->name('user.edit-profile');
    Route::get('get-states', [App\Http\Controllers\Admin\UserController::class, 'getStates'])->name('user.get-states');
     Route::post('update-profile', [App\Http\Controllers\Admin\UserController::class, 'updateProfile'])->name('user.update-profile');
    Route::post('update-password', [App\Http\Controllers\Admin\UserController::class, 'updatePassword'])->name('user.update-password');

    // landing
    // Route::get('landings', [App\Http\Controllers\Admin\LandingPageController::class, 'index'])->name('landing.index');
    // Route::put('update/landings/{landingPage}', [App\Http\Controllers\Admin\LandingPageController::class, 'update'])->name('landing.update');

    // setting
    Route::get('settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::put('update/settings/{setting}', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('update.settings');

    Route::view('default-dashboard', 'dashboards.default_dashboard')->name('dashboard');
    Route::view('ecommerce-dashboard', 'dashboards.ecommerce_dashboard')->name('ecommerce_dashboard');

    // widgets
    // Route::view('general-widget', 'widgets.general_widget')->name('general_widget');
    // Route::view('chart-widget', 'widgets.chart_widget')->name('chart_widget');

    //page_layout
    Route::view('box-layout', 'page_layouts.box_layout')->name('box_layout');
    Route::view('rtl-layout', 'page_layouts.rtl_layout')->name('rtl_layout');
    Route::view('dark-layout', 'page_layouts.dark_layout')->name('dark_layout');


    // //file manager
     Route::view('file-manager', 'file_manager')->name('file_manager');


    //ecommerce
    // Route::view('add-products', 'ecommerce.add_products')->name('add_products');
    Route::view('products', 'ecommerce.product')->name('product');
     Route::view('product-page', 'ecommerce.product_page')->name('product_page');
     Route::view('list-products', 'ecommerce.list_products')->name('list_products');
    Route::view('cart', 'ecommerce.cart')->name('cart');
     Route::view('checkout', 'ecommerce.checkout')->name('checkout');

    //letter box
    Route::view('letter-box', 'letter_box')->name('letter_box');

    //chat
     Route::view('chat-private', 'chats.chat_private')->name('chat_private');

    //users
     Route::view('profile', 'users.user_profile')->name('user_profile');
     Route::view('edit-profile-user', 'users.edit_profile')->name('edit_profile');
     Route::view('card', 'users.user_cards')->name('user_cards');


    //contacts
     Route::view('contacts', 'contacts')->name('contacts');

    //tasks
     Route::view('task', 'task')->name('task');


     //social_app
    Route::view('social-app', 'social_app')->name('social_app');

    // //to_do
    Route::view('to-do', 'to_do')->name('to_do');


    //forms -> form-control
    Route::view('form-validation', 'forms.form_controls.form_validation')->name('form_validation');
    Route::view('base-input', 'forms.form_controls.base_input')->name('base_input');
    Route::view('radio-checkbox-control', 'forms.form_controls.radio_checkbox_control')->name('radio_checkbox_control');
    Route::view('input-group', 'forms.form_controls.input_group')->name('input_group');

    //Tables -> bootstrap_tables
    Route::view('bootstrap-basic-table', 'tables.bootstrap_tables.bootstrap_basic_table')->name('bootstrap_basic_table');
    Route::view('table-components', 'tables.bootstrap_tables.table_components')->name('table_components');

    //Tables -> data_tables
    Route::view('datatable-basic-init', 'tables.data_tables.datatable_basic_init')->name('datatable_basic_init');

    // //ui_kits
    Route::view('typography', 'ui_kits.typography')->name('typography');
    Route::view('avatars', 'ui_kits.avatars')->name('avatars');
    Route::view('helper-classes', 'ui_kits.helper_classes')->name('helper_classes');
    Route::view('grid', 'ui_kits.grid')->name('grid');
    Route::view('pills-tag', 'ui_kits.tag_pills')->name('tag_pills');
    Route::view('progress-bar', 'ui_kits.progress_bar')->name('progress_bar');
    Route::view('modal', 'ui_kits.modal')->name('modal');
    Route::view('alert', 'ui_kits.alert')->name('alert');
    Route::view('popover', 'ui_kits.popover')->name('popover');
    Route::view('tooltip', 'ui_kits.tooltip')->name('tooltip');
    Route::view('dropdown', 'ui_kits.dropdown')->name('dropdown');
    Route::view('according', 'ui_kits.according')->name('according');
    Route::view('tabs', 'ui_kits.tabs')->name('tabs');
    Route::view('list', 'ui_kits.list')->name('list');


    Route::view('pagination', 'bonus_ui.pagination')->name('pagination');
    Route::view('breadcrumb', 'bonus_ui.breadcrumb')->name('breadcrumb');
    Route::view('basic-card', 'bonus_ui.basic_card')->name('basic_card');
    Route::view('creative-card', 'bonus_ui.creative_card')->name('creative_card');


    // //animation
     Route::view('animate', 'animations.animate')->name('animate');

    //icons
    Route::view('flag-icon', 'icons.flag_icon')->name('flag_icon');
    Route::view('font-awesome', 'icons.font_awesome')->name('font_awesome');
    Route::view('ico-icon', 'icons.ico_icon')->name('ico_icon');
    Route::view('themify-icon', 'icons.themify_icon')->name('themify_icon');
    Route::view('feather-icon', 'icons.feather_icon')->name('feather_icon');
    Route::view('whether-icon', 'icons.whether_icon')->name('whether_icon');

    //buttons
    Route::view('buttons', 'buttons.buttons')->name('buttons');
    Route::view('flat-buttons', 'buttons.buttons_flat')->name('buttons_flat');
    Route::view('edge-buttons', 'buttons.buttons_edge')->name('buttons_edge');
    Route::view('raised-button', 'buttons.raised_button')->name('raised_button');
    Route::view('button-group', 'buttons.button_group')->name('button_group');

    //charts
    // Route::view('echarts', 'charts.echarts')->name('echarts');
    // Route::view('chart-apex', 'charts.chart_apex')->name('chart_apex');
    // Route::view('chart-google', 'charts.chart_google')->name('chart_google');
    // Route::view('chart-sparkline', 'charts.chart_sparkline')->name('chart_sparkline');
    // Route::view('chart-flot', 'charts.chart_flot')->name('chart_flot');
    // Route::view('chart-knob', 'charts.chart_knob')->name('chart_knob');
    // Route::view('chart-morris', 'charts.chart_morris')->name('chart_morris');
    // Route::view('chartjs', 'charts.chartjs')->name('chartjs');
    // Route::view('chartist', 'charts.chartist')->name('chartist');
    // Route::view('chart-peity', 'charts.chart_peity')->name('chart_peity');

    //sample-page
    Route::view('sample-page', 'sample_page')->name('sample_page');



    // Starter kit


    Route::view('error-404', 'others.error_pages.error_404')->name('error_404');

    //others -> authentication
    Route::view('login', 'others.authentication.login')->name('login');
    Route::view('sign-up', 'others.authentication.sign_up')->name('sign_up');
    Route::view('forget-password', 'others.authentication.forget_password')->name('forget_password');
    Route::view('reset-password', 'others.authentication.reset_password')->name('reset_password');
   

    //blog
    Route::view('single-grids', 'blog.blog_grids')->name('blog_grids');
    Route::view('details-blog', 'blog.blog')->name('blog_details');
    Route::view('add-post', 'blog.add_post')->name('add_post');


    //job_search
    Route::view('job-cards-view', 'job_search.job_cards_view')->name('job_cards_view');


    //knowledgebase
    Route::view('knowledgebase', 'knowledgebase')->name('knowledgebase');

    //support_ticket
    Route::view('support-ticket', 'support_ticket')->name('support_ticket');
});

// Refresh Data
Route::get('/refresh-data', function () {
    Artisan::call('lagos:refresh');
    return back();
});
