<?php

use App\Exports\BlacklistedEmployeesExport;
use App\Models\EmployeeShift;
use App\Models\AdjustmentType;
use App\Exports\EmployeePunish;
use App\Models\EmployeeAbsence;
use App\Models\EmployeeAttendance;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PunishmentController;
use App\Http\Controllers\AssignSalaryController;
use App\Http\Controllers\EmployeeInfoController;
use App\Http\Controllers\EmployeeLeaveController;
use App\Http\Controllers\EmployeeShiftController;
use App\Http\Controllers\PublicHolidayController;
use App\Http\Controllers\AdjustmentTypeController;
use App\Http\Controllers\AssignPositionController;
use App\Http\Controllers\ManualOvertimeController;
use App\Http\Controllers\DailyAttendanceController;
use App\Http\Controllers\EmployeeAbsenceController;
use App\Http\Controllers\LeaveManagementController;
use App\Http\Controllers\MonthlyOvertimeController;
use App\Http\Controllers\AssignDepartmentController;
use App\Http\Controllers\OfficeDepartmentController;
use App\Http\Controllers\MonthlyAttendanceController;
use App\Http\Controllers\DepartmentPositionController;
use App\Http\Controllers\EmployeeAttendanceController;
use App\Http\Controllers\EmployeePunishmentController;
use App\Http\Controllers\AssignDefaultSalaryController;
use App\Http\Controllers\EmployeeBlacklistController;
use App\Http\Controllers\ShiftReplacementController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MonthlyPunishmentController;
use App\Http\Controllers\RoleController;
use Illuminate\Http\Request; 
use App\Exports\ActiveEmployeesExport;
// use Maatwebsite\Excel\Facades\Excel;

