<?php

namespace App\Http\Controllers;
use App\Models\Tasks;
use Illuminate\Http\Request;

class TaskManager extends Controller
{
    function list(){
        $tasks=Tasks::where("user_id",auth()->user()->id)->where('status',NULL)->paginate(3);
        return view('welcome',compact('tasks'));
    }
    function add()
    {
        return view('tasks.add');
    }
    function addTaskPost(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'deadline'=>'required',
            'description'=>'required'
        ]);
        $task=new Tasks();
        $task->title=$request->title;
        $task->description=$request->description;
        $task->deadline=$request->deadline;
        $task->user_id=auth()->user()->id;
        if($task->save()){
            return redirect(route('welcome'))->with('success','Task added to the list successfully.');
        }
        return redirect(route('task.add'))->with('error','Transaction failed');
    }
    function updateStatus($id)
    {
        if(Tasks::where("user_id",auth()->user()->id)->where('id',$id)->update(['status'=>'completed'])){
            return redirect(route('welcome'))->with('success','Task completed');
        }
        return redirect(route('welcome'))->with('error','Error while updating task.');
    }
    function delete($id)
    {
        if(Tasks::where("user_id",auth()->user()->id)->where('id',$id)->delete()){
            return redirect(route('welcome'))->with('success','Task deleted');
        }
        return redirect(route('welcome'))->with('error','Error while deleting task.');
    }
}
