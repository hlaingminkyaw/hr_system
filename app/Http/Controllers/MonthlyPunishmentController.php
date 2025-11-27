<?php

namespace App\Http\Controllers;

use App\Exports\EmployeePunish;
use App\Models\EmployeePunishment;
// use DataTables;
use Yajra\DataTables\Facades\DataTables;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Exports\EmployeePunishExport;
use Maatwebsite\Excel\Facades\Excel;

class MonthlyPunishmentController extends Controller
{
    public function report(Request $request)
    {
        $query = EmployeePunishment::with(['employee', 'employee.employeeHistory.positionHistory.department',
        'employee.employeeHistory.positionHistory.office', 'punishment']);
        // dd($query->all());

        // Filter by date range if provided
        if ($request->filled('date_range')) {
            $split_date = explode(" - ", $request->date_range);
            $start_date = Carbon::createFromFormat('m/d/Y', trim($split_date[0]))->format('Y-m-d');
            $end_date = Carbon::createFromFormat('m/d/Y', trim($split_date[1]))->format('Y-m-d');
        
            $query->where(function ($q) use ($start_date, $end_date) {
                $q->whereBetween('start_date', [$start_date, $end_date])
                  ->orWhereBetween('end_date', [$start_date, $end_date]);
            });
        }
        

        // $punishments = $query->latest()->get();
        $punishments = $query->latest()->paginate(10);

        // dd($punishments);

        return view('punishment.report', compact('punishments'));
    }
    // public function report(Request $request)
    // {
    //     $query = EmployeePunishment::with([
    //         'employee', 
    //         'employee.employeeHistory.positionHistory.department',
    //         'employee.employeeHistory.positionHistory.office',
    //         'employee.employeeHistory.positionHistory.position',
    //         'punishment'
    //     ]);
    
    //     if ($request->filled('date_range')) {
    //         $split_date = explode(" - ", $request->date_range);
    //         $start_date = Carbon::createFromFormat('m/d/Y', trim($split_date[0]))->format('Y-m-d');
    //         $end_date = Carbon::createFromFormat('m/d/Y', trim($split_date[1]))->format('Y-m-d');
    
    //         $query->where(function ($q) use ($start_date, $end_date) {
    //             $q->whereBetween('start_date', [$start_date, $end_date])
    //               ->orWhereBetween('end_date', [$start_date, $end_date]);
    //         });
    //     }
    
    //     // If AJAX request from DataTables, return JSON
    //     if ($request->ajax()) {
    //         return DataTables::of($query)
    //             ->addIndexColumn()
    //             ->addColumn('employee', fn($row) => $row->employee->name ?? '-')
    //             ->addColumn('office_name', fn($row) => optional($row->employee->employeeHistory->positionHistory->office)->office_name)
    //             ->addColumn('department_name', fn($row) => optional($row->employee->employeeHistory->positionHistory->department)->department_name)
    //             ->addColumn('position_name', fn($row) => optional($row->employee->employeeHistory->positionHistory->position)->position_name)
    //             ->addColumn('punishment_name', fn($row) => optional($row->punishment)->punishment_name)
    //             ->rawColumns(['employee', 'office_name', 'department_name', 'position_name', 'punishment_name'])
    //             ->make(true);
    //     }
    
    //     // For normal (non-AJAX) page load (not used now but kept for fallback)
    //     return view('punishment.report', ['punishments' => collect()]);
    // }
    
   
    public function export(Request $request)
    {
        $query = EmployeePunishment::with([
            'employee',
            'employee.employeeHistory.positionHistory.department',
            'employee.employeeHistory.positionHistory.office',
            'employee.employeeHistory.positionHistory.position',
            'punishment'
        ]);
    
        // Check if date range is provided
        if ($request->filled('date_range')) {
            $split_date = explode(" - ", $request->date_range);
            $start_date = Carbon::createFromFormat('m/d/Y', trim($split_date[0]))->startOfDay();
            $end_date = Carbon::createFromFormat('m/d/Y', trim($split_date[1]))->endOfDay();
    
            $query->where(function ($q) use ($start_date, $end_date) {
                $q->whereBetween('start_date', [$start_date, $end_date])
                  ->orWhereBetween('end_date', [$start_date, $end_date]);
            });
        }
    
        $punishments = $query->latest()->get();
    
        return Excel::download(new EmployeePunishExport($punishments), 'punishment_report.xlsx');
    }
    
}
