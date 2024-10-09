<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeaderContent;
use Illuminate\Http\Request;

class HeaderContentController extends Controller
{

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Check if data already exists
        $header_content = HeaderContent::first();

        // If data exists, pass it to the view
        if ($header_content) {
            return view('admin.headerContent.create', compact('header_content'));
        }

        // If no data exists, pass an empty object to the view
        $header_content = new HeaderContent();

        return view('admin.headerContent.create', compact('header_content'));
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
            $request->validate([
                'logo' => 'mimes:jpeg,png,webp,svg',
            ]);

            $header_content = new HeaderContent();
            $header_content->address = $request->address;
            $header_content->phone = $request->phone;
            $header_content->email = $request->email;
            $header_content->address_arabic = $request->address_arabic;

            if ($request->hasFile('logo')){

                $path = 'images/header/logo';
                $img = $request->file('logo');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);

                if ($header_content->logo != null && file_exists($header_content->logo)){
                    unlink($header_content->logo);
                }

                $header_content->logo = $path .'/'. $file_name;

            }
            $header_content->save();
            session()->flash('success', 'Content Added Successfully');
            return redirect()->back();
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


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
            $d_id = decrypt($id);

            $request->validate([
                'logo' => 'mimes:jpeg,png,webp,svg',
            ]);

            $header_content = HeaderContent::find($d_id);
            $header_content->address = $request->address;
            $header_content->phone = $request->phone;
            $header_content->email = $request->email;
            $header_content->address_arabic = $request->address_arabic;


            if ($request->hasFile('logo')){

                $path = 'images/header/logo';
                $img = $request->file('logo');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);

                if ($header_content->logo != null && file_exists($header_content->logo)){
                    unlink($header_content->logo);
                }

                $header_content->logo = $path .'/'. $file_name;

            }
            $header_content->save();
            session()->flash('success', 'Content Updated Successfully');
            return redirect()->back();
    }


}
