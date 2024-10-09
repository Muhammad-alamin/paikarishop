<script src="https://cdn.bootcss.com/jquery/2.2.4/jquery.min.js"></script>
<script src="https://cdn.bootcss.com/toastr.js/latest/js/toastr.min.js"></script>
<!-- latest jquery-->
<script src="{{ asset('front/assets/js/jquery-3.3.1.min.js') }}"></script>

<!-- menu js-->
<script src="{{ asset('front/assets/js/menu.js') }}"></script>
<script src="{{ asset('front/assets/js/sticky-menu.js') }}"></script>

<!-- lazyload js-->
<script src="{{ asset('front/assets/js/lazysizes.min.js') }}"></script>

 {{-- <!-- ajax search js -->
 <script src="{{ asset('front/assets/js/typeahead.bundle.min.js') }}"></script>
 <script src="{{ asset('front/assets/js/typeahead.jquery.min.js') }}"></script>
 <script src="{{ asset('front/assets/js/ajax-custom.js') }}"></script> --}}

<!-- slick js-->
<script src="{{ asset('front/assets/js/slick.js') }}"></script>

<!-- Bootstrap js-->
<script src="{{ asset('front/assets/js/bootstrap.bundle.min.js') }}"></script>

<!-- feather icon js-->
<script src="{{ asset('front/assets/js/feather.min.js') }} "></script>

<!-- Timer js-->
<script src="{{ asset('front/assets/js/timer.js') }}"></script>

<!-- Video js-->
<script src="{{ asset('front/assets/js/jquery.vide.min.js') }}"></script>

<!-- Bootstrap Notification js-->
{{-- <script src="{{ asset('front/assets/js/bootstrap-notify.min.js') }}"></script> --}}

<!-- Theme js-->
<script src="{{ asset('front/assets/js/theme-setting.js') }}"></script>
<script src="{{ asset('front/assets/js/script.js') }}"></script>
<script src="{{ asset('front/assets/js/color-setting.js') }}"></script>
<script src="{{ asset('front/assets/js/custom-slick-animated.js') }}"></script>
<!-- required js for animation -->
<script src="{{ asset('front/assets/js/slick-animation.min.js')}}"></script>

{{-- <script>
    $(document).ready(function() {
        // Function to show the search bar and logo
        function showSearchBarAndLogo() {
            $('.search-bar, .brand-logo').show();
        }

        // When the modal opens
        $('a[rel="modal:open"]').on('click', function(event) {
            event.preventDefault();
            // Hide the search bar and logo
            $('.search-bar, .brand-logo').hide();
            $('#ex1').modal({
                fadeDuration: 250,
            });
        });

        // When the modal is closed
        $('#ex1').on($.modal.CLOSE, function(event, modal) {
            // Show the search bar and logo when the modal is closed
            showSearchBarAndLogo();
        });

        // Click event for the close button inside the modal
        $('#close-btn').on('click', function() {
            $('#ex1').modal('close');
        });
    });
</script> --}}






<!-- add .slickAnimation -->
<script>
    $('.slider-animate').slick({
    autoplay: true,
    speed: 800,
    lazyLoad: 'progressive',
    fade: true,
    dots: false,
    }).slickAnimation();


</script>

