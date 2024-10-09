@extends('seller.layouts.master')

@section('content')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <form action="{{route('seller.products.store')}}" method="POST" class="gy-3" enctype="multipart/form-data">
                                @csrf
                                <div class="col-lg-12">
                                    <div class="">
                                        <div class="card-inner">
                                            <br>
                                            <div class="card-head">
                                                <h5 class="card-title">@lang('public.create_product')</h5>
                                            </div>
                                            <div class="row g-4">
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label">@lang('public.category_name')</label>
                                                        <div class="form-control-wrap">
                                                            <div class="form-control-select">
                                                                <select class="form-control" id="default-06" name="category_id" id="category_id">
                                                                    <option selected="" disabled="" >@lang('public.select_category')</option>
                                                                    @foreach($categories as $key=>$category)
                                                                        <option  value="{{$category->id}}">{{$category->category_name}}</option>
                                                                    @endforeach
                                                                </select>
                                                                @error('category_id')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">@lang('public.sub_category_name')</label>
                                                        <div class="form-control-wrap">
                                                            <div class="form-control-select">
                                                                <select class="form-control" name="parent_sub_cat" id="parent_sub_cat">
                                                                    <option selected="" disabled="" >@lang('public.select_sub_category')</option>
                                                                </select>
                                                                @error('parent_sub_cat')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_name" class="form-label">@lang('public.product_name')</label>
                                                            <input type="text" class="form-control" name="product_name" id="product_name" value="{{ old('product_name') }}" placeholder="@lang('public.enter_product_name')">
                                                            @error('product_name')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_sku" class="form-label">@lang('public.product_sku')</label>
                                                            <input type="text" class="form-control" name="sku" id="sku" value="" placeholder="@lang('public.enter_product_sku')">
                                                            @error('product_sku')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_code" class="form-label">@lang('public.product_code')</label>
                                                            <input type="text" class="form-control" name="product_code" id="product_code" value="" placeholder="@lang('public.enter_product_code')">
                                                            @error('product_code')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap" style="display: flex; width: 100%;">
                                                            <div style="flex: 1;">
                                                                <label for="productForm" class="form-label">@lang('public.product_form')</label>
                                                                <select class="form-control font-sm select-style1 color-gray-700" name="product_form" id="productForm" data-search="on">
                                                                    <option value="Piece">@lang('public.piece')</option>
                                                                    <option value="Pair">@lang('public.pair')</option>
                                                                    <option value="Set">@lang('public.set')</option>
                                                                    <option value="Bundle">@lang('public.bundle')</option>
                                                                    <option value="Box">@lang('public.box')</option>
                                                                    <option value="Kit">@lang('public.kit')</option>
                                                                    <option value="Case">@lang('public.case')</option>
                                                                    <option value="Dozen">@lang('public.dozen')</option>
                                                                    <option value="Pack">@lang('public.pack')</option>
                                                                    <option value="Carton">@lang('public.carton')</option>
                                                                    <option value="Batch">@lang('public.batch')</option>
                                                                    <option value="Barrel">@lang('public.barrel')</option>
                                                                    <option value="Gallon">@lang('public.gallon')</option>
                                                                    <option value="Ream">@lang('public.ream')</option>
                                                                    <option value="Roll">@lang('public.roll')</option>
                                                                    <option value="Case pack">@lang('public.case_pack')</option>
                                                                    <option value="Pallet">@lang('public.pallet')</option>
                                                                    <option value="Hundredweight">@lang('public.hundredweight')</option>
                                                                </select>
                                                            </div>
                                                            <div  style="flex: 1;">
                                                                <div class="form-control-wrap">
                                                                    <label for="min_quantity" class="form-label">@lang('public.product_min_order_quantity')</label>
                                                                    <input type="text" class="form-control" name="order_min_quantity" id="order_min_quantity" placeholder="@lang('public.set_min_quantity_of_order')">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label for="country" class="form-label">@lang('public.origin_of_product')</label>
                                                        <select class="form-control font-sm select-style1 color-gray-700"  name="product_country">
                                                            <option value="" disabled>@lang('public.country')</option>
                                                            <option value="Jordan">Jordan</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label for="country" class="form-label">@lang('public.deliver_to_countries')</label>
                                                        <select class="form-control font-sm select-style1 color-gray-700" id="js-example-basic-hide-search-multi" name="countries[]" multiple="multiple">
                                                            <optgroup label="Sepecific Region">
                                                                <option value="all">All over the world</option>
                                                                <option value="all_over_arabs">All over the Arabs Country</option>
                                                                <option value="all_over_asia">All over the Asia</option>
                                                                <option value="all_over_europe">All over the Europe</option>
                                                                <option value="all_over_america">All over the America</option>
                                                            </optgroup>
                                                            <optgroup label="Select Individual Country">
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
                                                            </optgroup>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_description" class="form-label">@lang('public.product_description')</label>
                                                            <textarea class="form-control no-resize summernote-basic" name="product_description" id="" placeholder="@lang('public.enter_product_description')"> </textarea>
                                                            @error('product_description')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_regular_price" class="form-label">@lang('public.product_regular_price')</label>
                                                            <input type="text" class="form-control" name="product_regular_price" id="product_regular_price" value="" placeholder="@lang('public.enter_product_regular_price')">
                                                            @error('product_regular_price')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="product_quantity" class="form-label">@lang('public.product_stock')</label>
                                                            <input type="text" class="form-control" name="stock" id="stock" value="" placeholder="@lang('public.enter_product_stock')">
                                                            @error('product_quantity')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-group">
                                                            <label for="product_status" class="form-label">@lang('public.product_status')</label>
                                                            <div class="form-check">
                                                                <input type="radio" name="product_status" class="form-check-input" value="Active" id="Active">
                                                                <label  for="active">@lang('public.active')</label>
                                                            </div>

                                                            <div class="form-check">
                                                                <input type="radio" name="product_status" class="form-check-input" value="Inactive" id="Inactive">
                                                                <label for="inactive">@lang('public.inactive')</label>
                                                            </div>
                                                            @error('product_status')<i class="text-danger">{{ $message }}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <div class="form-check">
                                                            <input type="checkbox" name="featured_product" class="form-check-input" value="1" id="featured_product">
                                                            <label  for="featured_product">@lang('public.featured_product')</label>
                                                            @error('featured_product')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <div class="form-check">
                                                            <input type="checkbox" name="best_selling" class="form-check-input" value="1" id="best_selling">
                                                            <label  for="best_selling">@lang('public.top_selling_product')</label>
                                                            @error('best_selling')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="form-group">
                                                        <div class="form-check">
                                                            <input type="checkbox" name="popular_product" class="form-check-input" value="1" id="popular_product">
                                                            <label  for="popular_product">@lang('public.popular_products')</label>
                                                            @error('popular_product')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">@lang('public.upload_thumbnail_image')</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="thumbnail_image" id="images" multiple class="custom-file-input" >
                                                                {{-- <label class="custom-file-label" for="customFile">@lang('public.choose_file')</label> --}}
                                                                @error('thumbnail_image')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">@lang('public.upload_multiple_product_image')</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="images[]" id="images" multiple class="custom-file-input" >
                                                                {{-- <label class="custom-file-label" for="customFile">@lang('public.choose_file')</label> --}}
                                                                @error('images')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="form-group">
                                                        <label class="form-label" for="default-06">@lang('public.video_in_product_listing')</label>
                                                        <div class="form-control-wrap">
                                                            <div class="custom-file">
                                                                <input type="file" name="video" id="images" multiple class="custom-file-input" >
                                                                {{-- <label class="custom-file-label" for="customFile">@lang('public.choose_file')</label> --}}
                                                                @error('video')<i class="text-danger">{{$message}}</i>@enderror
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- card -->
                                    </div>
                                </div>
                                <br>
                                <br>
                                <div class="col-lg-12">
                                    <div class="nk-block-head nk-block-head-sm">
                                        <div class="nk-block-between g-3">
                                            <div class="nk-block-head-content">
                                                <h3 class="nk-block-title page-title">@lang('public.product_details_arabic')</h3>
                                            </div>
                                        </div>
                                        <br>
                                        @if(session('error'))
                                            <div class=" alert alert-danger">
                                                {{session()->get('error')}}
                                            </div>
                                        @endif

                                        @if(session('success'))
                                            <div class=" alert alert-success">
                                                {{session()->get('success')}}
                                            </div>
                                        @endif
                                    </div><!-- .nk-block-head -->
                                    <div class="row g-4">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <div class="form-control-wrap">
                                                    <label for="product_name_arabic" class="form-label">@lang('public.product_name_arabic')</label>
                                                    <input type="text" class="form-control" name="product_name_arabic" id="product_name_arabic" value="" placeholder="@lang('public.enter_product_name')">
                                                    @error('product_name_arabic')<i class="text-danger">{{$message}}</i>@enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <div class="form-control-wrap">
                                                    <label for="product_description_arabic" class="form-label">@lang('public.product_description_arabic')</label>
                                                    <textarea class="form-control no-resize summernote-basic" name="product_description_arabic" id="product_description_arabic" placeholder="@lang('public.enter_product_description')"> </textarea>
                                                    @error('product_description_arabic')<i class="text-danger">{{$message}}</i>@enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <br>
                                <div class="">
                                    <div class="card-inner">
                                        <div class="card-head">
                                            <h3 class="nk-block-title page-title">@lang('public.product_seo')</h3>
                                        </div>
                                        <br>
                                        <div class="row g-4">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <label for="seo_title" class="form-label">@lang('public.seo_title')</label>
                                                        <input type="text" class="form-control" name="seo_title" id="seo_title" value="" placeholder="@lang('public.enter_seo_title')">
                                                        @error('seo_title')<i class="text-danger">{{$message}}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <label for="seo_keywords" class="form-label">@lang('public.seo_keywords')</label>
                                                        <div id="keywords-container">
                                                            <input type="text" class="keyword-input" id="seo_keywords" placeholder="@lang('public.enter_seo_keywords')">
                                                        </div>
                                                        @error('seo_keywords')<i class="text-danger">{{$message}}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                            <style>
                                                .keyword-input {
                                                    border: 1px solid #ccc; /* add border */
                                                    border-radius: 5px; /* add border radius */
                                                    outline: none;
                                                    background: #ffffff;
                                                    width: calc(100% - 20px);
                                                    padding: 5px;
                                                    margin-bottom: 10px;
                                                }

                                                .keyword-item {
                                                    display: inline-block;
                                                    background-color: #f0f0f0;
                                                    padding: 5px 10px;
                                                    margin-right: 5px;
                                                    margin-bottom: 5px;
                                                    border-radius: 5px;
                                                }

                                                .keyword-remove {
                                                    cursor: pointer;
                                                    margin-left: 5px;
                                                }

                                                .keyword-container {
                                                    display: flex;
                                                    flex-wrap: wrap;
                                                    align-items: center;
                                                }
                                                </style>

                                                <script>
                                                    // Function to add keyword
                                                    function addKeyword(keyword) {
                                                        if (keyword.trim() !== '') {
                                                            var keywordContainer = document.getElementById('keywords-container');
                                                            var keywordItem = document.createElement('div');
                                                            keywordItem.classList.add('keyword-item');
                                                            keywordItem.textContent = keyword;

                                                            var hiddenInput = document.createElement('input');
                                                            hiddenInput.type = 'hidden';
                                                            hiddenInput.name = 'seo_keywords[]'; // Use array notation for multiple keywords
                                                            hiddenInput.value = keyword; // Set the value of hidden input to the keyword

                                                            var keywordRemove = document.createElement('span');
                                                            keywordRemove.classList.add('keyword-remove');
                                                            keywordRemove.textContent = 'x';
                                                            keywordRemove.addEventListener('click', function() {
                                                                keywordItem.remove();
                                                            });

                                                            keywordItem.appendChild(hiddenInput);
                                                            keywordItem.appendChild(keywordRemove);
                                                            keywordContainer.appendChild(keywordItem);
                                                        }
                                                    }

                                                    // Add event listener to input for adding keywords
                                                    document.getElementById('seo_keywords').addEventListener('keypress', function(event) {
                                                        if (event.key === 'Enter') {
                                                            event.preventDefault();
                                                            addKeyword(event.target.value);
                                                            event.target.value = '';
                                                        }
                                                    });

                                                    // Populate existing keywords when page loads
                                                    window.addEventListener('DOMContentLoaded', function() {
                                                        var existingKeywords = {!! json_encode(old('seo_keywords', [])) !!};
                                                        existingKeywords.forEach(function(keyword) {
                                                            addKeyword(keyword);
                                                        });
                                                    });
                                                </script>

                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <div class="form-control-wrap">
                                                        <label for="seo_description" class="form-label">@lang('public.seo_description')</label>
                                                        <textarea class="form-control no-resize" name="seo_description" id="" placeholder="@lang('public.enter_seo_description')"></textarea>
                                                        @error('seo_description')<i class="text-danger">{{$message}}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- card -->
                                    <br>
                                    <br>
                                    <br>
                                    <div class="col-lg-12">
                                        <div class="nk-block-head nk-block-head-sm">
                                            <div class="nk-block-between g-3">
                                                <div class="nk-block-head-content">
                                                    <h3 class="nk-block-title page-title">@lang('public.product_varient')</h3>
                                                </div>
                                            </div>
                                            <br>
                                            @if(session('error'))
                                                <div class=" alert alert-danger">
                                                    {{session()->get('error')}}
                                                </div>
                                            @endif

                                            @if(session('success'))
                                                <div class=" alert alert-success">
                                                    {{session()->get('success')}}
                                                </div>
                                            @endif
                                        </div><!-- .nk-block-head -->
                                        <div class="profile-ud-list">
                                            <div class="profile-ud-item">
                                                    <div class="field_wrapper">
                                                        <div style="display: flex">
                                                            <input type="text" name="product_sku[]"  value="" class="form-control" placeholder="@lang('public.sku')" style="width: 120px; margin-right: 5px;"/>
                                                            <input type="text" name="product_colour[]"  value="" class="form-control" placeholder="@lang('public.colour')" style="width: 120px; margin-right: 5px;"/>
                                                            <input type="text" name="product_size[]"  value="" class="form-control" placeholder="@lang('public.size')" style="width: 120px; margin-right: 5px;"/>
                                                            <input type="text" name="product_price[]"  value="" class="form-control" placeholder="@lang('public.price')" style="width: 120px; margin-right: 5px;"/>
                                                            <input type="text" name="product_stock[]"  value="" class="form-control" placeholder="@lang('public.stock')" style="width: 120px; margin-right: 5px;"/>
                                                            <div class="custom-file">
                                                                <input type="file" name="attributes_image[]" id="images" multiple class="custom-file-input" style="width: 100px; margin-top: 5px; margin-right: 5px;" >
                                                            </div>
                                                            <a href="javascript:void(0);" class="add_button btn btn-success btn-sm" title="@lang('public.add_field')">Add</a>
                                                        </div>
                                                    </div>
                                            </div>
                                        </div><!-- .profile-ud-list -->
                                    </div>
                                    <br>
                                    <br>
                                    <br>
                                    <div class="col-lg-12">
                                    <div class="nk-block-head nk-block-head-sm">
                                        <div class="nk-block-between g-3">
                                            <div class="nk-block-head-content">
                                                <h3 class="nk-block-title page-title">@lang('public.whole_sale_price_range')</h3>
                                            </div>
                                        </div>
                                        <br>
                                        @if(session('error'))
                                            <div class=" alert alert-danger">
                                                {{session()->get('error')}}
                                            </div>
                                        @endif

                                        @if(session('success'))
                                            <div class=" alert alert-success">
                                                {{session()->get('success')}}
                                            </div>
                                        @endif
                                    </div><!-- .nk-block-head -->
                                    <div class="profile-ud-list">
                                        <div class="profile-ud-item">
                                                <div class="field_range_wrapper">
                                                    <div style="display: flex">
                                                        <input type="text" name="min_quantity_range[]" value="" class="form-control min-quantity" placeholder="@lang('public.min_quantity')" style="width: 120px; margin-right: 5px;" />
                                                        <select class=" form-control form-control-md range-selector" name="selector_range[]" id="selector_range" style="width: 150px; margin-right: 5px; padding:0px">
                                                            <option selected disabled>@lang('public.range_selector')</option>
                                                            <option value="-">@lang('public.to')</option>
                                                            <option value=">=">@lang('public.more_than_or_equal')</option>
                                                            {{-- <option value=">">@lang('public.more_than')</option> --}}
                                                        </select>
                                                        <input type="text" name="max_quantity_range[]" value="" class="form-control" placeholder="@lang('public.max_quantity')" style="width: 120px; margin-right: 5px;" />
                                                        <input type="text" name="price_range[]" value="" class="form-control" placeholder="@lang('public.price')" style="width: 120px; margin-right: 5px;" />
                                                        <a href="javascript:void(0);" class="add_range_button btn btn-success btn-sm" title="@lang('public.add_field')">Add</a>
                                                    </div>
                                                </div>

                                                <div class="profile-ud wider">
                                                    <div class="form-group mt-2">
                                                        <button type="submit" class="btn btn-lg btn-primary">@lang('public.submit')</button>
                                                    </div>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            </div><!-- .nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection
