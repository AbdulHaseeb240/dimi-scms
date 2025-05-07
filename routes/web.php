<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{AuthController, ForgotPasswordController};
use App\Http\Controllers\{DashboardController, UserController, RoleController, PermissionController, MenuController, PetrolPriceController, TrainingController, FinanceController,
     WelcomeMessageController, JadwalTaskController, JDAssignController,
    HierarchyController,
    JDController};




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
Route::get('/clients', [HierarchyController ::class, 'getCountryClients'])->middleware('auth')->name('clients');
Route::get('/client-departments', [HierarchyController ::class, 'getClientDepartments'])->middleware('auth')->name('client.departments');
Route::get('/hierLevels', [HierarchyController ::class, 'getClientHierLevels'])->middleware('auth')->name('hier.levels');
Route::get('/orgHierDetail', [HierarchyController ::class, 'orgHierDetail'])->middleware('auth')->name('org.hier.detail');
Route::get('/selection', [HierarchyController ::class, 'loadSelection'])->middleware('auth')->name('load.selection');
Route::get('taqaruri', [HierarchyController ::class, 'countryTaqaruri'])->middleware('auth')->name('taqaruri');
Route::post('/search-hierarchy', [HierarchyController::class, 'searchHierarchy'])->middleware('auth')->name('search.hierarchy');
Route::post('/get-selected-jd', [JDController::class, 'searchSelectedJd'])->middleware('auth')->name('search.selected_jd');

// JD Assign
Route::resource('jd-assign', JDAssignController::class)->middleware('auth');


// JD Create
Route::get('jd-create', [JDController::class, 'index'])->name('jd.create')->middleware('auth');
Route::post('jd-create', [JDController::class, 'store'])->name('jd.create')->middleware('auth');

// JD List
Route::get('/jadwal', [JDController::class, 'create'])->name('jadwal.index');
Route::get('/jadwal/{id}/view', [JDController::class, 'view'])->name('jadwal.view');
Route::get('/jadwal/{id}/edit', [JDController::class, 'edit'])->name('jadwal.edit');
Route::post('/jadwal/store', [JDController::class, 'save'])->name('jadwal.store');



Route::group(['middleware' => ['auth', 'role.permission']], function () {  // Use the role you want to restrict access to
    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Roles
    Route::resource('roles', RoleController::class);

    // Permissions
    Route::resource('permissions', PermissionController::class);

    //Menus
    Route::resource('menus', MenuController::class);

    // Users
    Route::resource('users', UserController::class);
    Route::get('/keycloak-users-list', [UserController::class, 'keycloak_users_list'])->name('users.keycloak_users_list');
    Route::post('/keycloak-users-list/update', [UserController::class, 'keycloak_users_list_update'])->name('users.keycloak_users_list_update');

    // Fuel Prices
    Route::resource('petrol-price', PetrolPriceController::class);


    // TARBIYAT
    Route::resource('training', TrainingController::class);
    Route::post('training/update-status', [TrainingController::class, 'update_status'])->name('training.update_status');
    Route::get('training/show', [TrainingController::class, 'show'])->name('training.show');

    // Finance Permission
    Route::get('/finance-permission', [FinanceController::class, 'create'])->name('finance.permission');
    Route::post('/finance-permission', [FinanceController::class, 'store'])->name('finance.permission');
    

    // Welcome Message
    Route::resource('welcome-message', WelcomeMessageController::class);

    // Jadwal key kaam
    Route::resource('jadwal-form', JadwalTaskController::class);
    Route::post('jadwal-form/update-status/{id}', [jadwalTaskController::class,'taskUpdateStatus'])->name('jadwal-form.update-status');
    Route::get('jadwal-task/create-question', [JadwalTaskController::class,'createQuestion'])->name('jadwal.create-question');
    Route::post('jadwal-task/store-question', [JadwalTaskController::class,'storeQuestion'])->name('jadwal.store-question');
    Route::get('jadwal-task/question-list', [JadwalTaskController::class,'listQuestion'])->name('jadwal.list-question');
    Route::post('question/update-status/{id}', [JadwalTaskController::class, 'questionUpdateStatus'])->name('jadwal.question-update-status');
    


    Route::get('jd/check-jd', [JDController::class, 'check_jd'])->name('jd.check_jd');

});
