<?php

namespace App\Http\Controllers\Admin;

use App\Contact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ContactsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $result_set = Contact::orderBy('id', 'desc')->paginate();
        Contact::where('seen', 0)->whereIn('id', $result_set->pluck('id')->toArray())->update(['seen' => 1]);
        \Cache::forget('contact_inbox_count');
        return view('admin/contacts/index', compact('result_set'));
    }

}
