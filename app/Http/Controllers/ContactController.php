<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Mail;
use App\Mail\ContactFormMail;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Contact = Contact::paginate(30);
        $data=compact('Contact');
        return view('admin.contactus',$data);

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
        'regards' => 'required|string|max:255',
        'message' => 'required|string|max:1000',
    ]);

    $data1 = [
        'name' => $request->name,
        'email' => $request->email, // user email (test@gmail.com)
        'message' => $request->message,
    ];

    // Send email TO your business email
    Mail::to('govardhanjangale@gmail.com')
        ->send(new ContactFormMail($data1));


        $data= new Contact();
        $data->name=$request->name;
        $data->mobile=$request->mobile;
        $data->email=$request->email;
        $data->address=$request->address;
        $data->city=$request->city;
        $data->country=$request->country;
        $data->regards=$request->regards;
        $data->message=$request->message; 
        $data->save();
        return redirect()->back()->with('success', 'Contact form submitted successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contact $contact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact,$id)
    {
        $deleteData=Contact::find(id: $id);
        if($deleteData)
        {
            $deleteData->delete();
             return redirect()->back()
                 ->with('success', 'Record Deleted successfully!');
        }
        return redirect()->back()->with('error', 'Something went wrong!');
    }

}
