
<script src="{{asset('assets/js/bundle.js')}}"></script>
<script src="{{asset('assets/js/scripts.js')}}"></script>
<script src="{{asset('assets/js/libs/editors/summernote.js')}}"></script>
<script src="{{asset('assets/js/editors.js?ver=2.2.0')}}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<script src="https://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="{{asset('assets/js/dark-mode-switch.js')}}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>



<script>

$(document).ready(function() {
  // Populate stores dropdown on page load or modal open
    $.ajax({
        url: '/get-stores', // Adjust your URL as needed
        type: "GET",
        dataType: "json",
        success: function(data) {
            // Clear the dropdown and add the default option
            $('#store').empty().append('<option value="">--Select Store--</option>');

            // Loop through the data and populate the store options
            $.each(data, function(store_id, store_name) {
                $('#store').append('<option value="'+ store_id +'">'+ store_name +'</option>');
            });
        },
        error: function() {
            console.log('Error fetching stores.');
        }
    });


  // Fetch all cities based on store selection
    $('#store').on('change', function() {
        var storeId = $(this).val(); // Assuming this triggers the change

        if(storeId) {
            $.ajax({
                url: '/get-cities', // No need to pass cityId
                type: "GET",
                dataType: "json",
                success: function(data) {
                    // Clear city dropdown and append default option
                    $('#city').empty().append('<option value="">--Select City--</option>');

                    // Populate city dropdown with all cities
                    $.each(data, function(key, value) {
                        $('#city').append('<option value="'+ key +'">'+ value +'</option>');
                    });

                    // Enable city dropdown
                    $('#city').prop('disabled', false);
                },
                error: function() {
                    alert('Error fetching cities.'); // Handle error response
                }
            });
        } else {
            // Reset city, zone, and area dropdowns when no store is selected
            $('#city').empty().prop('disabled', true);
            $('#zone').empty().prop('disabled', true);
            $('#area').empty().prop('disabled', true);
        }
    });


  // Fetch zones based on city selection
  $('#city').on('change', function() {
    var cityId = $(this).val();
    if(cityId) {
      $.ajax({
        url: '/get-zones/' + cityId,
        type: "GET",
        dataType: "json",
        success: function(data) {
          $('#zone').empty().append('<option value="">--Select Zone--</option>');
          $.each(data, function(key, value) {
            $('#zone').append('<option value="'+ key +'">'+ value +'</option>');
          });
          $('#zone').prop('disabled', false);
        }
      });
    } else {
      $('#zone').empty().prop('disabled', true);
      $('#area').empty().prop('disabled', true);
    }
  });

  // Fetch areas based on zone selection
  $('#zone').on('change', function() {
    var zoneId = $(this).val();
    if(zoneId) {
      $.ajax({
        url: '/get-areas/' + zoneId,
        type: "GET",
        dataType: "json",
        success: function(data) {
          $('#area').empty().append('<option value="">--Select Area--</option>');
          $.each(data, function(key, value) {
            $('#area').append('<option value="'+ key +'">'+ value +'</option>');
          });
          $('#area').prop('disabled', false);
        }
      });
    } else {
      $('#area').empty().prop('disabled', true);
    }
  });

  // Select all checkboxes logic
  $('#select-all').click(function () {
    $('.order-checkbox').prop('checked', this.checked);
  });

  // Disable link if no checkbox is selected
  $('a[data-target="#pathaoCourierModal"]').click(function(e) {
    // Check if any checkboxes are selected
    if (!$('.order-checkbox:checked').length) {
      e.preventDefault(); // Prevent the modal from opening
      alert('Please select at least one item.'); // Show an alert message
      return false; // Ensure that the event stops here
    }
  });

});
</script>

<script>
    // Set up AJAX with CSRF token
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Select/Deselect all checkboxes
    $('#select-all').on('click', function() {
        $('.order-checkbox').prop('checked', this.checked);
    });

    $(document).on('click', '#submitForm', function() {
        const orderIds = [];

        // Gather selected order IDs from the courier form
        $('#courier-form .order-checkbox:checked').each(function() {
            const orderId = $(this).val(); // Get the value from the checkbox
            orderIds.push(orderId);
        });

        // Check if any orders are selected
        if (orderIds.length === 0) {
            alert('Please select at least one order.');
            return;
        }

        const data = {
            store_id: $('#store').val(), // This is correct
            order_ids: orderIds, // Use the gathered orderIds
            recipient_city: $('#city').val(), // Update this to match the form
            recipient_zone: $('#zone').val(), // Update this to match the form
            recipient_area: $('#area').val(), // Update this to match the form
        };

        $.ajax({
            url: '/create-order',
            method: 'POST',
            data: data,
            success: function(response) {
                if (response.success) {
                    alert(response.message); // This will show the success message
                } else {
                    alert(response.message); // This will show the error message
                }
                $('#pathaoCourierModal').modal('hide');
                $('#recipientCity, #recipientZone, #recipientArea').val('');
            },
            error: function(xhr) {
                const errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred';
                alert(errorMessage); // Show the error message from the server
            }
        });

    });
</script>



<script>
    document.getElementById('steadfast-courier-link').addEventListener('click', function(event) {
        event.preventDefault();
        document.getElementById('courier-form').submit();
    });

    // Select/Deselect all checkboxes
    document.getElementById('select-all').addEventListener('click', function() {
        let checkboxes = document.querySelectorAll('.order-checkbox');
        checkboxes.forEach(checkbox => checkbox.checked = this.checked);
    });
</script>

