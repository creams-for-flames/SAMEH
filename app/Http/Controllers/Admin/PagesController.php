<?php

namespace App\Http\Controllers\Admin;


use App\Models\Page;
use App\Models\Course;
use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class PagesController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->datatable)
            return view('admin.pages.index');
        $result_set = Page::with('parent', 'category');
        if ($request->input('query.q'))
            $result_set->where(function ($q) {
                $q->where('ar_title', 'like', '%' . \request('query.q') . '%')
                    ->orWhere('ar_title', 'like', '%' . \request('query.q') . '%')
                    ->orWhere('ar_slogan', 'like', '%' . \request('query.q') . '%')
                    ->orWhere('en_slogan', 'like', '%' . \request('query.q') . '%')
                    ->orWhere('url', 'like', '%' . \request('query.q') . '%');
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
        return view('admin.pages.create');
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
                'url' => ['nullable', Rule::unique('pages', 'url')],
            ]);
        $page = Page::create($request->all());
        $page->details()->create([
            'ar_body' => $request->ar_body,
            'en_body' => $request->en_body,
        ]);
        sync_tags($page, Arr::pluck(json_decode(($request->tags ?: '{}'), true), 'value'));
        return ['status' => 1, 'message' => 'تم الحفظ بنجاح', 'redirect_url' => route('admin.pages.index')];
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Page $page
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Page $page
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);
        $this->validate($request,
            [
                'ar_title' => 'required',
                'en_title' => 'required',
                'url' => ['nullable', Rule::unique('pages', 'url')->ignore($id)],
            ]);

        sync_tags($page, Arr::pluck(json_decode(($request->tags ?: '{}'), true), 'value'));
        $page->update($request->all());
        $page->details->update([
            'ar_body' => $request->ar_body,
            'en_body' => $request->en_body,
        ]);
        return ['status' => 1, 'message' => 'تم الحفظ بنجاح',];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Page $page
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Page::findOrFail($id)->delete();
        return ['status' => 1];
    }


    /**
     * Toggle resource status.
     *
     * @param \App\Page $page
     * @return \Illuminate\Http\Response
     */
    public function status($id)
    {
        $page = Page::findOrFail($id);
        $page->update(['status' => $page->status ? 0 : 1]);
        return ['status' => 1];
    }

}