<script>
$(document).ready(function() {
    var selectedCategoryId = null; // Initialize selected category ID variable
    var selectedBrandIds = []; // Initialize selected brand IDs array
    var selectedCountryFilters = []; // Initialize selected country filters array

    // Function to filter products
    function filterProducts(categoryId, brandIds, countryFilters, minPrice, maxPrice) {
        // Make an AJAX request to fetch filtered products
        $.ajax({
            url: '/filter-products', // Replace with your filter endpoint
            method: 'GET',
            data: {
                category_id: categoryId,
                brand_ids: brandIds,
                countryFilter: countryFilters,
                min_price: minPrice,
                max_price: maxPrice
            },
            success: function(response) {
                // Update the product-list div with the retrieved products
                $('#product-list').html(response);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
                // Handle error if necessary
            }
        });
    }

    // Event listener for category links
    $('.category-link').click(function(e) {
        e.preventDefault(); // Prevent default link behavior

        // Get the category ID from the data attribute
        selectedCategoryId = $(this).data('category-id');

        // Call the filterProducts function with the selected category ID, brand IDs, country filters, and price range
        filterProducts(selectedCategoryId, selectedBrandIds, selectedCountryFilters, $('.min_price').val(), $('.max_price').val());
    });

    // Event listener for brand checkboxes
    $('input[name="brandFilter[]"]').change(function() {
        // Get the selected brand IDs
        selectedBrandIds = $('input[name="brandFilter[]"]:checked').map(function() {
            return $(this).val();
        }).get();

        // Call the filterProducts function with the selected category ID, brand IDs, country filters, and price range
        filterProducts(selectedCategoryId, selectedBrandIds, selectedCountryFilters, $('.min_price').val(), $('.max_price').val());
    });

    // Event listener for country checkboxes
    $('input[name="countryFilter[]"]').change(function() {
        // Get the selected country filters
        selectedCountryFilters = $('input[name="countryFilter[]"]:checked').map(function() {
            return $(this).val();
        }).get();

        // Call the filterProducts function with the selected category ID, brand IDs, country filters, and price range
        filterProducts(selectedCategoryId, selectedBrandIds, selectedCountryFilters, $('.min_price').val(), $('.max_price').val());
    });

    // Event listener for price range form submission
    $('.price-range').submit(function(e) {
        e.preventDefault(); // Prevent default form submission

        // Get the price range from the input fields
        var minPrice = $('.min_price').val();
        var maxPrice = $('.max_price').val();

        // Call the filterProducts function with the selected category ID, brand IDs, country filters, and price range
        filterProducts(selectedCategoryId, selectedBrandIds, selectedCountryFilters, minPrice, maxPrice);
    });

    // Event listener for input change in price range fields
    $('.min_price, .max_price').on('input', function() {
        // Get the price range from the input fields
        var minPrice = $('.min_price').val();
        var maxPrice = $('.max_price').val();

        // Call the filterProducts function with the selected category ID, brand IDs, country filters, and price range
        filterProducts(selectedCategoryId, selectedBrandIds, selectedCountryFilters, minPrice, maxPrice);
    });
});


//     // Initially load products on page load (for example, with the first category)
// $(document).ready(function(){
//     filterCategories(defaultCategoryId);
// });
</script>

<!--Start of Tawk.to Script-->
<script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
    var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
    s1.async=true;
    s1.src='https://embed.tawk.to/66166ad41ec1082f04e0c85f/1hr3p2k36';
    s1.charset='UTF-8';
    s1.setAttribute('crossorigin','*');
    s0.parentNode.insertBefore(s1,s0);
    })();
</script>
    <!--End of Tawk.to Script-->

<script>

$(".userLogin").click(function () {
        Command: toastr["warning"]("Login to add products in your Wishlist")

        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "3000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }
    });

