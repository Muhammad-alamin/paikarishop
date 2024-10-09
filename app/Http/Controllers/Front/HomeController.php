<?php

namespace App\Http\Controllers\Front;

use Stripe\Stripe;
use App\Models\Rfq;
use App\Models\User;
use App\Models\Order;
use App\Models\BidRfq;
use App\Models\Slider;
use App\Models\Product;
use App\Models\Category;
use App\Models\Wishlist;
use App\Models\ContactUs;
use App\Models\Attributes;
use App\Models\VendoRating;
use App\Models\OrderRequest;
use App\Models\VendorProfit;
use Illuminate\Http\Request;
use App\Models\FooterContent;
use App\Mail\OrderNotification;
use App\Models\BrandCommission;
use App\Mail\ReceiveContactInfo;
use App\Models\ParentSubCategory;
use Illuminate\Support\Facades\DB;
use App\Mail\RfqSellerNotification;
use App\Http\Controllers\Controller;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderNotificationVendor;
use App\Models\Cart;
use App\Models\TradeAssuranceContent;
use Illuminate\Support\Facades\Session;


class HomeController extends Controller
{
    public function index(){
        $data['categories'] = Category::all();
        $data['subCategories'] = ParentSubCategory::all();
        $data['sliders'] = Slider::all();
        $data['vendors'] = User::where('role_as','vendor')->get();
        $data['featured_vendors'] = User::where('role_as','vendor')->where('featured_vendor',1)->get();

        $selectedCountry = session()->get('selected_country'); // Get the selected country from the session


        // Fetch products based on the selected country
        $featured_products = Product::with(['attributes', 'priceRanges', 'category', 'subCategory'])
                                    ->where('featured_products', 1)
                                    ->whereJsonContains('deliver_to_countries', $selectedCountry)
                                    ->limit(4)
                                    ->get();

        $best_selling_products = Product::with(['attributes', 'priceRanges', 'category', 'subCategory'])
                                        ->where('best_selling_products', 1)
                                        ->whereJsonContains('deliver_to_countries', $selectedCountry)
                                        ->limit(4)
                                        ->get();

        $popular_products = Product::with(['attributes', 'priceRanges', 'category', 'subCategory'])
                                    ->where('popular_products', 1)
                                    ->whereJsonContains('deliver_to_countries', $selectedCountry)
                                    ->limit(4)
                                    ->get();


        $products = Product::with(['attributes', 'priceRanges', 'category', 'subCategory'])->get();

        return view("front.home",$data, compact('products', 'featured_products', 'best_selling_products', 'popular_products'));
    }


