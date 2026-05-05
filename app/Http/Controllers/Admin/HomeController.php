<?php

namespace App\Http\Controllers\Admin;

//use App\Schedule;
use App\Authorization;
use App\Log;
use App\Sms;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Reservation;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class HomeController extends Controller
{
    public function index()
    {
    }

    public function dashboard()
    {
        return redirect()->route('admin.pages.index');
        $views = cache()->remember('views', 5, function () {
            return \DB::table('views')->selectRaw("DATE(`time`) date, COUNT(*) count")->whereRaw("`time` >= (NOW() - INTERVAL 1 MONTH) GROUP BY DATE(`time`)")->get();
        });
        $views_details = cache()->remember('views_details', 5, function () {
            return \DB::table('views')->selectRaw("app, COUNT(*) count")->whereRaw("`time` >= (NOW() - INTERVAL 1 MONTH) GROUP BY app")->get();
        });
        $colors = ['danger', 'primary', 'warning', 'brand', 'success', 'info', 'accent'];
        return view('admin/dashboard', ['views' => $views, 'views_details' => $views_details, 'colors' => $colors]);
    }

    public function changePerpage($class, $val)
    {

        return back()->cookie('per_page_' . $class, $val, 60 * 24 * 30);
    }

    public function sort(Request $request, $model)
    {
        $model_class = '\\App\\Models\\' . Str::studly($model);
        if (class_exists($model_class)) {
            $inputs = $request->all();
            $sort_arr = $inputs['sort'];
            if (!empty($sort_arr)) {
                foreach ($sort_arr as $id => $sort) {
                    $record = $model_class::find($id);
                    $record->update(['sort' => $sort]);
                }
            }
            return ['status' => 1, 'message' => 'تم الترتيب بنجاح'];
        } else return ['status' => 0, 'message' => 'الرابط المطلوب غير صحيح.'];
    }

    public function status($model, $id)
    {
        $model_class = '\\App\\' . Str::studly($model);
        if (class_exists($model_class)) {
            $record = $model_class::find($id);
            if ($record) {
                if ($record->update([
                    'status' => ($record->status ? 0 : 1)
                ])) {
                    $status = $record->status ? 'التفعيل' : 'التعطيل';
                    return ['status' => 1, 'message' => "تمت {$status} بنجاح.", 'data_status' => $record->status];
                } else

                    return ['status' => 0];
            } else return ['status' => 0, 'message' => 'السجل غير متوفر.'];
        } else return ['status' => 0, 'message' => 'الرابط المطلوب غير صحيح.'];
    }

    public function delete($model, $id)
    {
        $model_class = '\\App\\' . Str::studly($model);
        if (class_exists($model_class)) {
            $record = $model_class::find($id);
            if ($record) {
                if ($record->delete()) {
                    return ['status' => 1, 'message' => 'تم الحذف بنجاح.'];
                } else
                    return ['status' => 0, 'message' => 'خطأ في حذف السجل.'];
            } else return ['status' => 0, 'message' => 'السجل غير متوفر.'];
        } else return ['status' => 0, 'message' => 'الرابط المطلوب غير صحيح.'];
    }

    public function transfer($model, $id, $newSort)
    {
        $model_class = '\\App\\' . Str::studly($model);
        if (class_exists($model_class)) {
            $model_class::where('sort', '>=', $newSort)->increment('sort');
            $record = $model_class::find($id);
            $record->sort = $newSort;
            $record->save();
            return ['status' => 1, 'message' => 'تم الترتيب بنجاح'];
        } else return ['status' => 0, 'message' => 'الرابط المطلوب غير صحيح.'];
    }

    public function restore($model, $id)
    {
        $model_class = '\\App\\' . Str::studly($model);
        if (class_exists($model_class)) {
            $record = $model_class::onlyTrashed()->where('id', $id)->first();
            if ($record) {
                if ($record->restore()) {
                    return ['status' => 1, 'message' => 'تمت الاستعادة بنجاح.'];
                } else
                    return ['status' => 0, 'message' => 'خطأ في استعادة السجل.'];
            } else return ['status' => 0, 'message' => 'السجل غير متوفر.'];
        } else return ['status' => 0, 'message' => 'الرابط المطلوب غير صحيح.'];
    }

    public function profile(Request $request)
    {
        $admin = admin();
        if ($request->method() == 'GET')
            return view('admin/admins/profile', compact('admin'));
        $this->validate($request, [
            'name' => [
                'required',
                Rule::unique('admins')->ignore($admin->id),
            ],
            'email' => [
                'required',
                Rule::unique('admins')->ignore($admin->id),
            ],
            'password' => 'confirmed',
        ]);
        $data = [
            'email' => $request->input('email'),
            'name' => $request->input('name'),
            'img' => $request->input('img'),
            'work' => $request->input('work'),
            'mobile' => $request->input('mobile'),
            'address' => $request->input('address'),
        ];
        if ($request->input('password'))
            $data['password'] = bcrypt($request->input('password'));
        $admin->update($data);
        return redirect()->route('admin.dashboard')->with('status', ['status' => 1, 'message' => 'تم تحديث البيانات بنجاح']);
    }
}