<script
    src="https://code.jquery.com/jquery-3.6.0.js"
    integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk="
    crossorigin="anonymous">

</script>



<!--<script type="text/javascript">
    $(function (){
        var category_id = $('[ name="category_id"]')

        category_id.change(function (){
            var id = $(this).val();

            if (id)
            {
                $.ajax({
                    url: "{{ url('/vendor/sub_category/')}}/"+id,
                    type:"GET",
                    dataType:"json",
                    success: function(data){
                        $("#subcategory").empty();
                        $.each(data,function (key,value){
                            $("#subcategory").append('<option value="'+value.id+'">'+value.subcat_name+'</option>').val(html.data.subcategory);
                        });
                    }
                })
            }

            else {
                alert('danger')
            }
        })
    })
</script>-->

<script type="text/javascript">

    $(document).ready(function() {

        $("#add-more").click(function(){
            var html = $(".copy").html();
            $(".after-add-more").after(html);
        });

        $("body").on("click",".remove",function(){
            $(this).parents(".control-group").remove();
        });

    });

</script>

<script type="text/javascript">
    $(document).ready(function(){
        var maxField = 10; //Input fields increment limitation
        var addButton = $('.add_button'); //Add button selector
        var wrapper = $('.field_wrapper'); //Input field wrapper
        var fieldHTML = '<div style="display: flex"><input type="text" name="product_sku[]"  value="" class="form-control" placeholder="SKU" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_colour[]"  value="" class="form-control" placeholder="Colour" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_size[]"  value="" class="form-control" placeholder="Size" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_price[]"  value="" class="form-control" placeholder="price" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><input type="text" name="product_stock[]"  value="" class="form-control" placeholder="Stock" style="width: 120px;margin-right: 5px; margin-top: 5px;"/><div class="custom-file"><input type="file" name="attributes_image[]" id="images" multiple class="custom-file-input" style="width: 100px; margin-top: 10px; margin-right: 5px;" ></div><a href="javascript:void(0);" class="remove_button btn btn-danger btn-sm" style="margin-top: 5px;">Remove</a></div>'; //New input field html
        var x = 1; //Initial field counter is 1

        //Once add button is clicked
        $(addButton).click(function(){
            //Check maximum number of input fields
            if(x < maxField){
                x++; //Increment field counter
                $(wrapper).append(fieldHTML); //Add field html
            }
        });

        //Once remove button is clicked
        $(wrapper).on('click', '.remove_button', function(e){
            e.preventDefault();
            $(this).parent('div').remove(); //Remove field html
            x--; //Decrement field counter
        });
    });
