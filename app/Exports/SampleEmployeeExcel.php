<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class SampleEmployeeExcel implements FromCollection, WithHeadings, WithTitle, WithEvents
{
    public function collection()
    {
        return new Collection(); // Add data here if needed
    }

    public function headings(): array
    {
        return [
            'No',
            'Name',
            'Office Id',
            'Department Id',
            'Position Id',
            'Education Id',
            'NRC Region No',
            'NRC Township',
            'NRC Citizen',
            'NRC No',
            'Phone',
            'Father Name',
            'Gender',
            'Date Of Birth',
            'Additional Salary',
            'Join Date',
        ];
    }

    public function title(): string
    {
        return 'Sample Employee Info';
    }

    public function registerEvents(): array
    {

        return [

            
                
            AfterSheet::class => function (AfterSheet $event) {
                $worksheet = $event->sheet->getDelegate();
                $highestRow = 150; // Adjust based on your requirements
    
                $dataArray = [
                    'Office' => [
                        
                        'startCell'  => 'C2',
                        'formula'    => '=Offices!$B$2:$B$',
                        'column'     => 'C'
                    ],
                    'Department' => [
                        
                        'startCell'  => 'D2',
                        'formula'    => '=Departments!$C$2:$C$',
                        'column'     => 'D'
                    ],
                    'Position' => [
                        
                        'startCell'  => 'E2',
                        'formula'    => '=Positions!$B$2:$B$',
                        'column'     => 'E'
                    ],
                    'Education' => [
                        
                        'startCell'  => 'F2',
                        'formula'    => '=Educations!$B$2:$B$',
                        'column'     => 'F'
                    ],

                    'NrcTownship' => [
                        
                        'startCell'  => 'H2',
                        'formula'    => '=NrcTownships!$A$2:$A$',
                        'column'     => 'H'
                    ],
                    'NrcCitizenship' => [
                        
                        'startCell'  => 'I2',
                        'formula'    => '=NrcCitizenships!$A$2:$A$',
                        'column'     => 'I'
                    ],
                    'Gender' => [
                        
                        'startCell'  => 'M2',
                        'formula'    => '=Genders!$A$2:$A$',
                        'column'     => 'M'
                    ],
                    
                ];

                foreach ($dataArray as $key => $data) {

                    
                    $startCell = $data['startCell'];
                    $formula = $data['formula'];
                    $column = $data['column'];

                    $validation = $worksheet->getCell($startCell)->getDataValidation();
                    $validation->setType(DataValidation::TYPE_LIST)
                        ->setErrorStyle(DataValidation::STYLE_STOP)
                        ->setFormula1($formula . '500') // Adjust formula and range
                        ->setAllowBlank(false)
                        ->setShowDropDown(true)
                        ->setShowErrorMessage(true)
                        ->setErrorTitle('Invalid Input')
                        ->setError('Please select a value from the dropdown list.');
        
                    for ($row = 2; $row <= $highestRow; $row++) {
                        $worksheet->getCell($column . $row)->setDataValidation($validation);
                        
                        $this->applyDataValidation(
                            $worksheet, $row, 'G', 
                            DataValidation::TYPE_WHOLE, DataValidation::OPERATOR_BETWEEN, 
                            '1', '99', 
                            false, 
                            'Invalid input', 'Please enter a number between 1 and 99.', 
                            'NRC Region No', 'Please enter a number between 1 and 99.'
                        );
                        
                        // Apply validation for NRC No (Column J)
                        $this->applyNrcValidation(
                            $worksheet, 
                            $row, 
                            'J', 
                            false, 
                            'Invalid NRC No', 
                            'Please enter a valid 6-digit numeric NRC No', 
                            'NRC No', 
                            'Please enter a valid 6-digit numeric NRC No.'
                        );

                        $this->applyDataValidation(
                            $worksheet, $row, 'O', 
                            DataValidation::TYPE_WHOLE, DataValidation::OPERATOR_GREATERTHANOREQUAL, 
                            '0', null, 
                            true, 
                            'Invalid Input', 'Please enter a valid number.', 
                            'Additional Salary', 'Enter a number for Additional Salary.'
                        );

                       
                        $this->changeDateFormat($worksheet, $row, 'N');
                        $this->changeDateFormat($worksheet, $row, 'P');

                        $worksheet->getCell('A' . $row)->setValue($row - 1);
                    }
        
                }
            }
        ];
        
    }

    public function applyDataValidation($worksheet, $row, $column, $type, $operator, $formula1, $formula2, $allowBlank, $errorTitle, $errorMessage, $promptTitle, $promptMessage) {
        $dataValidation = $worksheet->getCell($column . $row)->getDataValidation();
        $dataValidation->setType($type)
                       ->setOperator($operator)
                       ->setFormula1($formula1)
                       ->setFormula2($formula2)
                       ->setAllowBlank($allowBlank)
                       ->setShowInputMessage(true)
                       ->setShowErrorMessage(true)
                       ->setErrorTitle($errorTitle)
                       ->setError($errorMessage)
                       ->setPromptTitle($promptTitle)
                       ->setPrompt($promptMessage);
        $worksheet->getCell($column . $row)->setDataValidation($dataValidation);
    }

    public function changeDateFormat($worksheet, $row, $column){

        $worksheet->getStyle($column . $row)
        ->getNumberFormat()
        ->setFormatCode('yyyy-mm-dd');

    } 
    
    public function applyNrcValidation(
        $worksheet, 
        $row, 
        $column, 
        $allowBlank, 
        $errorTitle, 
        $errorMessage, 
        $promptTitle, 
        $promptMessage
    ) {
        // Set the cell format to text to preserve leading zeros
        $worksheet->getStyle($column . $row)
                  ->getNumberFormat()
                  ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
    
        // Custom formula to ensure only numbers are entered
        $customFormula = '=AND(ISNUMBER(VALUE(' . $column . $row . ')), LEN(' . $column . $row . ') = 6)';
    
        // Create data validation
        $dataValidation = $worksheet->getCell($column . $row)->getDataValidation();
        $dataValidation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_CUSTOM)
                       ->setFormula1($customFormula)
                       ->setAllowBlank($allowBlank)
                       ->setShowInputMessage(true)
                       ->setShowErrorMessage(true)
                       ->setErrorTitle($errorTitle)
                       ->setError($errorMessage)
                       ->setPromptTitle($promptTitle)
                       ->setPrompt($promptMessage);
    
        $worksheet->getCell($column . $row)->setDataValidation($dataValidation);
    }
}
