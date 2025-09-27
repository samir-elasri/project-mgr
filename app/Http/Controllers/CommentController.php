<?php

namespace App\Http\Controllers;

use App\Models\{Task, Comment};
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Task $task) {
        $comments = $task->comments()->with('user:id,name')->latest()->paginate(10);
        return response()->json($comments);
    }

    public function store(Task $task, Request $r) {
        $data = $r->validate(['body'=>'required|string']);
        $comment = Comment::create([
            'body'=>$data['body'],
            'task_id'=>$task->id,
            'user_id'=>$r->user()->id
        ]);
        return response()->json(['data'=>$comment,'message'=>'Created'],201);
    }
}
