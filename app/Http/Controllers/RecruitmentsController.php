<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recruitment;
use App\Models\Category;
use App\Models\Application;
use Illuminate\Validation\Rule;

class RecruitmentsController extends Controller
{
    public function index()
    {
        $data = Recruitment::with('details')->get();

        return view('front.recruitments.index',compact('data'));

    }
    public function create($id)
    {
        $item = Recruitment::findOrFail($id);
        $data = Category::where('type','application')->get();
        return view('front.recruitments.create',compact('data','item'));

    }

    public function store(Request $request , $id)
    {
        $this->validate($request,
            [
                'full_name' => 'required',
                'nationality' => 'required',
                'email' => ["required",
                Rule::unique('applications')->where(function ($query) use($request , $id) {
                    return $query->where('email', $request->email)
                    ->where('recruitment_id', $id);
                }),
            ],
                'mobile' => "required",
                'birth_date' => "required",
                'gender' => "required",
                'qualification' => "required",
                'job_title' => "required",
                'specialization' => "required",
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
                'experience'=>$request->experience,
                'category_id'=>$request->category_id,
                'recruitment_id'=>$id,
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
