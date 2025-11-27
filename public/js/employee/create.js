$(document).ready(function(){
    // $('.select2bs4').select2();
});

$('#employeeAdditionalSalary').on('input',function(){
    var value = $(this).val();
    $(this).val(commaNumbers(value));
});


$('#officeName').change(function() {

    var officeId = $(this).val();

    if (officeId) {
        $.ajax({
            url: '/employee/get_department/' + officeId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                
                $('#departmentName').empty().append('<option value="">Select Department</option>');
                $('#positionName').empty().append('<option value="">Select position</option>');
                $.each(data, function(index, department) {
                    $('#departmentName').append(`<option value="${department.id}">${department.department_name}</option>`);
                    
                });

                $('#employeeAdditionalSalary').val('');
                $('#employeeDefaultSalary').val('');
                $('.addiSalary').addClass('d-none');


            },
            error: function(xhr, status, error) {
                console.error('AJAX Error: ', status, error);
            }
        });
    } else {
        // Reset the department dropdown if no office is selected
        $('#departmentName').empty().append('<option value="" disabled selected>Select Department</option>');
        $('#positionName').empty().append('<option value="">Select position</option>');
    }
});



$('#departmentName').change(function() {

    var officeId = $('#officeName').val();
    var departmentId = $(this).val();

    if (officeId && departmentId) {
        $.ajax({
            url: '/employee/get_position/' + officeId + '/' + departmentId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                
                $('#positionName').empty().append('<option value="">Select position</option>');
                
                $.each(data, function(index, position) {
                    $('#positionName').append(`<option value="${position.id}">${position.position_name}</option>`);
                });
                $('#employeeAdditionalSalary').val('');
                $('#employeeDefaultSalary').val('');
                $('.addiSalary').addClass('d-none');

            }
        });
    } else {
        $('#positionName').empty().append('<option value="">Select position</option>');
    }
    
});


$('#positionName').change(function() {
    
    $('#employeeDefaultSalary').val('');

    var officeId = $('#officeName').val();
    var departmentId = $('#departmentName').val();
    var positionId = $(this).val();
    
    if (positionId) {
        $.ajax({
            url: '/employee/get_default_salary/' + officeId + '/' + departmentId + '/'+ positionId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {

                if (data) {

                    $('#employeeDefaultSalary').val(commaNumbers(data));
                    $('.addiSalary').removeClass('d-none');
                    $('#employeeAdditionalSalary').val('');

                } else {
                    toastr.error('Default Salary is not assigned right now. You need to assign first');

                    $('.addiSalary').addClass('d-none');
                }

            }
        });
    } else {

        $('#employeeDefaultSalary').val('');



    }

});

$('#vp1_name').on('change', function() {
   
    var select = $(this).find('option:selected');
    
    var nrc_no = select.data('nrc');
    var position = select.data('position');
    

    $('#vp1_nrc').val(nrc_no);
    $('#vp1_position').val(position);
});

$('#vp2_name').on('change', function() {
   
    var select = $(this).find('option:selected');
    
    var nrc_no = select.data('nrc');
    var position = select.data('position');
    

    $('#vp2_nrc').val(nrc_no);
    $('#vp2_position').val(position);
});

$('#first_nrc').on('change', function () {
    
    var regionId = $(this).val();
   

    if (regionId) {
        $.ajax({
            url: '/employee/get_township_by_region/' + regionId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                
                $('#second_nrc').empty();
                $('#second_nrc').append('<option value="" selected disabled>Select Township</option>'); // Add default option

                // Append the returned townships to the second dropdown
                $.each(data, function (key, value) {
                    $('#second_nrc').append('<option value="' + value + '">' + value + '</option>');
                });

            }
        });
    } else {
        $('#second_nrc').empty();
        $('#second_nrc').append('<option value="">Select Position</option>');
    }
});