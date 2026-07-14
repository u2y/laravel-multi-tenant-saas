<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{

    /**
     * Task List
     */
    public function index($schema)
    {
        DB::statement("SET search_path TO \"$schema\", public");


        $tasks = Task::latest()->get();


        return view('tenant.tasks.index',
            compact('tasks','schema')
        );
    }



    /**
     * Create Task Form
     */
    public function create($schema)
    {
        return view('tenant.tasks.create',
            compact('schema')
        );
    }



    /**
     * Store Task
     */
    public function store(Request $request,$schema)
    {

        DB::statement("SET search_path TO \"$schema\", public");


        $request->validate([

            'title'=>'required',
            'description'=>'required'

        ]);


        Task::create([

            'title'=>$request->title,

            'description'=>$request->description

        ]);



        return redirect()
            ->route('tenant.tasks.index',$schema)
            ->with('success','Task Added Successfully');

    }




    /**
     * Delete Task
     */
    public function destroy($schema,$id)
    {

        DB::statement("SET search_path TO \"$schema\", public");


        Task::findOrFail($id)->delete();



        return redirect()
            ->route('tenant.tasks.index',$schema)
            ->with('success','Task Deleted Successfully');

    }

}