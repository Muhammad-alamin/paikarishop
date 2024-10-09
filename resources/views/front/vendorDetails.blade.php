@extends('front.layouts.master')
@section('content')

<!-- vendor cover start -->
<div class="vendor-cover">
    <div>
        @if (!empty($vendor->cover_image))
        <img src="{{ asset('images/cover_image/' . $vendor->cover_image) }}" class="bg-img lazyload blur-up" alt="@lang('public.ecom')">
        @else
        <img src="{{ asset('front/assets/imgs/no_image_banner.jpg') }}" class="bg-img lazyload blur-up" alt="@lang('public.ecom')">
        @endif
    </div>
</div>
<!-- vendor cover end -->


<!-- section start -->
<section class="vendor-profile pt-0">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="profile-left">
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

                                        if (isset($flag)) {
                                            // Retrieve product_country from your product table
                                            $productCountry = $flag->product_country; // Replace this with the actual value from your product table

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
                                        }

                                    ?>
                    <div class="profile-image">
                        <div>
                            @if (!empty($vendor->logo))
                            <img src="{{ asset('images/logo/' . $vendor->logo) }}" class="img-fluid" alt="@lang('public.ecom')">
                            @else
                            <img src="{{ asset('front/assets/imgs/No_Image_profile.jpg') }}" class="img-fluid" alt="@lang('public.ecom')">
                            @endif
                                @if (app()->getLocale() == 'arab')
                                <h3>{{ $vendor->company_name_arabic }}</h3>
                                @else
                                <h3>{{ $vendor->name }}</h3>
                                @endif
                            @if(App\Models\VendoRating::where('rating_approval','=', 'Approved')
                            ->where('vendor_id',$vendor->id)->sum('rating'))
                            <?php
                            $relatedRatingSum = App\Models\VendoRating::where('rating_approval','=', 'Approved')
                                ->where('vendor_id',$vendor->id)->sum('rating');
                            $relatedRatingCount = App\Models\VendoRating::where('rating_approval','=', 'Approved')
                                ->where('vendor_id',$vendor->id)->count();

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

                                    <i class="fas fa-star" style="color: darkorange; font-size: 10px;"></i>
                                @endfor

                                @for ($j = $relatedAvarageStarRating+1; $j <= 5; $j++)

                                    <i class="fas fa-star" style="color: lightgrey; font-size: 10px;"></i>
                                @endfor

                                <a href="product-default.html" class="font-xs color-gray-500">({{$relatedRatingCount}})</a>
                            </div>
                            @else
                            <br>
                            <div>
                                <span href="#" class="rating-reviews">@lang('public.no_review')</span>
                            </div>
                            @endif
                            <h6>{{ $totalProducts }} @lang('public.products')  @if (isset($pTagHtml)) <?php echo $pTagHtml; ?>  @endif </h6>
                        </div>
                    </div>
                    <div class="profile-detail">
                        <div>
                            @if (app()->getLocale() == 'arab')
                            <p>{{ $vendor->description_arabic }}</p>
                            @else
                            <p>{{ $vendor->description }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="vendor-contact">
                        <div>
                            <h6>@lang('public.badges'):</h6>
                            @if ($vendor->verified_vendor == 1)
                            <img src="{{ asset('images/verified.png') }}" style="width: 80px;">
                            @elseif ($vendor->platinum_vendor == 1)
                            <img src="{{ asset('images/platinum.png') }}" style="width: 80px;">
                            @else
                            <span class="big-deal mb-5" style="width: 80px; padding: 4px; padding-left: 26px;">@lang('public.seller')</span>
                            @endif
                            <br>
                            <h6>@lang('public.member_since'): {{ $vendor->member_since }}</h6>
                            <a href="{{ URL('/chatify/'.$vendor->id)}}" class="btn btn-solid btn-sm">@lang('public.contact_seller')</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- Section ends -->


<!-- collection section start -->
<section class="section-b-space ratio_asos">
    <div class="collection-wrapper">
        <div class="container">
            <div class="row">
                <div class="collection-content col">
                    <div class="page-main-content">
                        <div class="collection-product-wrapper">
                            <div class="product-top-filter">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="product-filter-content">
                                            <div class="search-count">
                                                <h5>@lang('public.showing_products') 1-8 @lang('public.of') {{ $products->total() }} @lang('public.results')</h5>
                                            </div>
                                            <div class="collection-view">
                                                <ul>
                                                    <li><i class="fa fa-th grid-layout-view"></i></li>
                                                    <li><i class="fa fa-list-ul list-layout-view"></i></li>
                                                </ul>
                                            </div>
                                            <div class="collection-grid-view">
                                                {{-- <ul>
                                                    <li><img src="../assets/images/icon/2.png" alt=""
                                                            class="product-2-layout-view"></li>
                                                    <li><img src="../assets/images/icon/3.png" alt=""
                                                            class="product-3-layout-view"></li>
                                                    <li><img src="../assets/images/icon/4.png" alt=""
                                                            class="product-4-layout-view"></li>
                                                    <li><img src="../assets/images/icon/6.png" alt=""
                                                            class="product-6-layout-view"></li>
                                                </ul> --}}
                                            </div>
                                            <div class="product-page-filter">
                                                <div class="d-inline-block">
                                                    <div class="dropdown dropdown-sort border-1-right">
                                                        <button class="btn dropdown-toggle font-sm color-gray-900 font-medium" id="dropdownSort" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="margin-top: 10px;">@lang('public.sorting_items')</button>
                                                        <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="dropdownSort" style="margin: 0px;">
                                                            <a class="dropdown-item @if(!isset($_GET['sort']) || $_GET['sort'] == 'popularity') active @endif" href="{{ route('front.shop', ['sort' => 'popularity']) }}">@lang('public.popular_products')</a>
                                                            <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'latest') active @endif" href="{{ route('front.shop', ['sort' => 'latest']) }}">@lang('public.latest_products')</a>
                                                            <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'price_asc') active @endif" href="{{ route('front.shop', ['sort' => 'price_asc']) }}">@lang('public.sort_by_price_low_to_high')</a>
                                                            <a class="dropdown-item @if(isset($_GET['sort']) && $_GET['sort'] == 'price_desc') active @endif" href="{{ route('front.shop', ['sort' => 'price_desc']) }}">@lang('public.sort_by_price_high_to_low')</a>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="product-wrapper-grid">
                                <div class="row margin-res">
                                    @foreach ($products as $product)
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
                                                        <h6>{{$product->product_name}}</h6>
                                                    </a>
                                                    <p>{!! \Illuminate\Support\Str::limit(strip_tags($product->product_description), 1500) !!}</p>
                                                    <h4>$ {{number_format($product->product_regular_price,2)}}</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="product-pagination">
                                <div class="theme-paggination-block">
                                    <div class="row">
                                        <div class="col-xl-6 col-md-6 col-sm-12">
                                            <nav aria-label="Page navigation">
                                                <ul class="pagination">
                                                    <!-- Previous Page Link -->
                                                    @if ($products->previousPageUrl())
                                                        <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}" aria-label="@lang('public.previous')">&laquo;</a></li>
                                                    @else
                                                        <li class="page-item disabled"><a class="page-link" aria-hidden="true">&laquo;</a></li>
                                                    @endif

                                                    <!-- Pagination Elements -->
                                                    @for ($i = 1; $i <= $products->lastPage(); $i++)
                                                        <li class="page-item {{ $products->currentPage() === $i ? 'active' : '' }}"><a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a></li>
                                                    @endfor

                                                    <!-- Next Page Link -->
                                                    @if ($products->nextPageUrl())
                                                        <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}" aria-label="@lang('public.next')">&raquo;</a></li>
                                                    @else
                                                        <li class="page-item disabled"><a class="page-link" aria-hidden="true">&raquo;</a></li>
                                                    @endif
                                                </ul>
                                            </nav>
                                        </div>
                                        <div class="col-xl-6 col-md-6 col-sm-12">
                                            <div class="product-search-count-bottom">
                                                <h5>@lang('public.showing_products') {{ $products->firstItem() }}-{{ $products->lastItem() }} @lang('public.of') {{ $products->total() }} @lang('public.results')</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- collection section end -->

@endsection
