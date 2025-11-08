<?php
use App\Http\Controllers\AdvanceAmountController;
use App\Http\Controllers\AllPdfGenerateController;
use App\Http\Controllers\AttendanceRecordController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BloodGroupController;
use App\Http\Controllers\CommanController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanyWiseFormController;
use App\Http\Controllers\CompanyWiseRegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\Entity_controller;
use App\Http\Controllers\EmpContactInfoController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PolicyGroupController;
use App\Http\Controllers\ViewCompany;
use App\Http\Controllers\StateController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CompanyWiseBulkUploadController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ZoneController;
use App\Http\Controllers\CompanyTypeController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\ContentRegisterController;
use App\Http\Controllers\BusinessCategoryController;
use App\Http\Controllers\CompanyHolidaysController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\MasterHolidaysController;
use App\Http\Controllers\PayRegisterController;
use App\Http\Controllers\FormTpayrollController;
use App\Http\Controllers\ChildLabourController;
use App\Http\Controllers\ContractLabourController;
use App\Http\Controllers\EmployeeStatusController;
use App\Http\Controllers\WorkmenForm1Controller;
use App\Http\Controllers\CompanyHierarchyController;
use App\Http\Controllers\GeographicEntityController;
use App\Http\Controllers\AccidentController;
use App\Http\Controllers\LeavePolicyController;
use App\Http\Controllers\TnPayRegisterPdfFormController;
use App\Http\Controllers\EmployeesUploadController;
use App\Http\Controllers\AllPdfGenrationForms;
use App\Http\Controllers\LeaveRegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\EntityDocController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DirectorController;
use App\Http\Controllers\EaseCompliancePdfController;
use App\Http\Controllers\EaseOfComplianceLWFController;
use App\Http\Controllers\Format1Controller;
use App\Http\Controllers\Format2Controller;
use App\Http\Controllers\Format3Controller;
use App\Http\Controllers\Format4Controller;
use App\Http\Controllers\FormatController;
use App\Http\Controllers\Form10Controller;
use App\Http\Controllers\Form11Controller;
use App\Http\Controllers\Form6Controller;
use App\Http\Controllers\Form7Controller;
use App\Http\Controllers\Form8Controller;
use App\Http\Controllers\Form9Controller;
use App\Http\Controllers\FormateController;
use App\Http\Controllers\FormTAttendanceController;
use App\Http\Controllers\FormUController;
use App\Http\Controllers\GreetingMailsController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\HolidaysController;
use App\Http\Controllers\leave_management;
use App\Http\Controllers\leavemanagementController;
use App\Http\Controllers\LeaveTypesController;
use App\Http\Controllers\maternitybenefit_controller;
use App\Http\Controllers\MaternitybenefitController;
use App\Http\Controllers\MonthlyAttendanceController;
use App\Http\Controllers\NewNotificationSkilledController;
use App\Http\Controllers\taxbenefitsController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayrollUploadFileController;
use App\Http\Controllers\SalaryComponentController;
use App\Http\Controllers\SuspensionController;
use App\Http\Controllers\TNAttendancePdfFormController;
use App\Http\Controllers\FormXLeaveRegisterPdfFormController;
use App\Http\Controllers\TnFormBLwfPdfFormController;
use App\Http\Controllers\formOverTimeRegisterPdfFormController;
use App\Http\Controllers\StateWiseFormsController;
use App\Http\Controllers\TnChildLabourRegisterPdfFormController;
use App\Http\Controllers\TnSuspensionPdfFormController;
use App\Http\Controllers\TnLwfQuarterlyFormCPdfFormController;
use App\Http\Controllers\TnLwfFormBGranarayPdfFormController;
use App\Http\Controllers\TnMaternityFormAPdfFormController;
use App\Http\Controllers\TnNfHolidayFormPdfFormController;
use App\Http\Controllers\TnRegisterEmpPdfFormController;
use App\Http\Controllers\TnWorkMenPdfFormController;
use App\Http\Controllers\TnLwfFormBGranarayHalfPdfFormController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\S3FileUploadController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PayRegReportController;
use App\Http\Controllers\CompanyContentRegisterController;
use App\Http\Controllers\BulkReportMailController;
use App\Http\Controllers\UnpaidAccumulationController;
use App\Http\Controllers\UploadFileController;
use App\Http\Controllers\FileUploadSaveDataS3Controller;
use App\Http\Controllers\NilRegisterController;
use App\Http\Controllers\StateWiseRegisterOptionController;
use App\Http\Controllers\BranchAttendanceByMonthController;
use App\Http\Controllers\AttendanceByEmployeeController;
use App\Http\Controllers\PayrollByEmployeeController;
use App\Http\Controllers\PayrollByMonthController;
use App\Http\Controllers\StateWiseFormDownloadController;



use App\Http\Controllers\WebsiteController;
use App\Http\Middleware\LoginAuth;
use App\Models\BranchEntity;
use App\Models\BussinessCategory;
use App\Models\CompanyType;
use App\Models\CompanyWiseForm;
use App\Models\LeaveType;
use App\Models\LeaveTypes;
use App\Models\ServiceType;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MismatchedEmployeeExport;
use App\Mail\MyTestEmail;
use App\Http\Controllers\MonthwiseBulkDownloadController;
use App\Http\Controllers\AssignBranchLeaveController;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Support\Facades\Storage;
Route::get('/test-s3-upload', function () {
    $testContent = 'This is a test file.';

    // ✅ Do not use 'public' as ACL — it causes AccessDenied if public ACLs are blocked
    $uploaded = Storage::disk('s3')->put('test-folder/test.txt', $testContent);

    if ($uploaded) {
        // Some S3 drivers may not support url(); provide object key confirmation instead.
        return '✅ Uploaded successfully to test-folder/test.txt';
    }

    return '❌ Upload failed';
});
// use App\Jobs\ProcessStateFormsJob;

// Route::get('/test-job', function () {
//     $companyId = 1;
//     $entityId = 1;
//     $branchId = 1;
//     $month = '06';
//     $year = '2025';
//     $stateId = 1;
//     $userId = 1; // Make sure this user exists in your DB

//     ProcessStateFormsJob::dispatch(
//         $companyId, $entityId, $branchId, $month, $year, $stateId, $userId
//     );

//     return '✅ Job dispatched successfully.';
// });

Route::get('/testroute', function () {

    $name = "greentickhr";
    Mail::to('n.raju@greentickhr.com')->send(new MyTestEmail($name));
});

