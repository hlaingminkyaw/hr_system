<?php

use App\Models\EmployeeInfo;
use App\Models\EmployeeLeave;
use Illuminate\Support\Carbon;
use App\Models\EmployeeAbsence;
use App\Models\EmployeeAttendance;
use App\Models\PublicHoliday;
use Illuminate\Support\Facades\Log;

// Active Menu selector
if (!function_exists('activeMenu')) {
    function activeMenu($link, $is_tree_view)
    {
        if ($is_tree_view == '*') {
            $class = (request()->is($link . '*')) ? 'menu-is-opening menu-open' : '';
        } else {
            $class = (request()->is($link)) ? 'active' : '';
        }
        return $class;
    }

}

if (!function_exists('generate_employee_card_no')) {
    function generate_employee_card_no()
    {
        // Generate random 4-digit number
        
        do {
            
            $random_number = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);

            // Combine prefix with date and random number
            $employee_card_no = "R-" . $random_number;
    
        } while (EmployeeInfo::where('employee_card_no', $employee_card_no)->exists());

        return $employee_card_no;

    }
}

if (!function_exists('uploadImage')) {

    function uploadImage($image)
    {
        if ($image) {
            $path = storage_path('uploads/');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/images', $filename);
            return $filename;
        }
    }
}

if (!function_exists('formatNrc')) {
    function formatNrc($state_region, $township, $citizenship, $nrc_number)
    {
        // Cast $state_region to integer
        $state = (int)$state_region - 1;

        // Validate if $state is within bounds of the array
        $regions_states = config('nrc.regions_states');
        if (isset($regions_states[$state])) {
            $state = $regions_states[$state]['region_mm'];
        } else {
            return "Invalid state/region"; // Handle the error appropriately
        }

        // Formatting NRC
        $nrc = "$state/$township( $citizenship )" . num_to_mm($nrc_number);

        return $nrc;
    }
}



if(!function_exists('checkSubset')){
    function checkSubset($array1, $array2) {
        // Check if all elements of array1 are in array2
        foreach ($array1 as $element) {
            if (!in_array($element, $array2)) {
                // If any element of array1 is not in array2, return false
                return false;
            }
        }
        // If all elements are present, return true
        return true;
    }
}

if (!function_exists('commaNumber')) {
    /**
     * Format a number with commas as thousands separators.
     *
     * @param  int|float  $number
     * @return string
     */
    function commaNumber($number) {
        
        if (is_numeric($number) && $number !== '') {
            return number_format($number, 0, '.', ',');
        }
        
        // Return an empty string if the value is blank or non-numeric
        return '';
    }
}

if (!function_exists('remove_commas')) {
    function remove_commas($number) {
        return str_replace(',', '', $number);
    }
}

if (!function_exists('isAcrossDay')) {
    function isAcrossDay($checkInTime, $checkOutTime)
    {
        // Convert the times to DateTime objects
        $checkIn = new DateTime($checkInTime);
        $checkOut = new DateTime($checkOutTime);
        
        // Check if the check-out time is earlier than check-in time
        if ($checkOut < $checkIn) {
            return true; // The time spans across days
        }
        
        return false; // The time is within the same day
    }
}



