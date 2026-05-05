<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class CategoriesController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->datatable)
            return view('admin.categories.index');
        $result_set = Category::withCount('posts', 'pages');
        if ($request->input('query.q'))
            $result_set->where(function ($q) {
                $q->where('ar_title', 'like', '%' . \request('query.q') . '%')
                    ->orWhere('en_title', 'like', '%' . \request('query.q') . '%');
            });
        if ($request->input('query.type'))
            $result_set->where('type', $request->input('query.type'));
        if ($request->input('query.status') == 'draft')
            $result_set->where('status', 0);
        if ($request->sort && in_array($request->input('sort.field'), ['ar_title','en_title', 'type', 'created_at', 'status']))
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
        return view('admin.categories.create');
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
                'type' => ['required',Rule::in(array_keys(__('categories.types')))],
            ]);
        $category = Category::create($request->all());
        return ['status' => 1, 'message' => 'تم الحفظ'];
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Post $post
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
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
        $category = Category::findOrFail($id);
        $this->validate($request,
            [
                'ar_title' => 'required',
                'en_title' => 'required',
                'type' => ['required',Rule::in(array_keys(__('categories.types')))],
            ]);
        $category->update($request->all());
        return ['status' => 1, 'message' => 'تم الحفظ'];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Post $post
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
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
        $category = Category::findOrFail($id);
        $category->update(['status' => $category->status ? 0 : 1]);
        return ['status' => 1];
    }
}
