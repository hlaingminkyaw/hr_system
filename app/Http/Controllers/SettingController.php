<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\EmployeeInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SettingController extends Controller
{
    //
    public function syncFingerprint(){


        return view('setting.sync_fingerprint');

    }

    public function syncAttendance(Request $request){

        
        $date = explode('-', $request->date_range);
        
        $startDate = date("Y-m-d", strtotime($date[0]));
        $endDate = date("Y-m-d", strtotime($date[1]));
        
        
        Artisan::call('employee:attendance_data', [
            '--start' => $startDate,
            '--end' => $endDate,
        ]);

        return redirect()->route('setting.sync_fingerprint')->with('success',"Sync Attendance Complete!");

    }

    public function syncAbsence(Request $request){

        
        $date = explode('-', $request->date_range);
       
        $startDate = Carbon::parse(date("Y-m-d", strtotime($date[0])));
        $endDate = Carbon::parse(date("Y-m-d", strtotime($date[1])));
        
        $employees = EmployeeInfo::where('status','active')->get();
        foreach($employees as $employee){

            
            $absence_date = getAbsenceFingerprintDays($employee->employee_card_no, $startDate, $endDate);
            

            insertAbsenceFingerprintDays($absence_date, $employee->id);

        }

        return redirect()->route('setting.sync_fingerprint')->with('success',"Sync Absence Complete!");

    }
}