if (!function_exists('checkFingerprintData')) {

    function checkFingerprintData($input_time, $shift, $range)
{
    $shift_date = DateTime::createFromFormat('m/d/y H:i:s', $input_time)->format('Y-m-d');
    $input_time_only = Carbon::createFromFormat('m/d/y H:i:s', $input_time)->format('H:i:s');
    $input_time_carbon = Carbon::createFromFormat('H:i:s', $input_time_only);

    $shift_check_in_time = Carbon::createFromFormat('H:i:s', $shift->check_in_time);
    $shift_check_out_time = Carbon::createFromFormat('H:i:s', $shift->check_out_time);

    $hours_before_check_in = $shift_check_in_time->copy()->subHours($range);
    $hours_after_check_in = $shift_check_in_time->copy()->addHours($range);
    $hours_before_check_out = $shift_check_out_time->copy()->subHours($range);
    $hours_after_check_out = $shift_check_out_time->copy()->addHours($range);

    // Debugging check-out time logic
   

    if ($input_time_carbon->between($hours_before_check_in, $hours_after_check_in)) {
        return (object)["status" => "check_in", "shift_date" => $shift_date];
    } elseif ($input_time_carbon->between($hours_before_check_out, $hours_after_check_out)) {
        return (object)["status" => "check_out", "shift_date" => $shift_date];
    } else {
        return (object)["status" => "absence", "shift_date" => $shift_date];
    }
}


        
       

}
if (!function_exists('isEarlyMorning')) {
    function isEarlyMorning($check_time) {
        // Convert the input time to a Carbon instance
        $time = Carbon::createFromFormat('H:i:s', $check_time);
        
        // Define the start and end of the early morning period
        $start = Carbon::createFromTime(0, 0, 0); // 00:00:00
        $end = Carbon::createFromTime(9, 0, 0);   // 09:00:00
    
        // Check if the input time is between the start and end times
        if ($time->between($start, $end)) {
            return true; // It's early morning
        }
        
        return false; // It's not early morning
    }
}

if (!function_exists('checkAttendanceExist')) {
    function checkAttendanceExist($type, $employee_card_no, $check, $shift){
        
        $shift_across_aday =false;
        $check = DateTime::createFromFormat('m/d/y H:i:s', $check);
        
        $check_time = $check->format('H:i:s');
        $check_ymd = $check->format('Y-m-d');
        
        if($type == "check_out"){
           
            $shift_across_aday = isAcrossDay($shift->check_in_time, $shift->check_out_time);
            
            if($shift_across_aday){

                if(isEarlyMorning($check_time)){

                    $date = new DateTime($check_ymd);
                    $new_date =  $date->modify("-1 days")->format('Y-m-d');
                    
                    $check_ymd = $new_date;

                    $query = EmployeeAttendance::where('employee_card_no',$employee_card_no)
                    ->where('attendance_date', $check_ymd);

                    $status = $query->first();

                    if(!$query->first()){
                        
                        return (object) ["status" => "no_exist", "shift_across_aday" => $shift_across_aday, "attendance_date" => $check_ymd];
                            
                    }

                };

            } 

        }

        $query = EmployeeAttendance::where('employee_card_no',$employee_card_no)
        ->where('attendance_date', $check_ymd);

        $status = $query->first();

        if($status && $status->check_in_time != null && $status->check_out_time != null){ 

            return (object) ["status" => "all_exist",];

        } else if ($status && $status->check_in_time != null){

            return (object) ["query" => $query,"status" => "check_in_exist",];

        }else if ($status && $status->check_out_time != null){

            return (object) ["query" => $query,"status" => "check_out_exist",];

        } else if(!$status){

            return (object) ["status" => "no_exist",  "shift_across_aday" => $shift_across_aday,];

        }
        
        
    }
}

if (!function_exists('CheckDateExist')) {
    function CheckDateExist($absence_date, $employee_card_no){

        $employee_id = getEmployeeId($employee_card_no);
        // $in_absence = EmployeeAbsence::where('employee_id', $employee_id)->where('absence_date', $absence_date)->get();

        return $absence_date;
    }
}


