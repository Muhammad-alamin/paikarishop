<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attributes;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPriceRange;
use App\Models\ParentSubCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreateProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Product::with(['attributes', 'priceRanges', 'category', 'subCategory'])->where('vendor_id',auth()->user()->id)->get();

        return view('admin.product.index', compact('products'));
    }

    public function details($id){

        $d_id = decrypt($id);
        $product = Product::with(['attributes', 'priceRanges', 'category', 'user', 'subCategory'])->where('id',$d_id)->first();

        return view('admin.product.details', compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create()
    {
        $data['categories'] = Category::all();
        $data ['users'] = User::all();
        return view('admin.product.create',$data);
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
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.products.index');
        }
        else
        {
            $request->validate([
                'category_id' => 'required',
                'parent_sub_cat' => 'required',
                'product_name' => 'required',
                'product_image' => 'mimes:jpeg,png,webp,svg',
                'thumbnail_image' => 'mimes:jpeg,png,webp,svg',
                'product_regular_price' => 'required',
                'stock' => 'required',
                'product_status' => 'required',
//            'video' => 'mimes:mp4,ogx,oga,ogv,ogg,webm',
            ]);

            $data =  new Product();

            $data->category_id = $request->category_id;
            $data->sub_category_id = $request->parent_sub_cat;
            $data->vendor_id = auth()->user()->id;
            $data->product_name = $request->product_name;
            $data->product_description = $request->product_description;
            $data->sku = $request->sku;
            $data->product_code = $request->product_code;
            $data->product_buying_date = $request->product_buying_date;
            $data->product_regular_price = $request->product_regular_price;
            $data->product_form = $request->product_form;
            $data->stock = $request->stock;
            $data->order_min_quantity = $request->order_min_quantity;
            $data->product_status = $request->product_status;

            if ($request->has('featured_product'))
            {
                $data->featured_products = $request->featured_product;
            }
            if ($request->has('best_selling'))
            {
                $data->best_selling_products = $request->best_selling;
            }
            if ($request->has('popular_product'))
            {
                $data->popular_products = $request->popular_product;
            }

            $data->created_at = \Carbon\Carbon::now()->toDateTimeString();

            $getProduct=[];
            if($request->hasFile('images'))
            {
                $products = $request->file('images');

                foreach ( $products as $eachProduct) {
                    $path = 'images/products/';
                    $file_name = rand(0000,9999).'-'.$eachProduct->getClientOriginalName();
                    $eachProduct->move($path,$file_name);
                    //Image::make($eachProduct)->resize(500,370)->save($path.$file_name);

                    $getProduct[] = $file_name;

                }

                $singleProduct = json_encode($getProduct);

                $data->product_image = $singleProduct;

            }
            if ($request->hasFile('thumbnail_image')){

                $path = 'images/products/';
                $img = $request->file('thumbnail_image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);
                // Image::make($img)->resize(700, 650)->save(public_path('images/products/').$file_name);
//            $img->move($path,$file_name);


                $data->product_thumbnail_image = $file_name;

            }
            if ($request->hasFile('video')){

                $path = 'images/products/video/';
                $img = $request->file('video');
                $file_name = $img->getClientOriginalName();
                $img->move($path,$file_name);


                $data->video = $file_name;

            }

            $data->Save();

                $d = $request->all();
                foreach ($d['product_sku'] as $key=>$val){
                    if(!empty($val)){

                        $attribute = new Attributes();
                        $attribute->product_id = $data->id;
                        $attribute->attributes_sku = $val;
                        $attribute->attributes_colour = $d['product_colour'][$key];
                        $attribute->attributes_size = $d['product_size'][$key];
                        $attribute->attributes_price = $d['product_price'][$key];
                        $attribute->attributes_stock = $d['product_stock'][$key];
                        $attribute->save();
                    }
                }

                foreach ($d['price_range'] as $key=>$val){
                    if(!empty($val)){

                        $PriceRange = new ProductPriceRange();
                        $PriceRange->product_id = $data->id;
                        $PriceRange->selector_range = $d['selector_range'][$key];
                        $PriceRange->min_quantity_range = $d['min_quantity_range'][$key];
                        $PriceRange->max_quantity_range = $d['max_quantity_range'][$key];
                        $PriceRange->price_range = $val;
                        $PriceRange->save();
                    }
                }

            session()->flash('success', 'Product Created Successfully');
            return redirect()->route('admin.products.index');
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
        $product = Product::with(['attributes', 'priceRanges', 'subCategory'])->findOrFail($d_id);
        // dd($product);
        $categories = Category::all();
        return view('admin.product.edit', compact('product', 'categories'));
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
        // dd($request);
        $d_id = decrypt($id);

        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.products.index');
        }
        else
        {
            $request->validate([
                'category_id' => 'required',
                'parent_sub_cat' => 'required',
                'product_name' => 'required',
                'product_image' => 'mimes:jpeg,png,webp,svg',
                'thumbnail_image' => 'mimes:jpeg,png,webp,svg',
                'product_regular_price' => 'required',
                'stock' => 'required',
                'product_status' => 'required',
//            'video' => 'mimes:mp4,ogx,oga,ogv,ogg,webm',
            ]);

            $data = Product::find($d_id);

            $data->category_id = $request->category_id;
            $data->sub_category_id = $request->parent_sub_cat;
            $data->vendor_id = auth()->user()->id;
            $data->product_name = $request->product_name;
            $data->product_description = $request->product_description;
            $data->sku = $request->sku;
            $data->product_code = $request->product_code;
            $data->product_buying_date = $request->product_buying_date;
            $data->product_regular_price = $request->product_regular_price;
            $data->product_form = $request->product_form;
            $data->stock = $request->stock;
            $data->order_min_quantity = $request->order_min_quantity;
            $data->product_status = $request->product_status;

            if ($request->has('featured_product'))
            {
                $data->featured_products = $request->featured_product;
            }
            if ($request->has('best_selling'))
            {
                $data->best_selling_products = $request->best_selling;
            }
            if ($request->has('popular_product'))
            {
                $data->popular_products = $request->popular_product;
            }

            $data->created_at = \Carbon\Carbon::now()->toDateTimeString();

            $getProduct=[];
            if($request->hasFile('images'))
            {
                $products = $request->file('images');

                foreach ( $products as $eachProduct) {
                    $path = 'images/products/';
                    $file_name = rand(0000,9999).'-'.$eachProduct->getClientOriginalName();
                    $eachProduct->move($path,$file_name);
                    //Image::make($eachProduct)->resize(500,370)->save($path.$file_name);

                    $getProduct[] = $file_name;

                }

                $images = json_decode($data->product_image);
                $path = 'images/products/';
                foreach ($images as $eachImage){
                    unlink($path . $eachImage);
                }

                $singleProduct = json_encode($getProduct);

                $data->product_image = $singleProduct;

            }
            if ($request->hasFile('thumbnail_image')){

                $path = 'images/products/';
                $img = $request->file('thumbnail_image');
                $file_name = rand(0000,9999).'-'.$img->getFilename().'.'.$img->getClientOriginalExtension();
                $img->move($path,$file_name);

                if ($data->product_thumbnail_image != null && file_exists($data->product_thumbnail_image)){
                    unlink($data->product_thumbnail_image);
                }

                $data->product_thumbnail_image = $file_name;

            }
            if ($request->hasFile('video')){

                $path = 'images/products/video/';
                $img = $request->file('video');
                $file_name = $img->getClientOriginalName();
                $img->move($path,$file_name);


                $data->video = $file_name;

            }

            $data->Save();

            $d = $request->all();
            $attributes = Attributes::where('product_id', $d_id)->get();

            foreach ($d['product_sku'] as $key => $skuData) {
                if (!empty($skuData)) {
                    if (isset($attributes[$key])) {
                        $sku = $attributes[$key];
                    } else {
                        $sku = new Attributes();
                        $sku->product_id = $d_id;
                    }

                    $sku->attributes_sku = $d['product_sku'][$key];
                    $sku->attributes_colour = $d['product_colour'][$key];
                    $sku->attributes_size = $d['product_size'][$key];
                    $sku->attributes_price = $d['product_price'][$key];
                    $sku->attributes_stock = $d['product_stock'][$key];
                    $sku->save();
                }
            }

            $priceRange = ProductPriceRange::where('product_id', $d_id)->get();

            foreach ($d['price_range'] as $key => $price) {
                if (!empty($price)) {
                    if (isset($priceRange[$key])) {
                        $price = $priceRange[$key];
                    } else {
                        $price = new ProductPriceRange();
                        $price->product_id = $d_id;
                    }

                    $price->selector_range = $d['selector_range'][$key];
                    $price->min_quantity_range = $d['min_quantity_range'][$key];
                    $price->max_quantity_range = $d['max_quantity_range'][$key];
                    $price->price_range = $d['price_range'][$key];
                    $price->save();
                }
            }

            session()->flash('success', 'Product Created Successfully');
            return redirect()->route('admin.products.index');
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

    public function delete($id){
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.products.index');
        }
        else
        {
            $d_id = decrypt($id);
            $product = Product::find($d_id);
                $images = json_decode($product->product_image);
                $path = 'images/products/';

                // foreach ($images as $eachImage) {
                //     unlink($path . $eachImage);
                // }
                Product::destroy($d_id);
                session()->flash('success', 'Product Deleted Successfully');
                return redirect()->route('admin.products.index');
        }

    }

    public function productList(){
        $data ['products'] = DB::table('products')
            ->join('categories','products.category_id', 'categories.id')
            ->join('users','products.user_id', 'users.id')
            ->join('brands','products.brand_id', 'brands.id')
            ->select('categories.category_name','users.name','brands.brand_name','products.*')
            ->orderBy('products.id','DESC')
            ->get();
        return view('admin.stock.product',$data);
    }

    public function stockEdit($id){
        $product_id = Crypt::decryptString($id);
        $data['product']= Product::find($product_id);
        return view('admin.stock.edit',$data);
    }

    public function stockUpdate(Request $request, $id){
        if (auth()->user()->demo_id == 1) {
            session()->flash('error', 'Demo account are not change anything! thanks');
            return redirect()->route('admin.stock.product');
        }
        else
        {
            $request->validate([
                'product_quantity' => 'required',
            ]);
            $product_id = Crypt::decryptString($id);
            $product = Product::find($product_id);

            $product->product_quantity = $request->product_quantity;
            $product->save();
            session()->flash('success', 'Stock Updated Successfully');
            return redirect()->route('admin.stock.product');
        }
    }
}
