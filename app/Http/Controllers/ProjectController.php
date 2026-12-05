<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __invoke(?string $project = null): View|RedirectResponse
    {
        $projects = config('safemax.projects');

        if ($project === null) {
            return redirect()->route('projects.show', array_key_first($projects));
        }

        abort_unless(isset($projects[$project]), 404);

        return view('project', [
            'project' => $projects[$project],
            'relatedProjects' => array_slice(array_diff_key($projects, [$project => true]), 0, 3, true),
        ]);
    }
}