if (!function_exists('insertAttendanceData')) {
    function insertAttendanceData($employee_card_no,$attendance_data, $employeeShif, $employeeHistory) {
        

        try {


            $shift = $employeeShif->shift;
            $last_index = count($attendance_data) - 1;
            // dd($attendance_data);

            foreach($attendance_data as $key => $attendance){
                
                $attendance_check_time = DateTime::createFromFormat('m/d/y H:i:s', $attendance["check_time"]);

                
                $fingerprint_data = checkFingerprintData($attendance["check_time"],$shift,5);
                
                

                if($fingerprint_data->status == "check_in"){

                    // Log::info("Check In time - " . $attendance['check_time']);
                    $check_attendance_exist = checkAttendanceExist($fingerprint_data->status, $employee_card_no, $attendance["check_time"], $shift);

                    if($check_attendance_exist->status == "all_exist"){

                        continue;
        
                    }else if($check_attendance_exist->status == "check_in_exist"){
                    
                        continue;

                    } else if($check_attendance_exist->status == "no_exist"){


                        $att_date = CheckDateExist($fingerprint_data->shift_date, $employee_card_no);
                        
                        EmployeeAttendance::create([

                            'employee_card_no' => $employee_card_no,
                            'check_in_time' => $attendance_check_time,
                            'attendance_date' => $att_date,
                            'employee_shift_id' => $employeeShif->id,
                            'employee_history_id' => $employeeHistory->id,
                        ]);
                    }
                    
                    
                }else if($fingerprint_data->status == "check_out"){

                    $check_attendance_exist = checkAttendanceExist($fingerprint_data->status, $employee_card_no, $attendance["check_time"], $shift);

                    if($check_attendance_exist->status == "all_exist"){
                        
                        continue;

                    } else if($check_attendance_exist->status == "no_exist"){
                        
                        $att_date = $check_attendance_exist->shift_across_aday ? $check_attendance_exist->attendance_date : $fingerprint_data->shift_date;
                        $att_date = CheckDateExist($att_date, $employee_card_no);
                        EmployeeAttendance::create([

                            'employee_card_no' => $employee_card_no,
                            'check_out_time' => $attendance_check_time,
                            'attendance_date' => $att_date,
                            'employee_shift_id' => $employeeShif->id,
                            'employee_history_id' => $employeeHistory->id,

                        ]);


                    } else if($check_attendance_exist->status == "check_in_exist"){
                        
                        $check_attendance_exist->query->update([
                            "check_out_time" => $attendance_check_time
                        ]);
                        

                    } else if($check_attendance_exist->status == "check_out_exist"){

                        continue;
                        
                    }

                }else{
        
                    continue;

                }
            }

        } catch (\Exception $e) {
            Log::error($employee_card_no. ' has Error ' . $e->getMessage(), ['exception' => $e]);
        }
    }
    
    
}

if (!function_exists('timeToMinutes')) {
    function timeToMinutes($time) {
        list($hours, $minutes, $seconds) = explode(':', $time);
        return ($hours * 60) + $minutes;
    }
}

if (!function_exists('calculateMinuteDifference')) {
    function calculateMinuteDifference($lower, $greater) {
        // Convert time strings to minutes
       

        $minutes1 = timeToMinutes($lower);
        $minutes2 = timeToMinutes($greater);

        // Calculate the difference in minutes
        return $minutes2 - $minutes1;
    }
}

if (!function_exists('checkNullAttendanceData')) {
    function checkNullAttendanceData($start_date, $end_date){

        $data = EmployeeAttendance::with('employee')
                        ->where(function ($query) {
                            $query->whereNull('check_in_time')
                                  ->orWhereNull('check_out_time');
                        })
                        ->whereDate('attendance_date', '>=', $start_date)
                        ->whereDate('attendance_date', '<=', $end_date)
                        ->get()
                        ->groupBy('employee_card_no')
                        ->map(function ($group) {
                            return [
                                'employee_name' => preg_replace('/\p{Cf}+/u', '', $group->first()->employee->name ?? 'N/A'),
                                'employee_card_no' => $group->first()->employee->employee_card_no,
                                'missing_dates' => $group->pluck('attendance_date')->implode(', ')
                            ];
                        })
                        ->values();

        return $data;

    }
}

