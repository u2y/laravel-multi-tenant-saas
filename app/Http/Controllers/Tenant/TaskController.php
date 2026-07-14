<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Task;

class TaskController extends Controller
{

    // Task List
    public function index($schema)
    {
        DB::statement("SET search_path TO \"$schema\", public");

        $tasks = Task::latest()->get();

        return view('tenant.tasks.index', compact('tasks','schema'));
    }

// Edit Page
public function edit($schema, $id)
{
    DB::statement("SET search_path TO \"$schema\", public");

    $task = Task::findOrFail($id);

    return view('tenant.tasks.edit', [
        'task' => $task,
        'schema' => $schema
    ]);
}

public function changeStatus($schema, $id)
{
    DB::statement("SET search_path TO \"$schema\", public");

    $task = Task::findOrFail($id);

    $task->status = $task->status == 'pending'
        ? 'completed'
        : 'pending';

    $task->save();

    return response()->json([
        'success' => true,
        'status' => $task->status
    ]);
}
// Update Task
public function update(Request $request, $schema, $id)
{
    DB::statement("SET search_path TO \"$schema\", public");

    $request->validate([
        'title' => 'required',
        'description' => 'required',
        'status' => 'required'
    ]);


    $task = Task::findOrFail($id);


    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'status' => $request->status
    ]);


    return redirect()
        ->route('tenant.tasks.index',$schema)
        ->with('success','Task Updated Successfully');
}
    // Create Page
    public function create($schema)
    {
        return view('tenant.tasks.create', compact('schema'));
    }


    // Store Task
    public function store(Request $request, $schema)
    {

        DB::statement("SET search_path TO \"$schema\", public");


        $request->validate([

            'title' => 'required',
            'description' => 'required',
            'status' => 'required'

        ]);


        Task::create([

            'title'=>$request->title,

            'description'=>$request->description,

            'status'=>$request->status

        ]);


        return redirect()
        ->route('tenant.tasks.index',$schema)
        ->with('success','Task Added Successfully');

    }



    // Delete Task
    public function destroy($schema,$id)
    {

        DB::statement("SET search_path TO \"$schema\", public");


        Task::find($id)->delete();


        return back()
        ->with('success','Task Deleted');

    }

}