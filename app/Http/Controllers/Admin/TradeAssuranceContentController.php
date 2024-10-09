<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TradeAssurance;
use App\Models\TradeAssuranceContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TradeAssuranceContentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data ['trade_assurance_content'] = DB::table('trade_assurance_contents')
            ->join('trade_assurances','trade_assurance_contents.trade_assurance_category_id', 'trade_assurances.id')
            ->select('trade_assurances.*','trade_assurance_contents.*')
            ->orderBy('trade_assurance_contents.id','DESC')
            ->get();
        return view('admin.tradeAssuranceContent.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['trade_assurance'] = TradeAssurance::all();
        return view('admin.tradeAssuranceContent.create', $data);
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
                'trade_assurance_id' => 'required',
                'content_title' => 'required',
                'content_arabic_title' => 'required',
                'content' => 'required',
                'arabic_content' => 'required',
            ]);

            $TAC = new TradeAssuranceContent();
            $TAC->trade_assurance_category_id = $request->trade_assurance_id;
            $TAC->content_title = $request->content_title;
            $TAC->content_arabic_title = $request->content_arabic_title;
            $TAC->content = $request->content;
            $TAC->arabic_content = $request->arabic_content;


            $TAC->save();
            session()->flash('success', 'Content Added Successfully');
            return redirect()->route('admin.trade_assurance_content.index');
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
        $data['trade_assurance'] = TradeAssurance::all();
        $data ['trade_assurance_content'] = TradeAssuranceContent::find($d_id);
        return view('admin.tradeAssuranceContent.edit',$data);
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
                'content_title' => 'required',
                'content_arabic_title' => 'required',
                'content' => 'required',
                'arabic_content' => 'required',
            ]);


            $TAC = TradeAssuranceContent::find($d_id);
            $TAC->trade_assurance_category_id = $request->trade_assurance_category_id;
            $TAC->content_title = $request->content_title;
            $TAC->content_arabic_title = $request->content_arabic_title;
            $TAC->content = $request->content;
            $TAC->arabic_content = $request->arabic_content;

            $TAC->save();
            session()->flash('success', 'Content Updated Successfully');
            return redirect()->route('admin.trade_assurance_content.index');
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
            $parentFooter = TradeAssuranceContent::find($d_id);
            TradeAssuranceContent::destroy($d_id);
            session()->flash('success', 'Content Deleted Successfully');
            return redirect()->route('admin.trade_assurance_content.index');
    }
}