if (!function_exists('calculateOvertime')) {
    function calculateOvertime($start_date, $end_date){

        
        $attendance_data = EmployeeAttendance::with('employeeShift')
                            // ->where('employee_card_no', $employee_card_no)
                            ->whereNotNull('check_in_time')
                            ->whereNotNull('check_out_time')
                            ->whereDate('attendance_date', '>=', $start_date)
                            ->whereDate('attendance_date', '<=', $end_date)
                            ->where('overtime_calculation',FALSE)
                            ->get();


        if($attendance_data->isNotEmpty()){

            foreach($attendance_data as $data) {

                // Combine date and time for shift check-in
                $shift_check_in = new DateTime($data->attendance_date . ' ' . $data->employeeShift->shift->check_in_time);
    
                // Combine date and time for shift check-out
                $shift_check_out = new DateTime($data->attendance_date . ' ' . $data->employeeShift->shift->check_out_time);
    
                // If the check-out time is earlier or the same as check-in (indicating overnight shift), add 1 day to check-out
                if ($shift_check_out <= $shift_check_in) {
                    $shift_check_out->modify('+1 day');
                }
    
                // Attendance check-in and check-out times
                $attendance_check_in = new DateTime($data->check_in_time);
                $attendance_check_out = new DateTime($data->check_out_time);
    
                // Calculate before check-in overtime minutes
                $before_check_in_overtime_minute = 0;
                if ($attendance_check_in < $shift_check_in) {
                    $before_check_in_overtime_minute = intval(($shift_check_in->getTimestamp() - $attendance_check_in->getTimestamp()) / 60);
                }
    
                // Calculate after check-out overtime minutes
                $after_check_out_overtime_minute = 0;
                if ($attendance_check_out > $shift_check_out) {
                    $after_check_out_overtime_minute = intval(($attendance_check_out->getTimestamp() - $shift_check_out->getTimestamp()) / 60);
                }
    
                // Calculate late minutes
                $late_minute = 0;
                if ($attendance_check_in > $shift_check_in) {
                    $late_minute = intval(($attendance_check_in->getTimestamp() - $shift_check_in->getTimestamp()) / 60);
                }
    
                // Calculate early check-out minutes
                $early_check_out_minute = 0;
                if ($attendance_check_out < $shift_check_out) {
                    $early_check_out_minute = intval(($shift_check_out->getTimestamp() - $attendance_check_out->getTimestamp()) / 60);
                }
    
                // Total overtime minutes
                $overtimes = intval($before_check_in_overtime_minute + $after_check_out_overtime_minute);
    
                // return [
                //     "late_minutes" => $late_minute,
                //     "early_check_out_minutes" => $early_check_out_minute,
                //     "overtime_minutes" => $overtimes 
                // ];
    
                EmployeeAttendance::find($data->id)->update([
                    "late_minutes" => $late_minute,
                    "early_check_out_minutes" => $early_check_out_minute,
                    "overtime_minutes" => $overtimes,
                    "overtime_calculation" => TRUE,
                ]);
    
            }
        }
    }
}


if (!function_exists('insertShiftDefaultTimeToNullAttendanceRecord')) {
    function insertShiftDefaultTimeToNullAttendanceRecord($start_date, $end_date){
        
        $attendance_dates = EmployeeAttendance::with('employeeShift.shift')
                            ->whereDate('attendance_date', '>=', $start_date)
                            
                            ->whereDate('attendance_date', '<=', $end_date)
                            ->where(function($query) {
                                $query->whereNull('check_in_time')
                                      ->orWhereNull('check_out_time');
                            })
                            ->get();

        
        if($attendance_dates->isNotEmpty()){

            foreach ($attendance_dates as $attendance) {

                // Convert attendance_date to a Carbon instance
                $attendance_date = Carbon::parse($attendance->attendance_date)->format('Y-m-d');
    
                // If check_in_time is null, set it to the employeeShift's check_in_time
                if (is_null($attendance->check_in_time) && $attendance->employeeShift && $attendance->employeeShift->shift) {
                    $shift_check_in_time = $attendance->employeeShift->shift->check_in_time; // e.g., '18:00:00'
                    $attendance->check_in_time = $attendance_date . ' ' . $shift_check_in_time; // Combine date with time
                }
    
                // If check_out_time is null, set it to the employeeShift's check_out_time
                if (is_null($attendance->check_out_time) && $attendance->employeeShift && $attendance->employeeShift->shift) {
                    $shift_check_out_time = $attendance->employeeShift->shift->check_out_time; // e.g., '19:19:19'
                    $attendance->check_out_time = $attendance_date . ' ' . $shift_check_out_time; // Combine date with time
                }
    
                // Save the changes
                $attendance->save();
            }

        }

        
        
    }
}

    