</script>


<script type="text/javascript">
    $(document).ready(function () {
        $('.field_range_wrapper').on('change', '.range-selector', function () {
            var minValueField = $(this).siblings('.min-quantity');
            if ($(this).val() === '>=' || $(this).val() === '>') {
                $(minValueField).hide();
            } else {
                $(minValueField).show();
            }
        });

        var maxField = 10; // Input fields increment limitation
        var addButton = $('.add_range_button'); // Add button selector
        var wrapper = $('.field_range_wrapper'); // Input field wrapper
        var fieldHTML = '<div style="display: flex"><input type="text" name="min_quantity_range[]"  value="" class="form-control min-quantity" placeholder="Min Quantity" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><select class="form-select form-control form-control-lg range-selector" name="selector_range[]" id="selector_range" style="width: 150px; margin-right: 5px; margin-top: 5px; padding:0px"><option selected disabled>Range Selector</option><option value="-">To (-)</option><option value=">="> More than or equal (>=)</option><option value=">">More than (>)</option></select><input type="text" name="max_quantity_range[]"  value="" class="form-control" placeholder="Max Quantity" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><input type="text" name="price_range[]"  value="" class="form-control" placeholder="Price" style="width: 120px; margin-right: 5px; margin-top: 5px;"/><a href="javascript:void(0);" class="remove_range_button btn btn-danger btn-sm" style="margin-top: 5px;">Remove</a></div>'; // New input field HTML
        var x = 1; // Initial field counter is 1

        // Once add button is clicked
        $(document).on('click', '.add_range_button', function () {
            // Check maximum number of input fields
            if (x < maxField) {
                x++; // Increment field counter
                $(wrapper).append(fieldHTML); // Add field HTML
            }
        });

        // Once remove button is clicked
        $(wrapper).on('click', '.remove_range_button', function (e) {
            e.preventDefault();
            $(this).parent('div').remove(); // Remove field HTML
            x--; // Decrement field counter
        });
    });

</script>




