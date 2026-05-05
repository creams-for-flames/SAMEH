<?php

namespace App\Http\Controllers\Admin;


use App\Models\Client;
use App\Models\Course;
use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class ClientsController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->datatable)
            return view('admin.clients.index');
        $result_set = Client::query();
        if ($request->input('query.q'))
            $result_set->where(function ($q) {
                $q->where('url', 'like', '%' . \request('query.q') . '%')
                    ->orWhere('url', 'like', '%' . \request('query.q') . '%');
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
        return view('admin.clients.create');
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
                'img' => ['required',],
            ]);
        Client::create($request->all());
        return ['status' => 1, 'message' => 'تم الحفظ بنجاح', 'redirect_url' => route('admin.clients.index')];
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Client $client
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('admin.clients.edit', compact('client'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Client $client
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        $this->validate($request,
            [
                'ar_title' => 'required',
                'en_title' => 'required',
                'img' => ['required',],
            ]);
        $client->update($request->all());
        return ['status' => 1, 'message' => 'تم الحفظ بنجاح',];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Client $client
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Client::findOrFail($id)->delete();
        return ['status' => 1];
    }


    /**
     * Toggle resource status.
     *
     * @param Client $client
     * @return \Illuminate\Http\Response
     */
    public function status($id)
    {
        $client = Client::findOrFail($id);
        $client->update(['status' => $client->status ? 0 : 1]);
        return ['status' => 1];
    }

}
