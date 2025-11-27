<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Employee Name</th>
            <th>Staff Card No</th>
            <th>Position</th>
            <th>Department</th>
            <th>Office</th>
            <th>Blacklisted At</th>
        </tr>
    </thead>
    <tbody>
        @foreach($blacklists as $index => $blacklist)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $blacklist->name }}</td>
                <td>{{ $blacklist->employee_card_no }}</td>
                <td>{{ optional(optional(optional($blacklist->employeeHistory)->positionHistory)->position)->position_name }}</td>
                <td>{{ optional(optional(optional($blacklist->employeeHistory)->positionHistory)->department)->department_name }}</td>
                <td>{{ optional(optional(optional($blacklist->employeeHistory)->positionHistory)->office)->office_name }}</td>
                <td>{{ $blacklist->created_at?->format('d-m-Y') }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
