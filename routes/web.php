<?php

declare(strict_types=1);

use App\Http\Controllers\{
    AuditLogController,
    BedController,
    BuildingController,
    DashboardController,
    DoctorController,
    ExportController,
    FacilityCatalogController,
    FloorController,
    InpatientAdmissionController,
    MaintenanceScheduleController,
    NotificationController,
    NurseController,
    OutpatientVisitController,
    PatientController,
    RoomController,
    RoomFacilityController
};

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| PUBLIC WEBSITE RSGM
|--------------------------------------------------------------------------
|
| Semua halaman publik RSGM menggunakan wrapper:
| resources/views/pages/homepage/home.blade.php
|
*/

Route::get('/', function () {
    return view('pages.homepage.home');
})->name('home');


/*
|--------------------------------------------------------------------------
| INFORMASI
|--------------------------------------------------------------------------
*/

Route::get('/informasi/berita', function () {
    return view('pages.homepage.home');
})->name('informasi.berita');


/*
|--------------------------------------------------------------------------
| GALLERY
|--------------------------------------------------------------------------
*/

Route::get('/gallery', function () {
    return view('pages.homepage.home');
})->name('gallery');


/*
|--------------------------------------------------------------------------
| LAYANAN RSGM
|--------------------------------------------------------------------------
*/

Route::prefix('layanan')
    ->name('layanan.')
    ->group(function () {

        Route::get('/rawat-jalan', function () {
            return view('pages.homepage.home');
        })->name('rawat-jalan');

        Route::get('/rawat-inap', function () {
            return view('pages.homepage.home');
        })->name('rawat-inap');

        Route::get('/igd', function () {
            return view('pages.homepage.home');
        })->name('igd');

        Route::get('/radiologi', function () {
            return view('pages.homepage.home');
        })->name('radiologi');

        Route::get('/apotek', function () {
            return view('pages.homepage.home');
        })->name('apotek');

        Route::get('/dental-lab', function () {
            return view('pages.homepage.home');
        })->name('dental-lab');

        Route::get('/laboratorium-patologi', function () {
            return view('pages.homepage.home');
        })->name('lab-patologi');
    });


/*
|--------------------------------------------------------------------------
| TENTANG KAMI
|--------------------------------------------------------------------------
*/

Route::prefix('tentang-kami')
    ->name('tentang-kami.')
    ->group(function () {

        Route::get('/profil', function () {
            return view('pages.homepage.home');
        })->name('profil');

        Route::get('/capaian', function () {
            return view('pages.homepage.home');
        })->name('capaian');

        Route::get('/indikator', function () {
            return view('pages.homepage.home');
        })->name('indikator');
    });


/*
|--------------------------------------------------------------------------
| AUTHENTICATION HIS
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store']);
});


/*
|--------------------------------------------------------------------------
| AUTHENTICATED HIS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {


    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | Dashboard HIS
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | Master & Pelayanan HIS
    |--------------------------------------------------------------------------
    */

    Route::resources([
        'patients' => PatientController::class,
        'doctors' => DoctorController::class,
        'nurses' => NurseController::class,
        'outpatient-visits' => OutpatientVisitController::class,
        'inpatient-admissions' => InpatientAdmissionController::class,
        'buildings' => BuildingController::class,
        'floors' => FloorController::class,
        'rooms' => RoomController::class,
        'beds' => BedController::class,
    ]);


    /*
    |--------------------------------------------------------------------------
    | Rawat Inap
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/inpatient-admissions/{a}/transfer',
        [InpatientAdmissionController::class, 'transfer']
    )->name('inpatient-admissions.transfer');

    Route::post(
        '/inpatient-admissions/{a}/discharge',
        [InpatientAdmissionController::class, 'discharge']
    )->name('inpatient-admissions.discharge');


    /*
    |--------------------------------------------------------------------------
    | ADMIN ONLY
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Facility Catalog
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'facility-catalogs',
            FacilityCatalogController::class
        )->only([
            'index',
            'store',
            'update',
            'destroy',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Fasilitas Kamar
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/rooms/{room}/facilities',
            [RoomFacilityController::class, 'store']
        )->name('rooms.facilities.store');

        Route::put(
            '/room-facilities/{roomFacility}',
            [RoomFacilityController::class, 'update']
        )->name('room-facilities.update');

        Route::delete(
            '/room-facilities/{roomFacility}',
            [RoomFacilityController::class, 'destroy']
        )->name('room-facilities.destroy');


        /*
        |--------------------------------------------------------------------------
        | Maintenance
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'maintenance-schedules',
            MaintenanceScheduleController::class
        )->only([
            'index',
            'store',
            'update',
            'destroy',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Audit Log
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/audit-logs',
            [AuditLogController::class, 'index']
        )->name('audit.index');
    });


    /*
    |--------------------------------------------------------------------------
    | Notifications
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/notifications/{id}/read',
        [NotificationController::class, 'read']
    )->name('notifications.read');

    Route::post(
        '/notifications/read-all',
        [NotificationController::class, 'readAll']
    )->name('notifications.read-all');


    /*
    |--------------------------------------------------------------------------
    | Export
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/exports/patients/pdf',
        [ExportController::class, 'patientsPdf']
    )->name('exports.patients.pdf');

    Route::get(
        '/exports/patients/excel',
        [ExportController::class, 'patientsExcel']
    )->name('exports.patients.excel');
});