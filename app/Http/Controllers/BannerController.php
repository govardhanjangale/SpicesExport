<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banner= Banner::all();
        $data=compact('banner');
        return view('admin.banner',$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.bannercreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = new Banner();
        $data->title=$request->title;
        $data->description=$request->description;

        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time().'_'.$image->getClientOriginalName();
            $path = $image->move('images', $name); // stored in storage/app/public/images
            $data->image=$path;
        }
         if($data->save())
        { 
           return redirect()->back()
                 ->with('success', 'Banner Update successfully!');
             
        }
        return redirect()->back()->with('error', 'Something went wrong!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Banner $banner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Banner $banner,$id)
    {
        $banner = Banner::find($id);
        $data=compact('banner');
        return view('admin.banneredit',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Banner $banner,$id)
    {
        $data = Banner::find($id);
        $data->title=$request->title;
        $data->description=$request->description;

        $request->validate([
            'title'=>'required',
            'description'=>'required',
        ]);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time().'_'.$image->getClientOriginalName();
            $path = $image->move('images', $name); // stored in storage/app/public/images
            $data->image=$path;
        }
         if($data->save())
        { 
           return redirect()->back()
                 ->with('success', 'Banner Update successfully!');
             
        }
        return redirect()->back()->with('error', 'Something went wrong!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Banner $banner,$id)
    {
        $deleteData = Banner::find($id);
          if($deleteData)
        {
            $deleteData->delete();
             return redirect()->back()
                 ->with('success', 'Banner Deleted successfully!');
        }
        return redirect()->back()->with('error', 'Something went wrong!');
    }
}
