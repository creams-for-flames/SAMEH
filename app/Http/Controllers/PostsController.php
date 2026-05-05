<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\URL;

class PostsController extends BaseController
{
    public function show($id, $slug = '')
    {
        $post = Post::where('id', $id)->firstOrFail();
        if ($post && $post->slug != $slug)
            return \redirect()->to(URL::route('post', [$post->id, $post->slug], false), 301);
        if ($post && ($post->status or auth('admin')->check())) {
            event('post');
            $post->og_type = 'article';
            generate_og($post);
            return view("front.post", compact('post'));
        }
        abort(404);
    }

    public function category($id, $slug = '')
    {
        $category = Category::where('type', 'post')->findOrFail($id);
        if ($category->slug != $slug)
            return \redirect()->to(URL::route('post_category', [$category->id, $category->slug], false), 301);
        generate_og($category);
        $result_set = $category->posts()->paginate(20);
        $result_set->withPath($category->route);
        return view('front.posts', compact('result_set', 'category'));
    }

}
