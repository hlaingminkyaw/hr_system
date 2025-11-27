<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Employee Name</th>
            <th>Position</th>
            <th>Department</th>
            <th>Office</th>
            <th>Punishment Title</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Remark</th>
        </tr>
    </thead>
    <tbody>
        @foreach($punishments as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td>{{ $row->employee->name ?? '-' }}</td>
                <td>{{ $row->employee->employeeHistory->positionHistory->position->position_name }}</td>
                <td>{{ $row->employee->employeeHistory->positionHistory->department->department_name }}</td>
                <td>{{ $row->employee->employeeHistory->positionHistory->office->office_name }}</td>
                <td>{{ $row->punishment->punishment_name ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($row->start_date)->format('d-m-Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($row->end_date)->format('d-m-Y') }}</td>
                <td>{{ $row->remark ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
