<?php

namespace App\Http\Controllers\Admin;

use App\Models\Link;
use App\Models\Menu;
use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class LinksController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Menu $menu)
    {
        $result_set = $menu->links();
        if ($request->input('query.q'))
            $result_set->where(function ($q) {
                $q->where('ar_title', 'like', '%' . \request('query.q') . '%')
                    ->orWhere('en_title', 'like', '%' . \request('query.q') . '%');
            });
        if ($request->sort && in_array($request->input('sort.field'), ['sort']))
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
    public function create(Menu $menu)
    {
        return view('admin.menus.links.create', compact('menu'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Menu $menu)
    {
        $this->validate($request,
            [
                'ar_title' => 'required',
                'en_title' => 'required',
                'link' => 'required',
            ]);
        $link = $menu->links()->create($request->all());
        return ['status' => 1, 'message' => 'تم الحفظ', 'data' => $link];
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Post $post
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $link = Link::findOrFail($id);
        return view('admin.menus.links.edit', compact('link'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Post $post
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $link = Link::findOrFail($id);
        $this->validate($request,
            [
                'ar_title' => 'required',
                'en_title' => 'required',
            ]);
        $link->update($request->all());
        return ['status' => 1, 'message' => 'تم الحفظ', 'data' => $link];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Post $post
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Link::findOrFail($id)->delete();
        return ['status' => 1];
    }


    /**
     * Toggle resource status.
     *
     * @param \App\Post $post
     * @return \Illuminate\Http\Response
     */
    public function status($id)
    {
        $link = Link::findOrFail($id);
        $link->update(['status' => $link->status ? 0 : 1]);
        return ['status' => 1];
    }
}
