<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Categories=Categories::all();
        $data=compact('Categories');
        return view('admin.category',$data);
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categorycreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cat_name'=>'required',
            'cat_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Store image
        if ($request->hasFile('cat_image')) {
            $image = $request->file('cat_image');
            $name = time().'_'.$image->getClientOriginalName();
            $path = $image->move('images', $name); // stored in storage/app/public/images
        }

        $saveData= new Categories();
        $saveData->cat_name=$request->cat_name;
        $saveData->cat_image=$path;

         if($saveData->save())
        { 
           return redirect()->back()
                 ->with('success', 'Category save successfully!');
             
        }
        return redirect()->back()->with('error', 'Something went wrong!');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Categories $categories)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categories $categories,$id)
    {
       $Categories=Categories::find($id);
        $data=compact('Categories');
        return view('admin.editcategory',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categories $categories,$id)
    {
        $saveData=Categories::find($id);
        $request->validate([
            'cat_name'=>'required',
        ]);
        if ($request->hasFile('cat_image')) {
            $image = $request->file('cat_image');
            $name = time().'_'.$image->getClientOriginalName();
            $path = $image->move('images', $name); // stored in storage/app/public/images
            $saveData->cat_image=$path;
        }
        $saveData->cat_name=$request->cat_name;
        if($saveData->save())
        { 
           return redirect()->back()
                 ->with('success', 'Category Update successfully!');
             
        }
        return redirect()->back()->with('error', 'Something went wrong!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categories $categories,$id)
    {
        $deleteData=Categories::find(id: $id);
        if($deleteData)
        {
            $deleteData->delete();
             return redirect()->back()
                 ->with('success', 'Category Deleted successfully!');
        }
        return redirect()->back()->with('error', 'Something went wrong!');
    }
}
