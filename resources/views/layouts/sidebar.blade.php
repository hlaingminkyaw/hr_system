<!-- Main Sidebar Container -->
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<style>
.sidebar .group-dashboard > a {
    background-color: #4f8ab4;
    color: #0d47a1;
}
.sidebar .group-attendance > a {
    background-color: #e8f5e9;
    color: #1b5e20;
}
</style>
<aside class="main-sidebar sidebar-light-cyan elevation-4">
    <!-- Brand Logo -->
    <a href="{{ url('dashboard') }}" class="brand-link d-flex bg-lightblue justify-content-center" style="text-decoration: none;">
        <img src="{{ asset('dist/img/logo/yesc_logo.png') }}" alt="YESC Logo" class="brand-image img-circle elevation-3 ml-0" style="opacity: .8">
        <span class="brand-text font-weight-light mr-1">Laundry</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-flat nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
                @can('view dashboard')

                <!-- Add icons to the links using the .nav-icon class with font-awesome or any other icon font library -->
                <li class="nav-item group-dashboard">
                    <a href="{{ url('dashboard') }}" class="nav-link {{ activeMenu('dashboard', '') }}">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <b class="text">Admin Dashboard</b>
                    </a>
                </li>
                @endcan
               
                @can('view daily attendance')
                <li class="nav-item group-attendance">
                    <a href="{{ route('daily_attendance.index') }}" class="nav-link {{ activeMenu('daily_attendance', '') }}">
                        <i class="fas fa-file nav-icon"></i>
                        <p>Daily Attendance Report</p>
                    </a>
                </li>
                @endcan
                

                <h4 class="menu-text"><span>Monthly Report</span> <i class="fas fa-ellipsis-h"></i> </h4>
                @can('sync attendance')
                <li class="nav-item">
                    <a href="{{ route('setting.sync_fingerprint') }}" class="nav-link {{ activeMenu('setting/sync_fingerprint', '') }}">
                        
                        <i class="fas fa-sync nav-icon"></i>
                        <p>Sync Attendance</p>
                    </a>
                </li>
                @endcan
                @can('view attendance report')
                <li class="nav-item">
                    <a href="{{ route('monthly_attendance.index') }}" class="nav-link {{ activeMenu('monthly_attendance', '') }}">
                        <i class="fas fa-file nav-icon"></i>
                        <p>Attendance Report</p>
                    </a>
                </li>
                @endcan
                @can('view overtime report')
                <li class="nav-item">
                    <a href="{{ route('monthly_overtime.index') }}" class="nav-link {{ activeMenu('monthly_overtime', '') }}">
                        <i class="fas fa-file nav-icon"></i>
                        <p>Overtime Report</p>
                    </a>
                </li>
                @endcan
                @can('view punishment report')
                <li class="nav-item">
                    <a href="{{ route('punish_report') }}" class="nav-link {{ activeMenu('punish_report', '') }}">
                        <i class="fas fa-file nav-icon"></i>
                        <p>Punishment Report</p>
                    </a>
                </li>
                @endcan
               

                {{-- <li class="nav-item">
                    <a href="{{ route('monthly_attendance.index') }}" class="nav-link {{ activeMenu('monthly_attendance', '') }}">
                        <i class="fas fa-list nav-icon"></i>
                        <p>Payroll Report</p>
                    </a>
                </li> --}}

                <h4 class="menu-text"><span>Calculation</span> <i class="fas fa-ellipsis-h"></i> </h4>
                @can('overtime calculation')
                <li class="nav-item">
                    <a href="{{ route('monthly_overtime.calculate_index') }}" class="nav-link {{ activeMenu('monthly_overtime/calculate_index', '') }}">
                        <i class="fas fa-money-check-alt nav-icon"></i>
                        <p>Overtime Calculation</p>
                    </a>
                </li>
                @endcan

                {{-- <li class="nav-item">
                    <a href="{{ route('monthly_attendance.index') }}" class="nav-link {{ activeMenu('monthly_attendance', '') }}">
                        <i class="fas fa-list nav-icon"></i>
                        <p>Payroll Calculation</p>
                    </a>
                </li> --}}

                

                <h4 class="menu-text"><span>Process</span> <i class="fas fa-ellipsis-h"></i> </h4>
                @can('view employee leave')
                <li class="nav-item {{ activeMenu('employee_leave', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="fas fa-sign-out-alt nav-icon"></i>
                        <p>
                            Employee Leave
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        
                        <li class="nav-item">
                            <a href="{{ route('employee_leave.index') }}" class="nav-link {{ activeMenu('employee_leave', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('employee_leave.create') }}" class="nav-link {{ activeMenu('employee_leave/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                        
                    </ul>
                </li>
                @endcan
                @can('view employee absence')
                <li class="nav-item {{ activeMenu('employee_absence', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        
                        <i class="far fa-calendar-times nav-icon"></i>
                        <p>
                            Employee Absence
                            <i class="right fas fa-angle-left"></i>
                            
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        
                        <li class="nav-item">
                            <a href="{{ route('employee_absence.index') }}" class="nav-link {{ activeMenu('employee_absence', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        
                    </ul>
                </li>
                @endcan
                
                
                @can('view employee punish')
                <li class="nav-item {{ activeMenu('employee_punish', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="fas fa-user-slash nav-icon"></i>
                        <p>
                            Employee Punish
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        
                        <li class="nav-item">
                            <a href="{{ route('employee_punish.index') }}" class="nav-link {{ activeMenu('employee_punish', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('employee_punish.create') }}" class="nav-link {{ activeMenu('employee_punish/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                        
                    </ul>
                </li>

                @endcan
                
                @can('view shift replacement')
                <li class="nav-item {{ activeMenu('shift_replacement', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        
                        <i class="nav-icon fas fa-people-carry"></i>
                        <p>
                            Shift Replacement
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        
                        <li class="nav-item">
                            <a href="{{ route('shift_replacement.index') }}" class="nav-link {{ activeMenu('shift_replacement', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        
                    </ul>
                </li>
                @endcan
                @can('view manual overtime')
                <li class="nav-item {{ activeMenu('manual_overtime', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        
                        <i class="fas fa-wrench nav-icon"></i>
                        <p>
                            Manual Overtime
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        
                        <li class="nav-item">
                            <a href="{{ route('manual_overtime.index') }}" class="nav-link {{ activeMenu('manual_overtime', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('manual_overtime.create') }}" class="nav-link {{ activeMenu('manual_overtime/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                        
                    </ul>
                </li>
                @endcan
                {{-- <li class="nav-item {{ activeMenu('employee_blacklist', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        
                        <i class="fas fa-wrench nav-icon"></i>
                        <p>
                            Employee Blacklist
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        
                        <li class="nav-item">
                            <a href="{{ route('employee_blacklist.index') }}" class="nav-link {{ activeMenu('employee_blacklist', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('employee_blacklist.create') }}" class="nav-link {{ activeMenu('employee_blacklist/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                        
                    </ul>
                </li> --}}


                <h4 class="menu-text"><span>Required Information</span> <i class="fas fa-ellipsis-h"></i> </h4>

                @can('assign_department_view')
                <li class="nav-item {{ activeMenu('assign_department', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="nav-icon fas fa-sitemap"></i>
                        
                        <p>
                            Assign Department
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('assign_department.index') }}" class="nav-link {{ activeMenu('assign_department', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                    </ul>
                </li>
                @endcan
                @can('assign_position_view')
                <li class="nav-item {{ activeMenu('assign_position', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="fas fa-user-check nav-icon"></i>
                        
                        <p>
                            Assign Position
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('assign_position.index') }}" class="nav-link {{ activeMenu('assign_position', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                    </ul>
                </li>
                @endcan
                @can('assign_default_salary_view')
                <li class="nav-item {{ activeMenu('assign_default_salary', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="fas fa-money-check-alt nav-icon"></i>
                        
                        <p>
                            Assign Default Salary
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('assign_default_salary.index') }}" class="nav-link {{ activeMenu('assign_default_salary', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                    </ul>
                </li>
                @endcan
                
                @can('employee_shift_view')
                <li class="nav-item {{ activeMenu('employee_shift', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="nav-icon fas fa-sitemap"></i>
                        
                        <p>
                            Assign Shift
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('employee_shift.index') }}" class="nav-link {{ activeMenu('employee_shift', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                    </ul>
                </li>
                @endcan
                @can('employee_information_view')
                <li class="nav-item {{ activeMenu('employee', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="nav-icon fas fa-book"></i>
                        <p>
                            Employee Information
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>

                    <ul class="nav nav-treeview">
                        
                        <li class="nav-item">
                            <a href="{{ url('employee')}}" class="nav-link {{ activeMenu('employee', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>Active List</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('employee_blacklist.index') }}" class="nav-link {{ activeMenu('employee_blacklist', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>Blacklist List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ url('employee/create') }}" class="nav-link {{ activeMenu('employee/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                        
                    </ul>
                    
                </li>
                @endcan

                <h4 class="menu-text"><span>Basic Information</span> <i class="fas fa-ellipsis-h"></i> </h4>
                @can('user_view')
                <li class="nav-item {{ activeMenu('office', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>
                            Users
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('user.index') }}" class="nav-link {{ activeMenu('user', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('user.create') }}" class="nav-link {{ activeMenu('user/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('user_view')
                <li class="nav-item">
                    <a href="{{ route('roles.index') }}" class="nav-link {{ activeMenu('roles', '') }}">
                        <i class="fas fa-user-shield nav-icon"></i>
                        <p>Roles</p>
                    </a>
                </li>
                @endcan
                @can('office_view')
                <li class="nav-item {{ activeMenu('office', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="nav-icon far fa-building"></i>
                        <p>
                            Offices
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('office.index') }}" class="nav-link {{ activeMenu('office', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('office.create') }}" class="nav-link {{ activeMenu('office/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('department_view')
                <li class="nav-item {{ activeMenu('department', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>
                            Departments
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('department.index') }}" class="nav-link {{ activeMenu('department', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('department.create') }}" class="nav-link {{ activeMenu('department/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('position_view')
                <li class="nav-item {{ activeMenu('position', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="nav-icon fas fa-list-ol"></i>
                        <p>
                            Positions
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('position.index') }}" class="nav-link {{ activeMenu('position', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('position.create') }}" class="nav-link {{ activeMenu('position/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('education_view')


                <li class="nav-item {{ activeMenu('education', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="nav-icon fas fa-graduation-cap"></i>
                        <p>
                            Educations
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('education.index') }}" class="nav-link {{ activeMenu('education', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('education.create') }}" class="nav-link {{ activeMenu('education/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('punishment_view')

                <li class="nav-item {{ activeMenu('punishment', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="fas fa-user-slash nav-icon"></i>
                        <p>
                            Punishment
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('punishment.index') }}" class="nav-link {{ activeMenu('punishment', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('punishment.create') }}" class="nav-link {{ activeMenu('punishment/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('leave_type_view')
                <li class="nav-item {{ activeMenu('leave_type', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="nav-icon fas fa-tasks"></i>
                        <p>
                            Leave Type
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('leave_type.index') }}" class="nav-link {{ activeMenu('leave_type', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('leave_type.create') }}" class="nav-link {{ activeMenu('leave_type/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add </p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('shift_view')

                <li class="nav-item {{ activeMenu('shift', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="nav-icon fas fa-exchange-alt"></i>
                        <p>
                            Shift
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('shift.index') }}" class="nav-link {{ activeMenu('shift', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('shift.create') }}" class="nav-link {{ activeMenu('shift/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add </p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('adjustment_view')
                <li class="nav-item {{ activeMenu('adjustment_type', '*') }}">
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="nav-icon fas fa-sliders-h"></i>
                        
                        <p>
                            Adjustment Type
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    

                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('adjustment_type.index') }}" class="nav-link {{ activeMenu('adjustment_type', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('adjustment_type.create') }}" class="nav-link {{ activeMenu('adjustment_type/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                    </ul>
                </li>
                @endcan
                @can('public_holiday_view')
                <li class="nav-item {{ activeMenu('public_holiday', '*') }}" hidden>
                    <a href="javascript:void(0);" class="nav-link">
                        <i class="fas fa-sign-out-alt nav-icon"></i>
                        <p>
                            Public Holiday
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        
                        <li class="nav-item">
                            <a href="{{ route('public_holiday.index') }}" class="nav-link {{ activeMenu('public_holiday', '') }}">
                                <i class="fas fa-list nav-icon"></i>
                                <p>List</p>
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a href="{{ route('public_holiday.create') }}" class="nav-link {{ activeMenu('public_holiday/create', '') }}">
                                <i class="fas fa-plus-square nav-icon"></i>
                                <p>Add</p>
                            </a>
                        </li>
                        
                    </ul>
                </li>
                @endcan

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>