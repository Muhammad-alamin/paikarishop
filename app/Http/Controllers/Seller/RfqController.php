<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Mail\RfqCustomerNotification;
use App\Models\BidRfq;
use App\Models\Product;
use App\Models\Rfq;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class RfqController extends Controller
{
    public  function rfq_index(){
        // Retrieve all RFQs from the database
        $rfqs = Rfq::all();

        // Pass the RFQs to the view
        return view('seller.Rfq.index', compact('rfqs'));
    }

    public  function rfq_details($id){
        // Retrieve all RFQs from the database
        $d_id = decrypt($id);
        $rfqs = Rfq::where('id',$d_id)->first();

        // Pass the RFQs to the view
        return view('seller.Rfq.details', compact('rfqs'));
    }

    public  function rfq_bid($id){
        // Retrieve all RFQs from the database
        $d_id = decrypt($id);
        $rfqs = Rfq::where('id',$d_id)->first();
        $products = Product::where('vendor_id',auth()->user()->id)->get();
        // Pass the RFQs to the view
        return view('seller.Rfq.bid', compact('rfqs','products'));
    }

    public  function rfq_bid_store(Request $request){

        $request->validate([
            'product_id' => 'required',
        ]);

        $data = new BidRfq();
        $data->rfq_id = $request->rfq_id;
        $data->rfq_customer_id = $request->customer_id;
        $data->rfq_pro_id = $request->product_id;
        $data->rfq_vendor_id = auth()->user()->id;
        $data->save();

        // Send email to the customer
        $customer = User::find($request->customer_id);

        if ($customer->email) {
            Mail::to($customer->email)->send(new RfqCustomerNotification($data));
        }
        session()->flash('success', 'Biding Submitted Successfully');
        return redirect()->route('seller.bid.list');
    }

    public  function bid_index(){
        // Retrieve all RFQs from the database
        $rfqs = BidRfq::with('rfq','customer','vendor','product')->where('rfq_vendor_id',auth()->user()->id)->get();
        // Pass the RFQs to the view
        return view('seller.Rfq.bidList', compact('rfqs'));
    }

    public  function bid_delete($id){
        $d_id = decrypt($id);
        BidRfq::destroy($d_id);
        session()->flash('success', 'Biding Deleted Successfully');
        return redirect()->route('seller.bid.list');
    }
}