    public function vendorDetails($id)
    {
        $d_id = decrypt($id);
        $vendor = User::find($d_id);

        $query = Product::with(['attributes', 'priceRanges', 'category', 'subCategory'])
            ->where('vendor_id', $vendor->id);

        // Check if a sorting parameter is provided
        if (request()->has('sort')) {
            switch (request('sort')) {
                case 'popularity':
                    $query->orderBy('popular_products', 'desc');
                    break;
                case 'latest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'price_asc':
                    $query->orderBy('product_regular_price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('product_regular_price', 'desc');
                    break;
                // Add additional cases for other sorting options
            }
        }

        $totalProducts = $query->count(); // Count the total number of products

        $flag = Product::where('vendor_id', $vendor->id)->first();

        $data['products'] = $query->paginate(15);

        return view("front.vendorDetails", $data, compact('vendor','flag','totalProducts'));
    }

    public function vendorReview($id)
    {
        $d_id = decrypt($id);
        $vendor = User::find($d_id);

        $query = Product::with(['attributes', 'priceRanges', 'category', 'subCategory'])
            ->where('vendor_id', $vendor->id);

        // Check if a sorting parameter is provided
        if (request()->has('sort')) {
            switch (request('sort')) {
                case 'popularity':
                    $query->orderBy('popular_products', 'desc');
                    break;
                case 'latest':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'price_asc':
                    $query->orderBy('product_regular_price', 'asc');
                    break;
                case 'price_desc':
                    $query->orderBy('product_regular_price', 'desc');
                    break;
                // Add additional cases for other sorting options
            }
        }

        $totalProducts = $query->count(); // Count the total number of products

        $data['products'] = $query->paginate(15);

        //rating display
        $data['ratings'] = VendoRating::with('users')
            ->where('vendor_id',$d_id)->orderBy('id','DESC')
            ->limit(6)->get();

        //All-rating display with modal
        $data['AllRatings'] = VendoRating::with('users')
            ->where('vendor_id',$d_id)->orderBy('id','DESC')
            ->get();
        //get avarage rating of product

        $ratingSum = VendoRating::where('vendor_id',$d_id)->sum('rating');
        $ratingCount = VendoRating::where('vendor_id',$d_id)->count();

        if ($ratingCount>0){
            $avarageRating = round($ratingSum/$ratingCount,2);
            $avarageStarRating = round($ratingSum/$ratingCount);
        }else{
            $avarageRating = 0;
            $avarageStarRating = 0;
        }

        return view("front.vendorReview", $data, compact('vendor', 'totalProducts','avarageStarRating','avarageRating','ratingCount'));
    }


    public function allVendors(Request $request){
        $categories = Category::orderBy('id', 'desc')->get();

        $query = User::orderByDesc('platinum_vendor')
            ->orderByDesc('verified_vendor')
            ->orderBy('id', 'desc')
            ->when($request->sort === 'platinum', function ($query) {
                $query->where('platinum_vendor', 1);
            })
            ->when($request->sort === 'verified', function ($query) {
                $query->where('verified_vendor', 1);
            })
            ->where('role_as', 'vendor');

        // Check if supplierFilter is set in the request
        if ($request->filled('supplierFilter')) {
            $query->whereIn('id', $request->input('supplierFilter'));
        }

        $vendorsCount = $query->count();
        $vendors = $query->paginate(12);
        $supplier = User::where('role_as', 'vendor')->orderBy('id', 'desc')->get();

        return view('front.vendors')
            ->with('vendors', $vendors)
            ->with('vendorsCount', $vendorsCount)
            ->with('categories', $categories)
            ->with('supplier', $supplier);
    }


    public function vendorsByCategory(Request $request, $categoryId){
        $d_id = decrypt($categoryId);
        $supplier =  User::where('role_as' ,'=' ,'vendor')->orderBy('id', 'desc')->get();
        $categories = Category::orderBy('id', 'desc')->get();

        $sort = $request->query('sort', 'default'); // default can be a placeholder for no specific sorting

        $vendorsQuery = User::join('products', 'users.id', '=', 'products.vendor_id')
                            ->where('products.category_id', $d_id);

        if ($sort === 'platinum') {
            $vendorsQuery->where('users.platinum_vendor', 1);
        } elseif ($sort === 'verified') {
            $vendorsQuery->where('users.verified_vendor', 1);
        }

        // Specify the columns by which the results should be distinct
        $vendorsQuery->select('users.*')->distinct();

        $perPage = 12; // Adjust this based on your needs

        // Paginate the results
        $vendors = $vendorsQuery->orderBy('users.id', 'desc')->paginate($perPage);
        $vendorsCount = $vendors->count();
        return view('front.vendors', compact('vendors', 'categories','supplier','vendorsCount'));
    }


    public function updateWishlist(Request $request){
        if ($request->ajax()){
            $data = $request->all();
//            echo "<pre>";print_r($data);die;
          $countWishlist = Wishlist::where(['user_id'=> Auth::user()->id, 'w_product_id' => $data['product_id']])->count();
            if ($countWishlist == 0 ){
                //Add product in Wishlist
                $wishList = new Wishlist();
                $wishList->user_id = Auth::user()->id;
                $wishList->w_product_id = $data['product_id'];
                $wishList->save();
                return response()->json(['status'=>true,'action'=>'add']);
            }
            else{
                //delete product in Wishlist
                $wishList = Wishlist::where(['user_id'=> Auth::user()->id,'w_product_id'=> $data['product_id']])
                    ->delete();
                return response()->json(['status'=>true,'action'=>'remove']);
            }
        }

    }
    public function fetch_all_product(Request $request) {
        $query = Product::query();

        // Check if the country filter is provided by the user
        if ($request->has('countryFilter')) {
            $countryFilters = $request->countryFilter;
            $query->whereIn('product_country', $countryFilters);
        } else {
            // If country filter is not provided by the user, use the selected country from session
            $selectedCountry = session()->get('selected_country');

            if ($selectedCountry) {
                // Modify the query to check if the selected country is in the deliver_to_countries column
                $product = $query->whereJsonContains('deliver_to_countries', $selectedCountry);

            }
        }

        // Apply other filters (sorting, brand filter, price range) here...

        if ($request->has('sort')) {
            if ($request->sort == 'price_asc') {
                $query->orderBy('product_regular_price', 'asc');
            } elseif ($request->sort == 'price_desc') {
                $query->orderBy('product_regular_price', 'desc');
            } elseif ($request->sort == 'latest') {
                $query->orderBy('created_at', 'desc');
            }
        }

        if ($request->has('brandFilter')) {
            $brandFilters = $request->brandFilter;
            $query->whereIn('vendor_id', $brandFilters);
        }

        if ($request->has('min_price') && $request->has('max_price')) {
            $minPrice = $request->min_price;
            $maxPrice = $request->max_price;
            $query->whereBetween('product_regular_price', [$minPrice, $maxPrice]);
        }

        // Paginate the results
        $products = $query->paginate(12);


        // Get categories and brands
        $categories = Category::orderBy('id', 'desc')->get();
        $brand = User::where('role_as', 'vendor')->orderBy('id', 'desc')->get();

        return view('front.product', compact('products', 'categories', 'brand'));
    }

    public function filterProducts(Request $request)
{
    // Get the category ID from the request
    $categoryId = $request->input('category_id');

    // Get the min and max price from the request
    $minPrice = $request->input('min_price');
    $maxPrice = $request->input('max_price');

    // Get the brand filters from the request
    $brandFilters = $request->input('brand_ids');

    // Get the country filters from the request
    $countryFilters = $request->input('countryFilter');

    // Query to fetch products
    $query = Product::query();

    // Filter by category if category ID is provided
    if ($categoryId) {
        $query->where('category_id', $categoryId);
    }

    // Filter by price range if min and max price are provided
    if ($minPrice && $maxPrice) {
        $query->whereBetween('product_regular_price', [$minPrice, $maxPrice]);
    }

    // Filter by brand if brand filters are provided
    if ($brandFilters) {
        $query->whereIn('vendor_id', $brandFilters);
    }

    // Filter by country if country filters are provided
    if ($countryFilters) {
        $query->whereIn('product_country', $countryFilters);
    }

    // Fetch filtered products
    $products = $query->get();

    // Return the filtered products as HTML (or JSON if preferred)
    return view('front.product-list', compact('products'));
}

    public function fetch_category_product(Request $request, $categoryName) {
        $query = $this->buildProductQuery($request, $categoryName, null);

        // Execute the query and paginate the results
        $products = $query->paginate(8);

        // Fetch the category by name
        $originalCategoryName = str_replace('-', ' ', $categoryName);
        $category_banner = Category::where('category_name', $originalCategoryName)->first();
        // Get categories and brands
        $categories = Category::orderBy('id', 'desc')->get();
        $brand = User::where('role_as', 'vendor')->orderBy('id', 'desc')->get();

        return view('front.product', compact('products', 'categories', 'brand', 'category_banner'));
    }

    public function fetch_sub_category_product(Request $request, $categoryName, $subCategoryName) {
        $query = $this->buildProductQuery($request, $categoryName, $subCategoryName);

        // Execute the query and paginate the results
        $products = $query->paginate(8);

        // Fetch the category and subcategory by name
        $originalCategoryName = str_replace('-', ' ', $categoryName);
        $category = Category::where('category_name', $originalCategoryName)->first();

        $originalSubCategoryName = str_replace('-', ' ', $subCategoryName);
        $subCategory = ParentSubCategory::where('sub_cat_name', $originalSubCategoryName)
                            ->where('parent_category_id', $category->id)
                            ->first();

        // Get categories and brands
        $categories = Category::orderBy('id', 'desc')->get();
        $brand = User::where('role_as', 'vendor')->orderBy('id', 'desc')->get();

        return view('front.product', compact('products', 'categories', 'brand', 'category', 'subCategory'));
    }


    private function buildProductQuery($request, $categoryName, $subCategoryName) {
        $selectedCountry = session()->get('selected_country');

        // Fetch the category by name
        $originalCategoryName = str_replace('-', ' ', $categoryName);
        $category = Category::where('category_name', $originalCategoryName)->first();

        // Initialize the base query
        $query = Product::where('category_id', $category->id);

        // If sub-category is provided, refine the query
        if ($subCategoryName) {
            // Fetch the sub-category by name
            $subCategory = ParentSubCategory::where('sub_cat_name', str_replace('-', ' ', $subCategoryName))
                ->where('parent_category_id', $category->id)->first();
            $query->where('sub_category_id', $subCategory->id);
        }

        // Apply country filter if provided by the user
        if ($request->has('countryFilter')) {
            $countryFilters = $request->countryFilter;
            $query->whereIn('product_country', $countryFilters);
        } elseif ($selectedCountry) {
            // If country filter is not provided, use the selected country from session
            $query->whereJsonContains('deliver_to_countries', $selectedCountry);
        }

        // Apply other filters (sorting, brand filter, price range) here...

        if ($request->has('sort')) {
            if ($request->sort == 'price_asc') {
                $query->orderBy('product_regular_price', 'asc');
            } elseif ($request->sort == 'price_desc') {
                $query->orderBy('product_regular_price', 'desc');
            } elseif ($request->sort == 'latest') {
                $query->orderBy('created_at', 'desc');
            }
        }

        if ($request->has('brandFilter')) {
            $brandFilters = $request->brandFilter;
            $query->whereIn('vendor_id', $brandFilters);
        }

        if ($request->has('min_price') && $request->has('max_price')) {
            $minPrice = $request->min_price;
            $maxPrice = $request->max_price;
            $query->whereBetween('product_regular_price', [$minPrice, $maxPrice]);
        }

        return $query;

    }



    public function product_search(Request $request){

        $append = [];

//        $products = Product::where('product_name', 'LIKE','%'.$searchingData.'%');
        $products = Product::orderBy('id', 'desc');

        if ($request->product_search != null) {
            $products = $products->where(function($query) use($request) {
                return $query->where('product_name', 'like', '%' . $request->product_search . '%');
            });
            $append['product_search'] = $request->product_search;
        }
//       $searchingData = $request->input('product_search');
       $products = $products->paginate(12)->appends($append);
//        echo "<pre>";print_r($data);die;
        $categories = Category::orderBy('id', 'desc')->get();
        // $services = Category::where('types','=','service')->orderBy('id', 'desc')->get();
        $brand =  User::where('role_as' ,'=' ,'vendor')->orderBy('id', 'desc')->get();
        return view('front.product', compact('products', 'categories', 'brand'));
//        return view('front.product_search.view')->with('products',$products);
    }

// public function search(Request $request){
//     $products = Product::orderBy('id', 'desc');

//     if ($request->has('product_search')) {
//         $products = $products->where('product_name', 'like', '%' . $request->product_search . '%');
//     }

//     $products = $products->get();

//     return view('front.search_results')->with('products', $products);
// }


// public function autocompleteSearch(Request $request)
// {
//     if ($request->ajax()) {
//         $data = DB::table('products')
//             ->select('products.*')
//             ->where('product_name', 'like', '%' . $request->search . '%')
//             ->get();

//         $output = '';
//         if (count($data) > 0) {
//             foreach ($data as $row) {
//                 $d_id = encrypt($row->id);
//                 $output .= '<div class="result-item"><a href="front/product/details/' . $d_id . '" class="man-section tt-suggestion tt-selectable" style="text-align:left!important; color: grey">' . $row->product_name . '</a></div>';
//             }
//         } else {
//             $output = '<div class="result-item">No results found.</div>';
//         }

//         return $output;
//     }
// }

public function autocompleteSearch(Request $request)
    {
        if ($request->ajax()) {
            $searchType = $request->input('searchType');
            $query = $request->input('search');

            if ($searchType === 'product') {
                $data = DB::table('products')
                    ->select('products.*')
                    ->where('product_name', 'like', '%' . $query . '%')
                    ->get();
            } elseif ($searchType === 'vendor') {
                $data = DB::table('users')
                    ->select('users.*')
                    ->where('role_as', 'vendor')
                    ->where('name', 'like', '%' . $query . '%')
                    ->get();
            }

            $output = '';
            if (count($data) > 0) {
                foreach ($data as $row) {
                    $d_id = encrypt($row->id);
                    // Adjust output based on the search type
                    if ($searchType === 'product') {
                        $output .= '<div class="result-item"><a href="front/product/details/' . $d_id . '" class="man-section tt-suggestion tt-selectable" style="text-align:left!important; color: grey">' . $row->product_name . '</a></div>';
                    } elseif ($searchType === 'vendor') {
                        $output .= '<div class="result-item"><a href="vendor-details/' . $d_id . '" class="man-section tt-suggestion tt-selectable" style="text-align:left!important; color: grey">' . $row->name . '</a></div>';
                    }
                }
            } else {
                $output = '<div class="result-item">No results found.</div>';
            }

            return $output;
        }
    }



    public function orderRequest()
    {
        $data ['orderRequests'] =  OrderRequest::with(['category', 'subCategory', 'user','products'])
        ->where('customer_id', auth()->user()->id)->get();
        return view('front.customer.orderRequest',$data);
    }


    public function seeInvoice($id)
    {
        $d_id = decrypt($id);

        $invoices = OrderRequest::with(['category', 'subCategory', 'user', 'products'])
            ->where('customer_id', auth()->user()->id)->where('id', $d_id)->first();

        $eachProductPrices = json_decode($invoices->each_product_price, true);

        return view('front.customer.invoice', compact('invoices', 'eachProductPrices'));
    }

    public function invoicePrint($id){
        $d_id = decrypt($id);
        $data['invoices'] = Order::with('customer')->where('id', $d_id)->first();
        return view('front.customer.invoicePrint',$data);
    }

    public function cartPayment(Request $request){
        $session_id = Session::get('session_id');
        $catProducts = Cart::with('products')->where(['session_id' => $session_id])->get();
        $sumTotalAmount = $catProducts->sum('total_product_price');

        $orderIds = []; // Array to store order IDs

        foreach($catProducts as $catProduct){
            $vendorPercentage = BrandCommission::where('vendor_id', $catProduct->vendor_id)->first();

            $order = new Order();
            $order->order_id = 'O-' . time();
            $order->category_id = $catProduct->category_id;
            $order->sub_category_id = $catProduct->sub_category_id;
            $order->product_id = $catProduct->product_id;
            $order->vendor_id = $catProduct->vendor_id;
            $order->customer_id = $catProduct->customer_id;
            $order->attribute_id = $catProduct->attribute_id;
            $order->price_range_id = $catProduct->price_range_id;
            $order->product_name = $catProduct->product_name;
            $order->pro_code = $catProduct->pro_code;
            $order->pro_sku = $catProduct->pro_sku;
            $order->shipping_country = $catProduct->shipping_country;
            $order->shipping_negotiate_amount = $catProduct->shipping_negotiate_amount;
            $order->total_product_quantity = $catProduct->total_product_quantity;
            $order->each_product_price = $catProduct->each_product_price;
            $order->total_product_price = $catProduct->total_product_price + $order->shipping_negotiate_amount;

            if(isset($vendorPercentage)){
                $order->bran_commission_percentage = $vendorPercentage->percentage;
                $order->vendor_profit = $catProduct->total_product_price * $vendorPercentage->percentage / 100;
            } else {
                $order->bran_commission_percentage = 0;
                $order->vendor_profit = 0;
            }

            $order->status = 'pending';
            $order->save();

            // Store the order ID
            $orderIds[] = $order->id;
        }

        // Encrypt the order IDs as a single string
        $encryptedOrderIds = encrypt(implode(',', $orderIds));

        // Set your Stripe API key
        Stripe::setApiKey(config('services.stripe.secret'));

        // Calculate the total amount after applying the coupon
        $totalAmountAfterCoupon = $sumTotalAmount;

        // Create a new Stripe Checkout Session
        $session = \Stripe\Checkout\Session::create([
            'shipping_address_collection' => ['allowed_countries' => ['US', 'CA']],
            'metadata' => ['order_ids' => $encryptedOrderIds],
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => ['name' => 'Your Product Amount'],
                        'unit_amount' => $totalAmountAfterCoupon * 100,
                    ],
                    'quantity' => 1,
                ],
            ],
            'mode' => 'payment',
            'success_url' => route('success', ['order' => $encryptedOrderIds]),
            'cancel_url' => route('cancel'),
        ]);

        // Redirect the user to the Stripe Checkout page
        return redirect()->away($session->url);
    }


    public function payNow($id){
        // $d_id = decrypt($id);

        $orderRequest = OrderRequest::with('products')->find($id);
        $vendorPercentage = BrandCommission::where('vendor_id', $orderRequest->vendor_id)->first();
        $jsonString = $orderRequest->total_product_quantity;
        $quantityArray = json_decode($jsonString, true);

        // Summing up the values
        $totalQuantity = array_sum($quantityArray);

        $order = new Order();
        $order->order_id = 'O-' . time();
        $order->order_request_id = $id;
        $order->category_id = $orderRequest->category_id;
        $order->sub_category_id = $orderRequest->sub_category_id; // Assuming the sub_category_id is available in $orderRequest
        $order->product_id = $orderRequest->product_id; // Assuming the product_id is available in $orderRequest
        $order->vendor_id = $orderRequest->vendor_id; // Assuming the vendor_id is available in $orderRequest
        $order->customer_id = $orderRequest->customer_id; // Assuming the customer_id is available in $orderRequest
        $order->attribute_id = $orderRequest->attribute_id; // Assuming the attribute_id is available in $orderRequest
        $order->price_range_id = $orderRequest->price_range_id; // Assuming the price_range_id is available in $orderRequest
        $order->product_name = $orderRequest->product_name; // Assuming the product_name is available in $orderRequest
        $order->pro_code = $orderRequest->pro_code; // Assuming the pro_code is available in $orderRequest
        $order->pro_sku = $orderRequest->pro_sku; // Assuming the pro_sku is available in $orderRequest
        $order->shipping_country = $orderRequest->shipping_country; // Assuming the shipping_country is available in $orderRequest
        $order->shipping_negotiate_amount = $orderRequest->shipping_negotiate_amount; // Assuming the shipping_negotiate_amount is available in $orderRequest
        $order->total_product_quantity = $orderRequest->total_product_quantity; // Assuming the total_product_quantity is available in $orderRequest
        $order->each_product_price = $orderRequest->each_product_price; // Assuming the each_product_price is available in $orderRequest
        $order->total_product_price = $orderRequest->total_product_price + $order->shipping_negotiate_amount; // Assuming the total_product_price is available in $orderRequest
        if(isset($vendorPercentage)){
            $order->bran_commission_percentage = $vendorPercentage->percentage;
            $order->vendor_profit = $orderRequest->total_product_price * $vendorPercentage->percentage/100;

        }
        else{
            $order->bran_commission_percentage = 0;
            $order->vendor_profit = 0;

        }
        $order->status = 'pending'; // You may set the status to the desired default value
        $order->save();

        // Set your Stripe API key
        Stripe::setApiKey(config('services.stripe.secret'));
        $encryptedOrderId = encrypt($order->id); // Encrypt the order ID

        $totalProductQuantity = $orderRequest->total_product_quantity;
        $eachProductPrice = $orderRequest->each_product_price;

        $totalQuantityArray = json_decode($totalProductQuantity, true);
        $eachPriceArray = json_decode($eachProductPrice, true);
        $customIdentifiers = array_filter($totalQuantityArray, 'is_string');
        $lineItems = [];


        if(is_array(json_decode($order->product_name))){

            foreach ($totalQuantityArray as $productId => $quantity) {
                // If product ID is null, use the product name as the key
                // $key = $productId ? $productId : $orderRequest->product_name;
                // Assuming product IDs are integers, change this as needed
                $price = $eachPriceArray[$productId] ?? 'N/A';

                // Get the product by ID
                $product = \App\Models\Product::find($productId);

                // Check if the product exists
                $productName = $product ? $product->product_name : 'N/A';

                // Check if it's a custom identifier and fetch its data
                if (is_string($productId) && array_key_exists($productId, $customIdentifiers)) {
                    $productName = $productId;
                }

                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $productName,
                        ],
                        'unit_amount' => $eachPriceArray[$productId] * 100, // Amount in cents
                    ],
                    'quantity' => $quantity,
                ];
            }

        }
        else
        {

        foreach ($totalQuantityArray as $attributeId => $quantity) {
                    $lineItems[] = [
                        'price_data' => [
                            'currency' => 'usd',
                            'product_data' => [
                                'name' => $orderRequest->products->product_name,
                            ],
                            'unit_amount' => $eachPriceArray[$attributeId] * 100, // Amount in cents
                        ],
                        'quantity' => $quantity,
                    ];
                }

        }

        // Continuing from the previous snippet
        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'shipping_address_collection' => ['allowed_countries' => ['US', 'CA']],
            'shipping_options' => [
                [
                    'shipping_rate_data' => [
                        'type' => 'fixed_amount',
                        'fixed_amount' => ['amount' => $order->shipping_negotiate_amount * 100, 'currency' => 'usd'], // Amount in cents
                        'display_name' => 'Cost of shipping',
                    ],
                ],
            ],
            'metadata' => [
                'order_id' =>  $order->order_id,
            ],
            'payment_intent_data' => [
                'metadata' => [
                    'order_id' =>  $order->order_id,
                ]
            ],
            'mode' => 'payment',
            'success_url' => route('success', ['order' => $encryptedOrderId]), // Replace with your success URL
            // 'cancel_url' => route('checkout'), // Replace with your cancel URL
        ]);

        // Redirect the user to the Stripe checkout page
        return redirect()->away($session->url);
    }

    public function success(Request $request, $encryptedOrderIds)
    {
        $decryptedOrderIds = decrypt($encryptedOrderIds);
        $orderIds = explode(',', $decryptedOrderIds);

        foreach ($orderIds as $d_id) {
            // Find the order by ID
            $order = Order::find($d_id);

            // Check if the order exists
            if ($order) {
                // Update the order status to 'Paid'
                $order->status = 'Paid';
                $order->order_date = date('d/m/Y');
                $order->order_month = date('F');
                $order->order_year = date('Y');
                $order->save();

                // Update the corresponding order_request status to 'Paid'
                $orderRequest = OrderRequest::find($order->order_request_id);
                if ($orderRequest) {
                    $orderRequest->status = 'Paid';
                    $orderRequest->save();
                }

                if (is_array(json_decode($order->product_name))) {
                    // Decrement quantities based on the order data
                    $totalProductQuantity = json_decode($order->total_product_quantity, true);
                    foreach ($totalProductQuantity as $productId => $quantity) {
                        // Update the product or attribute table based on the product ID
                        $product = Product::find($productId);
                        if ($product) {
                            $product->stock -= $quantity;
                            $product->save();
                        }
                    }
                } else {
                    // Decrement quantities based on the order data
                    $totalProductQuantity = json_decode($order->total_product_quantity, true);
                    foreach ($totalProductQuantity as $attributeId => $quantity) {
                        if ($attributeId !== 'undefined') {
                            // Update the attribute table
                            $attribute = Attributes::find($attributeId);
                            if ($attribute) {
                                $attribute->attributes_stock -= $quantity;
                                $attribute->save();
                            }
                        } else {
                            // Update the product table
                            $product = Product::find($order->product_id);
                            if ($product) {
                                $product->stock -= $quantity;
                                $product->save();
                            }
                        }
                    }
                }

                $vendor_profit = new VendorProfit();
                $vendor_profit->vendor_id = $order->vendor_id;
                $vendor_profit->order_id = $order->id;
                // Calculate the adjusted profit amount
                $adjusted_profit_amount = $order->total_product_price - $order->shipping_negotiate_amount - $order->vendor_profit;
                // Add the adjusted profit amount to the shipping_negotiate_amount
                $vendor_profit->profit_amount = $order->shipping_negotiate_amount + $adjusted_profit_amount;
                $vendor_profit->save();

                Session::put('order_id', $order->order_id);
                Session::put('status', $order->status);
                Session::put('date', date('d/m/Y'));
                Session::put('grand_total', $order['total_product_price']);
                Session::put('payment_method', 'Card');

                // Get the customer and vendor details
                $customer = User::find($order->customer_id);
                $vendor = User::find($order->vendor_id);

                // Send email to the customer
                Mail::to($customer->email)->send(new OrderNotification($order));

                // Send email to the vendor/seller
                Mail::to($vendor->email)->send(new OrderNotificationVendor($order));
            }
        }

        Session::forget('session_id');
        // Return the success view
        return view('front.success');
    }



    public function orders()
    {
        $data ['orders'] =  Order::with(['category', 'subCategory', 'customer','products'])
        ->where('status','Paid')
        ->where('customer_id', auth()->user()->id)->get();
        return view('front.customer.userOrder',$data);
    }

    public function seeDetails($id)
    {
        $d_id = decrypt($id);

        $invoices = Order::with(['category', 'subCategory', 'customer', 'products'])
            ->where('customer_id', auth()->user()->id)->where('id', $d_id)->first();

        $eachProductPrices = json_decode($invoices->each_product_price, true);

        return view('front.customer.orderDetails', compact('invoices', 'eachProductPrices'));
    }

    public function rfq()
    {
        return view('front.customer.rfq');
    }

    public  function rfq_index(){
        // Retrieve all RFQs from the database
        $rfqs = Rfq::where('customer_id',auth()->user()->id)->get();

        // Pass the RFQs to the view
        return view('front.customer.userRfq', compact('rfqs'));
    }

    public function rfq_store(Request $request){
        // dd($request);
        // Validate the form data
        $request->validate([
            'product_name_rfq' => 'required',
            'product_form_rfq' => 'required', // Adjust validation rules as needed
            'product_quantity_rfq' => 'required|integer',
            'product_description_rfq' => 'required',
            'product_file_rfq' => 'file|max:10000|mimes:jpg,jpeg,png,webp,svg,pdf,docx,doc,xlsx,xls',
        ]);

        // Create a new Rfq model instance and save to the database
        $rfq = new Rfq();
        $rfq->customer_id = auth()->id(); // Assuming you have authentication and a customer_id column
        $rfq->product_name_rfq = $request->input('product_name_rfq');
        $rfq->product_form_rfq = $request->input('product_form_rfq');
        $rfq->product_quantity_rfq = $request->input('product_quantity_rfq');
        $rfq->product_description_rfq = $request->input('product_description_rfq');

        // Handle file upload
        if ($request->hasFile('product_file_rfq')) {
            $path = 'images/rfq/';
            $file = $request->file('product_file_rfq');
            $file_name = rand(0000,9999).'-'.$file->getFilename().'.'.$file->getClientOriginalExtension();
            $file->move($path,$file_name);
            $rfq->product_file_rfq = $file_name;
        }
        $rfq->save();

            // Send email to all vendors
            $vendors = User::where('role_as', 'vendor')->get();
            foreach ($vendors as $vendor) {
                Mail::to($vendor->email)->send(new RfqSellerNotification($rfq));
            }

        Toastr::success('RFQ Submitted successfully', 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('front.rfq');
    }

    public function rfq_edit( $rfq)
    {
        $d_id = decrypt($rfq);
        $rfq = Rfq::where('id',$d_id)->first();
        return view('front.customer.rfqEdit', compact('rfq'));
    }

    public function rfq_update(Request $request, $id)
    {
        $d_id = decrypt($id);
        $rfq = Rfq::findOrFail($d_id);

        $request->validate([
            'product_name_rfq' => 'required',
            'product_form_rfq' => 'required|string|in:Piece,Pair,Set,Bundle,Box,Kit,Case,Dozen,Pack,Carton,Batch,Barrel,Gallon,Ream,Roll,Case pack,Pallet,Hundredweight',
            'product_quantity_rfq' => 'required|numeric',
            'product_description_rfq' => 'required',
            'product_file_rfq' => 'nullable|mimes:jpeg,jpg,png,pdf,docx,doc,xlsx,xls|max:10240', // Adjust max file size as needed
        ]);

        // Update RFQ details
        $rfq->customer_id = auth()->id(); // Assuming you have authentication and a customer_id column
        $rfq->product_name_rfq = $request->input('product_name_rfq');
        $rfq->product_form_rfq = $request->input('product_form_rfq');
        $rfq->product_quantity_rfq = $request->input('product_quantity_rfq');
        $rfq->product_description_rfq = $request->input('product_description_rfq');

        // Handle file upload
        if ($request->hasFile('product_file_rfq')) {
            $path = 'images/rfq/';
            $file = $request->file('product_file_rfq');
            $file_name = rand(0000,9999).'-'.$file->getFilename().'.'.$file->getClientOriginalExtension();
            $file->move($path,$file_name);

            if ($rfq->product_file_rfq != null && file_exists($rfq->product_file_rfq)){
                unlink($rfq->product_file_rfq);
            }

            $rfq->product_file_rfq = $file_name;
        }
        $rfq->save();
        Toastr::success('RFQ Updated successfully', 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->route('front.rfq');
    }

    public function rfq_destroy($id)
    {
        $d_id = decrypt($id);
        $rfq = Rfq::findOrFail($d_id);
        if ($rfq->product_file_rfq != null && file_exists($rfq->product_file_rfq)){
            unlink($rfq->product_file_rfq);
        }
        Rfq::destroy($d_id);

        return redirect()->route('front.rfq')->with('success', 'RFQ deleted successfully');
    }

    public function rfq_bid_list($id){
        $d_id = decrypt($id);
        $data['bids'] = BidRfq::with('rfq','customer','vendor','product')->where('rfq_id',$d_id)->paginate(8);
        return view('front.customer.bidList', $data);
    }


    public function editAccount($id)
    {
        $cus_id = decrypt($id);
        $data ['userId'] = User::where('id',$cus_id)->first();
        return view('front.customer.myAccount',$data);
    }

    public function updateAccount(Request $request, $id)
    {
        if (auth()->user()->demo_id == 1) {
            Toastr::error('Demo account are not change anything!', 'error', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
        else
        {
            $d_id = decrypt($id);
            $request->validate([
                'username' => 'required|max:20',
                'email' => 'required|unique:users,email,'.$d_id,
                'mobile' => 'required|unique:users,mobile,'.$d_id,
            ]);

            $data = User::find($d_id);
            $data->name = $request->username;
            $data->mobile = $request->mobile;
            $data->email = $request->email;

            $db_pass = auth()->user()->password;
            $old_pass = $request->cur_password;
            $new_pass = $request->new_password;
            $confirm_pass = $request->conf_password;
            if (Hash::check($old_pass, $db_pass)){
                if ($new_pass == $confirm_pass){
                    $data->update([
                        'password' => Hash::make($request->new_password)
                    ]);
                    auth()->logout();
                    return redirect()->route('login');
                }
                else{
                    Toastr::error('New password and confirm password does not match', 'error', ["positionClass" => "toast-top-right"]);
                    return redirect()->back();
                }

            }
            else{
                Toastr::error('Old password not match', 'error', ["positionClass" => "toast-top-right"]);
                return redirect()->back();
            }
            $data->save();
            Toastr::success('Information updated successfully', 'Success', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function footerContent($id)
    {
        $d_id = decrypt($id);
        $data['content'] = FooterContent::where('child_footer_id', $d_id)->first();
        // $data['paragraphs'] = $data['content']->content;
        // if (!empty($data['content'])) {
        //     $content = $data['content']->content;
        //     $paragraphs = str_split($content, 1097);
        //     $data['paragraphs'] = $paragraphs;
        // }
        return view('front.footerContent', $data);
    }

    public function TradeAssuranceContent($id)
    {
        $d_id = decrypt($id);
        $data['content'] = TradeAssuranceContent::where('trade_assurance_category_id', $d_id)->first();

        return view('front.TradeAssuranceContent', $data);
    }

    public function contactPage()
    {
        return view('front.contactUs');
    }

    public function contactStore(Request $request){

        // $request->validate([
        //     'g-recaptcha-response' => 'required|captcha',
        // ]);

        $message = $request->message;
        $contactCustomer = new ContactUs();
        $contactCustomer->customer_name = $request->name;
        $contactCustomer->customer_email = $request->email;
        $contactCustomer->description = $request->message;
        $contactCustomer->save();
        Mail::to('kraftyeeecommerce@gmail.com')->send(new ReceiveContactInfo($message));
        // session()->flash('success', 'Message Send Successfully');
        //  Toastr::success('Message sent successfully', 'Success', ["positionClass" => "toast-top-right"]);
        return redirect()->back()->with('status', 'Message Send Successfully.');
     }

     public function trackOrderView(){
        return view('front.track-order.search');
     }

     public function trackOrder(Request $request){

        $order_num =  Order::with(['customer','products'])
        ->where('order_id',$request->order_num)->first();

        if(isset($order_num)){
            return view('front.track-order.details',compact('order_num'));
        }
        else{
            return view('front.track-order.emptyTrackOrder');
        }
    }

    public function storeCountry(Request $request)
    {
        // Get the selected country from the form submission
        $selectedCountry = $request->input('product_country');

        // Store the selected country in the session
        $request->session()->put('selected_country', $selectedCountry);

        return redirect()->back(); // Redirect back to the previous page
    }

}
