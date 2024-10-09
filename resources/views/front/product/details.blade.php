@extends('front.layouts.master')

@section('title')
    @if (isset($product->seo_title))
        {{$product->seo_title}}
    @endif
@endsection
@section('keywords')
    @if (isset($product->seo_keywords))
        {{$product->seo_keywords}}
    @endif
@endsection
@section('description')
    @if (isset($product->seo_description))
        {{$product->seo_description}}
    @endif
@endsection

@section('content')
<style>
    .list-attributes {
        /* border: 1px solid lightgray; Add a thin light color border around the ul */
        padding: 10px; /* Add some padding to the ul */
        display: flex; /* Make the ul items appear in a row */
        list-style: none; /* Remove default list styles */
        justify-content: space-around; /* Spread out the li elements evenly */
    }

    .list-attributes li {
        flex: 1; /* Ensure each li takes up an equal amount of space */
        text-align: center; /* Center the content within each li */
    }

    @media (max-width: 1024px) {
        .list-attributes li {
            flex: none; /* Remove flex property when the screen size is less than or equal to 767px */

        }
    }
</style>


<style>
    #loading-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.8);
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .loading-spinner {
        border: 4px solid rgba(0, 0, 0, 0.1);
        border-left: 4px solid #3498db;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<style>
    .star-rating {
    display: flex;
    flex-direction: row-reverse; /* Reverses the order of the stars */
}

.star-rating input[type="radio"] {
    display: none;
}

.star-rating label.star {
    font-size: 24px;
    color: #ccc;
    cursor: pointer;
    margin-right: 5px; /* Adjust spacing between stars if necessary */
}

.star-rating input[type="radio"]:checked ~ label.star,
.star-rating label.star:hover {
    color: orange;
}
</style>

<!-- breadcrumb start -->
<div class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="page-title">
                    <h2>@lang('public.product')</h2>
                </div>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">@lang('public.home')</a></li>
                        <li class="breadcrumb-item active" aria-current="page">@lang('public.product')</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb End -->


<!-- 1st section start -->
<section>
    <div class="collection-wrapper">
        <div class="container">
            <form id="form">
                @csrf
                <div class="row">
                    <div class="col-lg-1 col-sm-2 col-xs-12">
                        <input type="hidden" name="product_name" value="{{$product->product_name}}">
                        <input type="hidden" name="product_id" value="{{$product->id}}">
                        <input type="hidden" name="category_id" value="{{$product->category_id}}">
                        <input type="hidden" name="sub_category_id" value="{{$product->sub_category_id}}">
                        <input type="hidden" name="vendor_id" value="{{$product->vendor_id}}">
                        <input type="hidden" name="sku" value="{{$product->sku}}">
                        <input type="hidden" name="product_code" value="{{$product->product_code}}">
                        <div class="row">
                            <div class="col-12 p-0">
                                <div class="slider-right-nav">
                                    <div><img src="{{asset('images/products/'.$product->product_thumbnail_image)}}" alt=""
                                            class="img-fluid blur-up lazyload"></div>
                                    @php($images = json_decode($product->product_image))
                                    @if($images)
                                    @foreach($images as $eachimage)
                                    <div><img src="{{asset('images/products/'.$eachimage)}}" alt=""
                                            class="img-fluid blur-up lazyload"></div>
                                    @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-10 col-xs-12 order-up">
                        <div class="product-right-slick">
                            <div><img src="{{asset('images/products/'.$product->product_thumbnail_image)}}" alt=""
                                    class="img-fluid blur-up lazyload image_zoom_cls-0"></div>
                            @php($images = json_decode($product->product_image))
                            @if($images)
                            @foreach($images as $eachimage)
                            <div><img src="{{asset('images/products/'.$eachimage)}}" alt=""
                                    class="img-fluid blur-up lazyload image_zoom_cls-1"></div>
                            @endforeach
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-5 rtl-text">
                        <div class="product-right">
                            @if (app()->getLocale() == 'arab')
                            <h2>{{ $product->product_name_arabic }}</h2>
                            @else
                            <h2>{{ $product->product_name }}</h2>
                            @endif
                            <div class="rating-section">
                                @if($ratingCount > 0)
                                    <div class="rating">
                                        @for($star = 1; $star <= $avarageStarRating; $star++)
                                        <i class="fa fa-star" style="color: orange"></i>
                                        @endfor

                                        @for ($j = $avarageStarRating+1; $j <= 5; $j++)
                                        <i class="fa fa-star" style="color: lightgrey"></i>
                                        @endfor
                                    </div>
                                    <h6>{{ $ratingCount }} @lang('public.ratings')</h6>
                                @else
                                    <div class="rating">
                                        <i class="fa fa-star" style="color: lightgrey"></i>
                                        <i class="fa fa-star" style="color: lightgrey"></i>
                                        <i class="fa fa-star" style="color: lightgrey"></i>
                                        <i class="fa fa-star" style="color: lightgrey"></i>
                                        <i class="fa fa-star" style="color: lightgrey"></i>
                                    </div>
                                    <h6>@lang('public.no_ratings_yet')</h6>
                                @endif
                            </div>
                            <div class="label-section">
                                <span class="badge badge-grey-color">@lang('public.sku'): {{ $product->sku }}</span>
                                {{-- <span class="label-text">in fashion</span> --}}
                            </div>
                            @if ($product->priceRanges->isEmpty())
                            @else
                            <div class="box-product-color">
                                <p class="font-lg color-gray-900"><span class="color-brand-2 nameColor">@lang('public.wholesale_price'):</span></p>
                                <br>
                                <ul class="list-colors">
                                    @foreach ($product->priceRanges as $priceRange)
                                    <li style="margin-right: 10px;">
                                        <div class="item-list">
                                        <div class="info-right">
                                            <h5 class="font-lg-bold color-gray-100" style="margin-bottom: 7px;">{{ $priceRange->min_quantity_range }} {{ $priceRange->selector_range }} {{ $priceRange->max_quantity_range }} ({{ $product->product_form }})</h5>

                                            @if (!empty( $priceRange->price_range))
                                                <p class="font-sm color-gray-500"
                                                style="font-size: 17px !important;
                                                color: black !important;
                                                line-height: 20px !important;
                                                font-weight: bold !important;">USD {{ $priceRange->price_range }}</p>
                                            @else
                                                <p class="font-sm color-gray-500"
                                                    style="font-size: 17px !important;
                                                    color: black !important;
                                                    line-height: 20px !important;
                                                    font-weight: bold !important;">@lang('public.contact_us')</p>
                                            @endif

                                        </div>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                            <br>
                            @if ($product->attributes->isEmpty())
                            <div class="box-product-style-size mt-30">
                                <div class="row">
                                    <p class="font-lg color-gray-900"><span class="color-brand-2 nameColor">@lang('public.quantity'):</span></p>
                                    <br>
                                    <br>
                                    <div class="col-lg-12 col-md-12 mb-20">
                                            <ul class="list-attributes">
                                                <li class="attribute-item" title="Color">@lang('public.quantity')</li>
                                                <li class="attribute-item" title="Color"></li>
                                                <li class="attribute-item" title="Size"></li>
                                                <li class="attribute-item" title="Quantity">
                                                    <input type="button" value="-"  class="qtyPlus btnItemUpdate" data-product_id="{{$product->id}}" onclick="changeQuantity(this, -1)" />
                                                    <input type="text" name="quantity" value="0" class="quantity-input" style="width: 30px; text-align: center;" />
                                                    <input type="button" value="+"  class="qtyMinus btnItemUpdate" data-product_id="{{$product->id}}" onclick="changeQuantity(this, 1)" />
                                                </li>
                                            </ul>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="box-product-style-size mt-30">
                                <div class="row">
                                    <p class="font-lg color-gray-900"><span class="color-brand-2 nameColor">@lang('public.variant'):</span></p>
                                    <br>
                                    <div class="col-lg-12 col-md-12 mb-20">
                                        @foreach ($product->attributes as $attribute)
                                            <ul class="list-attributes">
                                                <li class="active">
                                                    @if (isset($attribute->attributes_image))
                                                        <img src="{{asset('images/attributes/images/'. $attribute->attributes_image)}}" alt="" class="img-fluid blur-up lazyloaded" style="border: 1px solid grey; width: 50px;">
                                                    @else
                                                        <img src="{{asset('images/attributes/images/no_image.png')}}" alt="" class="img-fluid blur-up lazyloaded" style="border: 1px solid grey; width: 30px;">
                                                    @endif
                                                </li>
                                                <li class="attribute-item" title="Color">{{ $attribute->attributes_colour }}</li>
                                                <li class="attribute-item" title="Size">{{ $attribute->attributes_size }}</li>
                                                <li class="attribute-item" title="Price">$ {{ $attribute->attributes_price }}</li>
                                                <li class="attribute-item" title="Quantity">
                                                    <input type="button" value="-"  class="qtyPlus btnItemUpdate" data-attribute_id="{{$attribute->id}}" data-attribute_price="{{$attribute->attributes_price}}" data-product_id="{{$product->id}}" onclick="changeQuantity(this, -1)" />
                                                    <input type="text" name="quantity" value="0" class="quantity-input" style="width: 30px; text-align: center;" />
                                                    <input type="button" value="+"  class="qtyMinus btnItemUpdate" data-attribute_id="{{$attribute->id}}" data-attribute_price="{{$attribute->attributes_price}}" data-product_id="{{$product->id}}" onclick="changeQuantity(this, 1)" />
                                                </li>
                                            </ul>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                            <!-- Add the following HTML for the loading overlay -->
                            <div id="loading-overlay">
                                <div class="loading-spinner"></div>
                            </div>
                            <br>
                            <br>
                            <div class="buy-product mt-25">
                                <div class="box-quantity shipping_box">
                                    <p style="color: red">@lang('public.before_submit_select_quantity_country')</p>
                                    <br>
                                <div class="button-buy">
                                    <div class="col-lg-8 col-sm-12" style="margin-right: 5px" id="countryColumn">
                                        <div class="form-group">
                                        <select class="form-control font-sm select-style1 color-gray-700"  name="country">
                                            <option value="">@lang('public.select_shipping_country')</option>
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
                                    </div>
                                </div>
                            </div>
                            <div class="buy-product mt-25">
                                <div class="box-quantity">
                                    <div class="button-buy">
                                        <a class="btn btn-solid hover-solid btn-animation btn-request" onclick="toggleShippingBox()" style="margin-right: 10px; padding: 8px">@lang('public.request_an_order')</a>
    <a class="btn btn-solid hover-solid btn-animation btn-order-pay" onclick="submitForm(event, 'orderPay')" style="margin-right: 10px; padding: 8px">Order & Pay</a>
    <a class="btn btn-solid hover-solid btn-animation" onclick="submitForm(event, 'addToCart')" style="margin-right: 10px; padding: 8px"><i class="fa fa-shopping-cart me-1" aria-hidden="true"></i></a>
                                        @if(\Illuminate\Support\Facades\Auth::check())
                                        @php($countWishlist = \App\Models\Wishlist::where(['user_id' => auth()->user()->id, 'w_product_id' => $product->id ])->count())
                                        <a href="javascript:void(0)" data-pro_id="{{$product->id}}"  class="btn btn-outline-dark updateWishlist"><i class="@if($countWishlist > 0) fa-solid fa-heart @else fa-regular fa-heart @endif" aria-hidden="true"></i></a>
                                        @else
                                        <a href="javascript:void(0)" class="btn btn-outline-dark userLogin"><i class="fa-regular fa-heart" aria-hidden="true"></i> </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="product-right product-form-box">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="summary-cart">
                                    <div class="border-bottom mb-10">
                                        <div class="row">
                                            <div class="col-5"><span class="font-lg-bold color-gray-500" style="font-size: 15px; font-weight:bold;">@lang('public.min_order')</span></div>
                                            <div class="col-7 text-end">
                                                <h4 class="font-lg-bold" style="font-size: 18px; font-weight:bold;" >{{ $product->order_min_quantity }} {{ $product->product_form }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="border-bottom mb-10">
                                        <div class="row">
                                            <div class="col-3"><span class="font-lg-bold color-gray-500" style="font-size: 15px; font-weight:bold;">@lang('public.shipping')</span></div>
                                            <div class="col-9 text-end">
                                                <h4 class="font-lg-bold" style="font-size: 15px; font-weight:bold;">@lang('public.to_be_negotiated')</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="mb-10">
                                        <div class="row">
                                            <div class="col-3"><span class="font-lg-bold color-gray-500" style="font-size: 15px; font-weight:bold;">@lang('public.total')</span></div>
                                            <div class="col-9 text-end">
                                                <h4 id="totalPrice" class="font-lg-bold" style="font-size: 20px; font-weight:bold;">${{ number_format($product->product_regular_price * $product->order_min_quantity, 2) }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <br>
                                    <div class="box-button">
                                        <a href="{{ URL('/chatify/'.$product->user->id)}}" id="cartEffect" class="btn btn-solid hover-solid btn-animation" style="padding: 10px;">
                                            <i class="fa fa-comment" aria-hidden="true"></i> @lang('public.contact_supplier')
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div id="selectSize" class="addeffect-section product-description border-product">
                                <h6 class="product-title">@lang('public.supplier_info')</h6>
                                <br>
                                <?php
                                    // Mapping of country names to flag image URLs
                                    $countryFlags = [
                                        "Afghanistan" => "https://flagpedia.net/data/flags/normal/af.png",
                                        "Albania" => "https://flagpedia.net/data/flags/normal/al.png",
                                        "Algeria" => "https://flagpedia.net/data/flags/normal/dz.png",
                                        "Andorra" => "https://flagpedia.net/data/flags/normal/ad.png",
                                        "Angola" => "https://flagpedia.net/data/flags/normal/ao.png",
                                        "Antigua and Barbuda" => "https://flagpedia.net/data/flags/normal/ag.png",
                                        "Argentina" => "https://flagpedia.net/data/flags/normal/ar.png",
                                        "Armenia" => "https://flagpedia.net/data/flags/normal/am.png",
                                        "Australia" => "https://flagpedia.net/data/flags/normal/au.png",
                                        "Austria" => "https://flagpedia.net/data/flags/normal/at.png",
                                        "Azerbaijan" => "https://flagpedia.net/data/flags/normal/az.png",
                                        "Bahamas" => "https://flagpedia.net/data/flags/normal/bs.png",
                                        "Bahrain" => "https://flagpedia.net/data/flags/normal/bh.png",
                                        "Bangladesh" => "https://flagpedia.net/data/flags/normal/bd.png",
                                        "Barbados" => "https://flagpedia.net/data/flags/normal/bb.png",
                                        "Belarus" => "https://flagpedia.net/data/flags/normal/by.png",
                                        "Belgium" => "https://flagpedia.net/data/flags/normal/be.png",
                                        "Belize" => "https://flagpedia.net/data/flags/normal/bz.png",
                                        "Benin" => "https://flagpedia.net/data/flags/normal/bj.png",
                                        "Bhutan" => "https://flagpedia.net/data/flags/normal/bt.png",
                                        "Bolivia" => "https://flagpedia.net/data/flags/normal/bo.png",
                                        "Bosnia and Herzegovina" => "https://flagpedia.net/data/flags/normal/ba.png",
                                        "Botswana" => "https://flagpedia.net/data/flags/normal/bw.png",
                                        "Brazil" => "https://flagpedia.net/data/flags/normal/br.png",
                                        "Brunei" => "https://flagpedia.net/data/flags/normal/bn.png",
                                        "Bulgaria" => "https://flagpedia.net/data/flags/normal/bg.png",
                                        "Burkina Faso" => "https://flagpedia.net/data/flags/normal/bf.png",
                                        "Burundi" => "https://flagpedia.net/data/flags/normal/bi.png",
                                        "Cabo Verde" => "https://flagpedia.net/data/flags/normal/cv.png",
                                        "Cambodia" => "https://flagpedia.net/data/flags/normal/kh.png",
                                        "Cameroon" => "https://flagpedia.net/data/flags/normal/cm.png",
                                        "Canada" => "https://flagpedia.net/data/flags/normal/ca.png",
                                        "Central African Republic" => "https://flagpedia.net/data/flags/normal/cf.png",
                                        "Chad" => "https://flagpedia.net/data/flags/normal/td.png",
                                        "Chile" => "https://flagpedia.net/data/flags/normal/cl.png",
                                        "China" => "https://flagpedia.net/data/flags/normal/cn.png",
                                        "Colombia" => "https://flagpedia.net/data/flags/normal/co.png",
                                        "Comoros" => "https://flagpedia.net/data/flags/normal/km.png",
                                        "Congo (Democratic Republic of the)" => "https://flagpedia.net/data/flags/normal/cd.png",
                                        "Congo (Republic of the)" => "https://flagpedia.net/data/flags/normal/cg.png",
                                        "Costa Rica" => "https://flagpedia.net/data/flags/normal/cr.png",
                                        "Croatia" => "https://flagpedia.net/data/flags/normal/hr.png",
                                        "Cuba" => "https://flagpedia.net/data/flags/normal/cu.png",
                                        "Cyprus" => "https://flagpedia.net/data/flags/normal/cy.png",
                                        "Czech Republic" => "https://flagpedia.net/data/flags/normal/cz.png",
                                        "Denmark" => "https://flagpedia.net/data/flags/normal/dk.png",
                                        "Djibouti" => "https://flagpedia.net/data/flags/normal/dj.png",
                                        "Dominica" => "https://flagpedia.net/data/flags/normal/dm.png",
                                        "Dominican Republic" => "https://flagpedia.net/data/flags/normal/do.png",
                                        "East Timor" => "https://flagpedia.net/data/flags/normal/tl.png",
                                        "Ecuador" => "https://flagpedia.net/data/flags/normal/ec.png",
                                        "Egypt" => "https://flagpedia.net/data/flags/normal/eg.png",
                                        "El Salvador" => "https://flagpedia.net/data/flags/normal/sv.png",
                                        "Equatorial Guinea" => "https://flagpedia.net/data/flags/normal/gq.png",
                                        "Eritrea" => "https://flagpedia.net/data/flags/normal/er.png",
                                        "Estonia" => "https://flagpedia.net/data/flags/normal/ee.png",
                                        "Eswatini" => "https://flagpedia.net/data/flags/normal/sz.png",
                                        "Ethiopia" => "https://flagpedia.net/data/flags/normal/et.png",
                                        "Fiji" => "https://flagpedia.net/data/flags/normal/fj.png",
                                        "Finland" => "https://flagpedia.net/data/flags/normal/fi.png",
                                        "France" => "https://flagpedia.net/data/flags/normal/fr.png",
                                        "Gabon" => "https://flagpedia.net/data/flags/normal/ga.png",
                                        "Gambia" => "https://flagpedia.net/data/flags/normal/gm.png",
                                        "Georgia" => "https://flagpedia.net/data/flags/normal/ge.png",
                                        "Germany" => "https://flagpedia.net/data/flags/normal/de.png",
                                        "Ghana" => "https://flagpedia.net/data/flags/normal/gh.png",
                                        "Greece" => "https://flagpedia.net/data/flags/normal/gr.png",
                                        "Grenada" => "https://flagpedia.net/data/flags/normal/gd.png",
                                        "Guatemala" => "https://flagpedia.net/data/flags/normal/gt.png",
                                        "Guinea" => "https://flagpedia.net/data/flags/normal/gn.png",
                                        "Guinea-Bissau" => "https://flagpedia.net/data/flags/normal/gw.png",
                                        "Guyana" => "https://flagpedia.net/data/flags/normal/gy.png",
                                        "Haiti" => "https://flagpedia.net/data/flags/normal/ht.png",
                                        "Honduras" => "https://flagpedia.net/data/flags/normal/hn.png",
                                        "Hungary" => "https://flagpedia.net/data/flags/normal/hu.png",
                                        "Iceland" => "https://flagpedia.net/data/flags/normal/is.png",
                                        "India" => "https://flagpedia.net/data/flags/normal/in.png",
                                        "Indonesia" => "https://flagpedia.net/data/flags/normal/id.png",
                                        "Iran" => "https://flagpedia.net/data/flags/normal/ir.png",
                                        "Iraq" => "https://flagpedia.net/data/flags/normal/iq.png",
                                        "Ireland" => "https://flagpedia.net/data/flags/normal/ie.png",
                                        "Israel" => "https://flagpedia.net/data/flags/normal/il.png",
                                        "Italy" => "https://flagpedia.net/data/flags/normal/it.png",
                                        "Jamaica" => "https://flagpedia.net/data/flags/normal/jm.png",
                                        "Japan" => "https://flagpedia.net/data/flags/normal/jp.png",
                                        "Jordan" => "https://flagpedia.net/data/flags/normal/jo.png",
                                        "Kazakhstan" => "https://flagpedia.net/data/flags/normal/kz.png",
                                        "Kenya" => "https://flagpedia.net/data/flags/normal/ke.png",
                                        "Kiribati" => "https://flagpedia.net/data/flags/normal/ki.png",
                                        "Kosovo" => "https://flagpedia.net/data/flags/normal/xk.png",
                                        "Kuwait" => "https://flagpedia.net/data/flags/normal/kw.png",
                                        "Kyrgyzstan" => "https://flagpedia.net/data/flags/normal/kg.png",
                                        "Laos" => "https://flagpedia.net/data/flags/normal/la.png",
                                        "Latvia" => "https://flagpedia.net/data/flags/normal/lv.png",
                                        "Lebanon" => "https://flagpedia.net/data/flags/normal/lb.png",
                                        "Lesotho" => "https://flagpedia.net/data/flags/normal/ls.png",
                                        "Liberia" => "https://flagpedia.net/data/flags/normal/lr.png",
                                        "Libya" => "https://flagpedia.net/data/flags/normal/ly.png",
                                        "Liechtenstein" => "https://flagpedia.net/data/flags/normal/li.png",
                                        "Lithuania" => "https://flagpedia.net/data/flags/normal/lt.png",
                                        "Luxembourg" => "https://flagpedia.net/data/flags/normal/lu.png",
                                        "Madagascar" => "https://flagpedia.net/data/flags/normal/mg.png",
                                        "Malawi" => "https://flagpedia.net/data/flags/normal/mw.png",
                                        "Malaysia" => "https://flagpedia.net/data/flags/normal/my.png",
                                        "Maldives" => "https://flagpedia.net/data/flags/normal/mv.png",
                                        "Mali" => "https://flagpedia.net/data/flags/normal/ml.png",
                                        "Malta" => "https://flagpedia.net/data/flags/normal/mt.png",
                                        "Marshall Islands" => "https://flagpedia.net/data/flags/normal/mh.png",
                                        "Mauritania" => "https://flagpedia.net/data/flags/normal/mr.png",
                                        "Mauritius" => "https://flagpedia.net/data/flags/normal/mu.png",
                                        "Mexico" => "https://flagpedia.net/data/flags/normal/mx.png",
                                        "Micronesia" => "https://flagpedia.net/data/flags/normal/fm.png",
                                        "Moldova" => "https://flagpedia.net/data/flags/normal/md.png",
                                        "Monaco" => "https://flagpedia.net/data/flags/normal/mc.png",
                                        "Mongolia" => "https://flagpedia.net/data/flags/normal/mn.png",
                                        "Montenegro" => "https://flagpedia.net/data/flags/normal/me.png",
                                        "Morocco" => "https://flagpedia.net/data/flags/normal/ma.png",
                                        "Mozambique" => "https://flagpedia.net/data/flags/normal/mz.png",
                                        "Myanmar" => "https://flagpedia.net/data/flags/normal/mm.png",
                                        "Namibia" => "https://flagpedia.net/data/flags/normal/na.png",
                                        "Nauru" => "https://flagpedia.net/data/flags/normal/nr.png",
                                        "Nepal" => "https://flagpedia.net/data/flags/normal/np.png",
                                        "Netherlands" => "https://flagpedia.net/data/flags/normal/nl.png",
                                        "New Zealand" => "https://flagpedia.net/data/flags/normal/nz.png",
                                        "Nicaragua" => "https://flagpedia.net/data/flags/normal/ni.png",
                                        "Niger" => "https://flagpedia.net/data/flags/normal/ne.png",
                                        "Nigeria" => "https://flagpedia.net/data/flags/normal/ng.png",
                                        "North Korea" => "https://flagpedia.net/data/flags/normal/kp.png",
                                        "North Macedonia" => "https://flagpedia.net/data/flags/normal/mk.png",
                                        "Norway" => "https://flagpedia.net/data/flags/normal/no.png",
                                        "Oman" => "https://flagpedia.net/data/flags/normal/om.png",
                                        "Pakistan" => "https://flagpedia.net/data/flags/normal/pk.png",
                                        "Palau" => "https://flagpedia.net/data/flags/normal/pw.png",
                                        "Palestine" => "https://flagpedia.net/data/flags/normal/ps.png",
                                        "Panama" => "https://flagpedia.net/data/flags/normal/pa.png",
                                        "Papua New Guinea" => "https://flagpedia.net/data/flags/normal/pg.png",
                                        "Paraguay" => "https://flagpedia.net/data/flags/normal/py.png",
                                        "Peru" => "https://flagpedia.net/data/flags/normal/pe.png",
                                        "Philippines" => "https://flagpedia.net/data/flags/normal/ph.png",
                                        "Poland" => "https://flagpedia.net/data/flags/normal/pl.png",
                                        "Portugal" => "https://flagpedia.net/data/flags/normal/pt.png",
                                        "Qatar" => "https://flagpedia.net/data/flags/normal/qa.png",
                                        "Romania" => "https://flagpedia.net/data/flags/normal/ro.png",
                                        "Russia" => "https://flagpedia.net/data/flags/normal/ru.png",
                                        "Rwanda" => "https://flagpedia.net/data/flags/normal/rw.png",
                                        "Saint Kitts and Nevis" => "https://flagpedia.net/data/flags/normal/kn.png",
                                        "Saint Lucia" => "https://flagpedia.net/data/flags/normal/lc.png",
                                        "Saint Vincent and the Grenadines" => "https://flagpedia.net/data/flags/normal/vc.png",
                                        "Samoa" => "https://flagpedia.net/data/flags/normal/ws.png",
                                        "San Marino" => "https://flagpedia.net/data/flags/normal/sm.png",
                                        "Sao Tome and Principe" => "https://flagpedia.net/data/flags/normal/st.png",
                                        "Saudi Arabia" => "https://flagpedia.net/data/flags/normal/sa.png",
                                        "Senegal" => "https://flagpedia.net/data/flags/normal/sn.png",
                                        "Serbia" => "https://flagpedia.net/data/flags/normal/rs.png",
                                        "Seychelles" => "https://flagpedia.net/data/flags/normal/sc.png",
                                        "Sierra Leone" => "https://flagpedia.net/data/flags/normal/sl.png",
                                        "Singapore" => "https://flagpedia.net/data/flags/normal/sg.png",
                                        "Slovakia" => "https://flagpedia.net/data/flags/normal/sk.png",
                                        "Slovenia" => "https://flagpedia.net/data/flags/normal/si.png",
                                        "Solomon Islands" => "https://flagpedia.net/data/flags/normal/sb.png",
                                        "Somalia" => "https://flagpedia.net/data/flags/normal/so.png",
                                        "South Africa" => "https://flagpedia.net/data/flags/normal/za.png",
                                        "South Korea" => "https://flagpedia.net/data/flags/normal/kr.png",
                                        "South Sudan" => "https://flagpedia.net/data/flags/normal/ss.png",
                                        "Spain" => "https://flagpedia.net/data/flags/normal/es.png",
                                        "Sri Lanka" => "https://flagpedia.net/data/flags/normal/lk.png",
                                        "Sudan" => "https://flagpedia.net/data/flags/normal/sd.png",
                                        "Suriname" => "https://flagpedia.net/data/flags/normal/sr.png",
                                        "Sweden" => "https://flagpedia.net/data/flags/normal/se.png",
                                        "Switzerland" => "https://flagpedia.net/data/flags/normal/ch.png",
                                        "Syria" => "https://flagpedia.net/data/flags/normal/sy.png",
                                        "Taiwan" => "https://flagpedia.net/data/flags/normal/tw.png",
                                        "Tajikistan" => "https://flagpedia.net/data/flags/normal/tj.png",
                                        "Tanzania" => "https://flagpedia.net/data/flags/normal/tz.png",
                                        "Thailand" => "https://flagpedia.net/data/flags/normal/th.png",
                                        "Togo" => "https://flagpedia.net/data/flags/normal/tg.png",
                                        "Tonga" => "https://flagpedia.net/data/flags/normal/to.png",
                                        "Trinidad and Tobago" => "https://flagpedia.net/data/flags/normal/tt.png",
                                        "Tunisia" => "https://flagpedia.net/data/flags/normal/tn.png",
                                        "Turkey" => "https://flagpedia.net/data/flags/normal/tr.png",
                                        "Turkmenistan" => "https://flagpedia.net/data/flags/normal/tm.png",
                                        "Tuvalu" => "https://flagpedia.net/data/flags/normal/tv.png",
                                        "Uganda" => "https://flagpedia.net/data/flags/normal/ug.png",
                                        "Ukraine" => "https://flagpedia.net/data/flags/normal/ua.png",
                                        "United Arab Emirates" => "https://flagpedia.net/data/flags/normal/ae.png",
                                        "United Kingdom" => "https://flagpedia.net/data/flags/normal/gb.png",
                                        "United States" => "https://flagpedia.net/data/flags/normal/us.png",
                                        "Uruguay" => "https://flagpedia.net/data/flags/normal/uy.png",
                                        "Uzbekistan" => "https://flagpedia.net/data/flags/normal/uz.png",
                                        "Vanuatu" => "https://flagpedia.net/data/flags/normal/vu.png",
                                        "Vatican City" => "https://flagpedia.net/data/flags/normal/va.png",
                                        "Venezuela" => "https://flagpedia.net/data/flags/normal/ve.png",
                                        "Vietnam" => "https://flagpedia.net/data/flags/normal/vn.png",
                                        "Yemen" => "https://flagpedia.net/data/flags/normal/ye.png",
                                        "Zambia" => "https://flagpedia.net/data/flags/normal/zm.png",
                                        "Zimbabwe" => "https://flagpedia.net/data/flags/normal/zw.png",
                                    ];

                                    // Retrieve product_country from your product table
                                    $productCountry = $product->product_country; // Replace this with the actual value from your product table

                                    // Check if the product_country exists in the mapping
                                    if (array_key_exists($productCountry, $countryFlags)) {
                                        // Generate HTML code to display the flag image
                                        $flagImageUrl = $countryFlags[$productCountry];
                                        $flagHtml = '<img src="' . $flagImageUrl . '" style="width: 20px; height: 20px" alt="' . $productCountry . ' Flag">';
                                    } else {
                                        // Handle the case where the country is not found in the mapping
                                        $flagHtml = 'Flag not found for ' . $productCountry;
                                    }

                                    // Generate HTML for the <p> tag
                                    $pTagHtml = '<p class="font-16 color-brand-3">' . $flagHtml . '</p>';

                                    ?>

                                @if ($product->user->verified_vendor == 1)
                                    <div class="col-lg-12 col-md-12 mb-20">
                                        <div class="sidebar-ads">
                                            <div class="bg-electronic" style="padding-bottom: 50px !important">
                                                <img src="{{ asset('images/verified.png') }}" style="width: 100px">
                                                {{-- <span class="big-deal mb-5">Seller</span> --}}
                                                <br>
                                                <br>
                                                <h6 class="font-25" style="font-size: 18px; font-weight:bold;">{{ $product->user->name }}</h6>
                                                <br>
                                                <p class="font-16 color-brand-3">
                                                    <?php
                                                    echo $pTagHtml;
                                                    ?>
                                                </p>
                                                <p class="font-16 color-brand-3">@lang('public.location'): <span class=" mb-5"> <?php echo $productCountry; ?></span></p>
                                                <br>
                                                <a href="{{ route('vendor.details',encrypt($product->user->id)) }}" style="margin-right: 10px;" class="btn btn-outline me-3">@lang('public.visit_store')</a>
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($product->user->platinum_vendor == 1)
                                    <div class="col-lg-12 col-md-12 mb-20">
                                        <div class="sidebar-ads">
                                            <div class="bg-electronic" style="padding-bottom: 50px !important">
                                                <img src="{{ asset('images/platinum.png') }}">
                                                {{-- <span class="big-deal mb-5">Seller</span> --}}
                                                <h6 class="font-25" style="font-size: 18px; font-weight:bold;">{{ $product->user->name }}</h6>
                                                <br>
                                                <p class="font-16 color-brand-3">
                                                    <?php
                                                    echo $pTagHtml;
                                                    ?>
                                                </p>
                                                <p class="font-16 color-brand-3">@lang('public.location'): <span class=" mb-5"> <?php echo $productCountry; ?></span></p>
                                                <br>
                                                <a href="{{ route('vendor.details',encrypt($product->user->id)) }}" style="margin-right: 10px;" class="btn btn-outline me-3">@lang('public.visit_store')</a>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-lg-12 col-md-12 mb-20">
                                        <div class="sidebar-ads">
                                            <div class="bg-electronic" style="padding-bottom: 50px !important">
                                                <span class="badge badge-grey-color">@lang('public.seller')</span>
                                                <h6 class="font-25" style="font-size: 18px; font-weight:bold;">{{ $product->user->name }}</h6>
                                                <br>
                                                <p class="font-16 color-brand-3">
                                                    <?php
                                                    echo $pTagHtml;
                                                    ?>
                                                </p>
                                                <p class="font-16 color-brand-3">@lang('public.location'): <span class=" mb-5"> <?php echo $productCountry; ?></span></p>
                                                <br>
                                                <a href="{{ route('vendor.details',encrypt($product->user->id)) }}" style="margin-right: 10px;" class="btn btn-outline me-3">@lang('public.visit_store')</a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- Section ends -->


<!-- 2nd section product-tab starts -->
<section class="tab-product m-0">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-lg-12">
                <ul class="nav nav-tabs nav-material" id="top-tab" role="tablist">
                    <li class="nav-item"><a class="nav-link active" id="top-home-tab" data-bs-toggle="tab"
                            href="#top-home" role="tab" aria-selected="true"><i
                                class="icofont icofont-ui-home"></i>@lang('public.details')</a>
                        <div class="material-border"></div>
                    </li>
                    <li class="nav-item"><a class="nav-link" id="review-top-tab" data-bs-toggle="tab"
                            href="#top-review" role="tab" aria-selected="false"><i
                                class="icofont icofont-contacts"></i>@lang('public.write_review')</a>
                        <div class="material-border"></div>
                    </li>
                </ul>
                <div class="tab-content nav-material" id="top-tabContent">
                    <div class="tab-pane fade show active" id="top-home" role="tabpanel"
                        aria-labelledby="top-home-tab">
                        <div class="product-tab-discription">
                            <div class="part">
                                @if (app()->getLocale() == 'arab')
                                <p>{!! $product->product_description_arabic !!}</p>
                                @else
                                <p>{!! $product->product_description !!}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="top-review" role="tabpanel" aria-labelledby="review-top-tab">
                        <form class="theme-form">
                            <div class="form-row row">
                                <div class="col-lg-6">
                                    <h4 class="mb-30 title-question">@lang('public.submit_review')</h4>
                                    <div class="review-form-wrapper">
                                        <p class="mb-3">@lang('public.review_note')</p>
                                        <form action="{{route('rating.store')}}" method="post" class="review-form" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" value="{{$product->id}}" name="pro_id">
                                            <div class="rating-container">
                                                <label for="5-stars" class="star rating-label">@lang('public.rate_product')</label>
                                                <div class="star-rating">
                                                    <input type="radio" id="1-star" name="rating" value="1" />
                                                    <label for="1-star" class="star">&#9733;</label>
                                                    <input type="radio" id="2-stars" name="rating" value="2" />
                                                    <label for="2-stars" class="star">&#9733;</label>
                                                    <input type="radio" id="3-stars" name="rating" value="3" />
                                                    <label for="3-stars" class="star">&#9733;</label>
                                                    <input type="radio" id="4-stars" name="rating" value="4" />
                                                    <label for="4-stars" class="star">&#9733;</label>
                                                    <input type="radio" id="5-stars" name="rating" value="5" />
                                                    <label for="5-stars" class="star">&#9733;</label>
                                                </div>
                                            </div>
                                            @error('rating')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                                            <br>
                                            <div>
                                                <label class="form-label" for="rating">@lang('public.select_image')</label>
                                                <input type="file" multiple name="image[]" class="form-control" id="customFile" />
                                            </div>
                                            <br>
                                            <textarea cols="30" rows="6" placeholder="@lang('public.write_review_placeholder')"  class="form-control" id="review" name="review" required></textarea>
                                            @error('review')<i class="text-danger" style="color: red">{{$message}}</i>@enderror
                                            <br>
                                            <button type="submit" class="btn btn-dark">@lang('public.submit_review')</button>
                                        </form>
                                    </div>
                                  </div>
                                  <div class="col-lg-6">
                                    <h4 class="mb-30 title-question">@lang('public.customer_reviews')</h4>
                                    @if(count($ratings) > 0)
                                        @foreach($ratings as $rating)
                                            <div class="comment-list">
                                                <div class="single-comment justify-content-between d-flex mb-30 hover-up">
                                                    <div class="user justify-content-between d-flex">
                                                        <div class="thumb text-center"><a class="font-heading text-brand" href="javascript:void(0)" style="margin-right: 10px">{{$rating['users']['name']}}</a></div>
                                                        <div class="desc">
                                                            <div class="d-flex justify-content-between mb-10">
                                                                <div class="d-flex align-items-center"><span class="font-xs color-gray-700">{{date("d-m-Y H:i:s", strtotime($rating['created_at']))}}</span></div>
                                                                <div class="d-inline-block" style="margin-left: 10px">
                                                                    @for($star = 1; $star <= $rating['rating']; $star++)
                                                                        <i class="fa fa-star" style="color: darkorange"></i>
                                                                    @endfor
                                                                    @for ($j = $avarageStarRating + 1; $j <= 5; $j++)
                                                                        <i class="fa fa-star" style="color: lightgrey"></i>
                                                                    @endfor
                                                                </div>
                                                            </div>
                                                            <p class="mb-10 font-sm color-gray-900">{{$rating['review']}}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <br>
                                        <div class="text-center">
                                            <h4 class="alert-title text-danger"><i class="fa fa-comments"></i> @lang('public.reviews_not_found')</h4>
                                        </div>
                                    @endif
                                    <div class="tab tab-nav-boxed tab-nav-outline tab-nav-center">
                                        <!-- Modal HTML embedded directly into document -->
                                        <div id="ex1" class="modal" style="margin-top: 100px;">
                                            <div class="tab-content">
                                                @if(count($AllRatings)>0)
                                                    @foreach($AllRatings as $rating)
                                                    <div class="comment-list">
                                                        <div class="single-comment justify-content-between d-flex mb-30 hover-up">
                                                          <div class="user justify-content-between d-flex">
                                                            <div class="thumb text-center"><a class="font-heading text-brand" href="javascript:void(0)">{{$rating['users'] ['name']}}</a></div>
                                                            <div class="desc">
                                                              <div class="d-flex justify-content-between mb-10">
                                                                <div class="d-flex align-items-center" style="margin-left: 10px"><span class="font-xs color-gray-700">{{date("d-m-Y H:i:s", strtotime($rating ['created_at']))}}</span></div>
                                                                <div class=" d-inline-block" style="margin-left: 10px">
                                                                  @for($star = 1; $star <= $rating['rating']; $star++)

                                                                  <i class="fas fa-star" style="color: darkorange"></i>
                                                                  @endfor

                                                                  @for ($j = $avarageStarRating+1; $j <= 5; $j++)

                                                                  <i class="fas fa-star" style="color: lightgrey"></i>
                                                                  @endfor
                                                                </div>
                                                              </div>
                                                              <p class="mb-10 font-sm color-gray-900">{{$rating['review']}}</p>
                                                              <div class="profile-ud-item">
                                                                @if($rating->rating_image)
                                                                    <div class="profile-ud wider">
                                                                        @php($images = json_decode($rating->rating_image))
                                                                        @foreach($images as $eachimage)
                                                                            <img src="{{asset('images/rating/images/'.$eachimage)}}" class="img-fluid " alt="" style="height: 80px; width: 80px;"
                                                                                 data-zoom-image="{{asset('images/rating/images/'.$eachimage)}}" width="400" height="400">
                                                                        @endforeach
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            </div>
                                                          </div>
                                                        </div>
                                                      </div>
                                                    @endforeach
                                                        <hr>
                                                @else
                                                    <br>
                                                    <h4 class="alert-title text-center text-danger">
                                                        <i class="fas fa-comments"></i> @lang('public.reviews_not_found')</h4>
                                                @endif
                                            </div>
                                            <a href="#" rel="modal:close">@lang('public.close')</a>
                                        </div>

                                        <br>
                                        <!-- Link to open the modal -->
                                        <div class="text-center">
                                            <a href="#ex1"  class="btn btn-small btn-success btn-outline btn-ellipse"  rel="modal:open">@lang('public.all_reviews')</a>
                                        </div>
                                    </div>
                                  </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- product-tab ends -->



<!-- 3rd section product section start -->
<section class="section-b-space ratio_asos">
    <div class="container">
        <div class="row">
            <div class="col-12 product-related">
                <h2>@lang('public.related_products')</h2>
            </div>
        </div>
        <div class="row search-product">
            @foreach ($related_products  as $product)
            <div class="col-xl-3 col-6 col-grid-box">
                <div class="product-box">
                    <div class="img-wrapper">
                        <div class="front">
                            <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                    class="img-fluid blur-up lazyload bg-img"
                                    alt=""></a>
                        </div>
                        <div class="back">
                            <a href="{{ route('front.product.details',encrypt($product->id)) }}"><img src="{{ asset('images/products/'. $product->product_thumbnail_image) }}"
                                    class="img-fluid blur-up lazyload bg-img"
                                    alt=""></a>
                        </div>
                        <div class="cart-info cart-wrap">
                            <a
                                href="javascript:void(0)" title="@lang('public.add_to_wishlist')"><i
                                    class="ti-heart" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                    <div class="product-detail">
                        <div>
                            @if(App\Models\Rating::where('rating_approval','=', 'Approved')
                                ->where('product_id',$product->id)->sum('rating'))
                                <?php
                                $relatedRatingSum = App\Models\Rating::where('rating_approval','=', 'Approved')
                                    ->where('product_id',$product->id)->sum('rating');
                                $relatedRatingCount = App\Models\Rating::where('rating_approval','=', 'Approved')
                                    ->where('product_id',$product->id)->count();

                                if ($relatedRatingCount>0){
                                    $relatedAvarageRating = round($relatedRatingSum/$relatedRatingCount,2);
                                    $relatedAvarageStarRating = round($relatedRatingSum/$relatedRatingCount);
                                }else{
                                    $relatedAvarageStarRating = 0;
                                    $relatedAvarageRating = 0;
                                }
                                ?>
                            <div class="rating">

                                @for($star = 1; $star <= $relatedAvarageStarRating; $star++)

                                    <i class="fa fa-star" style="color: darkorange; font-size: 10px;"></i>
                                @endfor

                                @for ($j = $relatedAvarageStarRating+1; $j <= 5; $j++)

                                    <i class="fa fa-star" style="color: lightgrey; font-size: 10px;"></i>
                                @endfor

                                <a href="product-default.html" class="font-xs color-gray-500">({{$relatedRatingCount}})</a>
                            </div>
                            @else
                            <br>
                            <div>
                                <span href="#" class="rating-reviews">@lang('public.no_review')</span>
                            </div>
                            @endif
                            <a href="product-page(no-sidebar).html">
                                @if (app()->getLocale() == 'arab')
                                <h6>{{$product->product_name_arabic}}</h6>
                                @else
                                <h6>{{$product->product_name}}</h6>
                                @endif
                            </a>
                            <h4>$ {{number_format($product->product_regular_price,2)}}</h4>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
<!-- product section end -->


@endsection