$(".updateWishlist").click(function () {
        var product_id = $(this).data('pro_id');
        $.ajax({
            type: 'post',
            url:'/update-wish-list',
            data:{
                "_token": "{{ csrf_token() }}",
                'product_id':product_id
                },
            success:function (resp) {
               if(resp.action== 'add'){
                    $('a[data-pro_id='+product_id+']').html('<i class="fa-solid fa-heart"></i>');
                   Command: toastr["success"]("Product added wishlist")

                   toastr.options = {
                       "closeButton": false,
                       "debug": false,
                       "newestOnTop": false,
                       "progressBar": true,
                       "positionClass": "toast-top-right",
                       "preventDuplicates": false,
                       "onclick": null,
                       "showDuration": "300",
                       "hideDuration": "1000",
                       "timeOut": "3000",
                       "extendedTimeOut": "1000",
                       "showEasing": "swing",
                       "hideEasing": "linear",
                       "showMethod": "fadeIn",
                       "hideMethod": "fadeOut"
                   }
               }else if (resp.action== 'remove'){
                   $('a[data-pro_id='+product_id+']').html('<i class="fa-regular fa-heart"></i>');
                   Command: toastr["error"]("Product remove from wishlist")

                   toastr.options = {
                       "closeButton": false,
                       "debug": false,
                       "newestOnTop": false,
                       "progressBar": true,
                       "positionClass": "toast-top-right",
                       "preventDuplicates": false,
                       "onclick": null,
                       "showDuration": "300",
                       "hideDuration": "1000",
                       "timeOut": "3000",
                       "extendedTimeOut": "1000",
                       "showEasing": "swing",
                       "hideEasing": "linear",
                       "showMethod": "fadeIn",
                       "hideMethod": "fadeOut"
                   }
               }
            },error:function () {
                alert('error');
            }
        })
    });

    //computer-screen-search
    $(document).ready(function(){
        $('#search').on('keyup', function(){
            var query = $(this).val();
            var searchType = $('#searchType').val();
            $.ajax({
                url: "/autoSearch",
                type: "GET",
                data: {'search': query, 'searchType': searchType},
                success: function(data){
                    if (data.trim() === "") {
                        $('.search-results').hide();
                    } else {
                        $('.search-results').html(data).show();
                    }
                }
            });
        });

        $(document).on('click', function(event) {
            if (!$(event.target).closest('.search-container').length && !$(event.target).closest('.search-results').length) {
                $('.search-results').hide();
            }
        });
    });

    //mobile-search
    $(document).ready(function(){
        $('#mobile-search').on('keyup', function(){
            var query = $(this).val();
            var searchType = $('#searchTypeMobile').val();
            $.ajax({
                url: "/autoSearch",
                type: "GET",
                data: {'search': query, 'searchType': searchType},
                success: function(data){
                    if (data.trim() === "") {
                        $('.search-results').hide();
                    } else {
                        $('.search-results').html(data).show();
                    }
                }
            });
        });

        $(document).on('click', function(event) {
            if (!$(event.target).closest('.search-container').length && !$(event.target).closest('.search-results').length) {
                $('.search-results').hide();
            }
        });
    });

</script>

<script>

$(document).ready(function() {
    $('#product_search').keypress(function(e) {
      if (e.which === 13) { // 13 is the key code for Enter
        e.preventDefault(); // Prevent the default behavior (e.g., form submission)
        $('#searchForm').submit(); // Submit the form
            }
        });
    });

</script>


