<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SellerCongratulationNotification;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class VerificationController extends Controller
{
    public function index()
    {
        // Assuming you have a User model
        $verification_list = Verification::orderby('id', 'desc')->get();

        return view('admin.accountVerification.index', compact('verification_list'));
    }

    public function edit($id)
    {
        // Assuming you have a User model
        $d_id = decrypt($id);
        $user = Verification::findOrFail($d_id);

        return view('admin.accountVerification.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'verification_status' => 'required',
            'badge' => 'required',
        ]);

        $d_id = decrypt($id);
        $verification = Verification::find($d_id);

        // Update the verification status
        $verification->verification_status = $request->verification_status;
        $verification->save();

        // Update the user's badges based on the selected badge
        $user = $verification->user;

        if ($request->badge == 'verified') {
            $user->verified_vendor = 1;
            $user->platinum_vendor = null;
            $badge = 'Verified Seller';
        } elseif ($request->badge == 'platinum') {
            $user->platinum_vendor = 1;
            $user->verified_vendor = null;
            $badge = 'Platinum Seller';
        }

        $user->save();

        // Send congratulatory email to the seller
        Mail::to($user->email)->send(new SellerCongratulationNotification($badge));

        session()->flash('success', 'Verification information updated successfully.');

        return redirect()->route('admin.Account-info.verification.index');
    }

}