if (!function_exists('insertRestDays')) {

    function insertRestDays($employee_id, $year, $monthName, $dayName) {
        $rest_days = getRestDays($year, $monthName, $dayName);
        
        foreach ($rest_days as $rest) {
            // Check if the leave date already exists for the employee
            $exists = EmployeeLeave::where('employee_id', $employee_id)
                ->where('leave_date', $rest)
                ->exists();
            
            // If the leave date does not exist, create a new entry
            if (!$exists) {
                EmployeeLeave::create([
                    "employee_id" => $employee_id,
                    "leave_type_id" => '1', // Assuming '1' is the leave type ID for rest days
                    "leave_date" => $rest,
                ]);
            }
        }
    }

}


if (!function_exists('getRestDays')) {
function getRestDays($year, $monthName, $dayName)
    {
        // Convert the month name to a numeric month value (e.g., September -> 9)
        $month = Carbon::parse("1 $monthName $year")->month;

        // Create a Carbon instance for the first day of the month
        $startDate = Carbon::createFromDate($year, $month, 1);

        // Convert the day name to a Carbon constant (e.g., 'Monday' -> Carbon::MONDAY)
        $dayName = ucfirst(strtolower($dayName));  // Ensure the input is correctly formatted
        $carbonDayConstant = constant("Carbon\Carbon::" . strtoupper($dayName));

        // Find the first occurrence of the specified day in the month
        if ($startDate->dayOfWeek !== $carbonDayConstant) {
            $startDate->next($carbonDayConstant);
        }

        // Create an array to store all matching rest days
        $restDays = [];

        // Loop through the month to find all rest days
        while ($startDate->month == $month) {
            // Add the formatted rest day to the array
            $restDays[] = $startDate->format('Y-m-d');

            // Move to the next occurrence of the rest day (one week later)
            $startDate->addWeek();
        }

        return $restDays;
    }

}
if (!function_exists('getPreviousDateIfToday')) {
    function getPreviousDateIfToday($date)
    {

       
        // Check if the provided date is today
        if ($date->isToday()) {
            // Return the previous date as a Carbon instance
            return $date->copy()->subDay();
        }

        // If it's not today, return the original date
        return $date;
    }
}

if (!function_exists('insertAbsenceFingerprintDays')) {
    function insertAbsenceFingerprintDays($absence_days,$employee_id){

        foreach ($absence_days as $absence) {
            // Check if the leave date already exists for the employee
           
            $exists = EmployeeAbsence::where('employee_id', $employee_id)
                ->where('absence_date', $absence)
                ->first();

           
        
            // If the leave date does not exist, create a new entry
            if (!$exists) {
                EmployeeAbsence::create([
                    "employee_id" => (int) $employee_id,
                    "absence_date" => $absence, // Ensure this is in 'Y-m-d' format
                ]);
            }
        }
           
    }
}

if (!function_exists('getAbsenceFingerprintDays')) {
    //Get Absence Attendance Record by filtering from employee_attendance table and employee_leave
    function getAbsenceFingerprintDays($employee_card_no, $start_date, $end_date) {

        
        $employee_id = getEmployeeId($employee_card_no);
        $all_dates = daysInMonth($start_date, $end_date);
        
        
        // Step 2: Retrieve attendance dates for the given range
        $attendance_dates = EmployeeAttendance::where('employee_card_no', $employee_card_no)
                            ->whereDate('attendance_date', '>=', $start_date)
                            ->whereDate('attendance_date', '<=', $end_date)
                            ->pluck('attendance_date')
                            ->toArray();

    
        // Convert leave dates collection to an array
        $leave_dates = employeeLeaveDays($employee_id, $start_date, $end_date)->pluck('leave_date')->toArray();
    
        // Step 3: Retrieve active public holidays
        $public_holiday_dates = PublicHoliday::where('status', 'active')
                                ->pluck('public_holiday_date')
                                ->toArray();
    
        // Step 4: Filter absence dates
        $absence_dates = $all_dates->filter(function ($date) use ($attendance_dates, $leave_dates, $public_holiday_dates) {
            // Check if the date is a leave date
            $on_leave = in_array($date, $leave_dates);
            
            // Check if the date is a public holiday
            $is_public_holiday = in_array($date, $public_holiday_dates);
    
            // Return only dates not in attendance, not on leave, and not a public holiday
            return !in_array($date, $attendance_dates) && !$on_leave && !$is_public_holiday;
        });
    
        // Step 5: Return the absence dates in 'YYYY-MM-DD' format as an array
        return $absence_dates->values()->toArray();
    }
    
    
}

