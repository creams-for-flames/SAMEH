<?php

namespace App\Http\Controllers\Admin;


use App\Models\Link;
use App\Models\Menu;
use App\Models\Course;
use App\Scopes\ActiveScope;
use App\Scopes\SortedScope;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class MenusController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->datatable)
            return view('admin.menus.index');
        $result_set = Menu::withCount('links');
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
        if ($request->sort && in_array($request->input('sort.field'), ['name', 'created_at', 'status']))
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
        return view('admin.menus.create');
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
                'title' => 'required',
            ]);
        $menu = Menu::create($request->all());
        return ['status' => 1, 'message' => 'تم الحفظ بنجاح', 'redirect_url' => route('admin.menus.edit', $menu)];
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param Menu $menu
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $tree = Link::htmlTree($id);
        return view('admin.menus.edit', compact('menu', 'tree'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param Menu $menu
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        Menu::findOrFail($id);
        $this->validate($request,
            [
                'menu' => ['required',],
            ]);
        $menu = json_decode(html_entity_decode($request->input('menu')), true);
        $this->sortMenu($menu);
        return ['status' => 1, 'message' => 'تم الحفظ بنجاح',];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Menu $menu
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Menu::findOrFail($id)->delete();
        return ['status' => 1];
    }


    /**
     * Toggle resource status.
     *
     * @param Menu $menu
     * @return \Illuminate\Http\Response
     */
    public function status($id)
    {
        $menu = Menu::findOrFail($id);
        $menu->update(['status' => $menu->status ? 0 : 1]);
        return ['status' => 1];
    }

    private function sortMenu($menu, $parent = 0)
    {
        foreach ($menu as $k => $item) {
            if (!empty($item['children']))
                $this->sortMenu($item['children'], $item['id']);
            Link::where('id', $item['id'])->update(['parent_id' => $parent, 'sort' => $k]);
        }
        return;
    }
}
