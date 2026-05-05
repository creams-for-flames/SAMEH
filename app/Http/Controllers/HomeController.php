<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends BaseController
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        event('home');
        return view('front.home.index');
    }


    public function subscribe(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email'
        ]);
        $email = $request->input('email');
        if (Subscriber::where('email', $email)->count())
            return ['status' => 1, 'message' => __('You Already Subscribed!')];
        Subscriber::create([
            'email' => $email,
            'hash' => Str::random(20),
            'status' => 1,
        ]);
        return ['status' => 1, 'message' => __('Subscribed successfully')];

    }

    public function contact(Request $request)
    {
        if ($request->method() == 'GET')
            return view('front.contact');
        $this->validate($request, [
            'name' => ['required'],
            'email' => ['required'],
            'phone' => ['required'],
            'details' => ['required'],
        ]);
        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'details' => $request->details,
            'ip' => get_client_ip(),
            'seen' => 0,
        ]);
        return ['status' => 1];
    }

}