if (!function_exists('getEmployeeId')) {
    function getEmployeeId($employee_card_no){
        
        $employee = EmployeeInfo::where('employee_card_no',$employee_card_no)->first();
        return $employee->id;
    }
}

if(!function_exists('daysInMonth')){
    function daysInMonth($start_date, $end_date){

        $all_dates = collect();
        
        // Using the range and map method to generate dates
        return $all_dates = collect(range(0, $end_date->diffInDays($start_date)))
            ->map(function ($day) use ($start_date) {
                return $start_date->copy()->addDays($day)->format('Y-m-d');
            });
 
    }
}



if(!function_exists('employeeAttendanceDays')){
    function employeeAttendanceDays($employee_card_no, $start_date, $end_date){

        return EmployeeAttendance::where('employee_card_no', $employee_card_no)
                ->whereDate('attendance_date', '>=', $start_date)
                ->whereDate('attendance_date', '<=', $end_date)
                ->get();
        
    }
}


if(!function_exists('employeeLeaveDays')){
    function employeeLeaveDays($employee_id, $start_date, $end_date){

        return EmployeeLeave::where('employee_id', $employee_id)
            ->whereDate('leave_date', '>=', $start_date)
            ->whereDate('leave_date', '<=', $end_date)
            ->get(['leave_date']);

        
    }
}

if(!function_exists('deleteExtraAbsenceDays')){
    function deleteExtraAbsenceDays($employee_id, $start_date, $end_date){

        if (employeeLeaveDays($employee_id, $start_date, $end_date)) {

            $exists = EmployeeAbsence::where('employee_id', $employee_id)
                        ->whereDate('absence_date', '>=', $start_date)
                        ->whereDate('absence_date', '<=', $end_date)
                        ->exists();
                        
            if ($exists) {
                EmployeeAbsence::where('employee_id', $employee_id)
                    ->whereDate('absence_date', '>=', $start_date)
                    ->whereDate('absence_date', '<=', $end_date)
                    ->delete();
            }
        }

        

        
    }
}

if(!function_exists('employeeAbsenceDays')){
    function employeeAbsenceDays($employee_id, $start_date, $end_date){

        return EmployeeAbsence::where('employee_id', $employee_id)
        ->whereDate('absence_date', '>=', $start_date)
        ->whereDate('absence_date', '<=', $end_date)
        ->get(['absence_date']);
    
    }
}

if(!function_exists('publicHolidays')){
    function publicHolidays($start_date, $end_date){

        return PublicHoliday::whereDate('public_holiday_date', '>=', $start_date)
        ->whereDate('public_holiday_date', '<=', $end_date)
        ->get(['public_holiday_date']);
    
    }
}

if(!function_exists('insertEmployeeAbsence')){
    function insertEmployeeAbsence($absence_dates, $employee_id){


        foreach ($absence_dates as $date) {
            // Check if a record with the same employee_id and absence_date already exists
            $existingRecord = EmployeeAbsence::where('employee_id', $employee_id)
                                ->where('absence_date',  $date)
                                ->first();
    
            if (!$existingRecord) {
                EmployeeAbsence::create([
                    "employee_id" => $employee_id,
                    "absence_date" => $date,
                    "absence_reason" => "No Reason",
                ]);
            }
        }
    }
}

if(!function_exists('insertEmployeeLeave')){
    function insertEmployeeLeave($date, $employee_id){


        // Check if a record with the same employee_id and absence_date already exists
        $existingRecord = EmployeeLeave::where('employee_id', $employee_id)
                            ->where('leave_date',  $date)
                            ->first();

        if (!$existingRecord) {
            EmployeeLeave::create([
                "employee_id" => $employee_id,
                "leave_type_id" => '2', 
                "leave_date" => $date,
            ]);
        }
        
    }
}





















