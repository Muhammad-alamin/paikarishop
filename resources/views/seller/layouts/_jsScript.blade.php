
<script src="{{asset('assets/js/bundle.js?ver=3.0.0')}}"></script>
<script src="{{asset('assets/js/scripts.js?ver=3.0.0')}}"></script>
<script src="{{asset('assets/js/libs/editors/summernote.js')}}"></script>
<script src="{{asset('assets/js/editors.js?ver=2.2.0')}}"></script>
<script src="{{asset('assets/js/charts/chart-ecommerce.js')}}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.0/jquery-ui.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.modal/0.9.1/jquery.modal.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<script>

    $('#js-example-basic-hide-search-multi').select2({
        placeholder: "Select countries",
        allowClear: true
});
</script>

<script>
   document.getElementById('countries').addEventListener('change', function() {
    var select = this;
    var options = select.options;
    var selectedValues = Array.from(options).filter(option => option.selected).map(option => option.value);

    if (selectedValues.includes('all')) {
        Array.from(options).forEach(option => option.selected = true);
    }
});


</script>



<script type="text/javascript" >
    $( function() {
        $( "#report" ).datepicker({
            dateFormat:'dd/mm/yy',
        });

    } );

    $(document).ready(function() {
        $("#my_summernote").summernote({
            height: 200
        });
        $('.dropdown-toggle').dropdown();
    });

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


    function downloadInvoice() {
        // Your invoice data
        const invoiceData = "<h1>Invoice</h1><p>Your invoice content goes here</p>";

        // Create a new Blob object from the data
        const blob = new Blob([invoiceData], { type: 'text/html' });

        // Create a temporary URL for the Blob
        const url = URL.createObjectURL(blob);

        // Create a link element
        const link = document.createElement('a');

        // Set the link's download attribute and href
        link.download = 'invoice.html'; // Change the file name and extension as needed
        link.href = url;

        // Append the link to the body
        document.body.appendChild(link);

        // Simulate a click on the link to trigger the download
        link.click();

        // Remove the link from the body
        document.body.removeChild(link);

        // Release the temporary URL object
        URL.revokeObjectURL(url);
    }

    $(document).ready(function () {
        $(document).on('change', 'select[name="payout_payment_method"]', function () {
        $('.payout-payment-wrapper').addClass('d-none');
        $('#payout-payment-' + $(this).val()).removeClass('d-none');
        });
    });

</script>

