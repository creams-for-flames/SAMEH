<?php

namespace App\Http\Controllers\Admin;


use App\Models\Project;
use App\Models\Course;
use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectsController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->datatable)
            return view('admin.projects.index')->render();
        $result_set = Project::with('category');
        if ($request->input('query.q'))
            $result_set->where(function ($q) {
                $q->where('ar_title', 'like', '%' . \request('query.q') . '%')
                    ->orWhere('ar_title', 'like', '%' . \request('query.q') . '%');
            });
        if ($request->input('query.category_id'))
            $result_set->where('category_id', $request->input('query.category_id'));
        if ($request->input('query.status') == 'active')
            $result_set->where('status', 1);
        if ($request->input('query.status') == 'draft')
            $result_set->where('status', 0);
        if ($request->sort && in_array($request->input('sort.field'), ['sort', 'category_id', 'views', 'created_at', 'status']))
            $result_set->orderBy($request->input('sort.field'), $request->input('sort.sort', 'desc'));
        else
            $result_set->orderBy('sort', 'desc');
        $result_set = $result_set->paginate($request->input('pagination.perproject', 20), ['*'], 'pagination.project');
        return [
            'meta' => [
                "project" => $result_set->currentPage(),
                "projects" => $result_set->lastPage(),
                "perproject" => $result_set->perPage(),
                "total" => $result_set->total(),
                "sort" => "desc",
                "field" => "id"
            ],
            'data' => $result_set->items()
        ];
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,
            [
                'ar_title' => 'required',
                'en_title' => 'required',
                'img' => 'required',
            ]);
        $request->merge([
            'ar_description' => Str::limit(strip_tags($request->ar_body), 150),
            'en_description' => Str::limit(strip_tags($request->en_body), 150),
        ]);
        $project = Project::create($request->all());
        $project->details()->create([
            'ar_body' => $request->ar_body,
            'en_body' => $request->en_body,
        ]);
        return ['status' => 1, 'message' => 'تم الحفظ بنجاح', 'redirect_url' => route('admin.projects.index')];
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Project $project
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $project = Project::findOrFail($id);
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Project $project
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $this->validate($request,
            [
                'ar_title' => 'required',
                'en_title' => 'required',
                'img' => 'required',
            ]);
        $request->merge([
            'ar_description' => Str::limit(strip_tags($request->ar_body), 150),
            'en_description' => Str::limit(strip_tags($request->en_body), 150),
        ]);
        $project->update($request->all());
        $project->details->update([
            'ar_body' => $request->ar_body,
            'en_body' => $request->en_body,
        ]);
        return ['status' => 1, 'message' => 'تم الحفظ بنجاح',];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Project $project
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Project::findOrFail($id)->delete();
        return ['status' => 1];
    }


    /**
     * Toggle resource status.
     *
     * @param \App\Project $project
     * @return \Illuminate\Http\Response
     */
    public function status($id)
    {
        $project = Project::findOrFail($id);
        $project->update(['status' => $project->status ? 0 : 1]);
        return ['status' => 1];
    }

}
