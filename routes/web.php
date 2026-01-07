<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Auth\{AuthController, ForgotPasswordController};
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\{
    DashboardController,
    UserController,
    RoleController,
    PermissionController,
    MenuController,
    PetrolPriceController,
    TrainingController,
    FinanceController,
    WelcomeMessageController,
    JadwalTaskController,
    JDAssignController,
    HierarchyController,
    JadwalPermissionController,
    JDController,
    QuestionController,
    LanguageController,
    ScheduleDocumentController,
    MadaniMashwaraController,
    EventAttendanceController,
    JadwalReportController,
    ShuraReportController,
    RukneShura
};

Route::POST('/switch-locale', [LanguageController::class, 'swichLocale'])->middleware('auth')->name('switch-language');

// Attendance QR Code Scan
Route::get('/event-attendance/{mashwara_id}/{responsibility_id}/scan', [EventAttendanceController::class, 'scanAttendance'])
    ->name('event-attendance.scan');

Route::get('/check-keycloak-session', function () {
    $token = session('keycloak_access_token');

    if (!$token) {
        return response()->json(['valid' => false], 401);
    }

    $response = Http::withToken($token)->get(
        config('services.keycloak.base_url') .
            'realms/' . config('services.keycloak.realm') .
            '/protocol/openid-connect/userinfo'
    );

    if ($response->successful()) {
        return response()->json(['valid' => true], 200);
    } else {
        return response()->json(['valid' => false], 401);
    }
});