<script>
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    var isAuthenticated = @json(auth()->check());

    function changeQuantity(button, value) {
        var input = $(button).siblings('input[name="quantity"]');
        var currentValue = parseInt(input.val()) || 0;
        var newValue = currentValue + value >= 0 ? currentValue + value : 0;
        input.val(newValue);

        var quantities = {};
        $('input[data-product_id="' + $(button).attr('data-product_id') + '"]').each(function() {
            quantities[$(this).attr('data-attribute_id')] = $(this).siblings('input[name="quantity"]').val();
        });

        var productId = $(button).attr('data-product_id');

        // Send an AJAX request to the server
        $.ajax({
            type: "POST",
            url: '/update-quantity',
            data: {
                "_token": csrfToken,
                'product_id': productId,
                'quantities': quantities,
            },
            success: function (resp) {
                // Update the total price in the HTML
                $('#totalPrice').text('$' + resp.totalPrice.toFixed(2));
            },
            error: function (xhr, status, error) {
                if (xhr.status === 422) {
                    toastr["error"]("Product stock not available");
                } else {
                    toastr["error"]("An error occurred. Please try again later.");
                }
            }
        });
    }

    function showLoadingIndicator() {
        // Show the loading overlay
        $('#loading-overlay').css('display', 'flex');
    }

    function hideLoadingIndicator() {
        // Hide the loading overlay
        $('#loading-overlay').hide();
    }

    function submitForm(event) {
        event.preventDefault(); // Prevent the default form submission

        // Show loading indicator
        $('#loading-overlay').show();

        var formData = new FormData($('#form')[0]);
        formData.append('_token', csrfToken);

        var quantities = {};
        $('input[name="quantity"]').each(function () {
            var attributeId = $(this).siblings('.btnItemUpdate').attr('data-attribute_id');
            quantities[attributeId] = $(this).val();
        });
        formData.append('quantities', JSON.stringify(quantities));

        $.ajax({
            type: "POST",
            url: '/seller/request-order',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                // Hide loading indicator on success
                hideLoadingIndicator();

                toastr.success(response.success, 'Your Request Successfully Submitted', { "positionClass": "toast-top-left" });

                // Extract the encrypted ID from the JSON response
                var encryptedId = response.encrypted_id;

                // Redirect to the invoice creation page with the encrypted ID
                window.location.href = '/create-invoice/' + encodeURIComponent(encryptedId);


            },
            error: function (xhr, status, error) {
                // Hide loading indicator on error
                hideLoadingIndicator();

                if (xhr.status === 422) {
                    var errorMessage = xhr.responseJSON.error;
                    if (errorMessage.includes('Requested quantity exceeds available stock for the selected attribute.')) {
                        toastr.error('Requested quantity exceeds available stock for the selected attribute.', 'Error', { "positionClass": "toast-top-left" });
                    } else if (errorMessage.includes('Requested quantity exceeds available product stock.')) {
                        toastr.error('Requested quantity exceeds available product stock.', 'Error', { "positionClass": "toast-top-left" });
                    } else if (errorMessage.includes('Upgrade your quantity.')) {
                        toastr.error('Upgrade your quantity.', 'Error', { "positionClass": "toast-top-left" });
                    } else {
                        toastr.error('An error occurred. Please try again later.', 'Error', { "positionClass": "toast-top-left" });
                    }
                } else {
                    toastr.error('An error occurred. Please try again later.', 'Error', { "positionClass": "toast-top-left" });
                }
            }
        });
    }

    $(document).ready(function () {
        $('#form').submit(submitForm);

        $('.btn-request').click(function () {
            $('#form').submit(); // Trigger form submission when the button is clicked
        });

        $('#product_search').keypress(function (e) {
            if (e.which === 13) {
                e.preventDefault();
                $('#searchForm').submit();
            }
        });
    });


