<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Entity_controller;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ViewCompany;
use App\Http\Controllers\StateController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ZoneController;
use App\Http\Middleware\LoginAuth;
use App\Models\BranchEntity;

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





Route::get('/admin-login', [LoginController::class, 'index'])->name('admin-login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login');

Route::post('/sendDeatils', [FormController::class, 'index']);

Route::middleware([LoginAuth::class])->group(function () {

    Route::get('/dashboard', action: [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/companies_list', [ViewCompany::class, 'index'])->name('companies_list');
    Route::view('/companies_add', 'companies_add')->name('companies_add');
    // Route::view('/companies_add', 'companies_add')->name('companies_add');

    Route::get('/update-entity', function () {

        $data['page'] = "edit_entity";
        return view('admin-main-view')->with($data);
    });



    Route::post('/check-data', [companyController::class, 'check'])->name('check.data');






    Route::resources([
        'company' => CompanyController::class,
        'posts' => CompanyController::class,
        'put'=>CompanyController::class
    ]);
    Route::resources([
        'branch' => BranchController::class,
        'posts' => BranchController::class

    ]);
    Route::resources([
        'entity' => entity_controller::class,
        'posts' => entity_controller::class,

    ]);
    Route::post('/check-shortcode', [CompanyController::class, 'checkShortcode'])->name('check.shortcode');


    Route::resources([
        'company-entity' => Entity_controller::class,
        'posts' => Entity_controller::class
    ]);
    // Route::resources([
    //     'employees' => employee_controller::class,
    //     'posts' => Employee_controller::class
    // ]);
    Route::get('/branch', function () {

        $data['page'] = "branch.add_branch";
        return view('admin-main-view')->with($data);

    });


    // Route::get('/add-Employees', function () {

    //     $data['page'] = "employees.add_employees";
    //     return view('admin-main-view')->with($data);

    // });
    Route::get('/add-branch', function () {

        $data['page'] = "branch.view_branch";
        return view('admin-main-view')->with($data);

    });

    Route::get('/branch-list', function () {

        $data['page'] = "branch.branch-list";
        return view('admin-main-view')->with($data);

    });



   

    Route::get('/add-entity', [Entity_controller::class, 'create'])->name('add-entity');
    Route::get('/add-entity', [Entity_controller::class, 'create'])->name('add-entity');

    Route::get('/view-entity', [Entity_controller::class, 'view'])->name('view-entity');

    Route::get('/add-branch', [BranchController::class, 'create'])->name('add-branch');
    Route::get('/view-branch', [BranchController::class, 'view'])->name('view-branch');
    Route::get('/get-all-company-entity', [BranchController::class, 'getCompanyEntities']);
    Route::get('/company-entity{company_name}', [BranchController::class, 'index'])->name('company-entity');



    Route::get('/branch', [BranchController::class, 'index'])->name('branch');
    Route::post('/branch', [BranchController::class, 'store'])->name('branch.store');




    Route::resources([
        'branch-entity' => BranchController::class,
        'posts' => BranchController::class
    ]);


    Route::get('/get-company-entities/{company_id}', [Entity_controller::class, 'getCompanyEntities']);


    // Route::post('/company/store',[CompanyController::class, 'store'])->name ('createCompany');

});



 // Route::get('/add-Employees', [EmployeeController::class, 'create'])->name('add_Employees');
 Route::get('/employee-details', [EmployeeController::class, 'edit'])->name('employee-details');
 Route::get('/add-employee', [EmployeeController::class, 'create'])->name('add-employee');
 Route::get('/employee/all-details', [EmployeeController::class, 'index'])->name('employee.all-details');



Route::get('/get-all-company-entities', [EmployeeController::class, 'getAllEntities']);


Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create'); // Route to show the form for creating a new employee

Route::post('/employees/store', [EmployeeController::class, 'store'])->name('employees.store'); // Route to store the new employee data
// Personal Details
Route::get('/personal-detail', [EmployeeController::class, 'personal'])->name('personal-detail');

// Contact Details
Route::get('/contact-detail', [EmployeeController::class, 'contact'])->name('contact-detail');

// Address Details
Route::get('/address-detail', [EmployeeController::class, 'address'])->name('address-detail');

// Identification Information
Route::get('/identity-info', [EmployeeController::class, 'identity'])->name('identity-info');

// Job Details
Route::get('/job-info', [EmployeeController::class, 'job'])->name('job-info');

// Bank Information
Route::get('/bank-info', [EmployeeController::class, 'bank'])->name('bank-info');


Route::post('/store-personal-info', [EmployeeController::class, 'storePersonalInfo'])->name('storePersonalInfo');

// Contact Details
Route::post('/store-contact-info', [EmployeeController::class, 'storeContactInfo'])->name('storeContactInfo');

// Address Details
Route::post('/store-address', [EmployeeController::class, 'storeAddress'])->name('storeAddress');

// Identification Information
Route::post('/store-identity-info', [EmployeeController::class, 'storeIdentityInfo'])->name('storeIdentityInfo');

// Job Details
Route::post('/store-job-info', [EmployeeController::class, 'storeJobInfo'])->name('storeJobInfo');

// Bank Information
Route::post('/store-bank-info', [EmployeeController::class, 'storeBankInfo'])->name('storeBankInfo');

// Route::get('/get-all-companies', [Entity_controller::class, 'getAllCompany']);



Route::resource('states', StateController::class);
Route::resource('cities', CityController::class);
Route::resource('zones', ZoneController::class);
Route::get('/get-cities/{state_id}', [BranchController::class, 'getCities']);
