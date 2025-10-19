<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
     public function show_task_list_page(){
         // retre all task infomation 
         $all_task = Task::all();
        return view('tasks.task_list',[
             'tasks' => $all_task,
        ]);
     }

     public function show_task_create_page(){
        return view('tasks.create_task');
     }

     public function show_task_edit_page(){
        return view('tasks.edit_task');
     }

     public function store_task(Request $request){
         
          $task = new Task();

          $task->title =$request->title;
          $task->description =$request->description;
          $task->status =$request->status;
          $task->due_date =$request->due_date;
          $task->user_id =$request->user_id;

          $task->save();

          return redirect('/task_list')->with('success',"New Task Added");
     }
}
