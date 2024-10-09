<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data ['categories'] = Category::all();
        return view('admin.category.index',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (auth()->user()->demo_id == 1){
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.category.index');
        }
        else
        {
            $request->validate([
                'name' => 'required',
                'image' => 'mimes:jpeg,png,webp,svg'
            ]);

            $category = new Category();

            $category->category_name = $request->name;
            $category->category_name_arabic = $request->category_name_arabic;
            $category->category_banner_title = $request->category_banner_title;
            $category->category_banner_title_arabic = $request->category_banner_title_arabic;
            $category->category_banner_description = $request->category_banner_description;
            $category->category_banner_description_arabic = $request->category_banner_description_arabic;
            $category->category_banner_link = $request->category_banner_link;
            $category->category_banner_status = 'on';

            if ($request->has('top_category'))
            {
                $category->top_category = $request->top_category;
            }
            if ($request->has('display_homepage'))
            {
                $category->display_homepage = $request->display_homepage;
            }

            if ($request->hasFile('image')){

                $path = 'images/category';
                $img = $request->file('image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);

                if ($category->category_image != null && file_exists($category->category_image)){
                    unlink($category->category_image);
                }

                $category->category_image = $path .'/'. $file_name;

            }

            if ($request->hasFile('category_banner_image')){

                $path = 'images/category';
                $img = $request->file('category_banner_image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);

                if ($category->category_banner_image != null && file_exists($category->category_banner_image)){
                    unlink($category->category_banner_image);
                }

                $category->category_banner_image = $path .'/'. $file_name;

            }

            $category->save();
            session()->flash('success', 'Category Added Successfully');
            return redirect()->route('admin.category.index');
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
        $data ['category'] = Category::find($d_id);
        return view('admin.category.edit',$data);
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
        if (auth()->user()->demo_id == 1){
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('category.index');
        }
        else
        {
            $d_id = decrypt($id);
            $request->validate([
                'category_name' => 'required',
                'image' => 'mimes:jpeg,png,webp,svg'
            ]);

            $category = Category::find($d_id);
            $category->category_name = $request->category_name;
            $category->category_name_arabic = $request->category_name_arabic;
            $category->category_banner_title = $request->category_banner_title;
            $category->category_banner_title_arabic = $request->category_banner_title_arabic;
            $category->category_banner_description = $request->category_banner_description;
            $category->category_banner_description_arabic = $request->category_banner_description_arabic;
            $category->category_banner_link = $request->category_banner_link;
            $category->category_banner_status = 'on';

            if ($request->has('top_category'))
            {
                $category->top_category = $request->top_category;
            }
            if ($request->has('display_homepage'))
            {
                $category->display_homepage = $request->display_homepage;
            }

            if ($request->hasFile('image'))
            {

                $path = 'images/category';
                $img = $request->file('image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);


                if ($category->category_image != null && file_exists($category->category_image)){
                    unlink($category->category_image);
                }

                $category->category_image = $path .'/'. $file_name;

            }

            if ($request->hasFile('category_banner_image')){

                $path = 'images/category';
                $img = $request->file('category_banner_image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);

                if ($category->category_banner_image != null && file_exists($category->category_banner_image)){
                    unlink($category->category_banner_image);
                }

                $category->category_banner_image = $path .'/'. $file_name;

            }

            $category->save();
            session()->flash('success', 'Category Updated Successfully');
            return redirect()->route('admin.category.index');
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

    }
    public function deleteCat($id)
    {
        if (auth()->user()->demo_id == 1){
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.category.index');
        }
        else
        {
            $d_id = decrypt($id);
            $category=Category::find($d_id);

            if ($category->category_image != null && file_exists($category->category_image)){
                unlink($category->category_image);
            }
            Category::destroy($d_id);
            session()->flash('success', 'Category Deleted Successfully');
            return redirect()->route('admin.category.index');
        }
    }

    public function updateStatus(Request $request)
    {
        // Retrieve category ID and status from the request
        $categoryId = $request->input('id');
        $status = $request->input('status');

        // Update the category_banner_status in the database
        $category = Category::findOrFail($categoryId);
        $category->category_banner_status = $status;
        $category->save();

        // You can return a response if needed
        return response()->json(['success' => true]);
    }
}
