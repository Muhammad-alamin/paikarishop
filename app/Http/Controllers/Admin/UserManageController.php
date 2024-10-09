<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManageController extends Controller
{

    public function sellerList(){
        $data ['sellerList'] = User::where('role_as','=', 'vendor')->orderBy('id','DESC')->paginate(10);
        return view('admin.userManagement.sellerList' ,$data);
    }

    public function customerList(){
        $data ['customerList'] = User::where('role_as','=', null)->orderBy('id','DESC')->paginate(10);
        return view('admin.userManagement.customerList' ,$data);
    }

    public function editCustomer($id){
        $decrypt_id = decrypt($id);
        $data ['customer'] = User::where('role_as','=', null)->orderBy('id','DESC')->find($decrypt_id);
        return view('admin.userManagement.editCustomer' ,$data);
    }

    public function updateCustomer(Request $request, $id){
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.customerList');
        }
        else
        {
            $decrypt_id = decrypt($id);
            // $request->validate([
            //     'name' => 'required',
            //     'email' => 'required|unique:users,email,'.$decrypt_id,
            //     'mobile' => 'required|unique:users,mobile,'.$decrypt_id,
            //     'password' => 'confirmed'
            // ]);

            $user = User::findOrFail($decrypt_id);

            // $user->name = $request->name;
            // $user->email = $request->email;
            // $user->mobile = $request->mobile;
            // $user->address = $request->address;
            // $user->country = $request->country;
            // $user->city = $request->city;
            // $user->state = $request->state;
            // $user->zip = $request->zip;
            // $user->role_as = $request->role_as;
            // $user->nid = $request->nid;
            $user->status = $request->status;
            // if ($request->has('password') && $request->password != null ){

            //     $user->password = Hash::make($request->password);
            // }
            $user->save();
            session()->flash('success', 'Customer Updated Successfully');
            return redirect()->route('admin.customerList');
        }
    }

    public function editSeller($id){
        $decrypt_id = decrypt($id);
        $data ['seller'] = User::where('role_as','=', 'vendor')->orderBy('id','DESC')->find($decrypt_id);
        return view('admin.userManagement.editSeller' ,$data);
    }

    public function updateSeller(Request $request, $id){
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.sellerList');
        }
        else
        {
            $decrypt_id = decrypt($id);

            $user = User::findOrFail($decrypt_id);

            // Check if the checkbox is checked
            if ($request->has('featured_vendor')) {
                $user->featured_vendor = $request->featured_vendor;
            } else {
                // If not checked, set the value to 0 or null, depending on your database schema
                $user->featured_vendor = 0; // Or null if your column allows NULL values
            }
            $user->save();
            session()->flash('success', 'Seller Updated Successfully');
            return redirect()->route('admin.sellerList');
        }
    }

    public function customerDelete($id)
    {
        if (auth()->user()->demo_id == 1){
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.category.index');
        }
        else
        {
            $d_id = decrypt($id);
            $category=User::find($d_id);
            User::destroy($d_id);
            session()->flash('success', 'Customer Deleted Successfully');
            return redirect()->route('admin.customerList');
        }
    }

    public function sellerDelete($id)
    {
        if (auth()->user()->demo_id == 1){
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.category.index');
        }
        else
        {
            $d_id = decrypt($id);
            $category=User::find($d_id);
            User::destroy($d_id);
            session()->flash('success', 'Seller Deleted Successfully');
            return redirect()->route('admin.sellerList');
        }
    }
}
