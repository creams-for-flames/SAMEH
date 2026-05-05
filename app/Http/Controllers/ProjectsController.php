<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Project;
use App\Scopes\ActiveScope;
use Illuminate\Support\Facades\URL;

class ProjectsController extends BaseController
{
    public function index()
    {
        $result_set = Project::paginate(20);
        return view('front.projects', compact('result_set'));
    }

    public function show($id, $slug = '')
    {
        $project = Project::withoutGlobalScope(ActiveScope::class)->findOrFail($id);
        if ($project && $project->slug != $slug)
            return \redirect()->to(URL::route('project', [$project->id, $project->slug], false), 301);
        if ($project->status or auth()->check()) {
            event('increment_views', $project);
            $project->og_type = 'article';
            generate_og($project);
            return view("front.project", compact('project'));
        }
        abort(404);
    }
}
