<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        if (!$request->datatable)
            return view('admin.users.index');
        $result_set = User::where('id', '!=', \auth()->id())->where('type', '!=', 'developer')->with('role');
        if ($request->input('query.q'))
            $result_set->where(function ($q) {
                $q->where('name', 'like', '%' . \request('query.q') . '%')
                    ->orWhere('email', 'like', '%' . \request('query.q') . '%');
            });
        if ($request->input('query.category_id'))
            $result_set->where('category_id', $request->input('query.category_id'));
        if ($request->input('query.status') == 'active')
            $result_set->where('status', 1);
        if ($request->input('query.status') == 'draft')
            $result_set->where('status', 0);
        if ($request->sort && in_array($request->input('sort.field'), ['id', 'name', 'created_at', 'status']))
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
        return view('admin/users/create', []);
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
            'email' => ['required', 'email', Rule::unique('users', 'email')->whereNull('deleted_at')],
            'password' => 'required',
            'role_id' => ['required', Rule::exists('roles', 'id')->whereNull('deleted_at')],
        ]);
        $request->merge(['password' => bcrypt($request->password)]);
        User::create($request->all());
        return ['status' => 1, 'message' => 'تمت الإضافة بنجاح.', 'redirect_url' => route('admin.users.index')];
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        if ($user) {
            return view('admin/users/edit', ['user' => $user]);
        }
        abort(404);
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
            'name' => [
                'required',
                Rule::unique('users')->whereNull('deleted_at')->ignore($id),
            ]
            ,
            'email' => [
                'email',
                'required',
                Rule::unique('users')->whereNull('deleted_at')->ignore($id),
            ],
            'role_id' => ['required', Rule::exists('roles', 'id')->whereNull('deleted_at')],
        ]);
        $user = User::findOrFail($id);
        $user->update(array_filter($request->merge(['password' => $request->password ? bcrypt($request->password) : null])->all()));
        return ['status' => 1, 'message' => 'تم التعديل بنجاح.', 'redirect_url' => route('admin.users.index')];
    }

    public function profile(Request $request)
    {
        $user = \auth()->user();
        if ($request->method() == 'GET')
            return view('admin/users/profile', compact('user'));
        else {
            $this->validate($request, [
                'name' => [
                    'required',
                    Rule::unique('users')->ignore($user->id),
                ]
                ,
                'email' => [
                    'email',
                    'required',
                    Rule::unique('users')->ignore($user->id),
                ],
                'password_again' => 'same:password',
            ]);
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->address = $request->input('address');
            $user->mobile = $request->input('mobile');
            $user->img = $request->input('img');
            $user->work = $request->input('work');
            if ($request->input('password'))
                $user->password = bcrypt($request->input('password'));
            $user->save();
//            Auth::logoutOtherDevices($request->password);
            Auth::guard('admin')->logoutOtherDevices($request->password);
            return redirect(get_redirect_url($user, 'users'))->with('status', ['status' => 1, 'message' => 'تم التحديث بنجاح.']);
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return ['status' => 1];
    }


    /**
     * Toggle resource status.
     *
     * @param \App\Models\User $user
     * @return \Illuminate\Http\Response
     */
    public function status($id)
    {
        $user = User::findOrFail($id);
        $user->update(['status' => $user->status ? 0 : 1]);
        return ['status' => 1];
    }
}
