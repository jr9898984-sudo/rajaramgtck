<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Entity_controller;
use App\Http\Controllers\FormController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ViewCompany;
use App\Http\Middleware\LoginAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('website_view/header');
});

Route::get('/about-us', function () {
    return view('website_view/header');
});

Route::get('/service', function () {
    return view('website_view/header');
});

Route::get('/contact', function () {
    return view('website_view/header');
});

Route::get('/calender', function () {
    return view('website_view/header');
});

Route::get('/add_branch', function () {
    return view('branch.add_branch');
});

Route::get('/branch_list', function () {
    return view('branch.branch_list');
});

Route::get('/add_Entity', function () {
    return view('entity.add_entity');
});




Route::get('/AddCompany', function () {
    return view('company.companies_name');
});
Route::get('/company_list', function () {
    return view('company.companies_list');
});


Route::get('/update-entity', function () {

    $data['page']="edit_entity";
    return view('admin-main-view')->with($data);

    return view('edit_entity');
});

Route::get('/view-entity', function () {

    $data['page']="company.view_entity";
    return view('admin-main-view')->with($data);

    return view('company.view_entity');
});




Route::get('/admin-login', [LoginController::class,'index'])->name('admin-login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login');

Route::post('/sendDeatils',[FormController::class,'index']);

Route::middleware([LoginAuth::class])->group(function(){

    Route::get('/dashboard', action: [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/companies_list', [ViewCompany::class,'index'])->name('companies_list');
    Route::view('/companies_add', 'companies_add')->name('companies_add');
    Route::resources([
        'company' => CompanyController::class,
        'posts' => CompanyController::class,
    ]);


    Route::resources([
        'company-entity'=>Entity_controller::class,
        'posts'=>Entity_controller::class
    ]);



    Route::get('/add_Entity', function () {
        return view('entity.add_entity');
    });
        Route::post('/add-entity', [Entity_controller::class, 'store'])->name('entities.store');

    // Route::post('/company/store',[CompanyController::class, 'store'])->name ('createCompany');

});
