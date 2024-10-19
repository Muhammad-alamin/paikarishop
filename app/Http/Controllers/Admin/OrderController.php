<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attributes;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use League\Csv\Writer;
use Symfony\Component\HttpFoundation\Response;
use SteadFast\SteadFastCourierLaravelPackage\Facades\SteadfastCourier;
use Enan\PathaoCourier\Facade\PathaoCourier;


class OrderController extends Controller
{
    public function index()
    {
        $data['orders'] =  Order::with(['category', 'subCategory', 'vendor','customer','products'])
        ->where('status', 'Paid')->get();
        // dd($data);
        return view('admin.order.index',$data);
    }

    public function sendBulkOrders(Request $request)
    {
        // $storeInfo = \Enan\PathaoCourier\Facades\PathaoCourier::GET_STORES();
        // $cities = \Enan\PathaoCourier\Facades\PathaoCourier::GET_CITIES();

        // $areas  = \Enan\PathaoCourier\Facades\PathaoCourier::GET_ZONES(1);

        // $zones  = \Enan\PathaoCourier\Facades\PathaoCourier::GET_AREAS(1);
        // dd($storeInfo, $cities,$areas,$zones);

        $orderIds = $request->order_ids;

        if (empty($orderIds)) {
            return redirect()->back()->with('error', 'No orders selected.');
        }

        // Fetch orders from the database
        $orders = Order::whereIn('id', $orderIds)->get();

        if ($orders->isEmpty()) {
            return redirect()->back()->with('error', 'No matching orders found.');
        }

        // Prepare data for courier API
        $ordersData = [];
        foreach ($orders as $order) {
            $ordersData[] = [
                'invoice' => $order->id, // Assuming this is your invoice ID
                'recipient_name' => $order->customer->name, // Assuming your Order model has customer relationship
                'recipient_phone' => $order->customer->mobile, // Assuming customer has a phone field
                'recipient_address' => $order->customer->address, // Assuming customer has an address field
                'cod_amount' => $order->total_product_price, // Assuming total price is the COD amount
                'note' => 'Handle with care', // You can adjust the note based on your logic
            ];
        }
        // Send the data to the Steadfast Courier API
        try {
            $response = SteadfastCourier::bulkCreateOrders($ordersData);
            // Handle success response
            return redirect()->back()->with('success', 'Orders sent to courier successfully.');
        } catch (\Exception $e) {
            // Handle failure response
            return redirect()->back()->with('error', 'Failed to send orders to courier: ' . $e->getMessage());
        }
    }

    // Store list function
    public function getStores()
    {
        // Fetch the stores from your source
        $stores = [
            0 => [
                "store_id" => 226079,
                "store_name" => "Cloudmiondsoftware",
                "city_id" => 1,
                "zone_id" => 298
            ]
        ];
        return response()->json($stores);
    }

    // City list function based on store ID
    public function getCities($cityId)
    {
        // Get all cities from the API
        $response = \Enan\PathaoCourier\Facades\PathaoCourier::GET_CITIES();

        // Check if the response contains the 'data' key and then 'data' inside it
        if (isset($response['data']['data']) && is_array($response['data']['data'])) {
            $cities = $response['data']['data'];

            // Filter the cities based on city_id
            $filteredCities = array_filter($cities, function ($city) use ($cityId) {
                return isset($city['city_id']) && $city['city_id'] == $cityId;
            });

            // Use array_column to extract 'city_name' and 'city_id'
            $result = array_column($filteredCities, 'city_name', 'city_id');

            return response()->json($result);
        } else {
            return response()->json(['error' => 'Cities not found'], 404);
        }
    }




    // Zone list based on city ID
    public function getZones($cityId)
{
    // Fetch zones data by passing cityId to the GET_ZONES method
    $response = \Enan\PathaoCourier\Facades\PathaoCourier::GET_ZONES($cityId);

    // Check if the response contains the zones data
    if (isset($response['data']['data']) && is_array($response['data']['data'])) {
        $zones = $response['data']['data'];

        // No need to filter, since the API already filters based on cityId
        // Use array_column to extract 'zone_name' and 'zone_id'
        $result = array_column($zones, 'zone_name', 'zone_id');

        return response()->json($result);
    } else {
        return response()->json(['error' => 'Zones not found'], 404);
    }
}


public function getAreas($zoneId)
{
    // Fetch areas data by passing zoneId to the GET_AREAS method
    $response = \Enan\PathaoCourier\Facades\PathaoCourier::GET_AREAS($zoneId);

    // Check if the response contains the areas data
    if (isset($response['data']['data']) && is_array($response['data']['data'])) {
        $areas = $response['data']['data'];

        // No need to filter, since the API already filters based on zoneId
        // Use array_column to extract 'area_name' and 'area_id'
        $result = array_column($areas, 'area_name', 'area_id');

        return response()->json($result);
    } else {
        return response()->json(['error' => 'Areas not found'], 404);
    }
}