// use GuzzleHttp\Psr7\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});




Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('employee',EmployeeInfoController::class);
    Route::get('/employee/export/active', function () {
    return Excel::download(new ActiveEmployeesExport, 'active_employees.xlsx');
})->name('employee.export.active');

    Route::get('/employee/get_department/{office_id}', [EmployeeInfoController::class, 'getDepartments']);
    Route::get('/employee/get_position/{office_id}/{department_id}', [EmployeeInfoController::class, 'getPositions']);
    Route::get('/employee/get_default_salary/{office_id}/{department_id}/{position_id}', [EmployeeInfoController::class, 'getDefaultSalary']);
    Route::get('/employee/get_township_by_region/{region_id}', [EmployeeInfoController::class, 'getTownshipByRegion']);

    Route::post('employee/change_inactive/{employee_id}', [EmployeeInfoController::class, 'changeInactive'])->name('employee.change_inactive');
    Route::post('employee/change_active/{employee_id}', [EmployeeInfoController::class, 'changeActive'])->name('employee.change_active');
    Route::resource('roles', RoleController::class)->middleware('auth');

    // Blacklist employee
    Route::post('employee/blacklist/{employee_id}', [EmployeeInfoController::class, 'blacklist'])->name('employee.blacklist');

    // Remove employee from blacklist
    Route::post('employee/remove_blacklist/{employee_id}', [EmployeeInfoController::class, 'removeBlacklist'])->name('employee.remove_blacklist');

    Route::get('/employee_blacklist/export', function (Request $request) {
        return Excel::download(new BlacklistedEmployeesExport($request->employee_id), 'blacklisted_employees.xlsx');
    })->name('employee_blacklist.export');

    Route::resource('punishment',PunishmentController::class);
    Route::resource('leave_type',LeaveTypeController::class);
    Route::resource('employee_leave',EmployeeLeaveController::class);
    Route::resource('employee_punish',EmployeePunishmentController::class);
    Route::resource('position',PositionController::class);
    Route::resource('office',OfficeController::class);
    Route::resource('department',DepartmentController::class);
    Route::resource('public_holiday',PublicHolidayController::class);
    Route::resource('assign_department',AssignDepartmentController::class);
    Route::resource('shift',ShiftController::class);
    Route::resource('user', UserController::class);
    
    Route::resource('assign_position',AssignPositionController::class);
    Route::get('assign_position/{office_id}/{department_id}/edit', [AssignPositionController::class, 'edit'])->name('assign_position.edit');
    Route::post('assign_position/update', [AssignPositionController::class, 'update'])->name('assign_position.update');


    Route::resource('education',EducationController::class);
  
    Route::resource('assign_default_salary',AssignDefaultSalaryController::class);
    Route::get('assign_default_salary/{office_id}/{department_id}/{position_id}/edit', [AssignDefaultSalaryController::class, 'edit'])->name('assign_default_salary.edit');
    Route::post('assign_default_salary/update', [AssignDefaultSalaryController::class, 'update'])->name('assign_default_salary.update');

    Route::resource('employee_shift',EmployeeShiftController::class);
    Route::resource('adjustment_type',AdjustmentTypeController::class);
    Route::resource('manual_overtime',ManualOvertimeController::class);
    Route::resource('employee_absence', EmployeeAbsenceController::class);
    Route::resource('shift_replacement', ShiftReplacementController::class);
    Route::resource('employee_blacklist', EmployeeBlacklistController::class);

    Route::post('change-absence-to-leave/{id}', [LeaveManagementController::class, 'changeAbsenceToLeave'])->name('leave_management.change_absence_to_leave');
    Route::post('change_absence_to_shift/{id}', [LeaveManagementController::class, 'changeAbsenceToShift'])->name('leave_management.change_absence_to_shift');
    Route::post('save_absence_to_shift/{id}', [LeaveManagementController::class, 'saveAbsenceToShift'])->name('leave_management.save_absence_to_shift');
    
    //Excel Export
    Route::get('export-employee-punish', [EmployeePunishmentController::class, 'exportExcel'])->name('employee_punish.export');
    Route::get('export-employee-leave', [EmployeeLeaveController::class, 'exportExcel'])->name('employee_leave.export');
    Route::get('export-employee-info', [EmployeeInfoController::class, 'exportExcel'])->name('employee_info.export');
    Route::get('export-department-position', [DepartmentPositionController::class, 'exportExcel'])->name('department_positions.export');
    Route::get('export-department', [DepartmentController::class, 'exportExcel'])->name('department.export');
    Route::get('export-office', [OfficeController::class, 'exportExcel'])->name('office.export');
    Route::get('export-position', [PositionController::class, 'exportExcel'])->name('position.export');

    Route::get('/punishment-report/export', [MonthlyPunishmentController::class, 'export'])->name('punish_report.export');

    //Import Excel
    Route::post('import-employee-info', [EmployeeInfoController::class, 'importExcel'])->name('employee_info.import');

    Route::get('sample-import-employee', [EmployeeInfoController::class, 'sampleImportExcel'])->name('employee_info.sample_import');
    

    //Report
    Route::get('monthly_attendance/report', [MonthlyAttendanceController::class, 'report'])->name('monthly_attendance.report');
    Route::get('monthly_overtime/report', [MonthlyOvertimeController::class, 'report'])->name('monthly_overtime.report');
    Route::get('punish_report', [MonthlyPunishmentController::class, 'report'])->name('punish_report');
    Route::get('monthly_attendance', [MonthlyAttendanceController::class, 'index'])->name('monthly_attendance.index');
    Route::get('monthly_overtime', [MonthlyOvertimeController::class, 'index'])->name('monthly_overtime.index');
    Route::get('daily_attendance', [DailyAttendanceController::class, 'index'])->name('daily_attendance.index');
    Route::get('daily_attendance/{employee_attendance_id}', [DailyAttendanceController::class, 'edit'])->name('daily_attendance.edit');
    Route::post('daily_attendance/{employee_attendance_id}', [DailyAttendanceController::class, 'update'])->name('daily_attendance.update');
    
    Route::get('monthly_overtime/calculate', [MonthlyOvertimeController::class, 'calculate'])->name('monthly_overtime.calculate');
    Route::get('monthly_overtime/calculate_index', [MonthlyOvertimeController::class, 'calculateIndex'])->name('monthly_overtime.calculate_index');

    Route::get('monthly_overtime/report', [MonthlyOvertimeController::class, 'report'])->name('monthly_overtime.report');
    Route::get('monthly_overtime/index', [MonthlyOvertimeController::class, 'index'])->name('monthly_overtime.index');

    //config
    Route::get('setting/sync_fingerprint', [SettingController::class, 'syncFingerprint'])->name('setting.sync_fingerprint');
    Route::get('setting/sync_attendance', [SettingController::class, 'syncAttendance'])->name('setting.sync_attendance');
    Route::get('setting/sync_absence', [SettingController::class, 'syncAbsence'])->name('setting.sync_absence');

    Route::get('/download-excel', function () {
        $filePath = storage_path('app/public/excel/null_attendance_data.xlsx');
        return response()->download($filePath, 'null_attendance_data.xlsx');
    });

});

require __DIR__.'/auth.php';
