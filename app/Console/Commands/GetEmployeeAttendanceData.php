<?php

namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use App\Models\EmployeeInfo;
use Illuminate\Console\Command;
use App\Models\EmployeeAttendance;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class GetEmployeeAttendanceData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'employee:attendance_data {--start=} {--end=}';
    protected $description = 'Retrieve employee attendance data for a specified date range';
    

    /**
     * The console command description.
     *
     * @var string
     */

    /**
     * Execute the console command.
     */
    protected $target_employee_code;
    
    public function handle()
    {
        try {

            // $this->target_employee_code = $this->ask('Please fill employee code');
            // Paths to the CSV files
            $checkInOutFilePath = public_path('zktEco/checkinout.csv');
            $userInfoFilePath = public_path('zktEco/userinfo.csv');
    
            // Process both CSV files into collections
            $checkInOutData = $this->parseCsvFileToCollection($checkInOutFilePath);


            $userInfoData = $this->parseCsvFileToCollection($userInfoFilePath);
            
            
            // Group data by card_no and link with user_id
            $this->linkAndDisplayData($checkInOutData, $userInfoData);
    
        } catch (Exception $e) {
            // Log the error message and stack trace to the Laravel log
            Log::error('Error processing CSV files: ' . $e->getMessage(), ['stack' => $e->getTraceAsString()]);
        }
    }
    
    /**
     * Parse a CSV file and return its data as a collection.
     *
     * @param string $filePath
     * @return \Illuminate\Support\Collection
     */
    private function parseCsvFileToCollection($filePath)
    {
        $data = collect(); // Initialize an empty collection
    
        try {
            // Check if the file exists and is readable
            if (!file_exists($filePath) || !is_readable($filePath)) {
                throw new Exception("CSV file not found or is not readable: $filePath");
            }
    
            if (($handle = fopen($filePath, 'r')) !== false) {
                // Skip the first row (header)
                fgetcsv($handle);
    
                // Read and store each line of the CSV file into the collection
                while (($row = fgetcsv($handle, 0, ',')) !== false) {
                    $data->push($row);
                }
                fclose($handle);
            } else {
                throw new Exception("Unable to open CSV file for reading: $filePath");
            }
        } catch (Exception $e) {
            // Log the error and rethrow it for the caller to handle
            Log::error('Error parsing CSV file: ' . $e->getMessage(), ['stack' => $e->getTraceAsString()]);
            throw $e;
        }
    
        return $data;
    }
    
    /**
     * Link data by user_id and group by card_no, then display the results.
     *
     * @param \Illuminate\Support\Collection $checkInOutData
     * @param \Illuminate\Support\Collection $userInfoData
     */
    private function linkAndDisplayData(Collection $checkInOutData, Collection $userInfoData)
    {

        
        try {
            
            $today = now(); 


            $startOfMonth = Carbon::parse($this->option('start'));
            $endOfMonth = Carbon::parse($this->option(key: 'end'));


            // Validate the dates
            if (!$startOfMonth || !$endOfMonth) {
                $this->error("Both start and end dates are required.");
            }

            
            // Map userInfoData to create a collection indexed by user_id
            $userInfoById = $userInfoData->keyBy(function($userInfo) {
                return $userInfo[0];  // Assuming user_id is at index 0
            });

            $checkInOutByUserId = $checkInOutData->groupBy(function($checkInOut) {
                return $checkInOut[0]; // Group by user_id (index 0)
            });

            // Process all users, even if they have no check-in or check-out data
            $finalData = $userInfoById->map(function ($userInfo, $userId) use ($checkInOutByUserId, $startOfMonth, $endOfMonth) {

                $cardNo = str_pad($userInfo[1], 4, '0', STR_PAD_LEFT);
                

                // Get the check-in and check-out data for the current user, or default to an empty collection
                $userCheckInOutData = $checkInOutByUserId->get($userId, collect());

                $attendanceData = $userCheckInOutData->filter(function ($record) use ($startOfMonth, $endOfMonth) {
                                    $checkTime = Carbon::parse($record[1]); // Parse check-in/check-out time
                                    return $checkTime->between($startOfMonth, $endOfMonth);
                                })->map(function ($record) {
                                    return [
                                        'check_time' => $record[1],  // Get the check-in/check-out time
                                        'type' => $record[2],
                                    ];
                                });

                // Fetch the user with related shift data
                $user = EmployeeInfo::with('employeeShift.shift')
                            ->where('employee_card_no', 'R-'.$cardNo)
                            ->first();

                $overtime_end_date = $endOfMonth->copy()->subDay();

                if ($user) {

                    insertAttendanceData($user->employee_card_no, $attendanceData, $user->employeeShift, $user->employeeHistory);


                    // insertRestDays($user->id,'2024',"August","Tuesday");

                    // insertAbsenceFingerprintDays($user->employee_card_no, $startOfMonth, $overtime_end_date);
                    // dd(getAbsenceFingerprintDays($user->employee_card_no, $startOfMonth, $overtime_end_date));

                    
                    // insertShiftDefaultTimeToNullAttendanceRecord($startOfMonth, $endOfMonth);

                    
                   

                    // dd($absence_days);

                   



                }

            });

    
            $this->info('Finish Importing Attendance Data');

        } catch (Exception $e) {
            // Log the error and rethrow it
            Log::error('Error linking and displaying data: ' . $e->getMessage(), ['stack' => $e->getTraceAsString()]);
            throw $e;
        }
    }
    
}


