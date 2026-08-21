<?php

namespace App\Http\Controllers;

use App\Models\PackedProducts;
use Illuminate\Http\Request;
use Rinvex\Country\CountryLoader;

class PackedProductsController extends Controller
{
   
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        // $countries = countries(); 
        // echo '<pre>';

        // echo $count = count($countries);
      
        // print_r($countries);exit;
        $PackedProducts=PackedProducts::all();
        $data=compact('PackedProducts');
        return view('admin.packedproduct',$data);
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.addpackproduct');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pack_product_name'=>'required',
            'available'=>'required',
            'pack_prod_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Store image
        if ($request->hasFile('pack_prod_image')) {
            $image = $request->file('pack_prod_image');
            $name = time().'_'.$image->getClientOriginalName();
            $path = $image->move('images', $name); // stored in storage/app/public/images
        }

        $saveData= new PackedProducts();
        $saveData->pack_product_name=$request->pack_product_name;
        $saveData->available=$request->available;
        $saveData->pack_prod_image=$path;

         if($saveData->save())
        { 
           return redirect()->back()
                 ->with('success', 'Record save successfully!');
             
        }
        return redirect()->back()->with('error', 'Something went wrong!');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(PackedProducts $PackedProducts)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PackedProducts $PackedProducts,$id)
    {
       $PackedProducts=PackedProducts::find($id);
        $data=compact('PackedProducts');
        return view('admin.editpackproduct',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PackedProducts $PackedProducts,$id)
    {
        $saveData=PackedProducts::find($id);
        $request->validate([
            'pack_product_name'=>'required', 
            'available'=>'required'
        ]);
        if ($request->hasFile('pack_prod_image')) {
            $image = $request->file('pack_prod_image');
            $name = time().'_'.$image->getClientOriginalName();
            $path = $image->move('images', $name); // stored in storage/app/public/images
            $saveData->pack_prod_image=$path;
        }
        $saveData->pack_product_name=$request->pack_product_name;
        $saveData->available=$request->available;
        if($saveData->save())
        { 
           return redirect()->back()
                 ->with('success', 'Record Update successfully!');
             
        }
        return redirect()->back()->with('error', 'Something went wrong!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PackedProducts $PackedProducts,$id)
    {
        $deleteData=PackedProducts::find(id: $id);
        if($deleteData)
        {
            $deleteData->delete();
             return redirect()->back()
                 ->with('success', 'Record Deleted successfully!');
        }
        return redirect()->back()->with('error', 'Something went wrong!');
    }
}
