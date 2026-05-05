<?php

namespace App\Http\Controllers\Admin;

use App\Models\File;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Image;

class FilesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $action = $request->input('action');
        $per_page = $request->input('per_page', 24);
        if ($action == 'load-more') {
            $type = $request->input('type');
            $text = $request->input('text');
            $query = \App\Models\File::orderBy('id', 'desc');
            $types = config('file');
            if ($type && in_array($type, array_keys($types))) $query = $query->whereRaw("ext in ('" . implode("','", $types[$type]) . "')");
            if ($text) $query = $query->whereRaw('match (`desc`) against (? in boolean mode)', [$text]);
            $results = $query->paginate($per_page);
            $items = $results->items();
            foreach ($items as $file) {
                $file->size = size_format($file->size);
                if ($file->type == 'image') {
                    $file->icon = '<div class="image"><img alt="image" class="img-fluid" src="' . img($file->path, '280x200') . '"></div>';
                } else {
                    $file->icon = !empty($this->icons[$file->type]) ? $this->icons[$file->type] : 'file';
                    $file->icon = '<div class="icon"><i class="fa fa-' . $file->icon . '"></i></div>';
                }
            }

            $pagianation = $results->links('pagination::bootstrap-4');
            return ['status' => 1, 'data' => $items, 'page' => intval($request->input('page')), 'pagination' => html_entity_decode($pagianation)];
        } else {
            $result_set = File::orderBy('id', 'desc')->paginate($per_page);
            $items = $result_set->items();
            foreach ($items as $r) {
                if ($r->type == 'image') {
                    $r->icon = '<div class="image"><img alt="image" class="img-fluid" src="' . img($r->path, '280x200') . '"></div>';
                } else {
                    $r->icon = !empty($this->icons[$r->type]) ? $this->icons[$r->type] : 'file';
                    $r->icon = '<div class="icon"><i class="fa fa-' . $r->icon . '"></i></div>';
                }
            }
            return view('admin/files/index', ['result_set' => $result_set, 'items' => $items]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $date = $request->input('date');
        if ($date)
            $date = date('Y/m', strtotime($date));
        else
            $date = date('Y/m');
        $file = $request->file('file');
        $files_types = config('file');
        $ext = $file->extension();
        if ($ext == 'mpga')
            $ext = 'mp3';
        $folder = '';
        $file_type = '';
        foreach ($files_types as $k => $type) {
            if (empty($folder) && in_array($ext, $type)) {
                $folder = Str::endsWith($k, 's') ? $k : $k . 's';
                $file_type = $k;
            }
        }
        if ($folder) {
            $path = 'uploads/' . $folder . '/' . $date . '/';
            Storage::makeDirectory($path);
            $path = trim($file->store($path), '/');
            if ($path) {
                $size = $file->getSize();
                $original_name = $file->getClientOriginalName();
                $record = File::create(['original_name' => $original_name, 'path' => $path, 'size' => $size, 'ext' => $ext, 'type' => $file_type]);
                $record->size = size_format($record->size);
                $record->type = multidimensional_array_search($ext, $files_types);
                if ($record->type == 'image') {
                    $record->icon = '<div class="image"><img alt="image" class="img-fluid" src="' . img($record->path, '250x200') . '"></div>';
                } else {
                    $record->icon = !empty($this->icons[$record->type]) ? $this->icons[$record->type] : 'file';
                    $record->icon = '<div class="icon"><i class="fa fa-' . $record->icon . '"></i></div>';
                }
                return ['status' => 1, 'msg' => 'تم رفع الملف بنجاح', 'data' => $record];
            }
        }
        return ['status' => 0, 'msg' => 'حدث خطأ ما.'];
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $record = File::find($id);
        if ($record) {
            $record->delete();
            return ['status' => 1, 'message' => 'تم الحذف بنجاح'];
        }
    }

}
