<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountSettingController extends Controller
{
    public function editAccountInfo(){
        $data ['user'] = User::where('id',auth()->user()->id)->first();
        return view('seller.accountInformation.editAccount' ,$data);
    }

    public function updateAccountInfo(Request $request, $id){
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('vendor.view.profile');
        }
        else
        {

            $decrypt_id = decrypt($id);
            $request->validate([
                'name' => 'required',
                'country' => 'required',
                'city' => 'required',
                'logo' => 'mimes:jpeg,png,svg,webp',
                'email' => 'required|unique:users,email,'.$decrypt_id,
                'mobile' => 'required|unique:users,mobile,'.$decrypt_id,
                'password' => 'confirmed'
            ]);

            $user = User::findOrFail($decrypt_id);

            $user->name = $request->name;
            $user->company_name_arabic = $request->company_name_arabic;
            $user->email = $request->email;
            $user->mobile = $request->mobile;
            $user->alternate_mobile_no = $request->alternate_mobile;
            $user->address = $request->address;
            $user->address_arabic = $request->address_arabic;
            $user->country = $request->country;
            $user->city = $request->city;
            $user->state = $request->state;
            $user->zip = $request->zip;
            $user->description = $request->description;
            $user->description_arabic = $request->description_arabic;
            $user->member_since = $request->member_since;

            if ($request->has('password') && $request->password != null ){

                $user->password = Hash::make($request->password);
            }

            if ($request->hasFile('logo')){
                $path = 'images/logo/';
                $img = $request->file('logo');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                // Image::make($img)->resize(100, 100)->save(public_path('images/profile/').$file_name);
                $img->move($path,$file_name);

                $user->logo = $file_name;

            }

            if ($request->hasFile('cover_image')){
                $path = 'images/cover_image/';
                $img = $request->file('cover_image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                // Image::make($img)->resize(100, 100)->save(public_path('images/profile/').$file_name);
                $img->move($path,$file_name);

                $user->cover_image = $file_name;

            }
            $user->save();
            session()->flash('success', 'Update Account Information Successfully');
            return redirect()->back();
        }
    }
}
