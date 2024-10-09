<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParentFooter;
use Illuminate\Http\Request;

class PrentFooterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data ['parent_footer'] = ParentFooter::all();
        return view('admin.parentFooter.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.parentFooter.create');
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
                'name' => 'required',
            ]);

            $parentFooter = new ParentFooter();

            $parentFooter->parent_footer_name = $request->name;
            $parentFooter->parent_footer_name_arabic = $request->name_arabic;

            $parentFooter->save();
            session()->flash('success', 'Footer Added Successfully');
            return redirect()->route('admin.parent_footer.index');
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
        $data ['parent_footer'] = ParentFooter::find($d_id);
        return view('admin.parentFooter.edit',$data);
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

            $d_id = decrypt($id);
            $request->validate([
                'name' => 'required',
            ]);

            $parentFooter = ParentFooter::find($d_id);
            $parentFooter->parent_footer_name = $request->name;
            $parentFooter->parent_footer_name_arabic = $request->name_arabic;

            $parentFooter->save();
            session()->flash('success', 'Footer Updated Successfully');
            return redirect()->route('admin.parent_footer.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

    }
    public function delete($id)
    {

            $d_id = decrypt($id);
            $parentFooter = ParentFooter::find($d_id);
            ParentFooter::destroy($d_id);
            session()->flash('success', 'Footer Deleted Successfully');
            return redirect()->route('admin.parent_footer.index');
    }
}