    // public function cities() {
    //     $cities = \Enan\PathaoCourier\Facades\PathaoCourier::GET_ACCESS_TOKEN_EXPIRY_DAYS_LEFT();
    //     $zone = \Enan\PathaoCourier\Facades\PathaoCourier::GET_ZONES(int $city_id);
    //     $cities = \Enan\PathaoCourier\Facades\PathaoCourier::GET_ACCESS_TOKEN_EXPIRY_DAYS_LEFT();
    //     dd($cities);

    // }

    public function showDetails($id)
    {
        $d_id = decrypt($id);

        $invoices = Order::with(['category', 'subCategory', 'vendor','customer', 'products'])
        ->where('id', $d_id)->first();

        $eachProductPrices = json_decode($invoices->each_product_price, true);

        return view('admin.order.invoice', compact('invoices', 'eachProductPrices'));
    }


    // public function exportOrders(Request $request)
    // {
    //     // Create a new CSV writer instance
    //     $csv = Writer::createFromString('');

    //     // Insert CSV headers
    //     $csv->insertOne([
    //         'Product Name',
    //         'Category Name',
    //         'Sub Category Name',
    //         'Colour',
    //         'Size',
    //         'Quantity',
    //         'Amount',
    //         'Subtotal',
    //         'Delivery Fee',
    //         'Grand Total',
    //         'Customer Name',
    //         'Message'
    //     ]);

    //     // Fetch orders from the database
    //     $orders = Order::with(['category', 'subCategory', 'vendor','customer', 'products'])->get();

    //     // Insert CSV rows
    //     foreach ($orders as $order) {
    //         $categoryName = $order->category ? $order->category->name : 'N/A';
    //         $subcategoryName = $order->subCategory ? $order->subCategory->name : 'N/A';
    //         $customerName = $order->customer ? $order->customer->name : 'N/A';
    //         $message = $order->message ?? 'N/A';

    //         // Assuming product IDs are integers, change this as needed
    //         $quantityArray = json_decode($order->total_product_quantity, true);
    //         $priceArray = json_decode($order->each_product_price, true);

    //         foreach ($quantityArray as $productId => $quantity) {
    //             $price = $priceArray[$productId] ?? 'N/A';
    //             $product = Product::find($productId);

    //             $productName = $product ? $product->name : 'N/A';
    //             $colour = $product ? $product->colour : 'N/A';
    //             $size = $product ? $product->size : 'N/A';

    //             $csv->insertOne([
    //                 $productName,
    //                 $categoryName,
    //                 $subcategoryName,
    //                 $colour,
    //                 $size,
    //                 $quantity,
    //                 $price,
    //                 $order->total_product_price - $order->shipping_negotiate_amount,
    //                 $order->shipping_negotiate_amount,
    //                 $order->total_product_price,
    //                 $customerName,
    //                 $message
    //             ]);
    //         }
    //     }

    //     // Download the CSV file
    //     return response($csv->getContent(), Response::HTTP_OK, [
    //         'Content-Type' => 'text/csv',
    //         'Content-Disposition' => 'attachment; filename="orders.csv"',
    //     ]);
    // }

    // public function exportOrders(Request $request)
    // {
    //     // Create a new CSV writer instance
    //     $csv = Writer::createFromString('');

    //     // Insert CSV headers
    //     $csv->insertOne([
    //         'Product Name',
    //         'Category Name',
    //         'Sub Category Name',
    //         'Colour',
    //         'Size',
    //         'Quantity',
    //         'Amount',
    //         'Subtotal',
    //         'Delivery Fee',
    //         'Grand Total',
    //         'Customer Name',
    //         'Message'
    //     ]);

    //     // Fetch orders from the database
    //     $orders = Order::with(['category', 'subCategory', 'vendor','customer', 'products'])->get();

    //     // Insert CSV rows
    //     foreach ($orders as $order) {

    //         $categoryName = $order->category ? $order->category->category_name : 'N/A';
    //         $subcategoryName = $order->subCategory ? $order->subCategory->sub_cat_name : 'N/A';
    //         $customerName = $order->customer ? $order->customer->name : 'N/A';
    //         $message = $order->message ?? 'N/A';

