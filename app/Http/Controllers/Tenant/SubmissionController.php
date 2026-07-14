<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Submission;
use App\Models\Task;

class SubmissionController extends Controller
{
    /**
     * Submission List
     */
    public function index($schema)
    {
        DB::statement("SET search_path TO \"$schema\", public");

        $submissions = Submission::with('task')->latest()->get();

        return view('tenant.submissions.index', compact('submissions', 'schema'));
    }

    /**
     * Submission Form
     */
    public function create($schema, $task_id)
    {
          
        DB::statement("SET search_path TO \"$schema\", public");

        $task = Task::findOrFail($task_id);

        return view('tenant.submissions.create', compact('schema', 'task'));
    }

    /**
     * Store Submission
     */
    public function store(Request $request, $schema)
    {
        DB::statement("SET search_path TO \"$schema\", public");

        $request->validate([
            'task_id' => 'required',
            'comment' => 'required',
        ]);

        Submission::create([
            'task_id' => $request->task_id,
            'comment' => $request->comment,
            'status'  => 'pending',
        ]);

        return redirect()
            ->route('tenant.submissions.index', $schema)
            ->with('success', 'Submission Added Successfully');
    }
}