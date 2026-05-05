<?php

namespace App\Http\Controllers\Admin;


use App\Models\Statistic;
use App\Models\Course;
use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class StatisticController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->datatable)
            return view('admin.statistics.index');
        $result_set = Statistic::query();
        if ($request->input('query.q'))
            $result_set->where(function ($q) {
                $q->where('ar_title', 'like', '%' . \request('query.q') . '%')
                    ->orWhere('en_title', 'like', '%' . \request('query.q') . '%');
            });
        if ($request->input('query.status') == 'active')
            $result_set->where('status', 1);
        if ($request->input('query.status') == 'draft')
            $result_set->where('status', 0);
        if ($request->sort && in_array($request->input('sort.field'), ['sort', 'created_at', 'status']))
            $result_set->orderBy($request->input('sort.field'), $request->input('sort.sort', 'desc'));
        else
            $result_set->orderBy('sort', 'desc');
        $result_set = $result_set->paginate($request->input('pagination.perpage', 20), ['*'], 'pagination.page');
        return [
            'meta' => [
                "page" => $result_set->currentPage(),
                "pages" => $result_set->lastPage(),
                "perpage" => $result_set->perPage(),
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
        return view('admin.statistics.create');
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
                'icon' => ['required',],
            ]);
        Statistic::create($request->all());
        return ['status' => 1, 'message' => 'تم الحفظ بنجاح', 'redirect_url' => route('admin.statistics.index')];
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Statistic $statistic
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $statistic = Statistic::findOrFail($id);
        return view('admin.statistics.edit', compact('statistic'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Statistic $statistic
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $statistic = Statistic::findOrFail($id);
        $this->validate($request,
            [
                'ar_title' => 'required',
                'en_title' => 'required',
                'icon' => ['required',],
            ]);
        $statistic->update($request->all());
        return ['status' => 1, 'message' => 'تم الحفظ بنجاح',];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Statistic $statistic
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Statistic::findOrFail($id)->delete();
        return ['status' => 1];
    }


    /**
     * Toggle resource status.
     *
     * @param Statistic $statistic
     * @return \Illuminate\Http\Response
     */
    public function status($id)
    {
        $statistic = Statistic::findOrFail($id);
        $statistic->update(['status' => $statistic->status ? 0 : 1]);
        return ['status' => 1];
    }

}
