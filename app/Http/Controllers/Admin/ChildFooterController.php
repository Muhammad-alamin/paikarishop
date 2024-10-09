<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChildFooter;
use App\Models\ParentFooter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChildFooterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data ['child_footer'] = DB::table('child_footers')
            ->join('parent_footers','child_footers.parent_footer_id', 'parent_footers.id')
            ->select('parent_footers.*','child_footers.*')
            ->orderBy('child_footers.id','DESC')
            ->get();
        return view('admin.childFooter.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['parent_footers'] = ParentFooter::all();
        return view('admin.childFooter.create',$data);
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
                'parent_footer_id' => 'required',
                'name' => 'required',
            ]);

            $parentFooter = new ChildFooter();
            $parentFooter->parent_footer_id = $request->parent_footer_id;
            $parentFooter->child_footer_name = $request->name;
            $parentFooter->child_footer_name_arabic = $request->name_arabic;


            $parentFooter->save();
            session()->flash('success', 'Footer Added Successfully');
            return redirect()->route('admin.child_footer.index');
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
        $data['parent_footers'] = ParentFooter::all();
        $data ['child_footer'] = ChildFooter::find($d_id);
        return view('admin.childFooter.edit',$data);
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
                'parent_footer_id' => 'required',
            ]);

            $parentFooter = ChildFooter::find($d_id);
            $parentFooter->parent_footer_id = $request->parent_footer_id;
            $parentFooter->child_footer_name = $request->name;
            $parentFooter->child_footer_name_arabic = $request->name_arabic;

            $parentFooter->save();
            session()->flash('success', 'Footer Updated Successfully');
            return redirect()->route('admin.child_footer.index');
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
            $parentFooter = ChildFooter::find($d_id);
            ChildFooter::destroy($d_id);
            session()->flash('success', 'Footer Deleted Successfully');
            return redirect()->route('admin.child_footer.index');
    }
}
