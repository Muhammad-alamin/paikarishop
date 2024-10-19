<!-- header start -->
<style>
.lnguage {
    position: relative; /* Change from absolute to relative positioning */
    bottom: auto; /* Remove bottom positioning */
    left: auto; /* Remove left positioning */
    display: inline-block; /* Ensure it stays inline */
    margin-left: 10px; /* Adjust margin as needed */
}

/* Add this CSS to change text color to black on mobile devices */
@media (max-width: 1024px) {
    #main-menu li a {
        color: black !important;
    }
}

@media (max-width: 767px) {
    .mobile-track,
    .lnguage {
        display: none;
    }
}

</style>

<style>
    .search-form{
    width: 700px;
    }
    .search-container {
        position: relative;
        width: 100%;
        border-radius: 10px; /* Add border-radius for a slightly curved search box */
    }

    .search-results {
        position: absolute;
        width: 100%;
        max-height: 200px;
        overflow-y: auto;
        border: 1px solid #ddd;
        background-color: #f9f9f9;
        z-index: 999;
        display: none;
        border-radius: 10px; /* Add border-radius for a slightly curved autocomplete search results box */
        top: calc(100% + 10px);
    }

    /* Ensure search results are displayed below the search input on smaller screens */
    @media (max-width: 767px) {
        .search-results {
            top: calc(100% + 10px);
            left: 0;
        }
    }

    .search-results .result-item {
        padding: 10px;
        cursor: pointer;
        color: #666; /* Set text color to grey */
        text-align: left; /* Ensure text starts from the left side */
    }

    .search-results .result-item:hover {
        background-color: #e3e3e3; /* Highlight background on hover */
    }

    /* Hide the bottom underline */
    .search-results .result-item:last-child {
        border-bottom: none;
    }

</style>

<script>
    $(function(){
    $('.selectpicker').selectpicker();
});


</script>



