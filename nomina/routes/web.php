<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PeriodController;
use App\Http\Controllers\IncidenceController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\VacationRequestController;
use App\Http\Controllers\NominaController;

use App\Http\Controllers\AnnouncementController;

use App\Http\Controllers\FiniquitoController;
use App\Http\Controllers\MagazineController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\EmployeeIncidenceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\DepartmentHeadController;
use App\Http\Controllers\VacacionController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\DiaFestivoController;
use App\Http\Controllers\EquipmentRequestController;
use App\Http\Controllers\ReglamentoController;
use App\Http\Controllers\ExpedienteController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Módulo de Vacaciones (Nuevo)
    Route::get('/vacations/calendar', [CalendarioController::class, 'index'])->name('vacations.calendar');
    Route::get('/vacations/calendar/data', [CalendarioController::class, 'getData'])->name('vacations.calendar.data');
    Route::post('/vacations/{vacacion}/approve', [VacacionController::class, 'approve'])->name('vacations.approve');
    Route::post('/vacations/{vacacion}/reject', [VacacionController::class, 'reject'])->name('vacations.reject');
    Route::resource('vacations', VacacionController::class);
    
    // Días Festivos
    Route::resource('holidays', DiaFestivoController::class);

    Route::get('/reglamento', [ReglamentoController::class, 'index'])->name('reglamentos.index');
    
    // Módulo de Expedientes
    Route::resource('expedientes', ExpedienteController::class);
    Route::delete('expedientes/archivo/{archivo}', [ExpedienteController::class, 'destroyArchivo'])->name('expedientes.archivo.destroy');

    Route::post('/reglamento', [ReglamentoController::class, 'store'])->name('reglamentos.store');
    Route::post('/reglamento/{reglamento}/confirm', [ReglamentoController::class, 'confirm'])->name('reglamentos.confirm');

    Route::get('/equipment-requests', [EquipmentRequestController::class, 'index'])->name('equipment_requests.index');
    Route::post('/equipment-requests/{request}/approve', [EquipmentRequestController::class, 'approve'])->name('equipment_requests.approve');

    Route::resource('attendances', AttendanceController::class)->only(['index', 'store', 'create']); 
    
    // Agenda Cultural / Calendario
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
    Route::get('/activities/events', [ActivityController::class, 'getEvents'])->name('activities.events');
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
    Route::put('/activities/{activity}', [ActivityController::class, 'update'])->name('activities.update');
    Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');

    Route::get('/nomina', [NominaController::class, 'index'])->name('nomina.index');

    // Revista Digital
    Route::get('/magazine', [MagazineController::class, 'index'])->name('magazine.index');
    Route::get('/magazine/post/{magazine}', [MagazineController::class, 'show'])->name('magazine.show');

    // Registro Diario de Incidencias
    Route::get('/employee-incidences', [EmployeeIncidenceController::class, 'index'])->name('employee-incidences.index');
    Route::post('/employee-incidences', [EmployeeIncidenceController::class, 'store'])->name('employee-incidences.store');
    Route::get('/employee-incidences/{employeeIncidence}/edit', [EmployeeIncidenceController::class, 'edit'])->name('employee-incidences.edit');
    Route::put('/employee-incidences/{employeeIncidence}', [EmployeeIncidenceController::class, 'update'])->name('employee-incidences.update');
    Route::delete('/employee-incidences/{employeeIncidence}', [EmployeeIncidenceController::class, 'destroy'])->name('employee-incidences.destroy');
    
    Route::resource('employees', EmployeeController::class)->only(['index', 'create', 'store', 'show']);

    Route::middleware(['role:admin'])->group(function () {
        Route::resource('employees', EmployeeController::class)->only(['edit', 'update', 'destroy']);
        Route::get('/magazine-admin', [MagazineController::class, 'admin'])->name('magazine.admin');
        Route::get('/magazine/create', [MagazineController::class, 'create'])->name('magazine.create');
        Route::post('/magazine', [MagazineController::class, 'store'])->name('magazine.store');
        Route::get('/magazine/{magazine}/edit', [MagazineController::class, 'edit'])->name('magazine.edit');
        Route::put('/magazine/{magazine}', [MagazineController::class, 'update'])->name('magazine.update');
        Route::delete('/magazine/{magazine}', [MagazineController::class, 'destroy'])->name('magazine.destroy');

        Route::resource('departments', DepartmentController::class);
        Route::resource('department-heads', DepartmentHeadController::class)->parameters(['department-heads' => 'head']);
        Route::resource('periods', PeriodController::class);
        Route::resource('incidences', IncidenceController::class);
        Route::resource('announcements', AnnouncementController::class);
        Route::get('finiquitos', [FiniquitoController::class, 'index'])->name('finiquitos.index');
        Route::get('finiquitos/create/{employee}', [FiniquitoController::class, 'create'])->name('finiquitos.create');
        Route::post('finiquitos', [FiniquitoController::class, 'store'])->name('finiquitos.store');
        
        // Full access to attendances for admin
        Route::resource('attendances', AttendanceController::class)->except(['index', 'store', 'create']);
        
        // Custom Admin Actions
        Route::post('periods/{period}/close', [PeriodController::class, 'close'])->name('periods.close');

        // Configuración Global
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