// Route::get('/spaite-cache', [AuthController::class, 'sign_in']);
Route::get('/', [AuthController::class, 'sign_in']);
Route::get('sign-in', [AuthController::class, 'sign_in'])->name('sign_in');
Route::get('/callback', [AuthController::class, 'handleProviderCallback']);
Route::get('login', [AuthController::class, 'redirectToKeycloak'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [ForgotPasswordController::class, 'forgot_password'])->name('forgot_password');

// Switch Role
Route::post('/switch-role', [RoleController::class, 'switchRole'])->middleware('auth')->name('switch.role');
Route::get('/select-role', [RoleController::class, 'showRoleSelection'])->middleware('auth')->name('select.role');
Route::post('/select-role', [RoleController::class, 'storeRoleSelection'])->middleware('auth')->name('store.role');

// Apply the 'auth' and 'auth.role' middleware for role-based and authentication checks
Route::get('/clients', [HierarchyController::class, 'getCountryClients'])->middleware('auth')->name('clients');
Route::get('/client-departments', [HierarchyController::class, 'getClientDepartments'])->middleware('auth')->name('client.departments');
Route::get('/hierLevels', [HierarchyController::class, 'getClientHierLevels'])->middleware('auth')->name('hier.levels');
Route::get('/orgHierDetail', [HierarchyController::class, 'orgHierDetail'])->middleware('auth')->name('org.hier.detail');
Route::get('/selection', [HierarchyController::class, 'loadSelection'])->middleware('auth')->name('load.selection');
Route::get('taqaruri', [HierarchyController::class, 'countryTaqaruri'])->middleware('auth')->name('taqaruri');
Route::post('/search-hierarchy', [HierarchyController::class, 'searchHierarchy'])->middleware('auth')->name('search.hierarchy');
Route::post('/get-selected-jd', [JDController::class, 'searchSelectedJd'])->middleware('auth')->name('search.selected_jd');
Route::post('/languages', [HierarchyController::class, 'getLanguages'])->middleware('auth')->name('getLanguages');
Route::post('/get-multiple-client-departs', [HierarchyController::class, 'getMultipleClientsDepts'])->middleware('auth')->name('getMultipleClientsDepts');
Route::post('/check-jadwal-title', [JDController::class, 'checkJadwalTitle'])->name('check.jadwal.title');
Route::post('/jadwal-task-selected', [JDController::class, 'getSelectedJadwalTasks'])->name('jadwal.task.selected');

Route::group(['middleware' => ['auth', 'role.permission']], function () {  // Use the role you want to restrict access to
    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    // Roles
    Route::resource('roles', RoleController::class);
    Route::post('/clients-roles', [RoleController::class, 'clients_roles'])->name('roles.clients_roles');

    // Permissions
    Route::resource('permissions', PermissionController::class);

    //Menus
    Route::resource('menus', MenuController::class);

    // Users
    Route::resource('users', UserController::class);
    Route::post('/users/remove-permissions', [UserController::class, 'users_remove_permissions'])->name('users.users_remove_permissions');
    Route::post('/users/{id}/edit-form-html', [UserController::class, 'editFormHtml'])->name('users.edit_form_html');
    Route::post('/users-fetch-heierarchy', [UserController::class, 'users_fetch_heierarchy'])->name('users.fetchHierarchyName');
    Route::get('/keycloak-users-list', [UserController::class, 'keycloak_users_list'])->name('users.keycloak_users_list');
    Route::post('/keycloak-users-list/update', [UserController::class, 'keycloak_users_list_update'])->name('users.keycloak_users_list_update');
    Route::post('/update-schedule-delay', [UserController::class, 'updateScheduleDelay'])->name('users.update_schedule_delay');

    // Fuel Prices
    Route::resource('petrol-price', PetrolPriceController::class);

    // TARBIYAT
    Route::resource('training', TrainingController::class);
    Route::post('training/update-status', [TrainingController::class, 'update_status'])->name('training.update_status');
    Route::get('training/show', [TrainingController::class, 'show'])->name('training.show');
    Route::post('/training-language-remove', [TrainingController::class, 'deleteTranslation'])->name('training.language.destroy');

    // Finance Permission
    Route::resource('finance-permission', FinanceController::class);

    // Madani Mashwara
    Route::resource('madani-mashwara', MadaniMashwaraController::class);
    Route::post('madani-mashwara/update-status', [MadaniMashwaraController::class, 'update_status'])->name('madani-mashwara.update_status');

    // Event Attendance 
    Route::resource('event-attendance', EventAttendanceController::class);
    Route::post('/event-attendance/update-attendance', [EventAttendanceController::class, 'updateAttendance'])->name('event-attendance.update-attendance');

    // Welcome Message
    Route::resource('welcome-message', WelcomeMessageController::class);

    // Jadwal key kaam
    Route::resource('task', JadwalTaskController::class);
    Route::post('task/update-status/{id}', [JadwalTaskController::class, 'taskUpdateStatus'])->name('task.update-status');
    Route::resource('question', QuestionController::class);
    Route::post('question/update-status/{id}', [QuestionController::class, 'questionUpdateStatus'])->name('question.update.status');

    // Jadwal Permission
    Route::resource('jadwal-permission', JadwalPermissionController::class);
    Route::get('jadwal-permission/{id}/duplicate', [JadwalPermissionController::class, 'duplicate_permission_entry'])->name('jadwal.permission.duplicate');

    //Jadwal
    Route::resource('jadwal', JDController::class);
    Route::get('/jadwal/{id}/view', [JDController::class, 'view'])->name('jadwal.view');
    Route::get('/jadwal-task-search', [JDController::class, 'searchJadwalTask'])->name('jadwal.task.search');

    // JD Check
    Route::get('jd/check-jd', [JDController::class, 'check_jd'])->name('jd.check_jd');

    // JD Assign
    Route::resource('jd-assign', JDAssignController::class);
    Route::prefix('admin')->group(function () {
        Route::resource('schedule-document', ScheduleDocumentController::class);
        Route::get('schedule-document/show-list', [ScheduleDocumentController::class, 'show'])->name('schedule-document.show');
        Route::post('schedule-document/update-status', [ScheduleDocumentController::class, 'update_status'])->name('schedule-document.update_status');
        Route::post('/schedule-document-language-remove', [ScheduleDocumentController::class, 'deleteTranslation'])->name('schedule-document.language.destroy');
    });
    Route::get('advance-jadwal-entry', [JDController::class, 'create_advance_jadwal'])->name('advance.jadwal.entry');
    Route::post('/advance-jadwal/get-dates', [JDController::class, 'getDates'])->name('advance.jadwal.getDates');
    Route::post('/jadwal/store-advance', [JDController::class, 'storeAdvanceJadwal'])->name('jadwal.store.advance');
    Route::post('/jadwal/delete-advance', [JDController::class, 'deleteAdvanceJadwal'])->name('jadwal.delete.advance');

    Route::get('practical-jadwal', [JDController::class, 'practicalJadwal'])->name('practical.jadwal');
    Route::post('/jadwal/get-tasks-by-date', [JDController::class, 'getTasksByDate'])->name('jadwal.get-tasks-by-date');
    Route::post('/jadwal/update-practical-jadwal', [JDController::class, 'updatePracticalJadwal'])->name('jadwal.update-practical-jadwal');
    Route::post('/jadwal/submit-practical-jadwal', [JDController::class, 'submitPracticalJadwal'])->name('jadwal.submit-practical-jadwal');

    Route::post('jadwal/tasks/store', [JDController::class, 'storeSingleTask'])->name('jadwal.tasks.store');
    Route::post('/attendance-practicalJadwal', [EventAttendanceController::class, 'saveAttendancePracticalJadwal'])->name('event-attendance.practicalJadwal');
    //Routes Rukne Shura
    Route::get('jd-assign-rukn-shura', [RukneShura::class, 'createJdShura'])->name('jd-assign.shura.create');
    Route::get('jd-assign-rukn-shura-dept', [RukneShura::class, 'createJdShuraDept'])->name('jd-assign.shura-dept.create');
    Route::post('jd-assign-rukn-shura-store', [RukneShura::class, 'storeJdRukneShura'])->name('jd-assign.shura.store');
    Route::get('advance-jadwal-entry-shura', [RukneShura::class, 'create_advance_jadwal'])->name('advance.jadwal.entry.shura');
    Route::post('/jadwal/store-advance-shura', [RukneShura::class, 'storeAdvanceJadwal'])->name('jadwal.store.advance.shura');
    Route::get('jd/check-jd-shura', [RukneShura::class, 'check_jd_shura'])->name('jd.check_jd_shura');
    Route::get('jd/check-jd-shura-dept', [RukneShura::class, 'check_jd_shura_dept'])->name('jd.check_jd_shura_dept');
    Route::post('/get-selected-jd-shura', [RukneShura::class, 'searchSelectedJd'])->middleware('auth')->name('search.selected_jd_shura');
    Route::post('/get-selected-jd-shura-dept', [RukneShura::class, 'searchSelectedDeptJd'])->middleware('auth')->name('search.selected_jd_shura_dept');
    Route::get('practical-jadwal-shura', [RukneShura::class, 'practicalJadwal'])->name('practical.jadwal.shura');
    Route::post('get-shura-tasks-by-date', [RukneShura::class, 'getTasksByDate'])->name('jadwal.get-shura-tasks-by-date');
    Route::post('jadwal/shura/tasks/store', [RukneShura::class, 'storeSingleTask'])->name('jadwal.shura.tasks.store');
    Route::post('/jadwal/update-shura-practical-jadwal', [RukneShura::class, 'updatePracticalJadwal'])->name('jadwal.update-shura-practical-jadwal');
    Route::post('/jadwal/submit-shura-practical-jadwal', [RukneShura::class, 'submitPracticalJadwal'])->name('jadwal.submit-shura-practical-jadwal');
    Route::post('/attendance-shuraPracticalJadwal', [RukneShura::class, 'saveAttendancePracticalJadwal'])->name('event-attendance.shuraPracticalJadwal');
    Route::post('/advance-jadwal/shura/get-dates', [RukneShura::class, 'getDates'])->name('advance.jadwal.shura.getDates');
    //schedule assign number
    Route::get('/jd/submission-number', [JDController::class, 'createJdSubmissionsNo'])->name('jd.submission.no');
    Route::post('/jd/submission-number', [JDController::class, 'storeJdSubmissionNumber'])
    ->name('jd.submission.no.store');
    Route::get('/jd/submission-number-list', [JDController::class, 'listJdSubmissionsNo'])->name('list.submission.no');    
    Route::get('/submission/point/settings', [JDController::class, 'submissionPointSettings'])->name('submission.point.settings');
    //monthly summary Report 
    Route::get('monthly-summary-report', [JadwalReportController::class, 'monthlySummaryReport'])
    ->name('monthly.summaryJadwal.report');
    Route::post('monthly-get-summary-jadwal-report', [JadwalReportController::class, 'monthlyGetJadwalSummaryReport'])->name('monthly-get-summary.jadwal-report');    
    Route::post('download-monthly-summary-excel', [JadwalReportController::class, 'downloadMonthlySummaryExcel'])
    ->name('monthly-summary.excel');
    Route::post('download-monthly-summary-pdf', [JadwalReportController::class, 'downloadMonthlySummaryPdf'])
    ->name('monthly-summary.pdf');
    //monthly summary shura dept
    Route::get('shura-dept-monthly-summary', [ShuraReportController::class, 'shuraDeptMonthlySummary'])->name('shura.dept.monthly.summary'); 
    //bulk advance jadwal
    Route::get('bulk-advance-jadwal-entry', [JDController::class, 'bulk_create_advance_jadwal'])->name('bulk-advance.jadwal.entry');
    Route::post('jadwal/bulk-store-advance-entry', [JDController::class, 'bulk_storeAdvanceJadwal'])->name('jadwal.bulk-store.advance.shura');
    Route::post('/jadwal/get-work-types', [JDController::class, 'getWorkTypesAjax'])->name('jadwal.getWorkTypesAjax');
    //jadwal Monthly Report
    Route::get('jadwal-report', [JadwalReportController::class, 'monthlyCreateJadwalreport'])->name('monthly.jadwal.report');
    Route::post('/jadwal-report/pdf', [JadwalReportController::class, 'downloadJadwalReportPdf'])->name('download.jadwal.report.pdf');
    Route::post('/jadwal-report/excel', [JadwalReportController::class, 'downloadJadwalReportExcel'])->name('download.jadwal.report.excel');
    Route::post('monthly-get-jadwal-report', [JadwalReportController::class, 'monthlyGetJadwalReport'])->name('monthly-get.jadwal-report');
    // Shura jadwal Monthly Report
    Route::get('shura-dept-jadwal-report', [ShuraReportController::class, 'shuraDeptJadwalReportForm'])->name('shura.dept.jadwal.report.form');
    Route::get('shura-jadwal-report', [ShuraReportController::class, 'shuraJadwalReportForm'])->name('shura.jadwal.report.form');
    Route::post('generate-shura-jadwal-report', [ShuraReportController::class, 'generateShuraJadwalReport'])->name('generate.shura.jadwal.report');
    Route::post('/shura-jadwal-report/pdf', [ShuraReportController::class, 'downloadShuraJadwalReportPdf'])->name('download.shura.jadwal.report.pdf');
    Route::post('/shura-jadwal-report/excel', [ShuraReportController::class, 'downloadShuraJadwalReportExcel'])->name('download.shura.jadwal.report.excel');
});

