{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report</title>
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
    <h1>Attendance Report</h1>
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
                                    background-color: red;
                                    color: white;
                                @elseif($attendance_data[$employee->id][$date] == 'leave')
                                    background-color: blue; /* Background color for Leave */
                                    color: white; /* Text color for Leave */
                                @elseif($attendance_data[$employee->id][$date] == 'attend')
                                    background-color: green; /* Background color for Attend */
                                    color: white; /* Text color for Attend */
                                @elseif($attendance_data[$employee->id][$date] == 'public_holiday')
                                    background-color: yellow; /* Background color for Attend */
                                    color: black; /* Text color for Attend */

                                @endif
                            @endif
                        ">
                            @if(isset($attendance_data[$employee->id][$date]))
                                @if($attendance_data[$employee->id][$date] == 'absence')
                                    WL <!-- Change to WL -->
                                @elseif($attendance_data[$employee->id][$date] == 'leave')
                                    L <!-- Change to L -->
                                @elseif($attendance_data[$employee->id][$date] == 'attend')
                                    PR <!-- Change to PR -->
                                @elseif($attendance_data[$employee->id][$date] == 'public_holiday')
                                    PH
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
</html> --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Report</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 10mm;
        }

        body {
            font-size: 8px;
            font-family: Arial, sans-serif;
        }

        h1, h2, h3 {
            text-align: center;
            margin: 5px 0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 7px;
        }

        th, td {
            border: 1px solid black;
            padding: 3px;
            text-align: center;
            white-space: nowrap;
        }

        th {
            background-color: #f2f2f2;
        }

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

        .public-holiday {
            background-color: yellow;
        }

        .late {
            background-color: #ffeb3b;
        }

        .legend-item {
            margin-right: 15px;
        }

        .legend {
            text-align: center;
            margin-bottom: 10px;
        }

        small {
            display: block;
            font-size: 6px;
            line-height: 1.2;
        }

    </style>
</head>
<body>
    <h1>Attendance Report</h1>
    <h2>Date Range: {{ $all_dates[0] }} to {{ end($all_dates) }}</h2>

    <div class="legend">
        <span class="legend-item"><span class="legend-box absence"></span> Absence</span>
        <span class="legend-item"><span class="legend-box leave"></span> Leave</span>
        <span class="legend-item"><span class="legend-box present"></span> Present</span>
        {{-- <span class="legend-item"><span class="legend-box public-holiday"></span> Public Holiday</span> --}}
        <span class="legend-item"><span class="legend-box late"></span> Late</span>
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
            @php $counter = 1; @endphp
            {{-- @foreach($employees as $employee)
                <tr>
                    <td>{{ $counter++ }}</td>
                    <td>{{ $employee->name }}</td>
                    @foreach($all_dates as $date)
                        @php
                            $data = $attendance_data[$employee->id][$date] ?? 'n/a';
                            $cellStyle = '';
                            $lateStyle = '';
                            $lateText = '';

                            if (is_array($data) && $data['status'] == 'attend') {
                                $cellStyle = 'background-color: green; color: white;';
                            // $cellStyle = 'background-color: white; color: black;';

                                if (!empty($data['late_minutes']) && $data['late_minutes'] > 0) {
                                    $lateStyle = 'color: #ffeb3b;';
                                    $lateText = 'Late: ' . $data['late_minutes'] . ' min';
                                }
                            } elseif ($data == 'absence') {
                                $cellStyle = 'background-color: red; color: white;';
                            } elseif ($data == 'leave') {
                                $cellStyle = 'background-color: blue; color: white;';
                            } elseif ($data == 'public_holiday') {
                                $cellStyle = 'background-color: yellow; color: black;';
                            }
                        @endphp
                        <td style="{{ $cellStyle }}">
                            @if(is_array($data) && $data['status'] === 'attend')
                        @php
                            $checkIn = $data['checkin_time'] ? \Carbon\Carbon::parse($data['checkin_time']) : null;
                            $checkOut = $data['checkout_time'] ? \Carbon\Carbon::parse($data['checkout_time']) : null;
                        @endphp

                        @if($checkIn || $checkOut)
                            <small>
                                @if($checkIn)
                                    {{ $checkIn->format('Y-m-d H:i') }}
                                @endif
                                @if($checkOut)
                                    - {{ $checkOut->format('H:i') }}
                                @endif
                            </small>
                        @endif
                        
                            @elseif($data == 'absence')
                                WL
                            @elseif($data == 'leave')
                                L
                            @elseif($data == 'public_holiday')
                                PH
                            @else
                                N/A
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach --}}
             @foreach($employees as $employee)
                <tr>
                    <td>{{ $counter++ }}</td>
                    <td>{{ $employee->name }}</td>
                    @foreach($all_dates as $date)
                        @php
                            $data = $attendance_data[$employee->id][$date] ?? 'n/a';
                            $cellStyle = '';
                            $lateStyle = '';
                            $lateText = '';

                            if (is_array($data) && $data['status'] == 'attend') {
                                $cellStyle = 'background-color: green; color: white;';

                                if (!empty($data['late_minutes']) && $data['late_minutes'] > 0) {
                                    $lateStyle = 'color: #ffeb3b;';
                                    $lateText = 'Late: ' . $data['late_minutes'] . ' min';
                                }
                            } elseif ($data == 'absence') {
                                $cellStyle = 'background-color: red; color: white;';
                            } elseif ($data == 'leave') {
                                $cellStyle = 'background-color: blue; color: white;';
                            } elseif ($data == 'public_holiday') {
                                $cellStyle = 'background-color: yellow; color: black;';
                            }
                        @endphp

                        <td style="{{ $cellStyle }}">
                            @if(is_array($data) && $data['status'] === 'attend')
                                @php
                                    $checkIn = $data['checkin_time'] ?? null;
                                    $checkOut = $data['checkout_time'] ?? null;
                                @endphp

                                <small>
                                    Check-In: {{ $checkIn ? \Carbon\Carbon::parse($checkIn)->format('H:i') : 'Null' }}<br>
                                    Check-Out: {{ $checkOut ? \Carbon\Carbon::parse($checkOut)->format('H:i') : 'Null' }}
                                </small>

                                @if($lateText)
                                    <div style="{{ $lateStyle }}">{{ $lateText }}</div>
                                @endif

                            @elseif($data == 'absence')
                                WL
                            @elseif($data == 'leave')
                                L
                            @elseif($data == 'public_holiday')
                                PH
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