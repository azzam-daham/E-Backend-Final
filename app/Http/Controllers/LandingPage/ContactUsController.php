<?php

namespace App\Http\Controllers\LandingPage;

use App\Http\Controllers\Controller;
use App\Http\Requests\landingPage\StoreContactUsRequest;
use App\Http\Resources\ContactUsResource;
use App\Models\ContactUs;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    public function store(StoreContactUsRequest $request){
        $data = $request->validated();
        $contact = ContactUs::create($data);
        return ContactUsResource::make($contact);
    }
}