//custome invoice js code

    $(document).ready(function () {
            // Handle form submission
            $('#saveShipping').click(function() {

                // Get shipping data from the modal
                var country = $('#shippingForm select[name="country"]').val();
                var amount = $('#shippingForm input[name="amount"]').val();
                // Get the values from the form
                var amount = $('#shippingForm input[name="amount"]').val();

                // Update the shipping amount on the page
                $('.shipping-amount').text('$ ' + amount);

                // Calculate total amount
                calculateTotal();

                // Close the modal
                $('#modalForm').removeClass('show').hide();
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');
            });


            // Handle changes in quantity and price
            $('tbody').on('input', '.quantity, .price', function () {
                calculateTotal();
            });

            // Handle row deletion
            $('tbody').on('click', '.delete-row', function () {
                $(this).closest('tr').remove();
                calculateTotal();
            });

            // Handle Save Invoice button click
            $('#saveInvoiceForm').click(function() {
                // Prepare data for the complete invoice
                var customer_id = $('#customer_id').val(); // assuming this is your customer ID field
                var message = $('#message').val();
                var spilit_parchentage = $('#spilit_parchentage').val();
                var products = [];
                $('.product-row').each(function() {
                    var productName = $(this).find('.product-name').val();
                    var quantity = $(this).find('.quantity').val();
                    var price = $(this).find('.price').val();
                    var productId = $(this).find('.product-id').val();

                    products.push({
                        product_name: productName,
                        quantity: quantity,
                        price: price,
                        product_id: productId
                    });
                });

                var shipping_country = $('#shippingForm select[name="country"]').val();
                var shipping_amount = $('#shippingForm input[name="amount"]').val();

                // Get the total amount from the page
                var totalAmount = $('.total-amount').text().replace('$', '').trim();

                // Create the data to be sent in the AJAX request
                var requestData = {
                    customer_id: customer_id,
                    spilit_parchentage: spilit_parchentage,
                    message: message,
                    products: products,
                    shipping_country: shipping_country,
                    shipping_amount: shipping_amount,
                    total_amount: totalAmount, // Include the total amount here
                    _token: '{{ csrf_token() }}',
                };

                // Make an AJAX request to your server to save the complete invoice
                $.ajax({
                    url: '/save-invoice-data',
                    type: 'POST',
                    data: requestData,
                    success: function(response) {
                        console.log('Invoice saved successfully:', response);

                        // Log the entire response to inspect its structure
                        console.log(response);

                        toastr.success(response.success, 'Your Request Successfully Submitted', { "positionClass": "toast-top-left" });

                        var encryptedId = response.encrypted_id;

                        window.location.href = '/create-invoice/' + encodeURIComponent(encryptedId);
                    },
                    error: function(error) {
                        // Handle errors, if any
                        console.error('Error saving complete invoice:', error);
                    }
                });
            });


            // Handle adding a row for product or bill name
            $('#productInput').on('keyup', function (event) {
                if (event.key === 'Enter') {
                    var inputText = $(this).val();
                    if (inputText.trim() !== '') {
                        addRow(inputText);
                        $(this).val('');
                        calculateTotal();
                    }
                }
            });

            // Autocomplete setup
            $('#productInput').autocomplete({
                source: function (request, response) {
                    $.ajax({
                        url: '/get-products',
                        type: 'GET',
                        dataType: 'json',
                        data: {
                            query: request.term
                        },
                        success: function (data) {
                            console.log('Autocomplete suggestions:', data);
                            response(data);
                        },
                        error: function (error) {
                            console.error('Error fetching products:', error);
                        }
                    });
                },
                minLength: 1, // Minimum characters before making a request
                select: function (event, ui) {
                    addRow(ui.item.label, ui.item.product_regular_price, ui.item.id);
                    $('#productInput').val('');
                    calculateTotal();
                    return false;
                }
            });

            // Modal setup (assuming you are using Bootstrap modal)
            $('#modalForm').on('shown.bs.modal', function () {
                $('#amount').focus();
            });

           // Handle form submission in the modal
            $('#shippingForm').submit(function (event) {
                event.preventDefault();

                var shippingAmount = parseFloat($('#amount').val()) || 0;
                $('#shippingChargeRow .shipping-amount').text('$ ' + shippingAmount.toFixed(2));
                $('#modalForm').modal('hide');
                calculateTotal();
            });

            function addRow(itemName, price, productId) {
                // Clone the hidden row and show it
                var newRow = $('#hiddenRow').clone().removeClass('d-none').addClass('product-row');

                // Set the values of the cloned row based on the item name and price
                newRow.find('.product-name').val(itemName);
                newRow.find('.price').val(price || 0);
                newRow.find('.product-id').val(productId); // Set the product ID



                // Enable input fields in the cloned row
                newRow.find('input').prop('readonly', false);

                // Append the cloned row to the table body
                $('#productTableBody').append(newRow);
            }

            function calculateTotal() {
                var grandTotal = 0;

                $('.product-row').each(function () {
                    var quantity = parseFloat($(this).find('.quantity').val()) || 0;
                    var price = parseFloat($(this).find('.price').val()) || 0;

                    var total = quantity * price;
                    grandTotal += total;

                    $(this).find('.total').text('$ ' + total.toFixed(2));
                });

                var shippingAmount = parseFloat($('.shipping-amount').text().replace('$ ', '')) || 0;
                var totalAmount = grandTotal + shippingAmount;

                $('.grand-total').text('$ ' + grandTotal.toFixed(2));
                $('.shipping-amount').text('$ ' + shippingAmount.toFixed(2));
                $('.total-amount').text('$ ' + totalAmount.toFixed(2));
            }

        });

</script>




