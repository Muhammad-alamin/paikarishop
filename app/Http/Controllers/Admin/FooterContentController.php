<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChildFooter;
use App\Models\FooterContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FooterContentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data ['footer_contents'] = DB::table('footer_contents')
            ->join('child_footers','footer_contents.child_footer_id', 'child_footers.id')
            ->select('child_footers.*','footer_contents.*')
            ->orderBy('footer_contents.id','DESC')
            ->get();
        return view('admin.footerContent.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['child_footers'] = ChildFooter::all();
        return view('admin.footerContent.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request);
            $request->validate([
                'title' => 'required',
                'content' => 'required',
            ]);

            $parentFooter = new FooterContent();
            $parentFooter->child_footer_id = $request->child_footer_id;
            $parentFooter->title = $request->title;
            $parentFooter->content = $request->content;
            $parentFooter->title_arabic = $request->title_arabic;
            $parentFooter->content_arabic = $request->content_arabic;

            if ($request->hasFile('image')){

                $path = 'images/content';
                $img = $request->file('image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);

                if ($parentFooter->image != null && file_exists($parentFooter->image)){
                    unlink($parentFooter->image);
                }

                $parentFooter->image = $path .'/'. $file_name;

            }

            $parentFooter->save();
            session()->flash('success', 'Content Added Successfully');
            return redirect()->route('admin.footer_content.index');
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
        $data['child_footers'] = ChildFooter::all();
        $data ['footer_content'] = FooterContent::find($d_id);
        return view('admin.footerContent.edit',$data);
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
                'title' => 'required',
                'content' => 'required',
            ]);

            $parentFooter = FooterContent::find($d_id);
            $parentFooter->child_footer_id = $request->child_footer_id;
            $parentFooter->title = $request->title;
            $parentFooter->content = $request->content;
            $parentFooter->title_arabic = $request->title_arabic;
            $parentFooter->content_arabic = $request->content_arabic;

            if ($request->hasFile('image')){

                $path = 'images/content';
                $img = $request->file('image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);

                if ($parentFooter->image != null && file_exists($parentFooter->image)){
                    unlink($parentFooter->image);
                }

                $parentFooter->image = $path .'/'. $file_name;

            }

            $parentFooter->save();
            session()->flash('success', 'Content Updated Successfully');
            return redirect()->route('admin.footer_content.index');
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
            $parentFooter = FooterContent::find($d_id);
            if ($parentFooter->image != null && file_exists($parentFooter->image)){
                unlink($parentFooter->image);
            }
            FooterContent::destroy($d_id);
            session()->flash('success', 'Content Deleted Successfully');
            return redirect()->route('admin.footer_content.index');
    }
}
