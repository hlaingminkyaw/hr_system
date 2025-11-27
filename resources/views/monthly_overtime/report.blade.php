<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overtime Report</title>
    <style>
        /* A4 Landscape size */
        @page {
            size: A4 landscape;
            margin: 10mm;
        }
        
        body {
            font-size: 8px; /* Further reduced font size */
            font-family: Arial, sans-serif;
        }

        h1, h2, h3 {
            text-align: center;
            margin: 5px 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 7px; /* Further reduced table font size */
        }

        th, td {
            border: 1px solid black;
            padding: 3px; /* Reduced padding further */
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        /* Prevent text wrapping */
        th, td {
            white-space: nowrap;
        }

        /* Style for color boxes in the legend */
        .legend-box {
            display: inline-block;
            width: 12px;
            height: 12px;
            margin-right: 5px;
        }

        .absence {
            background-color: red;
        }

        .leave {
            background-color: blue;
        }

        .present {
            background-color: green;
        }

        .public-holiday{
            background-color: yellow;
        }

        .legend-item {
            margin-right: 15px;
        }

        /* Center the legend */
        .legend {
            text-align: center;
            margin-bottom: 10px;
        }

        

    </style>
</head>
<body>
    <h1>Overtime Report</h1>
    <h2>Date Range: {{ $all_dates[0] }} to {{ end($all_dates) }}</h2>

    <!-- Legend Section -->
    <div class="legend">
        <span class="legend-item"><span class="legend-box absence"></span> Absence</span>
        <span class="legend-item"><span class="legend-box leave"></span> Leave</span>
        <span class="legend-item"><span class="legend-box present"></span> Present</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                @foreach($all_dates as $date)
                    <th>{{ date('d', strtotime($date)) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php
                $counter = 1;
            @endphp
            @foreach($employees as $employee)
                <tr>
                    <td>{{ $counter++ }}</td>
                    <td>{{ $employee->name }}</td>
                    @foreach($all_dates as $date)
                        
                    <td style="
                        @if(isset($attendance_data[$employee->id][$date]))
                            @if($attendance_data[$employee->id][$date] == 'absence')
                                background-color: red; color: white;
                            @elseif($attendance_data[$employee->id][$date] == 'leave')
                                background-color: blue; color: white;
                            @elseif($attendance_data[$employee->id][$date] == 'public_holiday')
                                background-color: yellow; color: black;
                            @elseif(is_numeric($attendance_data[$employee->id][$date]))
                                background-color: green; color: white;
                            @endif
                        @endif
                    ">
                        @if(isset($attendance_data[$employee->id][$date]))

                           
                            @if($attendance_data[$employee->id][$date] == 'absence')
                                WL
                            @elseif($attendance_data[$employee->id][$date] == 'leave')
                                L
                            @elseif($attendance_data[$employee->id][$date] == 'public_holiday')
                                PH
                            @elseif(is_numeric($attendance_data[$employee->id][$date]))
                                {{ $attendance_data[$employee->id][$date] }}
                            @else
                                N/A
                            @endif
                        @else
                            N/A
                        @endif
                    </td>
                

                        

                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