<header class="header-style-5">
    <style>
        /* Additional Styles */
        .mobile-navigation {
            display: none; /* Initially hide the mobile navigation */
        }

        @media only screen and (max-width: 768px) {
            .mobile-navigation {
                display: block; /* Display the mobile navigation when screen size is smaller */
            }

            .mobile-nav-menu {
                padding-top: 20px; /* Add some space from the top */
                background-color: white; /* Set background color to white */
                text-align: center; /* Center the menu items */
                margin-top: 10px; /* Add some margin from the top */
            }

            .mobile-nav-menu ul {
                padding: 0;
            }

            .mobile-nav-menu ul li {
                list-style: none;
                margin-bottom: 10px; /* Add space between menu items */
            }
        }

        .hidden-mobile {
            display: none; /* Hide the desktop navigation on mobile */
        }

        /* Additional Styles */
        .mobile-search {
            display: none; /* Initially hide the mobile search bar */
        }

        @media only screen and (max-width: 768px) {
            .mobile-search {
                display: block; /* Display the mobile search bar when screen size is smaller */
                background-color: white; /* Set background color to white */
                margin-top: 10px; /* Add some margin from the top */
                padding: 10px; /* Add padding for better spacing */
                border-radius: 5px; /* Add border radius for a slightly rounded look */
                box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.1); /* Add box shadow for a subtle effect */
            }

            .mobile-search .input-group {
                display: flex; /* Use flexbox to align items */

            }

            .mobile-search .form-control {
                flex: 1; /* Allow the input field to grow and shrink */
            }

            .mobile-search .search-icon {
                margin-left: 10px; /* Add margin between input and icon */
                cursor: pointer;
            }

            .mobile-search .search-results {
                margin-top: 10px; /* Add some space between search input and results */
            }

            /* Adjust the width of the select box */
            #searchTypeMobile {
                width: 30%; /* Set the width as per your preference */
                max-width: 100px; /* Set a maximum width if needed */

            }
            /* Adjust the width of the search input */
            #search {
                width: calc(70% - 40px); /* Set the width as per your preference */
                max-width: calc(100% - 120px); /* Set a maximum width if needed */
            }
            /* Adjust the width of the search icon */
            .search-icon {
                width: 40px; /* Set the width as per your preference */
                max-width: 50px; /* Set a maximum width if needed */
            }
        }

    </style>

    <!-- Mobile Navigation -->
    <div class="mobile-navigation">
        <br>
        <div class="mobile-nav-menu">
            <ul>
                <style>
                    /* Ensure the modal has a higher z-index */
                    .blocker {
                        z-index: 10 !important; /* Example z-index value */
                    }
                </style>

                <li style="margin-right: 10px;"><a href="{{ route('trackOrder') }}" style="color: #222">@lang('public.track_order')</a></li>
                <li style="margin-right: 10px;">
                    <a href="#ex1" rel="modal:open" style="color: #222">@lang('public.deliver_to')</a>
                    <!-- Modal HTML embedded directly into document -->
                    <div id="ex1" class="modal" style="height: 400px;">
                        <!-- Modal content -->
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">@lang('public.country')</h5>
                                </div>
                                <form action="{{ route('store.country') }}" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="form-group text-center">
                                            <label for="country" class="form-label">@lang('public.country')</label>
                                            <select class="form-control font-sm select-style1 color-gray-700"  name="product_country">
                                                <option value="" disabled>@lang('public.country')</option>
                                                <option value="Afghanistan">Afghanistan</option>
                                                <option value="Åland Islands">Åland Islands</option>
                                                <option value="Albania">Albania</option>
                                                <option value="Algeria">Algeria</option>
                                                <option value="American Samoa">American Samoa</option>
                                                <option value="Andorra">Andorra</option>
                                                <option value="Angola">Angola</option>
                                                <option value="Anguilla">Anguilla</option>
                                                <option value="Antarctica">Antarctica</option>
                                                <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                                <option value="Argentina">Argentina</option>
                                                <option value="Armenia">Armenia</option>
                                                <option value="Aruba">Aruba</option>
                                                <option value="Australia">Australia</option>
                                                <option value="Austria">Austria</option>
                                                <option value="Azerbaijan">Azerbaijan</option>
                                                <option value="Bahamas">Bahamas</option>
                                                <option value="Bahrain">Bahrain</option>
                                                <option value="Bangladesh">Bangladesh</option>
                                                <option value="Barbados">Barbados</option>
                                                <option value="Belarus">Belarus</option>
                                                <option value="Belgium">Belgium</option>
                                                <option value="Belize">Belize</option>
                                                <option value="Benin">Benin</option>
                                                <option value="Bermuda">Bermuda</option>
                                                <option value="Bhutan">Bhutan</option>
                                                <option value="Bolivia">Bolivia</option>
                                                <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                                <option value="Botswana">Botswana</option>
                                                <option value="Bouvet Island">Bouvet Island</option>
                                                <option value="Brazil">Brazil</option>
                                                <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                                                <option value="Brunei Darussalam">Brunei Darussalam</option>
                                                <option value="Bulgaria">Bulgaria</option>
                                                <option value="Burkina Faso">Burkina Faso</option>
                                                <option value="Burundi">Burundi</option>
                                                <option value="Cambodia">Cambodia</option>
                                                <option value="Cameroon">Cameroon</option>
                                                <option value="Canada">Canada</option>
                                                <option value="Cape Verde">Cape Verde</option>
                                                <option value="Cayman Islands">Cayman Islands</option>
                                                <option value="Central African Republic">Central African Republic</option>
                                                <option value="Chad">Chad</option>
                                                <option value="Chile">Chile</option>
                                                <option value="China">China</option>
                                                <option value="Christmas Island">Christmas Island</option>
                                                <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                                                <option value="Colombia">Colombia</option>
                                                <option value="Comoros">Comoros</option>
                                                <option value="Congo">Congo</option>
                                                <option value="Congo, The Democratic Republic of The">Congo, The Democratic Republic of The</option>
                                                <option value="Cook Islands">Cook Islands</option>
                                                <option value="Costa Rica">Costa Rica</option>
                                                <option value="Cote D'ivoire">Cote D'ivoire</option>
                                                <option value="Croatia">Croatia</option>
                                                <option value="Cuba">Cuba</option>
                                                <option value="Cyprus">Cyprus</option>
                                                <option value="Czech Republic">Czech Republic</option>
                                                <option value="Denmark">Denmark</option>
                                                <option value="Djibouti">Djibouti</option>
                                                <option value="Dominica">Dominica</option>
                                                <option value="Dominican Republic">Dominican Republic</option>
                                                <option value="Ecuador">Ecuador</option>
                                                <option value="Egypt">Egypt</option>
                                                <option value="El Salvador">El Salvador</option>
                                                <option value="Equatorial Guinea">Equatorial Guinea</option>
                                                <option value="Eritrea">Eritrea</option>
                                                <option value="Estonia">Estonia</option>
                                                <option value="Ethiopia">Ethiopia</option>
                                                <option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
                                                <option value="Faroe Islands">Faroe Islands</option>
                                                <option value="Fiji">Fiji</option>
                                                <option value="Finland">Finland</option>
                                                <option value="France">France</option>
                                                <option value="French Guiana">French Guiana</option>
                                                <option value="French Polynesia">French Polynesia</option>
                                                <option value="French Southern Territories">French Southern Territories</option>
                                                <option value="Gabon">Gabon</option>
                                                <option value="Gambia">Gambia</option>
                                                <option value="Georgia">Georgia</option>
                                                <option value="Germany">Germany</option>
                                                <option value="Ghana">Ghana</option>
                                                <option value="Gibraltar">Gibraltar</option>
                                                <option value="Greece">Greece</option>
                                                <option value="Greenland">Greenland</option>
                                                <option value="Grenada">Grenada</option>
                                                <option value="Guadeloupe">Guadeloupe</option>
                                                <option value="Guam">Guam</option>
                                                <option value="Guatemala">Guatemala</option>
                                                <option value="Guernsey">Guernsey</option>
                                                <option value="Guinea">Guinea</option>
                                                <option value="Guinea-bissau">Guinea-bissau</option>
                                                <option value="Guyana">Guyana</option>
                                                <option value="Haiti">Haiti</option>
                                                <option value="Heard Island and Mcdonald Islands">Heard Island and Mcdonald Islands</option>
                                                <option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
                                                <option value="Honduras">Honduras</option>
                                                <option value="Hong Kong">Hong Kong</option>
                                                <option value="Hungary">Hungary</option>
                                                <option value="Iceland">Iceland</option>
                                                <option value="India">India</option>
                                                <option value="Indonesia">Indonesia</option>
                                                <option value="Iran, Islamic Republic of">Iran, Islamic Republic of</option>
                                                <option value="Iraq">Iraq</option>
                                                <option value="Ireland">Ireland</option>
                                                <option value="Isle of Man">Isle of Man</option>
                                                <option value="Israel">Israel</option>
                                                <option value="Italy">Italy</option>
                                                <option value="Jamaica">Jamaica</option>
                                                <option value="Japan">Japan</option>
                                                <option value="Jersey">Jersey</option>
                                                <option value="Jordan">Jordan</option>
                                                <option value="Kazakhstan">Kazakhstan</option>
                                                <option value="Kenya">Kenya</option>
                                                <option value="Kiribati">Kiribati</option>
                                                <option value="Korea, Democratic People's Republic of">Korea, Democratic People's Republic of</option>
                                                <option value="Korea, Republic of">Korea, Republic of</option>
                                                <option value="Kuwait">Kuwait</option>
                                                <option value="Kyrgyzstan">Kyrgyzstan</option>
                                                <option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
                                                <option value="Latvia">Latvia</option>
                                                <option value="Lebanon">Lebanon</option>
                                                <option value="Lesotho">Lesotho</option>
                                                <option value="Liberia">Liberia</option>
                                                <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
                                                <option value="Liechtenstein">Liechtenstein</option>
                                                <option value="Lithuania">Lithuania</option>
                                                <option value="Luxembourg">Luxembourg</option>
                                                <option value="Macao">Macao</option>
                                                <option value="Macedonia, The Former Yugoslav Republic of">Macedonia, The Former Yugoslav Republic of</option>
                                                <option value="Madagascar">Madagascar</option>
                                                <option value="Malawi">Malawi</option>
                                                <option value="Malaysia">Malaysia</option>
                                                <option value="Maldives">Maldives</option>
                                                <option value="Mali">Mali</option>
                                                <option value="Malta">Malta</option>
                                                <option value="Marshall Islands">Marshall Islands</option>
                                                <option value="Martinique">Martinique</option>
                                                <option value="Mauritania">Mauritania</option>
                                                <option value="Mauritius">Mauritius</option>
                                                <option value="Mayotte">Mayotte</option>
                                                <option value="Mexico">Mexico</option>
                                                <option value="Micronesia, Federated States of">Micronesia, Federated States of</option>
                                                <option value="Moldova, Republic of">Moldova, Republic of</option>
                                                <option value="Monaco">Monaco</option>
                                                <option value="Mongolia">Mongolia</option>
                                                <option value="Montenegro">Montenegro</option>
                                                <option value="Montserrat">Montserrat</option>
                                                <option value="Morocco">Morocco</option>
                                                <option value="Mozambique">Mozambique</option>
                                                <option value="Myanmar">Myanmar</option>
                                                <option value="Namibia">Namibia</option>
                                                <option value="Nauru">Nauru</option>
                                                <option value="Nepal">Nepal</option>
                                                <option value="Netherlands">Netherlands</option>
                                                <option value="Netherlands Antilles">Netherlands Antilles</option>
                                                <option value="New Caledonia">New Caledonia</option>
                                                <option value="New Zealand">New Zealand</option>
                                                <option value="Nicaragua">Nicaragua</option>
                                                <option value="Niger">Niger</option>
                                                <option value="Nigeria">Nigeria</option>
                                                <option value="Niue">Niue</option>
                                                <option value="Norfolk Island">Norfolk Island</option>
                                                <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                                                <option value="Norway">Norway</option>
                                                <option value="Oman">Oman</option>
                                                <option value="Pakistan">Pakistan</option>
                                                <option value="Palau">Palau</option>
                                                <option value="Palestinian Territory, Occupied">Palestinian Territory, Occupied</option>
                                                <option value="Panama">Panama</option>
                                                <option value="Papua New Guinea">Papua New Guinea</option>
                                                <option value="Paraguay">Paraguay</option>
                                                <option value="Peru">Peru</option>
                                                <option value="Philippines">Philippines</option>
                                                <option value="Pitcairn">Pitcairn</option>
                                                <option value="Poland">Poland</option>
                                                <option value="Portugal">Portugal</option>
                                                <option value="Puerto Rico">Puerto Rico</option>
                                                <option value="Qatar">Qatar</option>
                                                <option value="Reunion">Reunion</option>
                                                <option value="Romania">Romania</option>
                                                <option value="Russian Federation">Russian Federation</option>
                                                <option value="Rwanda">Rwanda</option>
                                                <option value="Saint Helena">Saint Helena</option>
                                                <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                                                <option value="Saint Lucia">Saint Lucia</option>
                                                <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                                                <option value="Saint Vincent and The Grenadines">Saint Vincent and The Grenadines</option>
                                                <option value="Samoa">Samoa</option>
                                                <option value="San Marino">San Marino</option>
                                                <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                                                <option value="Saudi Arabia">Saudi Arabia</option>
                                                <option value="Senegal">Senegal</option>
                                                <option value="Serbia">Serbia</option>
                                                <option value="Seychelles">Seychelles</option>
                                                <option value="Sierra Leone">Sierra Leone</option>
                                                <option value="Singapore">Singapore</option>
                                                <option value="Slovakia">Slovakia</option>
                                                <option value="Slovenia">Slovenia</option>
                                                <option value="Solomon Islands">Solomon Islands</option>
                                                <option value="Somalia">Somalia</option>
                                                <option value="South Africa">South Africa</option>
                                                <option value="South Georgia and The South Sandwich Islands">South Georgia and The South Sandwich Islands</option>
                                                <option value="Spain">Spain</option>
                                                <option value="Sri Lanka">Sri Lanka</option>
                                                <option value="Sudan">Sudan</option>
                                                <option value="Suriname">Suriname</option>
                                                <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                                                <option value="Swaziland">Swaziland</option>
                                                <option value="Sweden">Sweden</option>
                                                <option value="Switzerland">Switzerland</option>
                                                <option value="Syrian Arab Republic">Syrian Arab Republic</option>
                                                <option value="Taiwan">Taiwan</option>
                                                <option value="Tajikistan">Tajikistan</option>
                                                <option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
                                                <option value="Thailand">Thailand</option>
                                                <option value="Timor-leste">Timor-leste</option>
                                                <option value="Togo">Togo</option>
                                                <option value="Tokelau">Tokelau</option>
                                                <option value="Tonga">Tonga</option>
                                                <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                                <option value="Tunisia">Tunisia</option>
                                                <option value="Turkey">Turkey</option>
                                                <option value="Turkmenistan">Turkmenistan</option>
                                                <option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
                                                <option value="Tuvalu">Tuvalu</option>
                                                <option value="Uganda">Uganda</option>
                                                <option value="Ukraine">Ukraine</option>
                                                <option value="United Arab Emirates">United Arab Emirates</option>
                                                <option value="United Kingdom">United Kingdom</option>
                                                <option value="United States">United States</option>
                                                <option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
                                                <option value="Uruguay">Uruguay</option>
                                                <option value="Uzbekistan">Uzbekistan</option>
                                                <option value="Vanuatu">Vanuatu</option>
                                                <option value="Venezuela">Venezuela</option>
                                                <option value="Viet Nam">Viet Nam</option>
                                                <option value="Virgin Islands, British">Virgin Islands, British</option>
                                                <option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
                                                <option value="Wallis and Futuna">Wallis and Futuna</option>
                                                <option value="Western Sahara">Western Sahara</option>
                                                <option value="Yemen">Yemen</option>
                                                <option value="Zambia">Zambia</option>
                                                <option value="Zimbabwe">Zimbabwe</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary" id="submitCountryBtn">@lang('public.select')</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="lngg">
                        <select onChange="top.location.href=this.options[this.selectedIndex].value;" class="selectpicker" data-width="fit">
                        @if(app()->getLocale() == 'bn')
                            <option value="{{ route('set.language', ['lang' => 'bn']) }}" selected data-content='<span class="flag-icon flag-icon-gb"></span> Bangla'>Bangla</option>
                            <option value="{{ route('set.language', ['lang' => 'en']) }}" data-content='<span class="flag-icon flag-icon-de"></span> English'>English</option>
                            <option value="{{ route('set.language', ['lang' => 'arab']) }}" data-content='<span class="flag-icon flag-icon-gb"></span> Arabic'>Arabic</option>
                        @else
                            <option value="{{ route('set.language', ['lang' => 'bn']) }}" data-content='<span class="flag-icon flag-icon-gb"></span> Bangla'>Bangla</option>
                            <option value="{{ route('set.language', ['lang' => 'en']) }}" data-content='<span class="flag-icon flag-icon-de"></span> English'>English</option>
                            <option value="{{ route('set.language', ['lang' => 'arab']) }}" data-content='<span class="flag-icon flag-icon-gb"></span> Arabic'>Arabic</option>
                        @endif
                        </select>
                    </div>
                </li>
            </ul>
        </div>
        <!-- Mobile Search Bar -->
        <div class="mobile-search">
            <div class="form-group search-container">
                <div class="input-group">
                    <select id="searchTypeMobile" class="form-control small-select">
                        <option value="product">@lang('public.product')</option>
                        <option value="vendor">@lang('public.vendor')</option>
                    </select>
                    <input type="text" name="search" class="form-control" id="mobile-search" placeholder="@lang('public.search_product_or_vendor')">
                </div>
                <div class="search-results"></div>
            </div>
        </div>
    </div>
    <div class="mobile-fix-option"></div>
    <div class="top-header top-header-dark">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="header-contact">
                        <ul>
                            <li>@lang('public.welcome')</li>
                            <li id="deliver-to" style="cursor: pointer;">
                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                <a href="#ex1" rel="modal:open" style="color: white">
                                   @lang('public.deliver_to') {{ Illuminate\Support\Facades\Session::get('selected_country') }}
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Modal HTML embedded directly into document -->
                <div id="ex1" class="modal" style="height: 400px;">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">@lang('public.country')</h5>
                                {{-- <button type="button" class="close" data-dismiss="modal">&times;</button> --}}
                            </div>
                            <form action="{{ route('store.country') }}" method="post">
                                @csrf
                                <div class="modal-body">
                                    <div class="form-group text-center">
                                        <label for="country" class="form-label">@lang('public.country')</label>
                                        <select class="form-control font-sm select-style1 color-gray-700"  name="product_country">
                                            <option value="" disabled>@lang('public.country')</option>
                                            <option value="Afghanistan">Afghanistan</option>
                                            <option value="Åland Islands">Åland Islands</option>
                                            <option value="Albania">Albania</option>
                                            <option value="Algeria">Algeria</option>
                                            <option value="American Samoa">American Samoa</option>
                                            <option value="Andorra">Andorra</option>
                                            <option value="Angola">Angola</option>
                                            <option value="Anguilla">Anguilla</option>
                                            <option value="Antarctica">Antarctica</option>
                                            <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                            <option value="Argentina">Argentina</option>
                                            <option value="Armenia">Armenia</option>
                                            <option value="Aruba">Aruba</option>
                                            <option value="Australia">Australia</option>
                                            <option value="Austria">Austria</option>
                                            <option value="Azerbaijan">Azerbaijan</option>
                                            <option value="Bahamas">Bahamas</option>
                                            <option value="Bahrain">Bahrain</option>
                                            <option value="Bangladesh">Bangladesh</option>
                                            <option value="Barbados">Barbados</option>
                                            <option value="Belarus">Belarus</option>
                                            <option value="Belgium">Belgium</option>
                                            <option value="Belize">Belize</option>
                                            <option value="Benin">Benin</option>
                                            <option value="Bermuda">Bermuda</option>
                                            <option value="Bhutan">Bhutan</option>
                                            <option value="Bolivia">Bolivia</option>
                                            <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                            <option value="Botswana">Botswana</option>
                                            <option value="Bouvet Island">Bouvet Island</option>
                                            <option value="Brazil">Brazil</option>
                                            <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                                            <option value="Brunei Darussalam">Brunei Darussalam</option>
                                            <option value="Bulgaria">Bulgaria</option>
                                            <option value="Burkina Faso">Burkina Faso</option>
                                            <option value="Burundi">Burundi</option>
                                            <option value="Cambodia">Cambodia</option>
                                            <option value="Cameroon">Cameroon</option>
                                            <option value="Canada">Canada</option>
                                            <option value="Cape Verde">Cape Verde</option>
                                            <option value="Cayman Islands">Cayman Islands</option>
                                            <option value="Central African Republic">Central African Republic</option>
                                            <option value="Chad">Chad</option>
                                            <option value="Chile">Chile</option>
                                            <option value="China">China</option>
                                            <option value="Christmas Island">Christmas Island</option>
                                            <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                                            <option value="Colombia">Colombia</option>
                                            <option value="Comoros">Comoros</option>
                                            <option value="Congo">Congo</option>
                                            <option value="Congo, The Democratic Republic of The">Congo, The Democratic Republic of The</option>
                                            <option value="Cook Islands">Cook Islands</option>
                                            <option value="Costa Rica">Costa Rica</option>
                                            <option value="Cote D'ivoire">Cote D'ivoire</option>
                                            <option value="Croatia">Croatia</option>
                                            <option value="Cuba">Cuba</option>
                                            <option value="Cyprus">Cyprus</option>
                                            <option value="Czech Republic">Czech Republic</option>
                                            <option value="Denmark">Denmark</option>
                                            <option value="Djibouti">Djibouti</option>
                                            <option value="Dominica">Dominica</option>
                                            <option value="Dominican Republic">Dominican Republic</option>
                                            <option value="Ecuador">Ecuador</option>
                                            <option value="Egypt">Egypt</option>
                                            <option value="El Salvador">El Salvador</option>
                                            <option value="Equatorial Guinea">Equatorial Guinea</option>
                                            <option value="Eritrea">Eritrea</option>
                                            <option value="Estonia">Estonia</option>
                                            <option value="Ethiopia">Ethiopia</option>
                                            <option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
                                            <option value="Faroe Islands">Faroe Islands</option>
                                            <option value="Fiji">Fiji</option>
                                            <option value="Finland">Finland</option>
                                            <option value="France">France</option>
                                            <option value="French Guiana">French Guiana</option>
                                            <option value="French Polynesia">French Polynesia</option>
                                            <option value="French Southern Territories">French Southern Territories</option>
                                            <option value="Gabon">Gabon</option>
                                            <option value="Gambia">Gambia</option>
                                            <option value="Georgia">Georgia</option>
                                            <option value="Germany">Germany</option>
                                            <option value="Ghana">Ghana</option>
                                            <option value="Gibraltar">Gibraltar</option>
                                            <option value="Greece">Greece</option>
                                            <option value="Greenland">Greenland</option>
                                            <option value="Grenada">Grenada</option>
                                            <option value="Guadeloupe">Guadeloupe</option>
                                            <option value="Guam">Guam</option>
                                            <option value="Guatemala">Guatemala</option>
                                            <option value="Guernsey">Guernsey</option>
                                            <option value="Guinea">Guinea</option>
                                            <option value="Guinea-bissau">Guinea-bissau</option>
                                            <option value="Guyana">Guyana</option>
                                            <option value="Haiti">Haiti</option>
                                            <option value="Heard Island and Mcdonald Islands">Heard Island and Mcdonald Islands</option>
                                            <option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
                                            <option value="Honduras">Honduras</option>
                                            <option value="Hong Kong">Hong Kong</option>
                                            <option value="Hungary">Hungary</option>
                                            <option value="Iceland">Iceland</option>
                                            <option value="India">India</option>
                                            <option value="Indonesia">Indonesia</option>
                                            <option value="Iran, Islamic Republic of">Iran, Islamic Republic of</option>
                                            <option value="Iraq">Iraq</option>
                                            <option value="Ireland">Ireland</option>
                                            <option value="Isle of Man">Isle of Man</option>
                                            <option value="Israel">Israel</option>
                                            <option value="Italy">Italy</option>
                                            <option value="Jamaica">Jamaica</option>
                                            <option value="Japan">Japan</option>
                                            <option value="Jersey">Jersey</option>
                                            <option value="Jordan">Jordan</option>
                                            <option value="Kazakhstan">Kazakhstan</option>
                                            <option value="Kenya">Kenya</option>
                                            <option value="Kiribati">Kiribati</option>
                                            <option value="Korea, Democratic People's Republic of">Korea, Democratic People's Republic of</option>
                                            <option value="Korea, Republic of">Korea, Republic of</option>
                                            <option value="Kuwait">Kuwait</option>
                                            <option value="Kyrgyzstan">Kyrgyzstan</option>
                                            <option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
                                            <option value="Latvia">Latvia</option>
                                            <option value="Lebanon">Lebanon</option>
                                            <option value="Lesotho">Lesotho</option>
                                            <option value="Liberia">Liberia</option>
                                            <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
                                            <option value="Liechtenstein">Liechtenstein</option>
                                            <option value="Lithuania">Lithuania</option>
                                            <option value="Luxembourg">Luxembourg</option>
                                            <option value="Macao">Macao</option>
                                            <option value="Macedonia, The Former Yugoslav Republic of">Macedonia, The Former Yugoslav Republic of</option>
                                            <option value="Madagascar">Madagascar</option>
                                            <option value="Malawi">Malawi</option>
                                            <option value="Malaysia">Malaysia</option>
                                            <option value="Maldives">Maldives</option>
                                            <option value="Mali">Mali</option>
                                            <option value="Malta">Malta</option>
                                            <option value="Marshall Islands">Marshall Islands</option>
                                            <option value="Martinique">Martinique</option>
                                            <option value="Mauritania">Mauritania</option>
                                            <option value="Mauritius">Mauritius</option>
                                            <option value="Mayotte">Mayotte</option>
                                            <option value="Mexico">Mexico</option>
                                            <option value="Micronesia, Federated States of">Micronesia, Federated States of</option>
                                            <option value="Moldova, Republic of">Moldova, Republic of</option>
                                            <option value="Monaco">Monaco</option>
                                            <option value="Mongolia">Mongolia</option>
                                            <option value="Montenegro">Montenegro</option>
                                            <option value="Montserrat">Montserrat</option>
                                            <option value="Morocco">Morocco</option>
                                            <option value="Mozambique">Mozambique</option>
                                            <option value="Myanmar">Myanmar</option>
                                            <option value="Namibia">Namibia</option>
                                            <option value="Nauru">Nauru</option>
                                            <option value="Nepal">Nepal</option>
                                            <option value="Netherlands">Netherlands</option>
                                            <option value="Netherlands Antilles">Netherlands Antilles</option>
                                            <option value="New Caledonia">New Caledonia</option>
                                            <option value="New Zealand">New Zealand</option>
                                            <option value="Nicaragua">Nicaragua</option>
                                            <option value="Niger">Niger</option>
                                            <option value="Nigeria">Nigeria</option>
                                            <option value="Niue">Niue</option>
                                            <option value="Norfolk Island">Norfolk Island</option>
                                            <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                                            <option value="Norway">Norway</option>
                                            <option value="Oman">Oman</option>
                                            <option value="Pakistan">Pakistan</option>
                                            <option value="Palau">Palau</option>
                                            <option value="Palestinian Territory, Occupied">Palestinian Territory, Occupied</option>
                                            <option value="Panama">Panama</option>
                                            <option value="Papua New Guinea">Papua New Guinea</option>
                                            <option value="Paraguay">Paraguay</option>
                                            <option value="Peru">Peru</option>
                                            <option value="Philippines">Philippines</option>
                                            <option value="Pitcairn">Pitcairn</option>
                                            <option value="Poland">Poland</option>
                                            <option value="Portugal">Portugal</option>
                                            <option value="Puerto Rico">Puerto Rico</option>
                                            <option value="Qatar">Qatar</option>
                                            <option value="Reunion">Reunion</option>
                                            <option value="Romania">Romania</option>
                                            <option value="Russian Federation">Russian Federation</option>
                                            <option value="Rwanda">Rwanda</option>
                                            <option value="Saint Helena">Saint Helena</option>
                                            <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                                            <option value="Saint Lucia">Saint Lucia</option>
                                            <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                                            <option value="Saint Vincent and The Grenadines">Saint Vincent and The Grenadines</option>
                                            <option value="Samoa">Samoa</option>
                                            <option value="San Marino">San Marino</option>
                                            <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                                            <option value="Saudi Arabia">Saudi Arabia</option>
                                            <option value="Senegal">Senegal</option>
                                            <option value="Serbia">Serbia</option>
                                            <option value="Seychelles">Seychelles</option>
                                            <option value="Sierra Leone">Sierra Leone</option>
                                            <option value="Singapore">Singapore</option>
                                            <option value="Slovakia">Slovakia</option>
                                            <option value="Slovenia">Slovenia</option>
                                            <option value="Solomon Islands">Solomon Islands</option>
                                            <option value="Somalia">Somalia</option>
                                            <option value="South Africa">South Africa</option>
                                            <option value="South Georgia and The South Sandwich Islands">South Georgia and The South Sandwich Islands</option>
                                            <option value="Spain">Spain</option>
                                            <option value="Sri Lanka">Sri Lanka</option>
                                            <option value="Sudan">Sudan</option>
                                            <option value="Suriname">Suriname</option>
                                            <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                                            <option value="Swaziland">Swaziland</option>
                                            <option value="Sweden">Sweden</option>
                                            <option value="Switzerland">Switzerland</option>
                                            <option value="Syrian Arab Republic">Syrian Arab Republic</option>
                                            <option value="Taiwan">Taiwan</option>
                                            <option value="Tajikistan">Tajikistan</option>
                                            <option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
                                            <option value="Thailand">Thailand</option>
                                            <option value="Timor-leste">Timor-leste</option>
                                            <option value="Togo">Togo</option>
                                            <option value="Tokelau">Tokelau</option>
                                            <option value="Tonga">Tonga</option>
                                            <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                            <option value="Tunisia">Tunisia</option>
                                            <option value="Turkey">Turkey</option>
                                            <option value="Turkmenistan">Turkmenistan</option>
                                            <option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
                                            <option value="Tuvalu">Tuvalu</option>
                                            <option value="Uganda">Uganda</option>
                                            <option value="Ukraine">Ukraine</option>
                                            <option value="United Arab Emirates">United Arab Emirates</option>
                                            <option value="United Kingdom">United Kingdom</option>
                                            <option value="United States">United States</option>
                                            <option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
                                            <option value="Uruguay">Uruguay</option>
                                            <option value="Uzbekistan">Uzbekistan</option>
                                            <option value="Vanuatu">Vanuatu</option>
                                            <option value="Venezuela">Venezuela</option>
                                            <option value="Viet Nam">Viet Nam</option>
                                            <option value="Virgin Islands, British">Virgin Islands, British</option>
                                            <option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
                                            <option value="Wallis and Futuna">Wallis and Futuna</option>
                                            <option value="Western Sahara">Western Sahara</option>
                                            <option value="Yemen">Yemen</option>
                                            <option value="Zambia">Zambia</option>
                                            <option value="Zimbabwe">Zimbabwe</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary" id="submitCountryBtn">@lang('public.select')</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <style>
                    /* Center the select box */
                .text-center {
                    text-align: center;
                }

                /* Adjust modal size */
                .modal-sm {
                    max-width: 300px;
                }

                </style>
                <div class="col-lg-6 text-end">
                    <ul class="header-dropdown">
                        <li class="mobile-wishlist"><a href="{{ route('wishlist') }}"><i class="fa fa-heart" aria-hidden="true"></i>@lang('public.wishlist')</a></li>
                        <a href="{{ route('trackOrder') }}"><li class="mobile-track"><i class="fa fa-truck" aria-hidden="true"></i>@lang('public.track_order')</li></a>

                        <div class="lnguage">
                            <select onChange="top.location.href=this.options[this.selectedIndex].value;" class="selectpicker" data-width="fit">
                                @if(app()->getLocale() == 'bn')
                                    <option value="{{ route('set.language', ['lang' => 'bn']) }}" selected data-content='<span class="flag-icon flag-icon-gb"></span> Bangla'>Bangla</option>
                                    <option value="{{ route('set.language', ['lang' => 'en']) }}"  data-content='<span class="flag-icon flag-icon-de"></span> English'>English</option>
                                    <option value="{{ route('set.language', ['lang' => 'arab']) }}" data-content='<span class="flag-icon flag-icon-gb"></span> Arabic'>Arabic</option>
                                @else
                                    <option value="{{ route('set.language', ['lang' => 'bn']) }}" data-content='<span class="flag-icon flag-icon-gb"></span> Bangla'>Bangla</option>
                                    <option value="{{ route('set.language', ['lang' => 'en']) }}" data-content='<span class="flag-icon flag-icon-de"></span> English'>English</option>
                                    <option value="{{ route('set.language', ['lang' => 'arab']) }}" data-content='<span class="flag-icon flag-icon-gb"></span> Arabic'>Arabic</option>
                                @endif
                            </select>
                        </div>
                        @if (Route::has('login'))
                            @auth()
                                @if (auth()->user()->role_as == 'admin')
                                <a href="{{ route('admin.dashboard') }}"><li class="onhover-dropdown mobile-account"><i class="fa fa-user" aria-hidden="true"></i> @lang('public.dashboard')</li></a>
                                @elseif (auth()->user()->role_as == 'vendor')
                                <a href="{{ route('seller.dashboard') }}"><li class="onhover-dropdown mobile-account"><i class="fa fa-user" aria-hidden="true"></i> @lang('public.dashboard')</li></a>
                                @else
                                <a href="{{ route('front.account.edit', encrypt(auth()->user()->id)) }}"><li class="onhover-dropdown mobile-account"><i class="fa fa-user" aria-hidden="true"></i> {{ Str::limit(auth()->user()->name,8) }}</li></a>
                                @endif
                            @else
                            <a href="{{ route('login') }}"><li class="onhover-dropdown mobile-account"><i class="fa fa-user" aria-hidden="true"></i> @lang('public.sign_in')</li></a>
                            @endauth
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="main-menu">
                    <div class="menu-left">
                        <div class="navbar d-block d-xl-none">
                            <a href="javascript:void(0)">
                                <div class="bar-style" id="toggle-sidebar-res"><i class="fa fa-bars sidebar-bar"
                                        aria-hidden="true"></i>
                                </div>
                            </a>
                        </div>
                        <?php
                            $header_contents = DB::table('header_contents')->first();
                        ?>
                         @if (isset($header_contents->logo))
                        <div class="brand-logo">
                            <a href="{{ route('home') }}"><img src="{{asset($header_contents->logo)}}"
                                    class="img-fluid blur-up lazyload" alt="" style="width: 200px; height: 100px;"></a>
                        </div>
                        @endif
                    </div>
                    <div>
                        <style>
                            /* Your custom CSS styles */
                            #searchType {
                                width: 100px; /* Adjust the width as needed */
                            }
                            #search {
                                width: calc(100% - 120px); /* Adjust the width as needed */
                            }
                            .search-icon {
                                cursor: pointer;
                                padding: 10px;
                                border: 1px solid #ccc;
                                border-left: none;
                                border-radius: 0 5px 5px 0;
                                background-color: #f8f9fa;
                            }
                            /* Mobile responsiveness */
                            /* Mobile responsiveness */
                            @media (max-width: 767px) {
                                /* Hide the search box container */
                                .hide-search {
                                    display: none;
                                }
                            }

                        </style>
                        <!-- Computer View Search Bar -->
                        <div class="hide-search search-bar">
                            <form class="search-form">
                                <div class="form-group search-container">
                                    <div class="input-group">
                                        <select id="searchType" class="form-control small-select">
                                            <option value="product">@lang('public.product')</option>
                                            <option value="vendor">@lang('public.vendor')</option>
                                        </select>
                                        <input type="text" name="search" class="form-control" id="search" placeholder="@lang('public.search_product_or_vendor')">
                                    </div>
                                    <div class="search-results"></div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="menu-right pull-right">
                        <div>
                            <div class="icon-nav">
                                <ul>
                                    @if (request()->routeIs('home'))
                                    <li class="onhover-div mobile-search">
                                        <div><img src=""
                                                class="img-fluid blur-up lazyload" alt=""><a href="{{ Url('/chatify') }}"><i class="fa-regular fa-message"></i></a></div>
                                    </li>
                                    <li class="onhover-div mobile-cart">
                                        <a href="{{ route('Cart') }}"><div><img src="{{ asset('front/assets/images/icon/cart.png') }}" class="img-fluid blur-up lazyloaded" alt=""></div></a>
                                        <span class="cart_qty_cls">{{ cartCount() }}</span>
                                    </li>
                                    @else
                                    <li class="onhover-div mobile-setting">
                                        <div><img src="{{ asset('front/assets/images/icon/magnifying-glass.png') }}" onclick="openSearch()"
                                                class="img-fluid blur-up lazyload" alt="">
                                                <i class="ti-search" onclick="openSearch()"></i>
                                        </div>
                                        <div id="search-overlay" class="search-overlay">
                                            <div>
                                                <span class="closebtn" onclick="closeSearch()"
                                                    title="Close Overlay">×</span>
                                                <div class="overlay-content">
                                                    <div class="container">
                                                        <div class="row">
                                                            <div class="col-xl-12">
                                                                <form method="get" action="{{ route('front.product.search') }}" id="searchForm">
                                                                    <div class="form-group search-container">
                                                                        <div class="input-group">
                                                                            <input type="text" name="product_search" id="product_search" value="{{ request('product_search') }}" style="font-size: 15px;" class="form-control" id="search" placeholder="@lang('public.search_product')">
                                                                        </div>
                                                                        {{-- <div class="search-results"></div> --}}
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="onhover-div mobile-search">
                                        <div><img src=""
                                                class="img-fluid blur-up lazyload" alt=""><a href="{{ Url('/chatify') }}"><i class="fa-regular fa-message"></i></a></div>
                                    </li>
                                    <li class="onhover-div mobile-cart">
                                        <a href="{{ route('Cart') }}"><div><img src="{{ asset('front/assets/images/icon/cart.png') }}" class="img-fluid blur-up lazyloaded" alt=""></div></a>
                                        <span class="cart_qty_cls">{{ cartCount() }}</span>
                                    </li>
                                    @endif
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bottom-part bottom-light">
        <div class="container">
            <div class="row">
                <div class="col-xl-3">
                    <div class="category-menu d-none d-xl-block h-100">
                        <div id="toggle-sidebar" class="toggle-sidebar">
                            <i class="fa fa-bars sidebar-bar"></i>
                            <h5 class="mb-0">@lang('public.shop_by_category')</h5>
                        </div>
                    </div>
                    <div class="sidenav fixed-sidebar marketplace-sidebar svg-icon-menu">
                        <nav>
                            <div>
                                <div class="sidebar-back text-start d-xl-none d-block"><i
                                        class="fa fa-angle-left pe-2" aria-hidden="true"></i> Back</div>
                            </div>
                            @php
                                $categories = DB::table('categories')->get();
                            @endphp

                            <ul @if(count($categories) > 0) id="sub-menu" @endif class="sm pixelstrap sm-vertical">
                                @foreach($categories as $category)
                                    <li>
                                        @if (app()->getLocale() == 'arab')
                                            <a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}">{{ $category->category_name_arabic }}</a>
                                        @else
                                            <a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}">{{ $category->category_name }}</a>
                                        @endif
                                        @php
                                            $sub_cat = DB::table('parent_sub_categories')->where('parent_category_id', $category->id)->get();
                                        @endphp
                                        @if(count($sub_cat) > 0)
                                            <ul class="mega-menu clothing-menu">
                                                <li>
                                                    <div class="row m-0">
                                                        <div class="col-xl-6">
                                                            <div class="link-section">
                                                                <ul>
                                                                    @foreach($sub_cat as $each_cat)
                                                                        <li>
                                                                            @if (app()->getLocale() == 'arab')
                                                                                <a href="{{ route('sub-category.product', ['categoryName' => str_replace(' ', '-', $category->category_name), 'subCategoryName' => str_replace(' ', '-', $each_cat->sub_cat_name)]) }}">{{ $each_cat->sub_cat_name_arabic }}</a>
                                                                            @else
                                                                                <a href="{{ route('sub-category.product', ['categoryName' => str_replace(' ', '-', $category->category_name), 'subCategoryName' => str_replace(' ', '-', $each_cat->sub_cat_name)]) }}">{{ $each_cat->sub_cat_name }}</a>
                                                                            @endif
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <div class="col-xl-6">
                                                            <a href="{{ route('category.product', ['categoryName' => str_replace(' ', '-', $category->category_name)]) }}" class="mega-menu-banner"><img src="{{ asset($category->category_image) }}" alt="" class="img-fluid blur-up lazyload"></a>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                    </div>
                </div>
                <div class="col-xl-9">
                    <div class="main-nav-center">
                        <nav id="main-nav" class="text-start">
                            <div class="toggle-nav"><i class="fa fa-bars sidebar-bar"></i></div>
                            <ul id="main-menu" class="sm pixelstrap sm-horizontal">
                                <li>
                                    <div class="mobile-back text-end">@lang('public.back')<i class="fa fa-angle-right ps-2"
                                            aria-hidden="true"></i></div>
                                </li>
                                <li>
                                    <a href="{{ route('home') }}">@lang('public.home')</a>
                                </li>
                                    <li class="mega" id="hover-cls">
                                        <a href="{{ route('front.shop') }}" >@lang('public.shop')</a>
                                    </li>
                                    <li>
                                        <a href="{{route('seller.create')}}" >@lang('public.become_seller')</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('all.vendors') }}" >@lang('public.all_suppliers')</a>
                                    </li>
                                    <li><a href="{{ route('front.rfq.create') }}" >@lang('public.rfq')</a>
                                    </li>
                                    <li class="mega" id="hover-cls">
                                        <a href="javascript:void(0)" >@lang('public.trade_assurance')</a>
                                        <ul class="mega-menu full-mega-menu">
                                            <li>
                                                <div class="container">
                                                    <div class="row">
                                                        <div class="col-md-5"> <!-- Adjusted to col-md-5 -->
                                                            <div class="animated-tab-content" style="height: 240px;">
                                                                <div data-name="Trade Assurance" class="tab-content">
                                                                    <div class="animated-tab-content-children" data-tnh-auto-exp="Trade Assurance-children">
                                                                        <div class="ta-content">
                                                                            <div class="info">
                                                                                <div class="img">
                                                                                    <img src="https://s.alicdn.com/@img/imgextra/i2/O1CN01d18R1Z1H1GuiHHzpS_!!6000000000697-55-tps-212-32.svg" alt="" loading="lazy">
                                                                                </div>
                                                                                @if (app()->getLocale() == 'arab')
                                                                                <h3>@lang('public.trade_assurance_info')</h3>
                                                                                @else
                                                                                <h3>@lang('public.trade_assurance_info')</h3>
                                                                                @endif
                                                                                {{-- <a target="_blank" href="https://tradeassurance.alibaba.com/?tracelog=PC_header_landingpage" class="tnh-button undefined">Learn more</a> --}}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-7"> <!-- Adjusted to col-md-7 -->
                                                            <div class="animated-tab-content" style="height: 240px;">
                                                                <div data-name="Trade Assurance" class="tab-content">
                                                                    <div class="animated-tab-content-children" data-tnh-auto-exp="Trade Assurance-children">
                                                                        <div class="ta-content">
                                                                            <div class="cards">
                                                                                <div class="row">
                                                                                    <?php
                                                                                        $tradeAssurances = DB::table('trade_assurances')->get();
                                                                                    ?>
                                                                                    @foreach($tradeAssurances as $tradeAssurance)
                                                                                        <div class="col-md-6 mb-3"> <!-- Added mb-3 class for margin bottom -->
                                                                                            <a href="{{ route('front.trade_assurance.content', encrypt($tradeAssurance->id)) }}" target="_blank" class="ta-card" data-tnhkey="{{ $tradeAssurance->tradeAssuranceCategory_title }}">
                                                                                                <img src="{{ $tradeAssurance->tradeAssuranceCategory_image }}" class="img" alt="" loading="lazy" style="width: 55px; height: 55px;">
                                                                                                <div class="text" style="font-size: 14px;">
                                                                                                    @if (app()->getLocale() == 'arab')
                                                                                                    <h3 style="font-size: 14px;">{{ $tradeAssurance->tradeAssuranceCategory_arabic_title }}</h3>
                                                                                                    @else
                                                                                                    <h3 style="font-size: 14px;">{{ $tradeAssurance->tradeAssuranceCategory_title }}</h3>
                                                                                                    @endif
                                                                                                    <svg class="tnh-icon" aria-hidden="true" style="width: 12px; height: 12px;">
                                                                                                        <use xlink:href="#icon-right-arrow"></use>
                                                                                                    </svg>
                                                                                                </div>
                                                                                            </a>
                                                                                        </div>
                                                                                    @endforeach
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header end -->