// Route::get('/', function () {
//     return view('website_view/header');
// });
Route::get('/website', function () {
    return view('website.content_page');
});
Route::get('/send-email', function () {
    return view('website.mail');
});
Route::get('/aboutUs', function () {
    return view('website.about_us_page');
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





Route::get('/', [LoginController::class, 'index'])->name('admin-login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login');

Route::get('/change-password', [\App\Http\Controllers\PasswordController::class, 'showChangeForm'])->name('password.change');
Route::post('/change-password', [\App\Http\Controllers\PasswordController::class, 'update'])->name('password.change.update');
Route::post('/sendDeatils', [FormController::class, 'index']);

Route::middleware([LoginAuth::class])->group(function () {
    Route::get('/logout', [DashboardController::class, 'logout']);

    Route::get('/dashboard', action: [DashboardController::class, 'index'])->name('dashboard');


    Route::get('/update-entity', function () {

        $data['page'] = "edit_entity";
        return view('admin-main-view')->with($data);
    });



    // View Features for a branch
    Route::get('/view-features/{branchId}', [App\Http\Controllers\ViewFeaturesController::class, 'show'])->name('view-features');


    Route::resources([
        'companies' => CompanyController::class,
        'posts' => CompanyController::class,


    ]);



    Route::resources([
        'company-entity' => Entity_controller::class,
        'posts' => Entity_controller::class
    ]);

    Route::resources([
        'branch' => BranchController::class,
        'posts' => BranchController::class

    ]);

    Route::resources([
        'employee' => EmployeeController::class,
        'posts' => EmployeeController::class
    ]);



    Route::get('/branch-list', function () {

        $data['page'] = "branch.branch-list";
        return view('admin-main-view')->with($data);

    });




    Route::get('/employee-details', [EmployeeController::class, 'edit'])->name('employee-details');
    Route::get('/add-employee', [EmployeeController::class, 'create'])->name('add-employee');


    Route::get('/add-entity', [Entity_controller::class, 'create'])->name('add-entity');
    Route::get('/add-entity', [Entity_controller::class, 'create'])->name('add-entity');
    Route::get('/upload-entity', [Entity_controller::class, 'showUploadForm'])->name('upload-entity');
    Route::get('/upload-branch', [BranchController::class, 'showUploadForm'])->name('upload-branch');
    // Route::get('/view-entity', [Entity_controller::class, 'showCompanyEntity']);
    Route::get('/view-entity/{id}', [Entity_controller::class, 'showCompanyEntity'])->name('view_entity');
    // Route::get('/view_entity/{id}', [Entity_controller::class, 'showCompanyEntity'])->name('company.entity.details');
    Route::get('/download-pancard/{pan}', [EntityDocController::class, 'downloadEntityPanDocument'])->name('downloadEntityPan');
    Route::get('/download-pf/{pf_code_number}', [EntityDocController::class, 'downloadEntityPfDocument'])->name('downloadEntityPf');
    Route::get('/download-esic/{esic_number}', [EntityDocController::class, 'downloadEntityEsicDocument'])->name('downloadEntityEsic');
    Route::get('/download-gst-document/{gst_number}', [EntityDocController::class, 'downloadEntityGstDocument'])->name('downloadEntityGst');
    Route::get('/download-incorporation/{entity_name}', [EntityDocController::class, 'downloadEntityIncorporationDocument'])->name('downloadEntityIncorporationDocument');
    Route::get('/download-education/{education_id}', [PaymentController::class, 'downloadEducationFile'])->name('downloadEducationFile');
    Route::get('/download-pt-document/{pt_number}', [EntityDocController::class, 'downloadBranchPtDocument'])->name('downloadBranchPt');
    Route::get('/download-lwf-document/{lwf_number}', [EntityDocController::class, 'downloadBranchLwfDocument'])->name('downloadBranchLwf');
    Route::get('/download-se-document/{registration_date}', [EntityDocController::class, 'downloadBranchSeDocument'])->name('downloadBranchSe');


    Route::get('/mail', function () {
        return view('website.mail');
    })->name('mail');
    Route::post('/mail', [WebsiteController::class, 'submit'])->name('mail.submit');

    // Route::get('/all-pay-register-list', [PayRegisterController::class, 'allshowPayRegdata'])->name('all-show-PayReg-data');

    // Display the file upload form
    Route::get('/pay-register', [PayRegisterController::class, 'showPayRegForm'])->name('pay-register-list');
    Route::get('/monthly-pay-register', [PayRegisterController::class, 'showmonthlyPayRegForm'])->name('file-display_view');

    Route::get('/unpaid-view-all-employee', [UnpaidAccumulationController::class, 'showunpaidForm'])->name('unpaid-accumulations-list');

    Route::post('/pay-register-store', [PayRegisterController::class, 'storeHolidays'])->name('storePayRegister');

    Route::get('/download-payreg-sample', [FileUploadController::class, 'downloadPayregSample']);

    // Payroll analytical views
    Route::get('/payroll-by-employee', [PayrollByEmployeeController::class, 'index'])->name('payroll-by-employee.index');
    Route::get('/payroll-by-month', [PayrollByMonthController::class, 'index'])->name('payroll-by-month.index');
    Route::get('/download-attendancereg-sample', [FileUploadController::class, 'downloadAttendanceregSample']);

    Route::get('/salary/edit', [PayRegisterController::class, 'edit'])->name('salary.edit');
    Route::get('unpaid_accumulation_edit', [UnpaidAccumulationController::class, 'edit'])->name('unpaid_accumulation.edit');

    Route::put('/salary/update', [PayRegisterController::class, 'update'])->name('salary.update');
    Route::put('unpaid_accmulation_update', [UnpaidAccumulationController::class, 'update'])->name('unpaid.update');


    Route::get('/salary', [PayRegisterController::class, 'showPayRegForm'])->name('salary.showPayRegForm');


    // Handle the file upload
    Route::post('/pay-register', [PayRegisterController::class, 'uploadFile'])->name('file.upload');

    // Route for deleting a master holiday
    Route::get('/delete-pay-register/{pay_reg_id}', [PayRegisterController::class, 'deactivateHoliday'])->name('deletePayRegister');

    //  Route::get('/getEmployeeDetails/{payRegId}', [PayRegisterController::class, 'getEmployeeDetails']);
    // Route::get('/get-employee-details-branch/{payRegId}', [PayRegisterController::class, 'getEmployeeDetailsWithBranch']);

    // Route::post('/upload-file-job', [UploadFileController::class, 'upload'])->name('upload.file.job');

    Route::get('/getEmployeeDetails/{payRegId}', [PayRegisterController::class, 'getEmployeeDetails']);
    Route::get('/getunpaidEmployeeDetails/{unpaid_accumulation_id}', [UnpaidAccumulationController::class, 'getunpaidEmployeeDetails']);


    Route::get('/download-payReg-sample', [PayRegisterController::class, 'downloadSamplePayreg'])->name('downloadSamplePayreg');

    Route::get('/download-unpaid_acc-sample', [UnpaidAccumulationController::class, 'downloadSampleUnpaidAcc'])->name('downloadSampleUnpaidAcc');


    // Route::get('/atten-reg-view-all/{attendanceRegId}', [MonthlyAttendanceController::class, 'attendanceregisterdetails']);
    Route::get('/atten-reg-view-all/{attendanceRegId}', [MonthlyAttendanceController::class, 'attendanceregisterdetails'])->name('atten-reg-view-all');
    Route::get('/download-sample-employee', [MonthlyAttendanceController::class, 'downloadSampleEmployee'])->name('downloadSampleEmployee');


    // Display the file upload form
    Route::get('/master-holidays', [MasterHolidaysController::class, 'showUploadForm'])->name('file-display_view');
    Route::get('/download-sample', [MasterHolidaysController::class, 'downloadHolidayMaster'])->name('downloadHolidayMaster');

    Route::post('/master-store-holidays', [MasterHolidaysController::class, 'storeHolidays'])->name('storeHolidays');

    // Handle the file upload
    Route::post('/master-holidays', [MasterHolidaysController::class, 'uploadFile'])->name('file.upload');

    Route::get('/get-holiday-details/{state_id}/{holidayType}', [MasterHolidaysController::class, 'getHolidayDetails']);

    Route::get('/get-company-holiday-details/{branch_id}', [CompanyHolidaysController::class, 'getCompanyHolidayDetails'])->name('getCompanyHolidayDetails');


    Route::get('/update-holiday/{holiday_id}', [MasterHolidaysController::class, 'updateHoliday']);


    // Route for deleting a master holiday
    Route::get('/delete-master-holiday/{holiday_id}', [MasterHolidaysController::class, 'deactivateHoliday'])->name('deleteHoliday');


    Route::get('/payroll', [PayrollUploadFileController::class, 'showUploadForm'])->name('file-display_view');

    Route::post('/payroll-store', [PayrollUploadFileController::class, 'storePayroll'])->name('storePayroll');
    Route::get('/download-payroll-sample', [FileUploadController::class, 'downloadPayrollSample'])->name('download.sample');


    // Handle the file upload
    Route::post('/payroll', [PayrollUploadFileController::class, 'uploadPayrollFile'])->name('file.upload');

    // Route for deleting a master holiday
    Route::get('/download-Attendance-record-sample', [FileUploadController::class, 'downloadSampleAttendanceRecord'])->name('download.Attendancesample');

    // Display the file upload form
    Route::get('/attendance', [MonthlyAttendanceController::class, 'showUploadForm'])->name('attendance-details');
    Route::get('/attendance-month', [MonthlyAttendanceController::class, 'attendanceMonthData'])->name('file-display-view-month');

    Route::post('/attendance-store', [MonthlyAttendanceController::class, 'uploadAttendanceFile'])->name('uploadAttendanceFile');
    Route::get('/attendance-edit/{id}', [MonthlyAttendanceController::class, 'edit'])->name('atten-reg-edit');
    Route::put('/attendance-update/{id}', [MonthlyAttendanceController::class, 'update'])->name('atten-reg-update');


    // Handle the file upload
    Route::post('/attendance', [MonthlyAttendanceController::class, 'uploadFile'])->name('file.upload');


    Route::get('/add-branch', [BranchController::class, 'create'])->name('add-branch');
    Route::get('/view-branch', [BranchController::class, 'view'])->name('view-branch');
    Route::get('/view-branch/{id}', [BranchController::class, 'showCompanyEntity'])->name('view_branches');
    Route::get('/get-all-company-entity', [BranchController::class, 'getCompanyEntities']);


    Route::resource('departments', DepartmentController::class);

    Route::resource('holidays', HolidaysController::class);
    Route::resource('company-holidays', CompanyHolidaysController::class);
    Route::get('/delete-company-holiday/{company_holidays_id}', [CompanyHolidaysController::class, 'deleteHoliday']);
    Route::get('/get-branch-state-id/{branchId}', [CompanyHolidaysController::class, 'getBranchStateId']);
    Route::post('/get-holidays-by-state', [CompanyHolidaysController::class, 'getHolidaysByBranchState']);


    Route::get('/leavetypes/create', [LeaveTypesController::class, 'create'])->name('leavetypes.create');
    Route::post('/leavetypes/store-or-update/{tax_id?}', [LeaveTypesController::class, 'storeOrUpdate'])->name('leavetypes.storeOrUpdate');
    Route::get('/leavetypes', [LeaveTypesController::class, 'index'])->name('leavetypes.index');
    Route::get('/delete-leavetypes/{leavetypes}', [LeaveTypesController::class, 'destroy'])->name('leavetypes.destroy');

    Route::get('/send-greeting-mails', [GreetingMailsController::class, 'index'])->name('emails.index');
    Route::post('/send-greeting-mails/store-or-update/{id?}', [GreetingMailsController::class, 'storeOrUpdate'])->name('emails.storeOrUpdate');
    Route::post('/send-emails', [GreetingMailsController::class, 'sendMails'])->name('emails.shootmails');


    Route::get('/formT-pdf', [FormTAttendanceController::class, 'generateTablePdf']);
    Route::resource('formT-attendance', FormTAttendanceController::class);
    Route::get('/generate-report', [FormTAttendanceController::class, 'generateTablePdf']);



    Route::get('/State-wise-form-generation', [AllPdfGenrationForms::class, 'StateWiseFormGeneration'])->name('State-wise-form-generation');
    Route::post('/State-wise-form-generation-list', [AllPdfGenrationForms::class, 'SetStateWiseFormGeneration']);


    // Route::get('/All-pdf-generation-forms', [AllPdfGenrationForms::class, 'generatePdforms'])->name('pdf-generation-forms');

    Route::get('/All-pdf-generation-forms-list', [AllPdfGenrationForms::class, 'SetgeneratePdforms']);

    Route::get('/payroll-pdf-list', [AllPdfGenrationForms::class, 'SetPayreg']);


    Route::get('/form-b-lwf-list', [AllPdfGenrationForms::class, 'formblwfdetail']);
    Route::get('/formb/{branchId}/{year}/{prefix}', [AllPdfGenrationForms::class, 'generateFormB']);

    Route::get('/child-labour-pdf-list', [AllPdfGenrationForms::class, 'childLabourPdfList']);

    Route::get('/child-labour/{prefix}/{branchId}/{month_year}/{stateid}', [AllPdfGenrationForms::class, 'generateChildLabourForm']);



    // List all child labour records
    Route::get('/child-labour', [ChildLabourController::class, 'index'])->name('child_labour.index');

    // Show the form to create a new record
    Route::get('/child-labour/create', [ChildLabourController::class, 'create'])->name('child_labour.create');

    // Store the newly created record
    Route::post('/child-labour/store-or-update/{child_labour_id?}', [ChildLabourController::class, 'storeOrUpdate'])->name('child_labour.storeOrUpdate');

    // Delete a record
    Route::get('/child-labour/{id}', [ChildLabourController::class, 'destroy'])->name('child_labour.destroy');
    Route::get('/get-childLabour-details/{child_labour_id}', [ChildLabourController::class, 'showDetails']);


    Route::get('/download-cl-sample', [ChildLabourController::class, 'downloadSampleCl'])->name('downloadSampleCl');
    Route::post('/upload-cl-file', [ChildLabourController::class, 'uploadCLFile'])->name('uploadCLFile');



    Route::get('/attendance-pdf-generate/{stateId}/{branchId}/{fromdate}/{todate}/{action?}', [AllPdfGenrationForms::class, 'AttdencePdfgenerate'])->name('attendance.pdf.generate');




    Route::get('/pdf-generate/{name}/{branchId}/{date}/{branchCode}/{prefix}', [AllPdfGenrationForms::class, 'allPdfGenerate']);

    Route::get('/form-b-quaterly', [AllPdfGenrationForms::class, 'generateFormBQuaterly']);
    Route::get('/form-b-quaterly-generate/{name}/{branch_entity_id}/{year}', [AllPdfGenrationForms::class, 'generateFormB']);

    Route::get('/leave-register', [AllPdfGenrationForms::class, 'leaveRegister']);
    Route::get('/leave-register-generate/{name}/{branchId}', [AllPdfGenrationForms::class, 'generateleaveRegister']);

    Route::get('/child-labour-form-generate/{name}/{branchId}', [AllPdfGenrationForms::class, 'generateChildLabour']);

    Route::get('/maternity-form', [AllPdfGenrationForms::class, 'maternityFormData']);
    Route::get(
        '/maternity-form-generate/{prefix}/{branchId}/{employeeId}/{year}/{stateId}',
        [AllPdfGenrationForms::class, 'generatematernitypdf']
    );

    Route::post('/get-branch-code-by-branch', [ChildLabourController::class, 'getBranchCodesByBranch']);

    Route::get('/ot-register-list', [AllPdfGenrationForms::class, 'otlist']);
    Route::get('/ot-form-generate/{branchId}/{year}/{month}/{prefix}/{stateid}', [AllPdfGenrationForms::class, 'generateotpdf']);



    Route::get('/formD-register-list', [AllPdfGenrationForms::class, 'formdlist']);
    Route::get('/formd-form-generate/{branchId}/{stateid}/{fromdate}/{todate}', [AllPdfGenrationForms::class, 'generateformd']);



    //    Route::get('/nf-register-list', [AllPdfGenrationForms::class, 'NFlist']);
//    Route::get('/nf-form-generate/{branchId}/{year}/{month}/{prefix}', [AllPdfGenrationForms::class, 'generatenfpdf']);

    Route::get('/nf-register-list', [AllPdfGenrationForms::class, 'NFlist']);
    Route::get('/leave-and-holiday-list', [AllPdfGenrationForms::class, 'LeaveAndHoliday']);
    Route::get('/leave-and-holiday-list/{branchId}/{year}/{prefix}/{stateId}', [AllPdfGenrationForms::class, 'generateLeaveHoliday']);

    Route::get('/emp-pay-reg-list', [AllPdfGenrationForms::class, 'EmpPayReg']);

    Route::get('/emp-pay-reg-list/{branchId}/{year}/{month}/{prefix}/{stateId}', [AllPdfGenrationForms::class, 'generateEmpReg']);


    Route::get('/nf-form-generate/{branchId}/{year}/{month}/{prefix}/{stateId}', [AllPdfGenrationForms::class, 'generatenfpdf']);


    Route::get('/lwf-form-generate/{branchId}/{year}/{month}/{prefix}/{stateId}', [AllPdfGenrationForms::class, 'generatelwfpdf']);
    Route::get('/lwf-form-generate-tn/{branchId}/{year}/{monthvarble}/{prefix}/{state_id}', [AllPdfGenrationForms::class, 'generateMultipulePdf']);

    Route::get('unpaid-accumulations', [UnpaidAccumulationController::class, 'index'])->name('unpaidAccumulations.index');
    Route::post('unpaid-accumulations-upload', [UnpaidAccumulationController::class, 'upload'])->name('unpaidAccumulations.upload');





    Route::get('/formU-form-generate/{prefix}/{branchId}/{year}/{State}', [AllPdfGenrationForms::class, 'generateformUpdf']);

    Route::get('/formU-form-generate-TN/{prefix}/{branchId}/{year}/{State}', [AllPdfGenrationForms::class, 'generateforformTNFUDate']);


    Route::get('/formD-register-list', [AllPdfGenrationForms::class, 'formdlist']);
    Route::get('/formd-form-generate/{branchId}/{stateid}/{fromdate}/{todate}', [AllPdfGenrationForms::class, 'generateformd']);


    Route::get('/suspension-form', [AllPdfGenrationForms::class, 'supensionData']);
    Route::get('/suspension-form-generate/{branchId}/{stateId}/{supensionDate}/{prefix}', [AllPdfGenrationForms::class, 'generateSuspesion']);

    Route::get('/workmen-form', [WorkmenForm1Controller::class, 'workmenData']);
    Route::get('/workmen-form-generate/{prefix}/{branchId}/{month}/{stateid}', [WorkmenForm1Controller::class, 'generateWorkmen']);

    Route::get('/advance-amount-form', [AllPdfGenrationForms::class, 'advanceAmountData']);
    Route::get('/advance-amount-form-generate/{branchId}/{advanceDate}/{prefix}', [AllPdfGenrationForms::class, 'generateadvanceAmount']);

    Route::get('/ease-compliance-form', [EaseCompliancePdfController::class, 'easeComplianceData']);
    Route::get('/ease-compliance-form-generate/{branchId}/{complianceYear}/{complianceDate}/{prefix}/{stateId}', [EaseCompliancePdfController::class, 'generateCompliancePdf']);
    Route::get('/download-sample-compliance-lwf', [EaseOfComplianceLWFController::class, 'downloadSampleCompliance'])->name('downloadSampleCompliance');


    Route::get('/childlabour-formA', [AllPdfGenrationForms::class, 'childlabour']);

    Route::get('/suspension/create', [SuspensionController::class, 'create'])->name('suspension.create');
    Route::post('/suspension/store-or-update/{suspension_id?}', [SuspensionController::class, 'storeOrUpdate'])->name('suspension.storeOrUpdate');
    Route::get('/suspension', [SuspensionController::class, 'index'])->name('suspension.index');
    Route::get('/delete-suspension/{suspension}', [SuspensionController::class, 'destroy'])->name('suspension.destroy');
    Route::get('/get-suspension-details', [SuspensionController::class, 'getSuspensionDetails'])->name('getSuspensionDetails');
    Route::get('/ download-suspension', [SuspensionController::class, 'downloadSuspensionSample'])->name('downloadSuspensionSample');
    Route::post('/suspension-upload-file', [SuspensionController::class, 'uploadSuspensionFile'])->name('file.upload');

    Route::get('/download-mismatched-employees', fn() => Excel::download(new MismatchedEmployeeExport(session()->pull('exportData', [])), 'missed_mismatched_and_duplicates_employees.xlsx'))->name('download.mismatchedEmployees');

    Route::get('/advance-amount/create', [AdvanceAmountController::class, 'create'])->name('advance-amount.create');
    Route::post('/advance-amount/store-or-update/{advance_amount_id?}', [AdvanceAmountController::class, 'storeOrUpdate'])->name('advance-amount.storeOrUpdate');
    Route::get('/advance-amount', [AdvanceAmountController::class, 'index'])->name('advance-amount.index');
    Route::get('/delete-advance-amount/{advance}', [AdvanceAmountController::class, 'destroy'])->name('advance-amount.destroy');
    Route::get('/get-advance-amount-details', [AdvanceAmountController::class, 'getAdvanceDetails'])->name('getAdvanceDetails');
    Route::get('/download-advance-amount', [AdvanceAmountController::class, 'downloadAdvanceAmountSample'])->name('downloadAdvanceAmountSample');
    Route::post('/advance-amount-upload', [AdvanceAmountController::class, 'uploadAdvanceFile'])->name('file.upload');

    Route::get('/content-register/create', [ContentRegisterController::class, 'create'])->name('content-register.create');
    Route::get('/content-register', [ContentRegisterController::class, 'index'])->name('content-register.index');
    Route::post('/content-register/store-or-update/{id?}', [ContentRegisterController::class, 'storeOrUpdate'])->name('content-register.storeOrUpdate');
    Route::get('/delete-content-register/{content}', [ContentRegisterController::class, 'destroy'])->name('content-register.destroy');

    Route::get('/Company-content-register', [CompanyContentRegisterController::class, 'index'])->name('Company-content-register.index');
    Route::get('/company-content-register/create', [CompanyContentRegisterController::class, 'create'])
        ->name('company-content-register.create');
    Route::get('/get-header-details/{page_id}', [CompanyContentRegisterController::class, 'getHeaderDetails']);
    Route::post('/company-content-register/store-or-update/{id?}', [CompanyContentRegisterController::class, 'storeOrUpdate'])->name('company-content-register.storeOrUpdate');
    Route::get('/get-entities-branches/{company_id}', [CompanyContentRegisterController::class, 'getEntitiesAndBranches']);
    Route::get('/delete-company-content-register/{content}', [CompanyContentRegisterController::class, 'destroy'])->name('company-content-register.destroy');
    Route::get('/company-wise-content', [CompanyContentRegisterController::class, 'companywisecontent'])->name('file-display_view');



    Route::get('/leave-register-list', [LeaveRegisterController::class, 'combinedLeaveRegister']);

    // Route::get('/leave-register-list', [LeaveRegisterController::class, 'leaveRegisterData']);
    // Route::get('/all-leave-register-list', [LeaveRegisterController::class, 'leaveRegisterAllStatesExceptKarnataka']);
    Route::get('/leave-register-formf-generate/{name}/{branchId}/{stateId}/{employeeId}/{date}/{month}', [LeaveRegisterController::class, 'generateLeaveRegisterFormF']);
    Route::get('/leave-register-formh-generate/{name}/{branchId}/{stateId}/{employeeId}/{date}/{month}', [LeaveRegisterController::class, 'generateLeaveRegisterFormH']);
    Route::get('/leave-register-formf-generate/{name}/{branchId}/{stateId}/{date}/{month}', [LeaveRegisterController::class, 'generateLeaveRegisterFormX']);
    Route::get('/leave-register-formI-generate/{name}/{branchId}/{stateId}/{date}/{month}', [LeaveRegisterController::class, 'generateLeaveRegisterFormI']);

    Route::get('/suspension-register-list', [AllPdfGenrationForms::class, 'suspensionRegisterData']);
    Route::get('/advance-register-list', [AllPdfGenrationForms::class, 'advanceRegisterData']);
    Route::get('/workmen-form-pdf', [WorkmenForm1Controller::class, 'workmenRegisterData']);

    Route::get('/new-skills/create', [NewNotificationSkilledController::class, 'create'])->name('new-skills.create');
    Route::post('/new-skills/store-or-update/{new_notification_id?}', [NewNotificationSkilledController::class, 'storeOrUpdate'])->name('new-skills.storeOrUpdate');
    Route::get('/new-skills-list', [NewNotificationSkilledController::class, 'index'])->name('new-skills.index');
    Route::get('/delete-new-skills/{skillswages}', [NewNotificationSkilledController::class, 'destroy'])->name('new-skills.destroy');

    Route::get('/download-skill-wages', [NewNotificationSkilledController::class, 'downloadSkillsSample'])->name('downloadSkillsSample');
    Route::post('/skill-wages-upload-file', [NewNotificationSkilledController::class, 'uploadSkillsFile'])->name('file.upload');


    Route::get('/contract-labour/create', [ContractLabourController::class, 'create'])->name('contract-labour.create');
    Route::post('/contract-labour/store-or-update/{contract_labour_id?}', [ContractLabourController::class, 'storeOrUpdate'])->name('contract-labour.storeOrUpdate');
    Route::get('/contract-labour', [ContractLabourController::class, 'index'])->name('contract-labour.index');
    Route::get('/delete-contract-labour/{labour}', [ContractLabourController::class, 'destroy'])->name('contract-labour.destroy');
    Route::get('/download-contract-labour', [ContractLabourController::class, 'downloadContractLabour'])->name('downloadContractLabour');
    Route::post('/contract-labour-upload', [ContractLabourController::class, 'uploadContractFile'])->name('file.upload');

    Route::get('/employee-status/create', [EmployeeStatusController::class, 'create'])->name('employee-status.create');
    Route::post('/employee-status/store-or-update/{employee_status_id?}', [EmployeeStatusController::class, 'storeOrUpdate'])->name('employee-status.storeOrUpdate');
    Route::get('/employee-status', [EmployeeStatusController::class, 'index'])->name('employee-status.index');
    Route::get('/delete-employee-status/{status}', [EmployeeStatusController::class, 'destroy'])->name('employee-status.destroy');

    Route::get('/accident-report', [AccidentController::class, 'index'])->name('accident-report.index');
    Route::get('/accident-report/create', [AccidentController::class, 'create'])->name('accident-report.create');
    Route::post('/accident-report/store-or-update/{accident_id?}', [AccidentController::class, 'storeOrUpdate'])->name('accident-report.storeOrUpdate');
    Route::get('/delete-accident-report/{accident}', [AccidentController::class, 'destroy'])->name('accident-report.destroy');
    Route::post('/accident-report-upload', [AccidentController::class, 'uploadAccidentFile'])->name('file.upload');
    Route::get('/download-accident-report', [AccidentController::class, 'downloadAccidentFile'])->name('downloadAccidentFle');

    Route::get('/accident-form', [AccidentController::class, 'accidentRegisterData']);
    Route::get('/accident-form-generate/{branchEntityId}/{month}/{formPrefix}', [AccidentController::class, 'generateAccidentRegister'])->name('accident.form.generate');
    ;


    Route::post('/payreg-upload-job', [PayRegReportController::class, 'payreguploadjob'])->name('payreg.upload.job');

    Route::post('/upload-job', [UploadFileController::class, 'uploadjob'])->name('upload.job');

    Route::resource('formats1', Format1Controller::class);
    Route::get('/table1-pdf', [Format1Controller::class, 'generateTablePdf']);
    // In routes/web.php



    Route::post('/upload-file-job', [UploadFileController::class, 'upload'])->name('upload.file.job');


    // Route::resource('formTpayRoll', FormTpayrollController::class);
    // Route::get('/formT-pay-roll', [FormTpayrollController::class, 'generateFormTPayRollPdf']);


    Route::resource('formats2', Format2Controller::class);
    Route::get('/table2-pdf', [Format2Controller::class, 'generateTablePdf']);
    Route::resource('formats3', Format3Controller::class);
    Route::get('/table3-pdf', [Format3Controller::class, 'generateTablePdf']);
    Route::resource('formats4', Format4Controller::class);
    Route::get('/table4-pdf', [Format4Controller::class, 'generateTablePdf']);
    // Route::resource( 'format11',AccidentController::class);
    Route::get('/table11-pdf', [AccidentController::class, 'generateTablePdf']);


    Route::get('/leavemanage/create', [leavemanagementController::class, 'create'])->name('leavemanage.create');
    Route::post('/leavemanage/store-or-update/{leave_id?}', [leavemanagementController::class, 'storeOrUpdate'])->name('leavemanage.storeOrUpdate');
    Route::get('/leavemanage', [leavemanagementController::class, 'index'])->name('leavemanage.index');
    Route::get('/delete-leavemanage/{leavemanagement}', [leavemanagementController::class, 'destroy'])->name('leavemanage.destroy');

    Route::post('/get-employees-by-branch', [leavemanagementController::class, 'getEmployeesByBranch'])->name('get.employees.by.branch');

    Route::get('/taxbenefits/create', [taxbenefitsController::class, 'create'])->name('taxbenefits.create');
    Route::post('/taxbenefits/store-or-update/{tax_id?}', [taxbenefitsController::class, 'storeOrUpdate'])->name('taxbenefits.storeOrUpdate');
    Route::get('/taxbenefits', [taxbenefitsController::class, 'index'])->name('taxbenefits.index');
    Route::get('/delete-taxbenefits/{taxbenefits}', [taxbenefitsController::class, 'destroy'])->name('taxbenefits.destroy');
    Route::get('/payroll/create', [PayrollController::class, 'create'])->name('payroll.create');
    Route::post('/payroll/store-or-update/{payroll_id?}', [PayrollController::class, 'storeOrUpdate'])->name('payroll.storeOrUpdate');
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::get('/delete-payroll/{payroll}', [PayrollController::class, 'destroy'])->name('payroll.destroy');
    Route::post('/get-employees-by-branch', [PayrollController::class, 'getEmployeesByBranch'])->name('get.employees.by.branch');

    Route::get('/compliance-lwf', [EaseOfComplianceLWFController::class, 'index'])->name('compliance-lwf.index');
    Route::post('/compliance-skills-register', [EaseOfComplianceLWFController::class, 'uploadFile'])->name('file.upload');

    Route::post('/attendence-record', [AttendanceRecordController::class, 'uploadAttendanceRecordFile'])->name('file.upload');





    Route::get('/attendence-record/create', [AttendanceRecordController::class, 'create'])->name('attendence-record.create');
    Route::post('/attendence-record/store-or-update/{emp_attendance_record_id?}', [AttendanceRecordController::class, 'storeOrUpdate'])->name('attendence-record.storeOrUpdate');
    Route::get('/attendence-record', [AttendanceRecordController::class, 'index'])->name('attendence-record.index');
    Route::get('/delete-attendence-record/{attendence}', [AttendanceRecordController::class, 'destroy'])->name('attendence-record.destroy');
    Route::post('/get-employees-by-branch', [AttendanceRecordController::class, 'getEmployeesByBranch'])->name('get.employees.by.branch');

    Route::resources([
        'branch-entity' => BranchController::class,
        'posts' => BranchController::class
    ]);
    Route::resource('company_wise_form', CompanyWiseFormController::class);

    Route::get('/get-company-entities/{company_id}', [Entity_controller::class, 'getCompanyEntities']);
    // Route::get('/get-cities', [CommanController::class, 'getCities']);
    Route::get('/get-zones/{state_id}', [CommanController::class, 'getZones']);

    Route::get('/get-states', [CommanController::class, 'getStates']);
    Route::get('/states-and-cities', [CommanController::class, 'getStatesAndCities']);
    Route::get('/get-cities-details/{state_id}', [CommanController::class, 'getCitiesDetails']);


    Route::get('/company-hierarchy', [CompanyHierarchyController::class, 'getCompanyHierarchy'])->name('company.hierarchy');

    Route::get('/geographic-entites', [GeographicEntityController::class, 'geographicEntites'])->name('geographic.entites');




    Route::get('/get-storedirectors-details/{company_entity_id}', [DirectorController::class, 'getstoredirectors']);


    Route::get('/get-directors/{company_entity_id}', [DirectorController::class, 'getDirectors']);


    Route::get('/destroydirectors/{director_id}', [DirectorController::class, 'destroyDirectors']);

    Route::post('/update-director/{director_id}', [DirectorController::class, 'updateDirector'])->name('update.director');




    // Route::get('/add-Employees', [EmployeeController::class, 'create'])->name('add_Employees');
//  Route::get('/employee-details', [EmployeeController::class, 'edit'])->name('employee-details');
    Route::get('/add-employee', [EmployeeController::class, 'create'])->name('add-employee');
    Route::get('/employee-all-details', [EmployeeController::class, 'showEmpinfo'])->name('employee-all-details');


    Route::get('/maternity-list', [AllPdfGenrationForms::class, 'maternitylist']);
    Route::get('/lwf-monthly-list', [AllPdfGenrationForms::class, 'lwflist']);
    Route::get('/nf-register-list', [AllPdfGenrationForms::class, 'NFlist']);


    Route::get('/formU-list', [FormUController::class, 'formU']);


    // Custom routes for handling specific actions like create, store, update, and delete
    Route::get('/statewise-form/create', [StateWiseFormsController::class, 'create'])->name('statewise-form.create');
    Route::post('/statewise-form/store-or-update', [StateWiseFormsController::class, 'storeOrUpdate'])->name('statewise-form.storeOrUpdate');
    Route::get('/statewise-form', [StateWiseFormsController::class, 'index'])->name('statewise-form.index');
    Route::get('/delete-statewise/{statewise}', [StateWiseFormsController::class, 'destroy'])->name('statewise-form.destroy');
    Route::get('/get-forms-by-state', [StateWiseFormsController::class, 'getFormsByState'])->name('getFormsByState');
    // Branch monthly attendance view
    Route::get('/branch-month-attendance', [BranchAttendanceByMonthController::class, 'index'])->name('branch-month-attendance.index');
    // Employee monthly attendance view
    Route::get('/employee-month-attendance', [AttendanceByEmployeeController::class, 'index'])->name('employee-month-attendance.index');

    // State wise register option CRUD
    Route::get('/statewise-register-option', [StateWiseRegisterOptionController::class, 'index'])->name('statewise-register-option.index');
    Route::get('/statewise-register-option/create', [StateWiseRegisterOptionController::class, 'create'])->name('statewise-register-option.create');
    Route::post('/statewise-register-option/store-or-update', [StateWiseRegisterOptionController::class, 'storeOrUpdate'])->name('statewise-register-option.storeOrUpdate');
    Route::get('/statewise-register-option/delete/{id}', [StateWiseRegisterOptionController::class, 'destroy'])->name('statewise-register-option.destroy');
    Route::get('/statewise-register-option/list', [StateWiseRegisterOptionController::class, 'listByState'])->name('statewise-register-option.list');



    // Custom routes for handling specific actions like create, store, update, and delete
    Route::get('/maternity-form/create', [MaternitybenefitController::class, 'create'])->name('maternity-form.create');
    Route::get('/maternity-form/maternitypaid', [MaternitybenefitController::class, 'maternitypaid'])->name('maternity-form.maternitypaid');
    Route::post('/maternity-form/storepaid-or-update/{maternity_id?}', [MaternitybenefitController::class, 'storepaidorupdate'])->name('maternity-form.storepaidorupdate');
    Route::post('/maternity-form/store-or-update/{maternity_id?}', [MaternitybenefitController::class, 'storeOrUpdate'])->name('maternity-form.storeOrUpdate');
    Route::get('/maternity-form', [MaternitybenefitController::class, 'index'])->name('maternity-form.index');
    Route::get('/delete-maternity/{maternity}', [MaternitybenefitController::class, 'destroy'])->name('maternity-form.destroy');
    Route::post('/get-employees-by-company', [MaternitybenefitController::class, 'getEmployeesByCompany'])->name('get.employees.by.company');
    Route::get('/maternity-view-all/{maternityId}', [MaternitybenefitController::class, 'maternitydetails'])->name('maternity-view-all');
    Route::post('/get-female-employees-by-branch', [MaternitybenefitController::class, 'getEmployeesByBranch'])->name('get.employees.by.branch');
    Route::get('/download-maternity', [MaternitybenefitController::class, 'downloadMaternitySample'])->name('downloadMaternitySample');
    Route::post('/maternity-benefit-upload', [MaternitybenefitController::class, 'uploadMaternityFile'])->name('file.upload');
    Route::get('/download-maternity-paid', [MaternitybenefitController::class, 'downloadMaternityPaidSample'])->name('downloadMaternityPaidSample');
    Route::post('/maternity-paid-upload', [MaternitybenefitController::class, 'uploadMaternityPaidFile'])->name('file.upload');


    // CompanyWiseBulkUploadController
    Route::get('/company-wise-bulk', [CompanyWiseBulkUploadController::class, 'index'])->name('company-wise-bulk-upload.index');
    Route::post('/store-attendance-json', [CompanyWiseBulkUploadController::class, 'storeAttendanceJson'])->name('store.attendance.json');
    //  Route::post('/store-s3-and-database-bulk-data', [CompanyWiseBulkUploadController::class, 'stores3anddatbase'])->name('store.s3-and-database-bulk-data');

    Route::post('/store-s3-and-database-bulk-data', [MonthwiseBulkDownloadController::class, 'stores3anddatbase'])->name('store.s3-and-database-bulk-data');

    Route::resource('formU', FormUController::class);
    Route::resource('tnattendanceform', TNAttendancePdfFormController::class);
    Route::get('/table-pdf-attendance', [TNAttendancePdfFormController::class, 'generateTablePdf']);

    Route::resource('tnpayregisterform', TnPayRegisterPdfFormController::class);
    Route::get('/table-pdf-payroll', [TnPayRegisterPdfFormController::class, 'generateTablePdf']);

    Route::resource('tnformblwfform', TnFormBLwfPdfFormController::class);
    Route::get('/table-pdf-formblwf', [TnFormBLwfPdfFormController::class, 'generateTablePdf']);

    Route::resource('tnformxleaveform', FormXLeaveRegisterPdfFormController::class);
    Route::get('/table-pdf-leave', [FormXLeaveRegisterPdfFormController::class, 'generateTablePdf']);

    Route::resource('tnformovertimeform', formOverTimeRegisterPdfFormController::class);
    Route::get('/table-pdf-overtime', [formOverTimeRegisterPdfFormController::class, 'generateTablePdf']);

    Route::resource('tnchildlabourform', TnChildLabourRegisterPdfFormController::class);
    Route::get('/table-pdf-childlabour', [TnChildLabourRegisterPdfFormController::class, 'generateTablePdf']);

    Route::resource('tnsuspensionform', TnSuspensionPdfFormController::class);
    Route::get('/table-pdf-suspension', [TnSuspensionPdfFormController::class, 'generateTablePdf']);

    Route::resource('tnlwfquarterlyform', TnLwfQuarterlyFormCPdfFormController::class);
    Route::get('/table-pdf-lwfquarterly', [TnLwfQuarterlyFormCPdfFormController::class, 'generateTablePdf']);

    Route::resource('tnlwformBgranaryform', TnLwfFormBGranarayPdfFormController::class);
    Route::get('/table-pdf-lwfformb', [TnLwfFormBGranarayPdfFormController::class, 'generateTablePdf']);

    Route::resource('tnlwformBhalfgranaryform', TnLwfFormBGranarayHalfPdfFormController::class);
    Route::get('/table-pdf-lwfformbhalf', [TnLwfFormBGranarayHalfPdfFormController::class, 'generateTablePdf']);


    Route::resource('tnmaternityform', TnMaternityFormAPdfFormController::class);
    Route::get('/table-pdf-maternity', [TnMaternityFormAPdfFormController::class, 'generateTablePdf']);

    Route::resource('tnnfholidayform', TnNfHolidayFormPdfFormController::class);
    Route::get('/table-pdf-nfholiday', [TnNfHolidayFormPdfFormController::class, 'generateTablePdf']);

    Route::resource('tnempregisterform', TnRegisterEmpPdfFormController::class);
    Route::get('/table-pdf-empreg', [TnRegisterEmpPdfFormController::class, 'generateTablePdf']);

    Route::resource('tnworkmenform', TnWorkMenPdfFormController::class);
    Route::get('/table-pdf-workmen', [TnWorkMenPdfFormController::class, 'generateTablePdf']);




    Route::resource('form6', Form6Controller::class);
    Route::resource('form7', Form7Controller::class);
    Route::resource('form8', Form8Controller::class);
    Route::resource('form9', Form9Controller::class);
    Route::resource('form10', Form10Controller::class);
    Route::resource('form11', Form11Controller::class);
    Route::resource('form5', FormateController::class);
    Route::get('/table-pdf', [FormateController::class, 'generateTablePdf']);
    Route::get('/table-pdf-6', [Form6Controller::class, 'generateTablePdf']);
    Route::get('/table-pdf-7', [Form7Controller::class, 'generateTablePdf']);
    Route::get('/table-pdf-8', [Form8Controller::class, 'generateTablePdf']);
    Route::get('/table-pdf-9', [Form9Controller::class, 'generateTablePdf']);
    Route::get('/table-pdf-10', [Form10Controller::class, 'generateTablePdf']);
    Route::get('/table-pdf-11', [Form11Controller::class, 'generateTablePdf']);


    Route::get('/get-all-company-entities', [EmployeeController::class, 'getAllEntities']);

    // Route::get('/employee', [EmployeeController::class, 'index']);
    Route::get('/view-employee', [EmployeeController::class, 'view'])->name('view-employee');
    Route::get('/company-wise-employee', [EmployeeController::class, 'companywiseemployee'])->name('file-display_view');
    Route::get('/download-employee-details', [EmployeeController::class, 'downloadEmployeeExcel'])->name('employee.download');


    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create'); // Route to show the form for creating a new employee
    Route::post('/employees-store', [EmployeesUploadController::class, 'uploadEmployeeFile'])->name('uploadEmployeeFile');
    Route::get('/download-sample-personal-job', [EmployeesUploadController::class, 'PersonalandJobSampleExcel'])->name('PersonalandJobSampleExcel');
    Route::post('/employees-education-store', [EmployeesUploadController::class, 'uploadEmployeeEducation'])->name('uploadEmployeeEducation');
    Route::get('/download-sample-education', [EmployeesUploadController::class, 'EducationSampleExcel'])->name('EducationSampleExcel');
    Route::post('/employees-experience-store', [EmployeesUploadController::class, 'uploadEmployeeExperience'])->name('uploadEmployeeExperience');
    Route::get('/download-sample-experience', [EmployeesUploadController::class, 'experienceSampleExcel'])->name('experienceSampleExcel');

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



    Route::post('/store-personal-info/{emp_per_id?}', [EmployeeController::class, 'storePersonalInfo'])->name('storePersonalInfo');
    // Contact Details
    Route::post('/store-contact-info/{con_id?}', [EmployeeController::class, 'storeContactInfo'])->name('storeContactInfo');
    // Route::post('/contact-info/store', [EmpContactInfoController::class, 'store'])->name('storeContactInfo');

    // Address Details
    Route::post('store-address-info/{address_id?}', [EmployeeController::class, 'storeAddress'])->name('storeAddress');

    // Identification Information
    Route::post('/store-identity-info/{idef_id?}', [EmployeeController::class, 'storeIdentityInfo'])->name('storeIdentityInfo');
    Route::post('/store-exp-info/{exp_id?}', [EmployeeController::class, 'storeExperienceInfo'])->name('storeExperienceInfo');
    // Job Details
    Route::post('/store-job-info/{job_id?}', [EmployeeController::class, 'storeJobInfo'])->name('storeJobInfo');

    // Bank Information
    Route::post('/store-bank-info/{bank_id?}', [EmployeeController::class, 'storeBankInfo'])->name('storeBankInfo');

    // Education Details
    Route::post('/store-education-info/{education_id?}', [EmployeeController::class, 'storeEducationInfo'])->name('storeEducationInfo');


    Route::get('/download-bank-file/{bank_account_number}', [PaymentController::class, 'downloadBankFile'])->name('downloadBankFile');
    Route::get('/download-aadhaar-file/{aadhaar_card_number}', [PaymentController::class, 'downloadAadhaarFile'])->name('downloadAadhaarFile');
    Route::get('/download-pancard-file/{pan_card_number}', [PaymentController::class, 'downloadPanCardFile'])->name('downloadPanCardFile');
    Route::get('/download-handicapped-file/{emp_per_id}', [PaymentController::class, 'downloadHandicappedFile'])->name('downloadHandicappedFile');
    Route::get('/delete-viewEmployee/{emp_per_id}', [EmployeeController::class, 'deleteEmployee']);

    Route::get('/download-exp-file/{companyName}', [PaymentController::class, 'downloadExpFile'])->name('downloadExpFile');

    Route::get('/directors/{company_entity_id}', [DirectorController::class, 'setDirectors']);
    Route::post('/storedirectors/{company_entity_id}', [DirectorController::class, 'storeDirectors']);

    // Route::get('/get-all-companies', [Entity_controller::class, 'getAllCompany']);



    Route::resource('states', StateController::class);
    Route::resource('cities', CityController::class);
    Route::resource('zones', ZoneController::class);
    Route::get('/get-states', [CommanController::class, 'getStates']);

    Route::get('/get-cities/{state_id}', [CommanController::class, 'getCities']);
    Route::get('/get-branches/{entityId}', [BranchController::class, 'getBranches']);

    Route::get('/delete-companies/{company_id}', [CompanyController::class, 'deleteCompanies']);
    Route::get('/delete-branches/{branch_entity_id}', [BranchController::class, 'deleteBranch']);

    Route::get('/delete-companyEntity/{company_entity_id}', [Entity_controller::class, 'deleteCompanyEntity']);



    Route::get('/attendance-nil-pdf', function () {
        return view('NilReg.attdence_nil_reg_pdf'); // Use dot notation
    })->name('attendance.nil.pdf');


    Route::get('/pay-nil-pdf', function () {
        return view('NilReg.pay_nil_reg_pdf'); // Use dot notation
    })->name('pay.nil.pdf');





    Route::resource('company-types', CompanyTypeController::class);
    Route::resource('service-types', ServiceTypeController::class);
    Route::resource('business-category', BusinessCategoryController::class);
    Route::resource('bloodgroup', BloodGroupController::class);

    Route::resource('user', UserController::class);
    Route::resource('user-role', UserRoleController::class);
    Route::resource('designations', DesignationController::class);
    // Route::resource('forms', empyformdetailsController::class);
    Route::get('calendar-list', [CalendarController::class, 'index'])->name('calendar.list');

    Route::get('add-calendar-list', [CalendarController::class, 'create']);
    Route::get('/download-sample-calender', [CalendarController::class, 'downloadSampleCalender'])->name('downloadSampleCalender');
    Route::post('/upload-file-calnder', [CalendarController::class, 'uploadFile'])->name('uploadFile');
    Route::post('calender-store-or-update/{calender_id?}', [CalendarController::class, 'storeOrUpdate'])->name('calender.storeOrUpdate');

    Route::get('/view-all-calendar', [CalendarController::class, 'getCalenderData'])->name('View-all-calendar.list');

    Route::get('/delete-calender_id_wise/{id}', [CalendarController::class, 'delete']);

    Route::get('/get-entities/{companyId}', [CompanyHierarchyController::class, 'getEntities']);
    Route::resource('directors', DirectorController::class);
    Route::get('/mail-list', [MailController::class, 'index']);

    Route::post('mail-store-or-update/{mail_id?}', [MailController::class, 'storeOrUpdate'])->name('mail.storeOrUpdate');
    Route::post('/delete-mail/{mailId}', [MailController::class, 'destroy'])->name('mail.destroy');

    Route::get('/send-calendar-email', [MailController::class, 'sendCalendarEmail'])->name('emails.index');
    Route::get('/send-payment-calendar-email', [MailController::class, 'sendPaymentCalendarEmail'])->name('emails.payment_calendar');

    Route::get('/send-calender-reminder-email', [MailController::class, 'sendCommonEmail'])->name('emails.sendCommonEmail');

    Route::get('/upload-form', [S3FileUploadController::class, 'showForm']); // Optional
    Route::post('/upload-s3', [S3FileUploadController::class, 'uploadFile']);
    Route::delete('/delete-s3-file', [S3FileUploadController::class, 'deleteFile']);
    Route::get('/get-private-file-url', [S3FileUploadController::class, 'getPrivateFileUrl']); // Give it a name for easier usage in Blade
    Route::post('/MaternityPdf', [AllPdfGenrationForms::class, 'MaternityPdf']);

    Route::post('/save-pdf-data', [FileUploadSaveDataS3Controller::class, 'savePDFData']);

    Route::get('/export-attendance', [MonthlyAttendanceController::class, 'exportAttendanceReport']);
    Route::post('/branch/update-files', [BranchController::class, 'updateBranchFiles'])->name('branch.updateFiles');


    Route::prefix('attendance')->group(function () {
        Route::post('/process-upload', [AttendanceController::class, 'processUpload'])->name('attendance.processUpload');
    });


    Route::get('/attendance-data-transferring', [AttendanceController::class, 'atttransferData'])->name('attendance.transfer.date');

    Route::prefix('payregreport')->group(function () {
        Route::post('/process-upload', [PayRegReportController::class, 'processUpload'])
            ->name('payregreport.processUpload');
    });
    Route::post('/viewentityupdate', [Entity_controller::class, 'viewentitystore'])->name('entity.viewentitystore');


    Route::get('/olddataRead', [AttendanceController::class, 'olddataRead'])->name('attendance.olddataRead');
    Route::post('/send-bulk-report', [BulkReportMailController::class, 'send'])->name('send.bulk.report');
    // Route::post('/store-s3-and-database-bulk-data', [CompanyWiseBulkUploadController::class, 'stores3anddatbase'])
//     ->name('store.s3-and-database-bulk-data');

    // Download the generated PDF (GET)
    Route::get('/download-report', [CompanyWiseBulkUploadController::class, 'downloadReport'])
        ->name('download.report');

    Route::post('/Processdfgenerateformd', [AllPdfGenrationForms::class, 'Processdfgenerateformd']);
    Route::resource('company_wise_register', CompanyWiseRegisterController::class);
    Route::post('/Processdfgenerate', [AllPdfGenrationForms::class, 'Processdfgenerate']);
    Route::post('/Processdfgenerateformf', [LeaveRegisterController::class, 'Processdfgenerateformf']);
    Route::post('/Processdfgenerateadvance', [AllPdfGenrationForms::class, 'Processdfgenerateadvance']);


    // Employee assigned leave routes
    Route::get('/employee-assigned-leave', [\App\Http\Controllers\AssignBranchLeaveController::class, 'index'])->name('employee-assigned-leave.index');
    Route::get('/employee-assigned-leave/{employee_personal_id}/edit', [\App\Http\Controllers\AssignBranchLeaveController::class, 'edit'])->name('employee-assigned-leave.edit');
    Route::put('/employee-assigned-leave/{employee_personal_id}', [\App\Http\Controllers\AssignBranchLeaveController::class, 'update'])->name('employee-assigned-leave.update');

    Route::get('/assign-branch-leave/get-branch-data', [AssignBranchLeaveController::class, 'getBranchData'])->name('assign-branch-leave.get-branch-data');
    Route::get('/leave/assign', [AssignBranchLeaveController::class, 'create'])->name('assign-branch-leave.create');
    Route::post('/leave/assign', [AssignBranchLeaveController::class, 'store'])->name('assign-branch-leave.store');
    Route::get('/leave/branch/{branchId}/view', [AssignBranchLeaveController::class, 'viewBranchLeave'])->name('view-branch-leave');
    Route::get('/leave-policy/create', [LeavePolicyController::class, 'create'])->name('leave-policy.create');
    Route::post('/leave-policy/store', [LeavePolicyController::class, 'storeOrUpdate'])->name('leave-policy.store');
    Route::get('/leave-policy/', [LeavePolicyController::class, 'index'])->name('leave-policies.index');

    Route::get('/assign-branch-leave/get-branch-data', [AssignBranchLeaveController::class, 'getBranchData'])->name('assign-branch-leave.get-branch-data');

    Route::get('/policy-groups', [PolicyGroupController::class, 'index'])->name('policy-groups.index');
    Route::get('/policy-groups/create', [PolicyGroupController::class, 'create'])->name('policy-groups.create');
    Route::post('/policy-groups', [PolicyGroupController::class, 'store'])->name('policy-groups.store');
    Route::get('/policy-groups/{id}/edit', [PolicyGroupController::class, 'edit'])->name('policy-groups.edit');
    Route::put('/policy-groups/{id}', [PolicyGroupController::class, 'update'])->name('policy-groups.update');
    Route::get('/policy-groups/branch-leave-policies', [PolicyGroupController::class, 'getBranchLeavePolicies'])->name('branch-leave-policies');
    // Assign branch leave AJAX data


});

// Forgot Password
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');

Route::get('/s3-test-upload', [App\Http\Controllers\S3TestUploadController::class, 'uploadDummyFile'])->name('s3.test.upload');

Route::get('/nil-generation/{stateId}/{branchId}/{month}/{year}', [NilRegisterController::class, 'Processdfgeneratenil'])->name('nilGeneration.generate');

Route::post('/download-pdfs-zip', [NilRegisterController::class, 'downloadPdfsAsZip'])->name('nil.downloadZip');

Route::get('/nil-generation-pdflist', [NilRegisterController::class, 'index'])->name('nil-generation-pdflist');

Route::post('/forms', [StateWiseFormDownloadController::class, 'downloadSelected'])->name('forms.downloadSelected');
// // FORM 6 → A1 sheet
// Route::get('/form6', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_form6')->setPaper('a1', 'portrait');
//     return $pdf->download('Ap_form6.pdf');
// });

// // FORM 11 → A4 sheet
// Route::get('/form11', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_form11')->setPaper('a1', 'portrait');
//     return $pdf->download('Ap_form11.pdf');
// });

// // FORM A → A4 sheet
// Route::get('/formA', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formA')->setPaper('a4', 'portrait');
//     return $pdf->download('Ap_formA.pdf');
// });

// // FORM B → A4 sheet
// Route::get('/formB', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formB')->setPaper('a1', 'portrait');
//     return $pdf->download('Ap_formB.pdf');
// });

// // FORM C → A4 sheet
// Route::get('/formC', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formC')->setPaper('a1', 'portrait');
//     return $pdf->download('Ap_formC.pdf');
// });

// // FORM D → A4 sheet
// Route::get('/formD', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formD')->setPaper('a1', 'portrait');
//     return $pdf->download('Ap_formD.pdf');
// });

// // FORM E → A4 sheet
// Route::get('/formE', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formE')->setPaper('a4', 'portrait');
//     return $pdf->download('Ap_formE.pdf');
// });

// // FORM I → A4 sheet
// Route::get('/formI', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formI')->setPaper('a2', 'portrait');
//     return $pdf->download('Ap_formI.pdf');
// });

// // FORM II → A4 sheet
// Route::get('/formII', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formII')->setPaper('a2', 'portrait');
//     return $pdf->download('Ap_formII.pdf');
// });

// // FORM III → A4 sheet
// Route::get('/formIII', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formIII')->setPaper('a2', 'portrait');
//     return $pdf->download('Ap_formIII.pdf');
// });

// // FORM IV → A4 sheet
// Route::get('/formIV', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formIV')->setPaper('a2', 'portrait');
//     return $pdf->download('Ap_formIV.pdf');
// });

// // FORM V → A4 sheet
// Route::get('/formV', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formV')->setPaper('a2', 'portrait');
//     return $pdf->download('Ap_formV.pdf');
// });

// // FORM X → A4 sheet
// Route::get('/formX', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formX')->setPaper('a2', 'portrait');
//     return $pdf->download('Ap_formX.pdf');
// });

// // FORM XI → A4 sheet
// Route::get('/formXI', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formXI')->setPaper('a2', 'portrait');
//     return $pdf->download('Ap_formXI.pdf');
// });

// // FORM XII → A4 sheet
// Route::get('/formXII', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formXII')->setPaper('a2', 'portrait');
//     return $pdf->download('Ap_formXII.pdf');
// });

// // FORM XXII → A4 sheet
// Route::get('/formXXII', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formXXII')->setPaper('a2', 'portrait');
//     return $pdf->download('Ap_formXXII.pdf');
// });

// // FORM XXIII → A4 sheet
// Route::get('/formXXIII', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formXXIII')->setPaper('a2', 'portrait');
//     return $pdf->download('Ap_formXXIII.pdf');
// });

// // FORM XXV → A4 sheet
// Route::get('/formXXV', function () {
//     $pdf = Pdf::loadView('AndhraPradesh.Ap_formXXV')->setPaper('a2', 'portrait');
//     return $pdf->download('Ap_formXXV.pdf');
// });

// Andhra Pradesh Forms (Direct View Only)
Route::view('/form6', 'AndhraPradesh.Ap_form6');
Route::view('/form11', 'AndhraPradesh.Ap_form11');
Route::view('/formA', 'AndhraPradesh.Ap_formA');
Route::view('/formB', 'AndhraPradesh.Ap_formB');
Route::view('/formC', 'AndhraPradesh.Ap_formC');
Route::view('/formD', 'AndhraPradesh.Ap_formD');
Route::view('/formE', 'AndhraPradesh.Ap_formE');
Route::view('/formI', 'AndhraPradesh.Ap_formI');
Route::view('/formII', 'AndhraPradesh.Ap_formII');
Route::view('/formIII', 'AndhraPradesh.Ap_formIII');
Route::view('/formIV', 'AndhraPradesh.Ap_formIV');
Route::view('/formV', 'AndhraPradesh.Ap_formV');
Route::view('/formX', 'AndhraPradesh.Ap_formX');
Route::view('/formXI', 'AndhraPradesh.Ap_formXI');
Route::view('/formXII', 'AndhraPradesh.Ap_formXII');
Route::view('/formXXII', 'AndhraPradesh.Ap_formXXII');
Route::view('/formXXIII', 'AndhraPradesh.Ap_formXXIII');
Route::view('/formXXV', 'AndhraPradesh.Ap_formXXV');
