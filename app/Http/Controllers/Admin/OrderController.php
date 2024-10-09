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

class OrderController extends Controller
{
    public function index()
    {
        $data ['orders'] =  Order::with(['category', 'subCategory', 'vendor','customer','products'])
        ->where('status', 'Paid')->get();
        // dd($data);
        return view('admin.order.index',$data);
    }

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
