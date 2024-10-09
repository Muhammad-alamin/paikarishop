<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{

    public function index(){
        $result = DB::table('orders')
            ->select(DB::raw('count(*) as total_orders, status'))
            ->where('vendor_id', auth()->user()->id)
            ->groupBy('status')
            ->get();
        $chartData ="";
        foreach ($result as $list){
            $chartData.="['".$list->status."',     ".$list->total_orders."],";
        }
        $arr['chartData'] = rtrim($chartData,",");

        //monthly report
        $m_o_result = DB::table('orders')
            ->select(DB::raw('count(*) as total_monthly_orders, order_month'))
            ->where('vendor_id', auth()->user()->id)
            ->groupBy('order_month')
            ->get();
        $chartData ="";
        foreach ($m_o_result as $list){
            $chartData.="['".$list->order_month."',     ".$list->total_monthly_orders."],";
        }
        $arr['monthly_orders'] = rtrim($chartData,",");

        //yearly report
        $y_o_result = DB::table('orders')
            ->select(DB::raw('count(*) as total_monthly_orders, order_year'))
            ->where('vendor_id', auth()->user()->id)
            ->groupBy('order_year')
            ->get();
        $chartData ="";
        foreach ($y_o_result as $list){
            $chartData.="['".$list->order_year."',     ".$list->total_monthly_orders."],";
        }
        $arr['yearly_orders'] = rtrim($chartData,",");

        //today sales
        $date = date('d/m/Y');
        $current_date = date('m-d-Y');

        $today_sale =  DB::table('orders')
            ->where('order_date',$date)
            ->where('vendor_id', auth()->user()->id)
            ->where('status','Paid')
            ->sum(DB::raw('total_product_price - shipping_negotiate_amount'));

        //today orders
        $today_orders =  DB::table('orders')
            ->where('order_date',$date)
            ->where('vendor_id', auth()->user()->id)
            ->where('status','Paid')
            ->count('id');

        //Total Products
        $total_products =  DB::table('products')
            ->where('vendor_id', auth()->user()->id)
            ->count('id');

        $today = Carbon::now()->format('Y-m-d');

        $order_req_today = DB::table('order_requests')
            ->where('vendor_id', auth()->user()->id)
            ->whereDate('created_at', $today)
            ->count();

        return view('seller.dashboard',$arr,compact('today_sale','today_orders','total_products','order_req_today'));
    }

    public function proList()
    {
        $products = Product::with(['attributes', 'priceRanges', 'category', 'subCategory'])->where('vendor_id',auth()->user()->id)->get();

        return view('seller.invoice.product', compact('products'));
    }

    public function createCustomInvoice()
    {
        $products = Product::with(['attributes', 'priceRanges', 'category', 'subCategory'])->where('vendor_id',auth()->user()->id)->get();

        return view('seller.invoice.customInvoice', compact('products'));
    }

    public function getvendorProducts(Request $request)
    {
        $query = $request->get('query');

        $products = Product::where('product_name', 'like', '%' . $query . '%')
                        ->select('id', 'product_name', 'product_regular_price') // Include the 'id' field
                        ->where('vendor_id',auth()->user()->id)->get();

        $formattedProducts = $products->map(function ($product) {
            return [
                'id' => $product->id, // Add the 'id' field
                'label' => $product->product_name,
                'value' => $product->product_name,
                'product_regular_price' => $product->product_regular_price,
            ];
        });

        return response()->json($formattedProducts);
    }




    public function viewProfile(){
        $profileInformation = User::where('id',auth()->user()->id)->first();
        return view('seller.profileInformation.view',compact('profileInformation'));
    }

    public function viewProfileImage(){
        $profileInformation = User::where('id',auth()->user()->id)->first();
        return view('seller.profileInformation.image');
    }

    public function editProInfo($id){
        $decrypt_id = decrypt($id);
        $data ['user'] = User::where('id',$decrypt_id)->first();
        return view('seller.profileInformation.editProfile' ,$data);
    }

    public function updateProInfo(Request $request, $id){
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('seller.view.profile');
        }
        else
        {
            $decrypt_id = decrypt($id);
            $request->validate([
                'name' => 'required',
                'country' => 'required',
                'city' => 'required',
                'email' => 'required|unique:users,email,'.$decrypt_id,
                'mobile' => 'required|unique:users,mobile,'.$decrypt_id,
                'password' => 'confirmed'
            ]);

            $user = User::findOrFail($decrypt_id);

            $user->name = $request->name;
            $user->email = $request->email;
            $user->mobile = $request->mobile;
            $user->address = $request->address;
            $user->country = $request->country;
            $user->city = $request->city;
            $user->state = $request->state;
            $user->zip = $request->zip;
//        $user->role_as = $request->role_as;
            $user->nid = $request->nid;
            $user->status = $request->status;
            if ($request->has('password') && $request->password != null ){

                $user->password = Hash::make($request->password);
            }
            $user->save();
            session()->flash('success', 'Update Information Successfully');
            return redirect()->route('seller.view.profile');
        }
    }

    public function proImageStore(Request $request){
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('seller.view.profile');
        }
        else
        {
            $request->validate([
                'image' => 'mimes:jpeg,png',
            ]);

            $auth_id = auth()->user()->id;
            $user = User::findOrFail($auth_id);

            if ($request->hasFile('image')){

                $path = 'images/profile/';
                $img = $request->file('image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                Image::make($img)->resize(100, 100)->save(public_path('images/profile/').$file_name);
//            $img->move($path,$file_name);

                $user->avatar = $file_name;

            }
            $user->save();
            session()->flash('success', 'Upload Image Successfully');
            return redirect()->route('seller.view.profile');
        }

    }
}