<script>
    $(document).ready(function() {
        // Set up AJAX with CSRF token
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Select/Deselect all checkboxes
        $('#select-all').on('click', function() {
            $('.order-checkbox').prop('checked', this.checked);
        });

        // Change status using AJAX
        $(document).on('click', '.change-status', function(e) {
            e.preventDefault();

            const status = $(this).data('status'); // Get the selected status
            const orderIds = [];

            // Gather selected order IDs
            $('#courier-form .order-checkbox:checked').each(function() {
                orderIds.push($(this).val());
            });

            // Check if any orders are selected
            if (orderIds.length === 0) {
                alert('Please select at least one order.');
                return;
            }

            // Send AJAX request to update status
            $.ajax({
                url: '{{ route("orders.bulk-update") }}', // Update this to your route
                method: 'POST',
                data: {
                    order_ids: orderIds,
                    status: status
                },
                success: function(response) {
                    alert(response.message); // Display success message
                    location.reload(); // Reload page to see updated statuses
                },
                error: function(xhr) {
                    const errorMessage = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'An error occurred';
                    alert(errorMessage); // Show error message from server
                }
            });
        });
    });
</script>

    <script>
        $(document).ready(function() {
            $('.category-switch').change(function() {
                var category_id = $(this).data('category-id');
                var status = $(this).prop('checked') ? 'on' : 'off';

                $.ajax({
                    url: '{{ route("admin.category.update-status") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: category_id,
                        status: status
                    },
                    success: function(response) {
                        // Update UI if necessary
                        // For example, you can update the label text
                        $('#customSwitch' + category_id).next().text(status);
                    },
                    error: function(xhr) {
                        // Handle errors
                    }
                });
            });
        });
    </script>

<script>
    $(document).ready(function() {
        $('.subcategory-switch').change(function() {
            var category_id = $(this).data('category-id');
            var status = $(this).prop('checked') ? 'on' : 'off';

            $.ajax({
                url: '{{ route("admin.subcategory.update-status") }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: category_id,
                    status: status
                },
                success: function(response) {
                    // Update UI if necessary
                    // For example, you can update the label text
                    $('#customSwitch' + category_id).next().text(status);
                },
                error: function(xhr) {
                    // Handle errors
                }
            });
        });
    });
</script>

<script>
    // jQuery code to handle export button click
    $(document).ready(function() {
        $('#exportBtn').click(function(event) {
            event.preventDefault(); // Prevent the default action of the anchor element

            // Make AJAX request to the export endpoint
            $.ajax({
                url: '/admin/export-orders', // Replace '/export-orders' with your actual export endpoint
                method: 'GET',
                xhrFields: {
                    responseType: 'blob' // Expecting a binary response (e.g., file)
                },
                success: function(data) {
                    // Create a temporary anchor element to trigger the download
                    var blob = new Blob([data], { type: 'text/csv' }); // Assuming CSV format
                    var url = window.URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'orders.csv'; // Specify the filename
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                }
            });
        });
    });
</script>



<script type="text/javascript">

    $(document).ready(function() {
        $("#my_summernote").summernote({
            height: 200
        });
        $('.dropdown-toggle').dropdown();
    });

    $( function() {
        $( "#datepicker" ).datepicker({
            minDate:0,
            dateFormat:'dd-mm-yy'
        });

    } );

    $( function() {
        $( "#daily_report" ).datepicker({
            dateFormat:'dd/mm/yy'
        });

    } );

    $( function() {
        $( "#transaction_complete_date" ).datepicker({
            dateFormat:'dd/mm/yy'
        });

    } );

    $( function() {
        $( "#campaignStartDatepicker" ).datepicker({
            minDate:0,
            dateFormat:'mm-dd-yy'
        });

    } );
    $( function() {
        $( "#campaignEndDatepicker" ).datepicker({
            minDate:0,
            dateFormat:'mm-dd-yy'
        });

    } );


//     $('#user_id').on('change',function (e) {
//         console.log(e);
//
//         var user_id = e.target.value;
//
// //ajax
//         $.get('/ajax-userList?user_id' + user_id , function (data) {
// //success data
//             console.log(data);
//         });
//
//     });

    $(document).ready(function () {
        $('select[name="vendor_id"]').on('change',function () {
            var vendor_id = $(this).val();
            if(vendor_id){
                $.ajax({
                    url: "{{url('/get/user-list/')}}/" + vendor_id,
                    type: "get",
                    dataType: "json",
                    success:function (data) {
                        $("#brand_id").empty();
                        $.each(data,function (key,value) {
                            $("#brand_id").append('<option value="'+value.id+'">'+value.brand_name+'</option>')
                        });
                    },
                });
            }else {
                alert('danger');
            }
        });
    });

    $(document).ready(function () {
        $('select[name="category_id"]').on('change',function () {
            var category_id = $(this).val();
            if(category_id){
                $.ajax({
                    url: "{{url('/get/parent_sub_cat-list/')}}/" + category_id,
                    type: "get",
                    dataType: "json",
                    success:function (data) {
                        $("#parent_sub_cat").empty();
                        $.each(data,function (key,value) {
                            $("#parent_sub_cat").append('<option value="'+value.id+'">'+value.sub_cat_name+'</option>')
                        });
                    },
                });
            }else {
                alert('danger');
            }
        });
    });

    $(document).ready(function () {
        $('select[name="parent_sub_cat"]').on('change',function () {
            var parent_sub_cat_id = $(this).val();
            if(parent_sub_cat_id){
                $.ajax({
                    url: "{{url('/get/child_sub_cat-list/')}}/" + parent_sub_cat_id,
                    type: "get",
                    dataType: "json",
                    success:function (data) {
                        $("#child_sub_cat").empty();
                        $.each(data,function (key,value) {
                            $("#child_sub_cat").append('<option value="'+value.id+'">'+value.child_sub_cat_name+'</option>')
                        });
                    },
                });
            }else {
                alert('danger');
            }
        });
    });

</script>



