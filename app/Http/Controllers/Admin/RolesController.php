<?php

namespace App\Http\Controllers\Admin;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Arr;

class RolesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->datatable)
            return view('admin.roles.index');
        $result_set = Role::whereNotIn('id', config('roles.admin_roles', [0]));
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
        if ($request->sort && in_array($request->input('sort.field'), ['id', 'created_at', 'status']))
            $result_set->orderBy($request->input('sort.field'), $request->input('sort.sort', 'desc'));
        else
            $result_set->orderBy('id', 'desc');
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
        /** @var $routeCollection RouteCollection */
        $routeCollection = \Route::getRoutes();
        $routes = [];
        foreach ($routeCollection->getRoutesByName() as $k => $route) {
            if (has_permission("$k") or auth()->user()->type == 'developer')
                Arr::set($routes, $k, $k);
        }
        $routes = @$routes['admin'] ?: [];
        foreach (array_merge(config('roles.developers_routes'), config('roles.default')) as $r)
            Arr::forget($routes, $r);
        return view('admin/roles/create', ['routes' => $routes]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);
        $role = Role::create($request->only('name'));
        $routes = $request->routes;
        foreach (array_merge(config('roles.developers_routes'), config('roles.default')) as $r)
            $routes[] = "admin.{$r}";
        $role_permissions = [];
        foreach ($routes as $route)
            $role_permissions[] = ['role_id' => $role->id, 'route' => $route];
        \DB::table('role_routes')->insert($role_permissions);
        return ['status' => 1, 'message' => 'تمت الاضافة بنجاح', 'redirect_url' => route('admin.roles.index')];

    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if (auth()->user()->type != 'developer' && in_array($id, config('roles.admin_roles', [0])))
            abort(404);
        $role = Role::findOrFail($id);
        /** @var $routeCollection RouteCollection */
        $routeCollection = \Route::getRoutes();
        $routes = [];
        foreach ($routeCollection->getRoutesByName() as $k => $route) {
            if (has_permission("$k") or auth()->user()->type == 'developer')
                Arr::set($routes, $k, $k);
        }
        $routes = @$routes['admin'] ?: [];
        foreach (array_merge(config('roles.developers_routes'), config('roles.default')) as $r)
            Arr::forget($routes, $r);
        $role_routes = $role->routes()->pluck('route')->toArray();
        $role_routes_array = [];
        foreach ($role_routes as $r)
            Arr::set($role_routes_array, $r, 1);
        return view('admin/roles/edit', ['role' => $role, 'routes' => $routes, 'role_routes' => $role_routes, 'role_routes_array' => $role_routes_array]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
        ]);
        $role = Role::findOrFail($id);
        $role->update(['name' => $request->name]);
        $routes = $request->routes;
        foreach (array_merge(config('roles.developers_routes'), config('roles.default')) as $r)
            $routes[] = "admin.{$r}";
        \DB::table('role_routes')->where('role_id', $role->id)->delete();
        $role_permissions = [];
        foreach ($routes as $route)
            $role_permissions[] = ['role_id' => $role->id, 'route' => $route];
        \DB::table('role_routes')->insert($role_permissions);
        return ['status' => 1, 'message' => 'تمت الاضافة بنجاح', 'redirect_url' => route('admin.roles.index')];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\Role $role
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Role::findOrFail($id)->delete();
        return ['status' => 1];
    }


    /**
     * Toggle resource status.
     *
     * @param \App\Models\Role $role
     * @return \Illuminate\Http\Response
     */
    public function status($id)
    {
        $role = Role::findOrFail($id);
        $role->update(['status' => $role->status ? 0 : 1]);
        return ['status' => 1];
    }
}
