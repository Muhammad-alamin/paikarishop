<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TradeAssurance;
use Illuminate\Http\Request;

class TradeAssuranceCategory extends Controller
{
    public function index()
    {
        $data ['categories'] = TradeAssurance::all();
        return view('admin.tradeAssuranceCategory.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.tradeAssuranceCategory.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.trade.category.index');
        }
        else
        {
            $request->validate([
                'title' => 'required',
                'arabic_title' => 'required',
                'image' => 'mimes:jpeg,png,webp'
            ]);

            $Tcategory = new TradeAssurance();

            $Tcategory->tradeAssuranceCategory_title = $request->title;
            $Tcategory->tradeAssuranceCategory_arabic_title = $request->arabic_title;

            if ($request->hasFile('image')){

                $path = 'images/Trade/assurance/category';
                $img = $request->file('image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);

                if ($Tcategory->tradeAssuranceCategory_image != null && file_exists($Tcategory->tradeAssuranceCategory_image)){
                    unlink($Tcategory->tradeAssuranceCategory_image);
                }

                $Tcategory->tradeAssuranceCategory_image = $path .'/'. $file_name;

            }
            $Tcategory->save();
            session()->flash('success', 'Category Added Successfully');
            return redirect()->route('admin.trade.category.index');
        }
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
    public function edit($id)
    {
        $d_id = decrypt($id);
        $data ['categories'] = TradeAssurance::find($d_id);
        return view('admin.tradeAssuranceCategory.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.trade.category.index');
        }
        else
        {
            $d_id = decrypt($id);
            $request->validate([
                'title' => 'required',
                'image' => 'mimes:jpeg,png,webp'
            ]);

            $Tcategory = TradeAssurance::find($d_id);
            $Tcategory->tradeAssuranceCategory_title = $request->title;
            $Tcategory->tradeAssuranceCategory_arabic_title = $request->arabic_title;


            if ($request->hasFile('image')){

                $path = 'images/slider';
                $img = $request->file('image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);


                if ($Tcategory->tradeAssuranceCategory_image != null && file_exists($Tcategory->tradeAssuranceCategory_image)){
                    unlink($Tcategory->tradeAssuranceCategory_image);
                }
                $Tcategory->tradeAssuranceCategory_image = $path .'/'. $file_name;



            }

            $Tcategory->save();
            session()->flash('success', 'Category Updated Successfully');
            return redirect()->route('admin.trade.category.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
//        $slider=Slider::find($id);
//
//        if ($slider->slider_image != null && file_exists($slider->slider_image)){
//            unlink($slider->slider_image);
//        }
//        Slider::destroy($id);
//
//        return redirect()->route('slider.index');
    }
    public function deleteSlider($id)
    {
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.trade.category.index');
        }
        else
        {
            $d_id = decrypt($id);
            $Tcategory=TradeAssurance::find($d_id);

            if ($Tcategory->tradeAssuranceCategory_image != null && file_exists($Tcategory->tradeAssuranceCategory_image)){
                unlink($Tcategory->tradeAssuranceCategory_image);
            }
            TradeAssurance::destroy($d_id);
            session()->flash('success', 'Category Deleted Successfully');
            return redirect()->route('admin.trade.category.index');
        }
    }
}
