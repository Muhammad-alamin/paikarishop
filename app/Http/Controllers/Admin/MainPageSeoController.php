<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomePageSeo;
use Illuminate\Http\Request;

class MainPageSeoController extends Controller
{
    public function create()
    {
        // Check if SEO settings already exist
        $seoSettings = HomePageSeo::first();

        // If settings exist, pass them to the view
        if ($seoSettings) {
            return view('admin.mainPageSeo.create', compact('seoSettings'));
        }

        // If no settings exist, pass an empty object to the view
        $seoSettings = new HomePageSeo();

        return view('admin.mainPageSeo.create', compact('seoSettings'));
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
            'mainpage_seo_title' => 'required',
            'mainpage_seo_keywords' => 'required',
            'mainpage_seo_description' => 'required',
        ]);

        HomePageSeo::create($request->all());

        session()->flash('success', 'SEO Settings Added Successfully');
        return redirect()->back();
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
        $request->validate([
            'mainpage_seo_title' => 'required',
            'mainpage_seo_keywords' => 'required',
            'mainpage_seo_description' => 'required',
        ]);

        $seoSettings = HomePageSeo::findOrFail($id);
        $seoSettings->update($request->all());

        session()->flash('success', 'SEO Settings Updated Successfully');
        return redirect()->back();
    }
}
