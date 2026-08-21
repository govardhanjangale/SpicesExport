<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 

class EnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Enquiry = DB::table('enquiries')
        ->join('products', 'enquiries.prod_id', '=', 'products.id')
        ->select('enquiries.*', 'products.product_name as product')
        ->paginate(30);

        $data=compact('Enquiry');
        return view('admin.enquiry',$data);    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
        'name' => 'required|string|max:255',
        'mobile' => 'required|string|max:13',
        'email' => 'required|email|max:255',
        'address' => 'required|string|max:500',
        'city' => 'required|string|max:100',
        'country' => 'required|string|max:100',
        'prod_id' => 'required',
        'message' => 'required|string|max:1000',
    ]);
    // echo 132;exit;
        $data= new Enquiry();
        $data->name=$request->name;
        $data->mobile=$request->mobile;
        $data->email=$request->email;
        $data->address=$request->address;
        $data->city=$request->city;
        $data->country=$request->country;
        $data->prod_id=$request->prod_id;
        $data->message=$request->message; 
        $data->save();

        return redirect()->back()->with('success', 'Enquiry form submitted successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Enquiry $enquiry)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Enquiry $enquiry)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enquiry $enquiry)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enquiry $enquiry,$id)
    {
        $deleteData=Enquiry::find(id: $id);
        if($deleteData)
        {
            $deleteData->delete();
             return redirect()->back()
                 ->with('success', 'Record Deleted successfully!');
        }
        return redirect()->back()->with('error', 'Something went wrong!');
    }


    
}
