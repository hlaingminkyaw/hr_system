<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class EducationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvFilePath = base_path('database/data/education.csv');

        // Read the file and convert each line to an array
        $csvData = array_map('str_getcsv', file($csvFilePath));

        // Assuming the first row contains your column headings
        $headers = array_shift($csvData);

        DB::table('education')->delete();

        foreach ($csvData as $row) {
            // Check if the number of columns matches the headers
            if (count($headers) !== count($row)) {
                continue; // Skip this row
            }

            $rowData = array_combine($headers, $row);

            array_walk($rowData, function (&$item) {
                $item = $item === "NULL" ? null : $item;
            });

            // Insert the data into the database, ensuring all fields are included
            DB::table('education')->insert([
                
                
                'education_name' => $rowData['education_name'],
               
                'is_delete' => $rowData['is_delete'],
                
            ]);
        }
    }

}
