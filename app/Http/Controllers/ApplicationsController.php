<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Application;

use Illuminate\Validation\Rule;

class ApplicationsController extends Controller
{
 
    public function create()
    {
        $data = Category::where('type','application')->get();
        return view('front.applications.create',compact('data'));

    }

    public function store(Request $request)
    {
        $this->validate($request,
            [
                'full_name' => 'required',
                'nationality' => 'required',
                'email' => "required",
                'mobile' => "required",
                'birth_date' => "required",
                'gender' => "required",
                'qualification' => "required",
                'job_title' => "required",
                'specialization' => "required",
                'cv_link' => "required",
                'experience' => "required",
                 'category_id' => ['required', Rule::exists('categories', 'id')->where('type', 'application')->whereNull('deleted_at')],
                'cv_file' => ['required','file','mimes:jpg,jpeg,docx,pdf'],

            ]);

            $data = [
                'full_name'=>$request->full_name,
                'nationality'=>$request->nationality,
                'email'=>$request->email,
                'mobile'=>$request->mobile,
                'birth_date'=>\Carbon\Carbon::parse($request->birth_date),
                'gender'=>$request->gender,
                'qualification'=>$request->qualification,
                'job_title'=>$request->job_title,
                'specialization'=>$request->specialization,
                'cv_link'=>$request->cv_link,
                'experience'=>$request->experience,
                 'category_id'=>$request->category_id,
            ];
            $item = Application::create($data);


        if ($request->hasFile('cv_file')) {
            if ($request->file('cv_file')->isValid()) {
                $application_path = 'uploads/applications';
                $destinationPath = public_path($application_path);
                if (file_exists($destinationPath)) {
                    \Storage::makeDirectory($destinationPath);
                }
                $extension = strtolower($request->file("cv_file")->getClientOriginalExtension());
                $cv_file = $item->id.'-'.time().'-'.uniqid().'.'.$extension;
                $request->file("cv_file")->move($destinationPath, $cv_file);
                $item->cv_file= $application_path.'/'.$cv_file;
                $item->save();
            }
        }

        return redirect()->back()->with('status', __('status.success.msg'));;


    }
}
