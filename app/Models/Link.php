<?php

namespace App\Models;

use App\Scopes\SortedScope;
use Illuminate\Database\Eloquent\Builder;

class Link extends Model
{
    protected $fillable = [
        'sort',
        'status',
        'menu_id',
        'parent_id',
        'ar_title',
        'en_title',
        'link',
        'custom',
        'icon',
        'target',
        'user_id',
        'deleter_id',

    ];
    protected $appends = ['title'];

    public static function indexed($menu_id)
    {
        $links = self::where('menu_id', $menu_id)->orderBy('sort')->get()->toArray();
        $tree = array();
        foreach ($links as $category) {
            $tree[$category['id']] = $category;
        }
        return $tree;
    }

    public static function tree($menu_id)
    {
        $links = static::indexed($menu_id);
        return static::buildTree($links);
    }

    public static function buildTree($tree, $parent = 0, $level = 0)
    {
        $list = [];
        $has_children = false;
        foreach ($tree as $k => $r) {
            if ($r['parent_id'] == $parent) {
                $has_children = true;
                if (empty($tree[$r['id']]['full_title'])) $tree[$r['id']]['full_title'] = '';
                if ($r['parent_id'] == 0)
                    $tree[$r['id']]['full_title'] = $tree[$r['id']]['title'];
                else
                    $tree[$r['id']]['full_title'] = '' . $tree[$r['parent_id']]['full_title'] . '' . ' - ' . $tree[$r['id']]['title'];
                $list[$r['id']] = ['category' => $tree[$r['id']], 'children' => static::buildTree($tree, $r['id'])];
            }
        }
        return $list;
    }

    public static function htmlTree($menu_id)
    {
        $links = static::indexed($menu_id);
        return static::buildHtmlTree($links);
    }

    public static function buildHtmlTree($tree, $parent = 0, $level = 0)
    {
        $list = [];
        $code = '';
        $has_children = false;
        foreach ($tree as $k => $r) {
            if ($r['parent_id'] == $parent) {
                $has_children = true;
                $code .= '<li class="dd-item item" data-id="' . $r['id'] . '" data-status="' . $r['status'] . '" >
                        <span class="float-right pt-1">
                         <a href="' . route('admin.links.edit', $r['id']) . '" class="btn btn-sm btn-clean btn-icon edit" title="تعديل">
                         <span class="svg-icon svg-icon-md">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black"></path><path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="#000000"></path></g></svg>
                         </span>
                         </a>
                         <a href="javascript:;" data-url="' . route('admin.links.destroy', $r['id']) . '" class="btn btn-sm btn-clean btn-icon delete" title="حذف">
                         <span class="svg-icon svg-icon-md">
                         <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                         <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <rect x="0" y="0" width="24" height="24"></rect>
                         <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"></path>
                         <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"></path>
                         </g> </svg> </span> </a> <a href="' . $r['link'] . '" target="_blank" class="btn btn-sm btn-clean btn-icon " title="معاينة">
                         <span class="svg-icon svg-icon-md">
                         <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                         <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <rect x="0" y="0" width="24" height="24"></rect>
                         <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                         <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"></path>
                         </g></svg></span></a></span>
                         <div class="dd-handle"><span class="">' . $r['ar_title'] . '</span></div>'
                    . static::buildHtmlTree($tree, $r['id']) . '</li>';
            }
        }
        if ($has_children) $code = '<ol class="dd-list">' . $code . '</ol>';
        if ($parent == 0) $code = '<div class="dd" id="menu">' . $code . '</div>';
        return $code;
    }

    public static function ordered($menu_id)
    {
        $links = static::tree($menu_id);
        return self::getChildren($links);
    }

    public static function getChildren($links)
    {
        foreach ($links as $id => $link) {
            static::$list[] = $link['category'];
            if (!empty($link['children'])) self::getChildren($link['children']);
        }
        return static::$list;
    }

    public function children()
    {
        return $this->hasMany(Link::class, 'parent_id');
    }

    protected static function booted()
    {
        static::addGlobalScope('sorted', function (Builder $builder) {
            $builder->orderBy('sort');
        });
    }
}
