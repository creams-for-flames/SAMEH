<?php

namespace App\Http\Controllers\Admin;

use App\Tag;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\FileNotFoundException;

class SettingsController extends Controller
{
    public function edit()
    {
        cache()->forget('settings');
        return view('admin/settings/edit');
    }

    public function update(Request $request)
    {
        $items = Arr::dot($request->all());
        if (@$items['app.ar.tags'])
            $items['app.ar.tags'] = implode(',', Arr::pluck(json_decode($items['app.ar.tags'], true), 'value'));
        if (@$items['app.en.tags'])
            $items['app.en.tags'] = implode(',', Arr::pluck(json_decode($items['app.en.tags'], true), 'value'));
        unset($items['_token']);
        foreach ($items as $k => $v) {
            if (\DB::table('settings')->where('key', $k)->count())
                \DB::table('settings')->where('key', $k)->update(['value' => $v]);
            else
                \DB::table('settings')->insert(['value' => $v, 'key' => $k]);
        }
        \Cache::flush();
        return ['status' => 1, 'message' => 'تم التحديث بنجاح'];
    }
}