    //         // Assuming product IDs are integers, change this as needed
    //         $quantityArray = json_decode($order->total_product_quantity, true);
    //         $priceArray = json_decode($order->each_product_price, true);

    //         foreach ($quantityArray as $productId => $quantity) {
    //             $price = $priceArray[$productId] ?? 'N/A';

    //             $product = Product::find($productId);
    //             // dd($product);
    //             $productName = $product ? $product->product_name : 'N/A';
    //             $colour = $product ? $product->attributes_colour : 'N/A';
    //             $size = $product ? $product->attributes_size : 'N/A';

    //             $csv->insertOne([
    //                 $productName,
    //                 $categoryName,
    //                 $subcategoryName,
    //                 $colour,
    //                 $size,
    //                 $quantity,
    //                 $price,
    //                 $order->total_product_price - $order->shipping_negotiate_amount,
    //                 $order->shipping_negotiate_amount,
    //                 $order->total_product_price,
    //                 $customerName,
    //                 $message
    //             ]);
    //         }
    //     }

    //     // Download the CSV file
    //     return response($csv->getContent(), Response::HTTP_OK, [
    //         'Content-Type' => 'text/csv',
    //         'Content-Disposition' => 'attachment; filename="orders.csv"',
    //     ]);
    // }

    public function exportOrders(Request $request)
{
    // Create a new CSV writer instance
    $csv = Writer::createFromString('');

    // Insert CSV headers
    $csv->insertOne([
        'order_id',
        'Product Name',
        'Category Name',
        'Sub Category Name',
        'Colour',
        'Size',
        'Quantity',
        'Amount',
        'Subtotal',
        'Delivery Fee',
        'Grand Total',
        'Customer Name',
        'Date'
    ]);

    // Fetch orders along with related data
    $orders = DB::table('orders')
        ->select(
            'orders.*',
            'categories.category_name',
            'parent_sub_categories.sub_cat_name',
            'vendors.name as vendor_name',
            'customers.name as customer_name',
            'products.product_name',
            'attributes.attributes_colour',
            'attributes.attributes_size'
        )
        ->leftJoin('categories', 'orders.category_id', '=', 'categories.id')
        ->leftJoin('parent_sub_categories', 'orders.sub_category_id', '=', 'parent_sub_categories.id')
        ->leftJoin('users as vendors', 'orders.vendor_id', '=', 'vendors.id')
        ->leftJoin('users as customers', 'orders.customer_id', '=', 'customers.id')
        ->leftJoin('products', 'orders.product_id', '=', 'products.id')
        ->leftJoin('attributes', 'orders.attribute_id', '=', 'attributes.id')
        ->get();

    // Insert CSV rows
    foreach ($orders as $order) {
        $productName = is_array($order->product_name) ? implode(', ', $order->product_name) : $order->product_name;
        $categoryName = $order->category_name ?? 'N/A';
        $subcategoryName = $order->sub_cat_name ?? 'N/A';
        $customerName = $order->customer_name ?? 'N/A';
        $order_id = $order->order_id ?? 'N/A';
        $Date = $order->created_at ?? 'N/A';

        $quantityArray = json_decode($order->total_product_quantity, true);
        $priceArray = json_decode($order->each_product_price, true);

        foreach ($quantityArray as $productId => $quantity) {
            $price = $priceArray[$productId] ?? 'N/A';

            // Fetch attribute IDs for the order
            $attributeIds = json_decode($order->attribute_id, true);

            if (is_array($attributeIds)) {
                // Fetch color and size based on attribute IDs
                $colours = [];
                $sizes = [];
                foreach ($attributeIds as $attributeId) {
                    $attribute = Attributes::find($attributeId);
                    if ($attribute) {
                        $colours[] = $attribute->attributes_colour;
                        $sizes[] = $attribute->attributes_size;
                    }
                }
                $colour = implode(', ', $colours);
                $size = implode(', ', $sizes);
            } else {
                // If attribute ID is not an array, set color and size directly
                $colour = $order->attributes_colour ?? 'N/A';
                $size = $order->attributes_size ?? 'N/A';
            }

            $csv->insertOne([
                $order_id,
                $productName,
                $categoryName,
                $subcategoryName,
                $colour,
                $size,
                $quantity,
                $price,
                $order->total_product_price - $order->shipping_negotiate_amount,
                $order->shipping_negotiate_amount,
                $order->total_product_price,
                $customerName,
                $Date,
            ]);
        }



    }

    // Download the CSV file
    return response($csv->getContent(), Response::HTTP_OK, [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="orders.csv"',
    ]);
}






}
