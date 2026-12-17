<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProductController extends Controller
{
    public function index()
    {
        return view('pages.products.index', ['projects' => Project::active()->with('media')->get()]);
    }

    public function show(Project $project)
    {
        abort_unless($project->is_active, 404);

        return view('pages.products.show', ['project' => $project->load('media')]);
    }
}
