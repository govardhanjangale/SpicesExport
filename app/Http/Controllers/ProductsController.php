<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $product = DB::table('products')
        ->join('categories', 'products.cat_id', '=', 'categories.id')
        ->select('products.*', 'categories.cat_name as category_name')
        ->get();

        $data=compact('product');
        return view('admin.product',$data);    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category= Categories::all();
        $data=compact('category');
        return view('admin.productcreate',$data);    
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $request->validate([
    'product_name'   => 'required|max:255',
    'prod_image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    'prod_desc'      => 'required',
    'making_process' => 'required',
    'why_product'    => 'required',
    'pack_image'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    'pack_size'      => 'required',
    'pack_varieties' => 'required',
    'cat_id' => 'required',
]);
        // echo  $request->making_process;

        // Store image
        if ($request->hasFile('prod_image')) {
            $image = $request->file('prod_image');
            $name = time().'_'.$image->getClientOriginalName();
            $prod_image = $image->move('images', $name); // stored in storage/app/public/images
        }

        if ($request->hasFile('pack_image')) {
            $image = $request->file('pack_image');
            $name = time().'_'.$image->getClientOriginalName();
            $pack_image = $image->move('images', $name); // stored in storage/app/public/images
        }

        // if ($request->hasFile('banner_image')) {
        //     $image = $request->file('banner_image');
        //     $name = time().'_'.$image->getClientOriginalName();
        //     $banner_image = $image->move('images', $name); // stored in storage/app/public/images
        // }

        $saveData= new Products();
        $saveData->product_name=$request->product_name;
        $saveData->cat_id=$request->cat_id;
        $saveData->prod_image=$prod_image; 
        // $saveData->banner_image=$banner_image; 

        $saveData->prod_desc=$request->prod_desc;
        $saveData->making_process=$request->making_process;
        $saveData->why_product=$request->why_product;
        $saveData->pack_image=$pack_image;

        $saveData->pack_size=$request->pack_size;
        $saveData->pack_varieties=$request->pack_varieties;
 
        if($saveData->save())
        {
            return redirect()->back()->with('success', 'Product Create successfully!');
        }
        else
        {
            return redirect()->back()->with('error', 'Something went wrong!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Products $products,$id)
    {
        $product = DB::table('products')
        ->join('categories', 'products.cat_id', '=', 'categories.id')
        ->select('products.*', 'categories.cat_name as category_name')
        ->where('products.id',$id)
        ->get();

        $data=compact('product');
        return view('admin.productview',$data); 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Products $products,$id)
    {
        $product = DB::table('products')
        ->join('categories', 'products.cat_id', '=', 'categories.id')
        ->select('products.*', 'categories.cat_name as category_name')
        ->where('products.id',$id)
        ->get();

     

        $category= Categories::all();
        $data=compact('category','product');
        return view('admin.productedit',$data); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Products $products,$id)
    {

        $request->validate([
    'product_name'   => 'required|max:255',
    'prod_desc'      => 'required',
    'making_process' => 'required',
    'why_product'    => 'required',
    'pack_size'      => 'required',
    'pack_varieties' => 'required',
    'cat_id' => 'required',
]);
        
        $saveData=  Products::find($id);
        if ($request->hasFile('prod_image')) {
            $image = $request->file('prod_image');
            $name = time().'_'.$image->getClientOriginalName();
            $prod_image = $image->move('images', $name); // stored in storage/app/public/images
            $saveData->prod_image=$prod_image; 
        }

        if ($request->hasFile('pack_image')) {
            $image = $request->file('pack_image');
            $name = time().'_'.$image->getClientOriginalName();
            $pack_image = $image->move('images', $name); // stored in storage/app/public/images
            $saveData->pack_image=$pack_image;
        }

        //  if ($request->hasFile('banner_image')) {
        //     $image = $request->file('banner_image');
        //     $name = time().'_'.$image->getClientOriginalName();
        //     $banner_image = $image->move('images', $name); // stored in storage/app/public/images
        //     $saveData->banner_image=$banner_image;
        // }

        
        $saveData->product_name=$request->product_name;
        $saveData->cat_id=$request->cat_id;
       

        $saveData->prod_desc=$request->prod_desc;
        $saveData->making_process=$request->making_process;
        $saveData->why_product=$request->why_product;
        

        $saveData->pack_size=$request->pack_size;
        $saveData->pack_varieties=$request->pack_varieties;
        if($saveData->save())
        { 
           return redirect()->route('admin.viewProduct', $id)
                 ->with('success', 'Product updated successfully!');
             
        }
        return redirect()->back()->with('error', 'Something went wrong!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Products $products,$id)
    {
        $data= Products::find($id);
        if($data)
        {
            $data->delete();
            return redirect()->back()->with('success', 'Product Deleted successfully!');
        }
        return redirect()->back()->with('error', 'Something went wrong!');
    }
}
