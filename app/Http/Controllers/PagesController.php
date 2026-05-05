<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Scopes\ActiveScope;
use Illuminate\Support\Facades\URL;

class PagesController extends BaseController
{
    public function show($id = 0, $slug = '')
    {
        if ($id == 0)
            $page = Page::withoutGlobalScope(ActiveScope::class)->where('url', trim(request()->segment(2), '/'))->firstOrFail();
        else
            $page = Page::withoutGlobalScope(ActiveScope::class)->findOrFail($id);
        if ($id && $page->url)
            return \redirect()->to(\url($page->url), 301);
        if ($page->status or auth()->check()) {
            $page->load(['sub_pages' => function ($q) {
                $q->with('details');
            }]);
            event('page');
            event('increment_views', $page);
            $page->og_type = 'article';
            generate_og($page);
            return view("front.page", compact('page'));
        }
        abort(404);
    }
}
