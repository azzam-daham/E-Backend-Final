<?php

namespace App\Http\Controllers;

use App\Http\Resources\ContactUsResource;
use App\Models\ContactUs;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = ContactUs::paginate(15);
        return ContactUsResource::collection($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $contact = ContactUs::find($id);
        return ContactUsResource::make($contact);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $contact = ContactUs::find($id);

        if($contact){
            $contact->delete();
            return response()->json(['data'=> 'Deleted succsefully']);
        }else{
            return response()->json(['data'=> 'there is no contact with this ID']);
        }
    }
}