<!-- Quick-view modal popup start-->
<div class="modal fade bd-example-modal-lg theme-modal" id="quick-view" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content quick-view-modal">
            <div class="modal-body">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
                <div class="row">
                    <div class="col-lg-6 col-xs-12">
                        <div class="quick-view-img"><img src="../assets/images/pro3/1.jpg" alt=""
                                class="img-fluid blur-up lazyload"></div>
                    </div>
                    <div class="col-lg-6 rtl-text">
                        <div class="product-right">
                            <h2>Women Pink Shirt</h2>
                            <h3>$32.96</h3>
                            <ul class="color-variant">
                                <li class="bg-light0"></li>
                                <li class="bg-light1"></li>
                                <li class="bg-light2"></li>
                            </ul>
                            <div class="border-product">
                                <h6 class="product-title">product details</h6>
                                <p>Sed ut perspiciatis, unde omnis iste natus error sit voluptatem accusantium
                                    doloremque laudantium</p>
                            </div>
                            <div class="product-description border-product">
                                <div class="size-box">
                                    <ul>
                                        <li class="active"><a href="javascript:void(0)">s</a></li>
                                        <li><a href="javascript:void(0)">m</a></li>
                                        <li><a href="javascript:void(0)">l</a></li>
                                        <li><a href="javascript:void(0)">xl</a></li>
                                    </ul>
                                </div>
                                <h6 class="product-title">quantity</h6>
                                <div class="qty-box">
                                    <div class="input-group"><span class="input-group-prepend"><button type="button"
                                                class="btn quantity-left-minus" data-type="minus" data-field=""><i
                                                    class="ti-angle-left"></i></button> </span>
                                        <input type="text" name="quantity" class="form-control input-number"
                                            value="1"> <span class="input-group-prepend"><button type="button"
                                                class="btn quantity-right-plus" data-type="plus" data-field=""><i
                                                    class="ti-angle-right"></i></button></span>
                                    </div>
                                </div>
                            </div>
                            <div class="product-buttons"><a href="#" class="btn btn-solid">add to cart</a> <a
                                    href="#" class="btn btn-solid">view detail</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Quick-view modal popup end-->
