<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProjectController extends Controller
{
    public function index(Request $r) {
        $cacheKey = 'projects:index:'.md5($r->query('status').$r->query('title'));
        $projects = Cache::remember($cacheKey, now()->addMinutes(5), function() use($r){
            return Project::query()
                ->searchByTitle($r->query('title'))
                ->with('user:id,name')
                ->latest()->paginate(10);
        });
        return response()->json($projects);
    }

    public function show($id) {
        $project = Project::with('tasks')->findOrFail($id);
        return response()->json(['data'=>$project]);
    }

    public function store(Request $r) {
        $data = $r->validate([
            'title'=>'required|string',
            'description'=>'nullable|string',
            'start_date'=>'nullable|date',
            'end_date'=>'nullable|date|after_or_equal:start_date',
        ]);
        $data['created_by'] = $r->user()->id;
        $project = Project::create($data);
        Cache::flush(); // invalidate listing cache
        return response()->json(['data'=>$project,'message'=>'Created'],201);
    }

    public function update(Request $r, $id) {
        $p = Project::findOrFail($id);
        $data = $r->validate([
            'title'=>'sometimes|required|string',
            'description'=>'nullable|string',
            'start_date'=>'nullable|date',
            'end_date'=>'nullable|date|after_or_equal:start_date',
        ]);
        $p->update($data);
        Cache::flush();
        return response()->json(['data'=>$p,'message'=>'Updated']);
    }

    public function destroy($id) {
        Project::findOrFail($id)->delete();
        Cache::flush();
        return response()->json(['message'=>'Deleted']);
    }
}
