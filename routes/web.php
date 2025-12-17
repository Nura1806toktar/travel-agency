<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    CountryController,
    CityController,
    HotelController,
    ClientController,
    EmployeeController,
    TourController,
    ContractController,
    ReportController
};
use App\Models\{Client, Employee, Tour, Contract};


// -------------------------
// DASHBOARD
// -------------------------
Route::get('/dashboard', function() {
    $stats = [
        'clients' => Client::count(),
        'employees' => Employee::count(),
        'tours' => Tour::count(),
        'contracts' => Contract::count(),
        'income' => Contract::sum('total_price'),
    ];
    return view('dashboard', compact('stats'));
})->name('dashboard');


// -------------------------
// HOME → Countries
// -------------------------
Route::get('/', fn() => redirect()->route('countries.index'));


// -------------------------
// CRUD ROUTES
// -------------------------

// Full CRUD
Route::resource('countries', CountryController::class);
Route::resource('cities', CityController::class);
Route::resource('hotels', HotelController::class);

// Only index (as you wanted)
Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/contracts', [ContractController::class, 'index'])->name('contracts.index');


// -------------------------
// CONTRACT PDF
// -------------------------
/*Route::get('contracts/{contract}/pdf', [ContractController::class, 'pdf'])
    ->name('contracts.pdf');*/


// -------------------------
// REPORTS (HTML + PDF)
// -------------------------

Route::prefix('reports')->group(function () {

    Route::get('/', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/contracts', [ReportController::class, 'contractsList'])
        ->name('reports.contractsList');

    Route::get('/contracts/{id}', [ReportController::class, 'contractReport'])
        ->name('reports.contractReport');

    // Басқа есептер
    Route::get('/employee-income', [ReportController::class, 'employeesIncome'])->name('reports.employeeIncome');
    Route::get('/customers-by-address', [ReportController::class, 'customersByAddress'])->name('reports.customersByAddress');
    Route::get('/tours-by-country', [ReportController::class, 'toursByCountry'])->name('reports.toursByCountry');
    Route::get('/tours-by-price', [ReportController::class, 'toursByPrice'])->name('reports.toursByPrice');
    Route::get('/popular-services', [ReportController::class, 'popularServices'])->name('reports.popularServices');
    Route::get('/customer-history/{id}', [ReportController::class, 'customerHistory'])->name('reports.customerHistory');

    Route::get('/employee-daily', [ReportController::class, 'employeeDailyReport'])->name('reports.employeeDailyReport');
    Route::get('/tours-year', [ReportController::class, 'toursOfYear'])->name('reports.toursOfYear');
    Route::get('/last-minute', [ReportController::class, 'lastMinuteTours'])->name('reports.lastMinuteTours');
    Route::get('/reports/full/pdf', [ReportController::class, 'fullReportPdf'])
        ->name('reports.full.pdf');

});
