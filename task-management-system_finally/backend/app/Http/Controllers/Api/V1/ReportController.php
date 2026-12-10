<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\File;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function tasksByStatus()
    {
        $data = Task::select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');
        return response()->json($data);
    }

    public function tasksByUser()
    {
        $data = DB::table('task_user')
            ->join('users', 'users.id', '=', 'task_user.user_id')
            ->select('users.name', DB::raw('COUNT(task_user.task_id) as count'))
            ->groupBy('users.name')
            ->pluck('count', 'name');
        return response()->json($data);
    }

    public function filesCount()
    {
        $count = File::count();
        return response()->json(['count' => $count]);
    }

    public function recentActivity()
    {
        $recent = Task::latest()->limit(10)->get(['id','title','status','updated_at']);
        return response()->json($recent);
    }
}
