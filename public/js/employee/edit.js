$('#second_nrc').on('click', function () {
    
    var regionId = $('#first_nrc').val();

    if (regionId) {
        // Perform AJAX request when the select box is clicked
        $.ajax({
            url: '/employee/get_township_by_region/' + regionId,
            type: 'GET',
            dataType: 'json',
            success: function(data) {

                // Clear existing options
                $('#second_nrc').empty();
                $('#second_nrc').append('<option value="" selected disabled>Select Township</option>'); // Add default option

                // Append the returned townships to the second dropdown
                $.each(data, function (key, value) {
                    $('#second_nrc').append('<option value="' + value + '">' + value + '</option>');
                });

                // Destroy the current Select2 instance to reset it
                $('#second_nrc').select2('destroy');
                
                // Re-initialize Select2 and open the dropdown
                $('#second_nrc').select2();
                
                // Force opening the dropdown after a slight delay to ensure options are rendered
                setTimeout(function() {
                    $('#second_nrc').select2('open');
                }, 100); // Short delay to let the options load properly
            }
        });
    } else {
        $('#second_nrc').empty();
        $('#second_nrc').append('<option value="">Select Township</option>');
    }
});
