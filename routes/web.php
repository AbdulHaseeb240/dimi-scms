<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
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
    JadwalTaskController
};



// Route::get('/spaite-cache', [AuthController::class, 'sign_in']);
Route::get('/', [AuthController::class, 'sign_in']);Route::get('sign-in', [AuthController::class, 'sign_in'])->name('sign_in');
Route::get('/callback', [AuthController::class, 'handleProviderCallback']);
Route::get('login', [AuthController::class, 'redirectToKeycloak'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


// Switch Role
Route::post('/switch-role', [RoleController::class, 'switchRole'])->middleware('auth')->name('switch.role');
Route::get('/select-role', [RoleController::class, 'showRoleSelection'])->middleware('auth')->name('select.role');
Route::post('/select-role', [RoleController::class, 'storeRoleSelection'])->middleware('auth')->name('store.role');

// Apply the 'auth' and 'auth.role' middleware for role-based and authentication checks
Route::group(['middleware' => ['auth', 'role.permission']], function () {  // Use the role you want to restrict access to

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('roles', RoleController::class);

    // Permissions
    Route::resource('permissions', PermissionController::class);

    //Menus
    Route::resource('menus', MenuController::class);

    // Users
    Route::resource('users', UserController::class);
    Route::get('/keycloak-users-list', [UserController::class, 'keycloak_users_list'])->name('users.keycloak_users_list');

    // Fuel Prices
    Route::resource('petrol-price', PetrolPriceController::class);


    // TARBIYAT
    Route::resource('training', TrainingController::class);
    Route::post('training/update-status', [TrainingController::class, 'update_status'])->name('training.update_status');
    Route::get('training/show', [TrainingController::class, 'show'])->name('training.show');

    // Finance Permission
    Route::get('/finance_permission_create', [FinanceController::class, 'create'])->name('finance.permission');
    Route::post('/finance_permission_create', [FinanceController::class, 'create'])->name('finance.permission');
    Route::get('/clients', [FinanceController::class, 'getCountryClients'])->name('clients');
    Route::get('/client-departments', [FinanceController::class, 'getClientDepartments'])->name('client.departments');
    Route::get('/hierLevels', [FinanceController::class, 'getClientHierLevels'])->name('hier.levels');
    Route::get('/orgHierDetail', [FinanceController::class, 'orgHierDetail'])->name('org.hier.detail');
    Route::get('/selection', [FinanceController::class, 'loadSelection'])->name('load.selection');
    Route::get('taqaruri', [FinanceController::class, 'countryTaqaruri'])->name('taqaruri');
    Route::get('/get-selection-options', [FinanceController::class, 'getSelectionOptions'])->name('get.selection.options');

    // Welcome Message
    Route::resource('welcome-message', WelcomeMessageController::class);

    // Jadwal key kaam
    Route::resource('jadwal-form', JadwalTaskController::class);
    Route::get('jadwal-task-create-question', [JadwalTaskController::class,'createQuestion'])->name('jadwal.create-question');
    Route::post('jadwal-task-store-question', [JadwalTaskController::class,'storeQuestion'])->name('jadwal.store-question');
    
});
