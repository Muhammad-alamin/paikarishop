<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Attributes;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPriceRange;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Product::with(['attributes', 'priceRanges', 'category', 'subCategory'])->where('vendor_id',auth()->user()->id)->get();

        return view('seller.product.index', compact('products'));
    }

    public function details($id){

        $d_id = decrypt($id);
        $product = Product::with(['attributes', 'priceRanges', 'category', 'user', 'subCategory'])->where('id',$d_id)->first();

        return view('seller.product.details', compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
        $data['categories'] = Category::all();
        $data ['users'] = User::all();
        return view('seller.product.create',$data);
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

     private function getAllCountries() {
        return[
            "all",
            "Afghanistan",
            "Albania",
            "Algeria",
            "Andorra",
            "Angola",
            "Anguilla",
            "Antarctica",
            "Antigua and Barbuda",
            "Argentina",
            "Armenia",
            "Aruba",
            "Australia",
            "Austria",
            "Azerbaijan",
            "Bahamas",
            "Bahrain",
            "Bangladesh",
            "Barbados",
            "Belarus",
            "Belgium",
            "Belize",
            "Benin",
            "Bermuda",
            "Bhutan",
            "Bolivia",
            "Bosnia and Herzegovina",
            "Botswana",
            "Bouvet Island",
            "Brazil",
            "British Indian Ocean Territory",
            "Brunei Darussalam",
            "Bulgaria",
            "Burkina Faso",
            "Burundi",
            "Cabo Verde",
            "Cambodia",
            "Cameroon",
            "Canada",
            "Cayman Islands",
            "Central African Republic",
            "Chad",
            "Chile",
            "China",
            "Christmas Island",
            "Cocos (Keeling) Islands",
            "Colombia",
            "Comoros",
            "Congo",
            "Congo, Democratic Republic of the",
            "Cook Islands",
            "Costa Rica",
            "Côte d'Ivoire",
            "Croatia",
            "Cuba",
            "Cyprus",
            "Czech Republic",
            "Denmark",
            "Djibouti",
            "Dominica",
            "Dominican Republic",
            "Ecuador",
            "Egypt",
            "El Salvador",
            "Equatorial Guinea",
            "Eritrea",
            "Estonia",
            "Eswatini",
            "Ethiopia",
            "Falkland Islands (Malvinas)",
            "Faroe Islands",
            "Fiji",
            "Finland",
            "France",
            "French Guiana",
            "French Polynesia",
            "French Southern Territories",
            "Gabon",
            "Gambia",
            "Georgia",
            "Germany",
            "Ghana",
            "Gibraltar",
            "Greece",
            "Greenland",
            "Grenada",
            "Guadeloupe",
            "Guam",
            "Guatemala",
            "Guernsey",
            "Guinea",
            "Guinea-Bissau",
            "Guyana",
            "Haiti",
            "Heard Island and McDonald Islands",
            "Holy See",
            "Honduras",
            "Hong Kong",
            "Hungary",
            "Iceland",
            "India",
            "Indonesia",
            "Iran, Islamic Republic of",
            "Iraq",
            "Ireland",
            "Isle of Man",
            "Israel",
            "Italy",
            "Jamaica",
            "Japan",
            "Jersey",
            "Jordan",
            "Kazakhstan",
            "Kenya",
            "Kiribati",
            "Korea, Democratic People's Republic of",
            "Korea, Republic of",
            "Kuwait",
            "Kyrgyzstan",
            "Lao People's Democratic Republic",
            "Latvia",
            "Lebanon",
            "Lesotho",
            "Liberia",
            "Libya",
            "Liechtenstein",
            "Lithuania",
            "Luxembourg",
            "Macao",
            "Madagascar",
            "Malawi",
            "Malaysia",
            "Maldives",
            "Mali",
            "Malta",
            "Marshall Islands",
            "Martinique",
            "Mauritania",
            "Mauritius",
            "Mayotte",
            "Mexico",
            "Micronesia, Federated States of",
            "Moldova, Republic of",
            "Monaco",
            "Mongolia",
            "Montenegro",
            "Montserrat",
            "Morocco",
            "Mozambique",
            "Myanmar",
            "Namibia",
            "Nauru",
            "Nepal",
            "Netherlands",
            "New Caledonia",
            "New Zealand",
            "Nicaragua",
            "Niger",
            "Nigeria",
            "Niue",
            "Norfolk Island",
            "North Macedonia",
            "Northern Mariana Islands",
            "Norway",
            "Oman",
            "Pakistan",
            "Palau",
            "Palestine, State of",
            "Panama",
            "Papua New Guinea",
            "Paraguay",
            "Peru",
            "Philippines",
            "Pitcairn",
            "Poland",
            "Portugal",
            "Puerto Rico",
            "Qatar",
            "Réunion",
            "Romania",
            "Russian Federation",
            "Rwanda",
            "Saint Barthélemy",
            "Saint Helena, Ascension and Tristan da Cunha",
            "Saint Kitts and Nevis",
            "Saint Lucia",
            "Saint Martin (French part)",
            "Saint Pierre and Miquelon",
            "Saint Vincent and the Grenadines",
            "Samoa",
            "San Marino",
            "Sao Tome and Principe",
            "Saudi Arabia",
            "Senegal",
            "Serbia",
            "Seychelles",
            "Sierra Leone",
            "Singapore",
            "Sint Maarten (Dutch part)",
            "Slovakia",
            "Slovenia",
            "Solomon Islands",
            "Somalia",
            "South Africa",
            "South Georgia and the South Sandwich Islands",
            "South Sudan",
            "Spain",
            "Sri Lanka",
            "Sudan",
            "Suriname",
            "Svalbard and Jan Mayen",
            "Sweden",
            "Switzerland",
            "Syrian Arab Republic",
            "Taiwan, Province of China",
            "Tajikistan",
            "Tanzania, United Republic of",
            "Thailand",
            "Timor-Leste",
            "Togo",
            "Tokelau",
            "Tonga",
            "Trinidad and Tobago",
            "Tunisia",
            "Turkey",
            "Turkmenistan",
            "Turks and Caicos Islands",
            "Tuvalu",
            "Uganda",
            "Ukraine",
            "United Arab Emirates",
            "United Kingdom",
            "United States",
            "Uruguay",
            "Uzbekistan",
            "Vanuatu",
            "Venezuela, Bolivarian Republic of",
            "Viet Nam",
            "Virgin Islands, British",
            "Virgin Islands, U.S.",
            "Wallis and Futuna",
            "Western Sahara",
            "Yemen",
            "Zambia",
            "Zimbabwe"
        ];
    }

    // Function to get all Arab countries
    public function getAllArabCountries() {
        $arabCountries = [
            "Algeria", "Bahrain", "Comoros", "Djibouti", "Egypt", "Iraq", "Jordan",
            "Kuwait", "Lebanon", "Libya", "Mauritania", "Morocco", "Oman", "Palestine",
            "Qatar", "Saudi Arabia", "Somalia", "Sudan", "Syria", "Tunisia", "United Arab Emirates", "Yemen"
        ];

        return $arabCountries;
    }

    // Function to get all Asian countries
    public function getAllAsianCountries() {
        $asianCountries = [
            "Afghanistan", "Armenia", "Azerbaijan", "Bahrain", "Bangladesh", "Bhutan",
            "Brunei", "Cambodia", "China", "Cyprus", "Georgia", "India", "Indonesia",
            "Iran", "Iraq", "Israel", "Japan", "Jordan", "Kazakhstan", "Kuwait", "Kyrgyzstan",
            "Laos", "Lebanon", "Malaysia", "Maldives", "Mongolia", "Myanmar", "Nepal", "North Korea",
            "Oman", "Pakistan", "Palestine", "Philippines", "Qatar", "Russia", "Saudi Arabia", "Singapore",
            "South Korea", "Sri Lanka", "Syria", "Taiwan", "Tajikistan", "Thailand", "Timor-Leste",
            "Turkey", "Turkmenistan", "United Arab Emirates", "Uzbekistan", "Vietnam", "Yemen"
        ];

        return $asianCountries;
    }

    // Function to get all European countries
    public function getAllEuropeanCountries() {
        $europeanCountries = [
            "Albania", "Andorra", "Austria", "Belarus", "Belgium", "Bosnia and Herzegovina", "Bulgaria",
            "Croatia", "Cyprus", "Czech Republic", "Denmark", "Estonia", "Finland", "France", "Germany",
            "Greece", "Hungary", "Iceland", "Ireland", "Italy", "Kosovo", "Latvia", "Liechtenstein",
            "Lithuania", "Luxembourg", "Malta", "Moldova", "Monaco", "Montenegro", "Netherlands",
            "North Macedonia", "Norway", "Poland", "Portugal", "Romania", "Russia", "San Marino", "Serbia",
            "Slovakia", "Slovenia", "Spain", "Sweden", "Switzerland", "Ukraine", "United Kingdom", "Vatican City"
        ];

        return $europeanCountries;
    }

    // Function to get all American countries
    public function getAllAmericanCountries() {
        $americanCountries = [
            "Antigua and Barbuda", "Argentina", "Bahamas", "Barbados", "Belize", "Bolivia", "Brazil",
            "Canada", "Chile", "Colombia", "Costa Rica", "Cuba", "Dominica", "Dominican Republic",
            "Ecuador", "El Salvador", "Grenada", "Guatemala", "Guyana", "Haiti", "Honduras", "Jamaica",
            "Mexico", "Nicaragua", "Panama", "Paraguay", "Peru", "Saint Kitts and Nevis", "Saint Lucia",
            "Saint Vincent and the Grenadines", "Suriname", "Trinidad and Tobago", "United States", "Uruguay", "Venezuela"
        ];

        return $americanCountries;
    }


    public function store(Request $request)
    {


        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.products.index');
        }
        else
        {
            $request->validate([
                'category_id' => 'required',
                // 'parent_sub_cat' => 'required',
                'product_name' => 'required',
                'product_image' => 'mimes:jpeg,png,webp,svg',
                'thumbnail_image' => 'mimes:jpeg,png,webp,svg',
                'product_regular_price' => 'required',
                'stock' => 'required',
                'product_status' => 'required',
                'product_country' => 'required',
//            'video' => 'mimes:mp4,ogx,oga,ogv,ogg,webm',
            ]);

            $data =  new Product();

            // Get the selected countries from the request
            $selectedCountries = (array) $request->input('countries');
            // If "All Over the World" is selected, replace it with all country names
            if (($key = array_search('all', $selectedCountries)) !== false) {

                $allCountries = $this->getAllCountries(); // Replace this with your function to get all country names

                unset($selectedCountries[$key]);
                $selectedCountries = array_merge($selectedCountries, $allCountries);
            }

            // Define an array to hold functions for each option
            $optionFunctions = [
                'all_over_arabs' => 'getAllArabCountries',
                'all_over_asia' => 'getAllAsianCountries',
                'all_over_europe' => 'getAllEuropeanCountries',
                'all_over_america' => 'getAllAmericanCountries'
            ];

            // Initialize an empty array to store merged countries
            $mergedCountries = [];

            // Iterate over each selected option
            foreach ($selectedCountries as $selectedOption) {
                // Check if the selected option exists in the $optionFunctions array
                if (array_key_exists($selectedOption, $optionFunctions)) {
                    // Retrieve the function name corresponding to the selected option
                    $functionName = $optionFunctions[$selectedOption];

                    // Call the function dynamically to get countries for the selected option
                    $countriesToAdd = $this->$functionName(); // Example: $this->getAllArabCountries()

                    // Merge the countries with the mergedCountries array
                    $mergedCountries = array_merge($mergedCountries, $countriesToAdd);
                }
            }

            // Merge the mergedCountries array with the selected countries array
            $selectedCountries = array_merge($selectedCountries, $mergedCountries);

            // // Remove options like "all_over_asia" and "all_over_america"
            // $selectedCountries = array_filter($selectedCountries, function ($value) {
            //     return !in_array($value, ['all_over_asia', 'all_over_america', 'all_over_europe', 'all_over_arabs']);
            // });

            // Remove duplicates from the selected countries array
            $selectedCountries = array_unique($selectedCountries);

            // Reindex the array numerically
            $selectedCountries = array_values($selectedCountries);

            // Encode the selected countries array to JSON and assign it to the deliver_to_countries property
            $data->deliver_to_countries = json_encode($selectedCountries);


            $data->category_id = $request->category_id;
            $data->sub_category_id = $request->parent_sub_cat;
            $data->vendor_id = auth()->user()->id;
            $data->product_name = $request->product_name;
            $data->product_name_arabic = $request->product_name_arabic;
            $data->product_country = $request->product_country;
            $data->product_description = $request->product_description;
            $data->product_description_arabic = $request->product_description_arabic;
            $data->sku = $request->sku;
            $data->product_code = $request->product_code;
            // $data->product_buying_date = $request->product_buying_date;
            $data->product_regular_price = $request->product_regular_price;
            $data->product_form = $request->product_form;
            $data->stock = $request->stock;
            $data->order_min_quantity = $request->order_min_quantity;
            $data->product_status = $request->product_status;
            // Set SEO attributes
            $data->seo_title = $request->seo_title;
            $data->seo_description = $request->seo_description;
            // Handle keywords if stored as an array
            if ($request->has('seo_keywords')) {
                $seoKeywords = json_encode($request->seo_keywords);
                $data->seo_keywords = $seoKeywords;
            }

            if ($request->has('featured_product'))
            {
                $data->featured_products = $request->featured_product;
            }
            if ($request->has('best_selling'))
            {
                $data->best_selling_products = $request->best_selling;
            }
            if ($request->has('popular_product'))
            {
                $data->popular_products = $request->popular_product;
            }

            $data->created_at = \Carbon\Carbon::now()->toDateTimeString();

            $getProduct=[];
            if($request->hasFile('images'))
            {
                $products = $request->file('images');

                foreach ( $products as $eachProduct) {
                    $path = 'images/products/';
                    $file_name = rand(0000,9999).'-'.$eachProduct->getClientOriginalName();
                    $eachProduct->move($path,$file_name);
                    //Image::make($eachProduct)->resize(500,370)->save($path.$file_name);

                    $getProduct[] = $file_name;

                }

                $singleProduct = json_encode($getProduct);

                $data->product_image = $singleProduct;

            }
            if ($request->hasFile('thumbnail_image')){

                $path = 'images/products/';
                $img = $request->file('thumbnail_image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);
                // Image::make($img)->resize(700, 650)->save(public_path('images/products/').$file_name);
//            $img->move($path,$file_name);


                $data->product_thumbnail_image = $file_name;

            }
            if ($request->hasFile('video')){

                $path = 'images/products/video/';
                $img = $request->file('video');
                $file_name = $img->getClientOriginalName();
                $img->move($path,$file_name);


                $data->video = $file_name;

            }

            $data->Save();

                $d = $request->all();
                foreach ($d['product_sku'] as $key=>$val){
                    if(!empty($val)){

                        $attribute = new Attributes();
                        $attribute->product_id = $data->id;
                        $attribute->attributes_sku = $val;
                        $attribute->attributes_colour = $d['product_colour'][$key];
                        $attribute->attributes_size = $d['product_size'][$key];
                        $attribute->attributes_price = $d['product_price'][$key];
                        $attribute->attributes_stock = $d['product_stock'][$key];

                        // Check if image is uploaded for this attribute
                        if ($request->hasFile('attributes_image') && isset($d['attributes_image'][$key])) {
                            $path = 'images/attributes/images';
                            $file = $request->file('attributes_image')[$key];

                            if ($file->isValid()) {
                                $file_name = rand(0000, 9999) . '-' . $file->getClientOriginalName();
                                $file->move($path, $file_name);

                                // Update the image field
                                $attribute->attributes_image = $file_name;
                            } else {
                                // Handle invalid file
                                // Maybe log an error or return a response to the user
                            }
                        }
                        $attribute->save();
                    }
                }

                foreach ($d['price_range'] as $key=>$val){
                    if(!empty($val)){

                        $PriceRange = new ProductPriceRange();
                        $PriceRange->product_id = $data->id;
                        $PriceRange->selector_range = $d['selector_range'][$key];
                        $PriceRange->min_quantity_range = $d['min_quantity_range'][$key];
                        $PriceRange->max_quantity_range = $d['max_quantity_range'][$key];
                        $PriceRange->price_range = $val;
                        $PriceRange->save();
                    }
                }

            session()->flash('success', 'Product Created Successfully');
            return redirect()->route('seller.products.index');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function edit($id)
    {
        $d_id = decrypt($id);
        $product = Product::with(['attributes', 'priceRanges', 'subCategory'])->findOrFail($d_id);

        // Decode the JSON string into an array
        $deliverToCountries = json_decode($product->deliver_to_countries);

        $categories = Category::all();
        return view('seller.product.edit', compact('product', 'categories', 'deliverToCountries'));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // dd($request);
        $d_id = decrypt($id);

        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('seller.products.index');
        }
        else
        {
            $request->validate([
                'category_id' => 'required',
                // 'parent_sub_cat' => 'required',
                'product_name' => 'required',
                'product_image' => 'mimes:jpeg,png,webp,svg',
                'thumbnail_image' => 'mimes:jpeg,png,webp,svg',
                'product_regular_price' => 'required',
                'stock' => 'required',
                'product_status' => 'required',
                'product_country' => 'required',

//            'video' => 'mimes:mp4,ogx,oga,ogv,ogg,webm',
            ]);

            $data = Product::find($d_id);

            // Get the selected countries from the request
            $selectedCountries = (array) $request->input('countries');
            // If "All Over the World" is selected, replace it with all country names
            if (($key = array_search('all', $selectedCountries)) !== false) {

                $allCountries = $this->getAllCountries(); // Replace this with your function to get all country names

                unset($selectedCountries[$key]);
                $selectedCountries = array_merge($selectedCountries, $allCountries);
            }

            // Define an array to hold functions for each option
            $optionFunctions = [
                'all_over_arabs' => 'getAllArabCountries',
                'all_over_asia' => 'getAllAsianCountries',
                'all_over_europe' => 'getAllEuropeanCountries',
                'all_over_america' => 'getAllAmericanCountries'
            ];

            // Initialize an empty array to store merged countries
            $mergedCountries = [];

            // Iterate over each selected option
            foreach ($selectedCountries as $selectedOption) {
                // Check if the selected option exists in the $optionFunctions array
                if (array_key_exists($selectedOption, $optionFunctions)) {
                    // Retrieve the function name corresponding to the selected option
                    $functionName = $optionFunctions[$selectedOption];

                    // Call the function dynamically to get countries for the selected option
                    $countriesToAdd = $this->$functionName(); // Example: $this->getAllArabCountries()

                    // Merge the countries with the mergedCountries array
                    $mergedCountries = array_merge($mergedCountries, $countriesToAdd);
                }
            }

            // Merge the mergedCountries array with the selected countries array
            $selectedCountries = array_merge($selectedCountries, $mergedCountries);

            // // Remove options like "all_over_asia" and "all_over_america"
            // $selectedCountries = array_filter($selectedCountries, function ($value) {
            //     return !in_array($value, ['all_over_asia', 'all_over_america', 'all_over_europe', 'all_over_arabs']);
            // });

            // Remove duplicates from the selected countries array
            $selectedCountries = array_unique($selectedCountries);

            // Reindex the array numerically
            $selectedCountries = array_values($selectedCountries);

            // Encode the selected countries array to JSON and assign it to the deliver_to_countries property
            $data->deliver_to_countries = json_encode($selectedCountries);

            $data->category_id = $request->category_id;
            $data->sub_category_id = $request->parent_sub_cat;
            $data->vendor_id = auth()->user()->id;
            $data->product_name = $request->product_name;
            $data->product_description = $request->product_description;
            $data->product_name_arabic = $request->product_name_arabic;
            $data->product_country = $request->product_country;
            $data->product_description_arabic = $request->product_description_arabic;
            $data->sku = $request->sku;
            $data->product_code = $request->product_code;
            // $data->product_buying_date = $request->product_buying_date;
            $data->product_regular_price = $request->product_regular_price;
            $data->product_form = $request->product_form;
            $data->stock = $request->stock;
            $data->order_min_quantity = $request->order_min_quantity;
            $data->product_status = $request->product_status;

            // Update SEO attributes
            $data->seo_title = $request->seo_title;
            $data->seo_description = $request->seo_description;
            // Handle keywords if stored as an array
            if ($request->has('seo_keywords')) {
                $seoKeywords = json_encode($request->seo_keywords);
                $data->seo_keywords = $seoKeywords;
            } else {
                $data->seo_keywords = null; // Set to null if not provided
            }

            if ($request->has('featured_product'))
            {
                $data->featured_products = $request->featured_product;
            }
            if ($request->has('best_selling'))
            {
                $data->best_selling_products = $request->best_selling;
            }
            if ($request->has('popular_product'))
            {
                $data->popular_products = $request->popular_product;
            }

            $data->created_at = \Carbon\Carbon::now()->toDateTimeString();

            $getProduct=[];
            if($request->hasFile('images'))
            {
                $products = $request->file('images');

                foreach ( $products as $eachProduct) {
                    $path = 'images/products/';
                    $file_name = rand(0000,9999).'-'.$eachProduct->getClientOriginalName();
                    $eachProduct->move($path,$file_name);
                    //Image::make($eachProduct)->resize(500,370)->save($path.$file_name);

                    $getProduct[] = $file_name;

                }

                $images = json_decode($data->product_image);
                $path = 'images/products/';
                foreach ($images as $eachImage){
                    unlink($path . $eachImage);
                }

                $singleProduct = json_encode($getProduct);

                $data->product_image = $singleProduct;

            }
            if ($request->hasFile('thumbnail_image')){

                $path = 'images/products/';
                $img = $request->file('thumbnail_image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);

                if ($data->product_thumbnail_image != null && file_exists($data->product_thumbnail_image)){
                    unlink($data->product_thumbnail_image);
                }

                $data->product_thumbnail_image = $file_name;

            }
            if ($request->hasFile('video')){

                $path = 'images/products/video/';
                $img = $request->file('video');
                $file_name = $img->getClientOriginalName();
                $img->move($path,$file_name);


                $data->video = $file_name;

            }

            $data->Save();

            $d = $request->all();
            if(isset($d['product_sku'])){
                $attributes = Attributes::where('product_id', $d_id)->get();

                foreach ($d['product_sku'] as $key => $skuData) {
                    if (!empty($skuData)) {
                        if (isset($attributes[$key])) {
                            $sku = $attributes[$key];
                        } else {
                            $sku = new Attributes();
                            $sku->product_id = $d_id;
                        }

                        $sku->attributes_sku = $d['product_sku'][$key];
                        $sku->attributes_colour = $d['product_colour'][$key];
                        $sku->attributes_size = $d['product_size'][$key];
                        $sku->attributes_price = $d['product_price'][$key];
                        $sku->attributes_stock = $d['product_stock'][$key];

                        // Check if image is uploaded for this attribute
                        if ($request->hasFile('attributes_image') && isset($d['attributes_image'][$key])) {
                            $path = 'images/attributes/images';
                            $file = $request->file('attributes_image')[$key];

                            if ($file->isValid()) {
                                $file_name = rand(0000, 9999) . '-' . $file->getClientOriginalName();
                                $file->move($path, $file_name);

                                // Delete old image if exists
                                if ($sku->attributes_image) {
                                    $oldImagePath = public_path($path . '/' . $sku->attributes_image);
                                    if (file_exists($oldImagePath)) {
                                        unlink($oldImagePath);
                                    }
                                }

                                // Update the image field
                                $sku->attributes_image = $file_name;
                            } else {
                                // Handle invalid file
                                // Maybe log an error or return a response to the user
                            }
                        }

                        $sku->save();
                    }
                }
            }


           // Update product price ranges
            $priceRanges = ProductPriceRange::where('product_id', $d_id)->get();

            if(!empty($request->price_range))
            {

                foreach ($request->price_range as $key => $price) {

                        $priceRange = $priceRanges->get($key, new ProductPriceRange());
                        $priceRange->product_id = $d_id;
                        $priceRange->selector_range = $request->selector_range[$key] ?? null;
                        $priceRange->min_quantity_range = $request->min_quantity_range[$key] ?? null;
                        $priceRange->max_quantity_range = $request->max_quantity_range[$key] ?? null;
                        $priceRange->price_range = $price;
                        $priceRange->save();

                    // // Skip empty price ranges
                    // if ($price !== null) {
                    //     $priceRange = $priceRanges->get($key, new ProductPriceRange());
                    //     $priceRange->product_id = $d_id;
                    //     $priceRange->selector_range = $request->selector_range[$key] ?? null;
                    //     $priceRange->min_quantity_range = $request->min_quantity_range[$key] ?? null;
                    //     $priceRange->max_quantity_range = $request->max_quantity_range[$key] ?? null;
                    //     $priceRange->price_range = $price;
                    //     $priceRange->save();
                    // }
                }
            }

            session()->flash('success', 'Product Updated Successfully');
            return redirect()->route('seller.products.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {


    }

    public function delete($id){
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('seller.products.index');
        }
        else
        {
            $d_id = decrypt($id);
            $product = Product::find($d_id);
                $images = json_decode($product->product_image);
                $path = 'images/products/';

                // foreach ($images as $eachImage) {
                //     unlink($path . $eachImage);
                // }
                Product::destroy($d_id);
                session()->flash('success', 'Product Deleted Successfully');
                return redirect()->route('seller.products.index');
        }

    }

    public function productList(){
        $data ['products'] = DB::table('products')
            ->join('categories','products.category_id', 'categories.id')
            ->join('users','products.user_id', 'users.id')
            ->join('brands','products.brand_id', 'brands.id')
            ->select('categories.category_name','users.name','brands.brand_name','products.*')
            ->orderBy('products.id','DESC')
            ->get();
        return view('seller.stock.product',$data);
    }

    public function stockEdit($id){
        $product_id = Crypt::decryptString($id);
        $data['product']= Product::find($product_id);
        return view('seller.stock.edit',$data);
    }

    public function stockUpdate(Request $request, $id){
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('seller.stock.product');
        }
        else
        {
            $request->validate([
                'product_quantity' => 'required',
            ]);
            $product_id = Crypt::decryptString($id);
            $product = Product::find($product_id);

            $product->product_quantity = $request->product_quantity;
            $product->save();
            session()->flash('success', 'Stock Updated Successfully');
            return redirect()->route('seller.stock.product');
        }
    }
}
