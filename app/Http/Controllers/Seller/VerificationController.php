<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Mail\SellerVerificationNotification;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class VerificationController extends Controller
{

    public function index()
    {
        // Assuming you have a User model
        $user = Verification::where('user_id', auth()->user()->id)->first();

        return view('seller.accountVerification.index', compact('user'));
    }



    public function create(){
        return view("seller.accountVerification.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            'tin_number' => 'required',
            'trade_license' => 'required',
        ]);

        $verification = new Verification();
        $verification->user_id = auth()->user()->id;
        // $verification->nid = $request->nid;
        $verification->tin_number = $request->tin_number;
        $verification->trade_license = $request->trade_license;

        if ($request->hasFile('file')) {
            $path = 'images/file/';
            $img = $request->file('file');
            $file_name = rand(0000, 9999) . '-' . $img->getFilename() . '.' . $img->getClientOriginalExtension();
            $img->move($path, $file_name);
            $verification->business_info_file = $file_name;
        }

        $verification->save();

        // Send email notification to the admin
        $admin = User::where('role_as', 'admin')->first();
        if ($admin) {
            Mail::to($admin->email)->send(new SellerVerificationNotification($verification));
        }

        session()->flash('success', 'Verification Message Sent Successfully. Please Wait Until Approval');

        return redirect()->route('seller.Account-info.verification.index');
    }


    public function edit($id)
    {
        // Assuming you have a User model
        $d_id = decrypt($id);
        $user = Verification::findOrFail($d_id);

        return view('seller.accountVerification.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tin_number' => 'required',
            'trade_license' => 'required',
        ]);
        $d_id = decrypt($id);
        $verification = Verification::find($d_id);

        // $verification->nid = $request->nid;
        $verification->tin_number = $request->tin_number;
        $verification->trade_license = $request->trade_license;
        $verification->verification_status = 'Unapproved';

        if ($request->hasFile('file')) {
            $path = 'images/file/';
            $img = $request->file('file');
            $file_name = rand(0000, 9999) . '-' . $img->getFilename() . '.' . $img->getClientOriginalExtension();
            $img->move($path, $file_name);
            $verification->business_info_file = $file_name;
        }

        $verification->save();

        // Optionally, you can send an email notification after the update
        $admin = User::where('role_as', 'admin')->first();
        if ($admin) {
            Mail::to($admin->email)->send(new SellerVerificationNotification($verification));
        }

        session()->flash('success', 'Verification information updated successfully. Please Wait Until Approval');

        return redirect()->route('seller.Account-info.verification.index');
    }

}