{{-- <script>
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

        $(".shipping_box").hide();

        $(".btn-request").click(function() {
            $(".shipping_box").toggle();
            if (!isAuthenticated) {
                window.location.href = "/login";
    }        else {
                $(".btn-request").replaceWith('<button class="btn btn-request" style="background-color: green; color: white;" type="submit" onclick="submitForm(event)">Submit Order Request</button>');
            }
        });


    //     function submitForm(event) {
    //     event.preventDefault(); // Prevent the default form submission

    //     var formData = new FormData($('#form')[0]);
    //     formData.append('_token', csrfToken);

    //     var quantities = {};
    //     $('input[name="quantity"]').each(function() {
    //         var attributeId = $(this).siblings('.btnItemUpdate').attr('data-attribute_id');
    //         quantities[attributeId] = $(this).val();
    //     });
    //     formData.append('quantities', JSON.stringify(quantities));

    //     $.ajax({
    //         type: "POST",
    //         url: '/request-order',
    //         data: formData,
    //         processData: false,
    //         contentType: false,
    //         success: function(response) {
    //             toastr.success(response.success, 'Your Request Successfully Submited', { "positionClass": "toast-top-right" });
    //             // Redirect to the home page after successful submission
    //             window.location.href = '/';
    //         },
    //         error: function(xhr, status, error) {
    //             if (xhr.status === 422) {
    //                 var errorMessage = xhr.responseJSON.error;
    //                 if (errorMessage.includes('Requested quantity exceeds available stock for the selected attribute.')) {
    //                     toastr.error('Requested quantity exceeds available stock for the selected attribute.', 'Error', { "positionClass": "toast-top-right" });
    //                 } else if (errorMessage.includes('Requested quantity exceeds available product stock.')) {
    //                     toastr.error('Requested quantity exceeds available product stock.', 'Error', { "positionClass": "toast-top-right" });
    //                 } else if (errorMessage.includes('Upgrade your quantity.')) {
    //                     toastr.error('Upgrade your quantity.', 'Error', { "positionClass": "toast-top-right" });
    //                 } else {
    //                     toastr.error('An error occurred. Please try again later.', 'Error', { "positionClass": "toast-top-right" });
    //                 }
    //             } else {
    //                 toastr.error('An error occurred. Please try again later.', 'Error', { "positionClass": "toast-top-right" });
    //             }
    //         }
    //     });

    // }


    function showLoadingIndicator() {
        // Show the loading overlay
        $('#loading-overlay').css('display', 'flex');
    }

    function hideLoadingIndicator() {
        // Hide the loading overlay
        $('#loading-overlay').css('display', 'none');
    }

    function submitForm(event) {
    event.preventDefault(); // Prevent the default form submission

    // Show loading indicator
    showLoadingIndicator();

    var formData = new FormData($('#form')[0]);
    formData.append('_token', csrfToken);

    var quantities = {};
    $('input[name="quantity"]').each(function () {
        var attributeId = $(this).siblings('.btnItemUpdate').attr('data-attribute_id');
        if (attributeId) { // Check if attributeId exists
            quantities[attributeId] = $(this).val();
        }
    });
    formData.append('quantities', JSON.stringify(quantities));

    $.ajax({
        type: "POST",
        url: '/request-order',
        data: formData,
        processData: false,
        contentType: false,
        success: function (response) {
            // Hide loading indicator on success
            hideLoadingIndicator();

            toastr.success(response.success, 'Your Request Successfully Submitted', { "positionClass": "toast-top-right" });

            // Redirect to the home page after successful submission
            window.location.href = '/';
        },
        error: function (xhr, status, error) {
            // Hide loading indicator on error
            hideLoadingIndicator();

            if (xhr.status === 422) {
                var errorMessage = xhr.responseJSON.error;
                if (errorMessage.includes('Requested quantity exceeds available stock for the selected attribute.')) {
                    toastr.error('Requested quantity exceeds available stock for the selected attribute.', 'Error', { "positionClass": "toast-top-right" });
                } else if (errorMessage.includes('Requested quantity exceeds available product stock.')) {
                    toastr.error('Requested quantity exceeds available product stock.', 'Error', { "positionClass": "toast-top-right" });
                } else if (errorMessage.includes('Upgrade your quantity.')) {
                    toastr.error('Upgrade your quantity.', 'Error', { "positionClass": "toast-top-right" });
                } else {
                    toastr.error('An error occurred. Please try again later.', 'Error', { "positionClass": "toast-top-right" });
                }
            } else {
                toastr.error('An error occurred. Please try again later.', 'Error', { "positionClass": "toast-top-right" });
            }
        }
    });
}

    $(document).ready(function() {
        $('#product_search').keypress(function(e) {
        if (e.which === 13) { // 13 is the key code for Enter
            e.preventDefault(); // Prevent the default behavior (e.g., form submission)
            $('#searchForm').submit(); // Submit the form
                }
            });
    });

</script> --}}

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

        $.ajax({
            type: "POST",
            url: '/update-quantity',
            data: {
                "_token": csrfToken,
                'product_id': productId,
                'quantities': quantities,
            },
            success: function (resp) {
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

    $(".shipping_box").hide();

    function toggleShippingBox() {
        $(".shipping_box").toggle();
        if (!isAuthenticated) {
            window.location.href = "/login";
        } else {
            $(".btn-request").replaceWith('<button class="btn btn-request" style="background-color: green; color: white;" type="submit" onclick="submitForm(event, \'submitOrderRequest\')">Submit Order Request</button>');
        }
    }

    function showLoadingIndicator() {
        $('#loading-overlay').css('display', 'flex');
    }

    function hideLoadingIndicator() {
        $('#loading-overlay').css('display', 'none');
    }

    function submitForm(event, action) {
        event.preventDefault(); // Prevent the default form submission

        // Show loading indicator
        showLoadingIndicator();

        var formData = new FormData($('#form')[0]);
        formData.append('_token', csrfToken);

        var quantities = {};
        $('input[name="quantity"]').each(function () {
            var attributeId = $(this).siblings('.btnItemUpdate').attr('data-attribute_id');
            if (attributeId) { // Check if attributeId exists
                quantities[attributeId] = $(this).val();
            }
        });
        formData.append('quantities', JSON.stringify(quantities));

        var url;
        if (action === 'orderPay') {
            url = '/request-order'; // Assuming this URL processes the order and returns an ID
        } else if (action === 'addToCart') {
            url = '/add-to-cart';
        } else if (action === 'submitOrderRequest') {
            url = '/request-order'; // Adjust if necessary
        }

        $.ajax({
            type: "POST",
            url: url,
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                // Hide loading indicator on success
                hideLoadingIndicator();

                if (action === 'orderPay') {
                    if (response.orderRequestId) {
                        window.location.href = '/pay-now/' + response.orderRequestId;
                    } else {
                        toastr.error('Order request ID not found.', 'Error', { "positionClass": "toast-top-right" });
                    }
                } else if (action === 'addToCart') {
                    if(response.error){
                        toastr.error(response.error, { "positionClass": "toast-top-right" });
                    } else {
                        toastr.success(response.success, 'Your Order add to the cart', { "positionClass": "toast-top-right" });
                        updateCartCount(); // Update the cart count
                    }
                } else {
                    window.location.href = '/';
                }
            },
            error: function (xhr, status, error) {
                // Hide loading indicator on error
                hideLoadingIndicator();

                if (xhr.status === 422) {
                    var errorMessage = xhr.responseJSON.error;
                    if (errorMessage.includes('Requested quantity exceeds available stock for the selected attribute.')) {
                        toastr.error('Requested quantity exceeds available stock for the selected attribute.', 'Error', { "positionClass": "toast-top-right" });
                    } else if (errorMessage.includes('Requested quantity exceeds available product stock.')) {
                        toastr.error('Requested quantity exceeds available product stock.', 'Error', { "positionClass": "toast-top-right" });
                    } else if (errorMessage.includes('Upgrade your quantity.')) {
                        toastr.error('Upgrade your quantity.', 'Error', { "positionClass": "toast-top-right" });
                    } else {
                        toastr.error('An error occurred. Please try again later.', 'Error', { "positionClass": "toast-top-right" });
                    }
                } else {
                    toastr.error('An error occurred. Please try again later.', 'Error', { "positionClass": "toast-top-right" });
                }
            }
        });
    }

    function updateCartCount() {
        $.ajax({
            type: "GET",
            url: '/cart-count',
            success: function (response) {
                $('.cart_qty_cls').text(response.count);
            },
            error: function () {
                toastr.error('Failed to update cart count.', 'Error', { "positionClass": "toast-top-right" });
            }
        });
    }

    $(document).ready(function() {
        $('#product_search').keypress(function(e) {
            if (e.which === 13) { // 13 is the key code for Enter
                e.preventDefault(); // Prevent the default behavior (e.g., form submission)
                $('#searchForm').submit(); // Submit the form
            }
        });
    });
</script>





