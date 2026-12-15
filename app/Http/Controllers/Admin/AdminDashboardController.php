<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Personnel Statistics
        |--------------------------------------------------------------------------
        */

        // Exclude Administrator accounts from personnel statistics.
        $personnelQuery = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('roles.role_name', '!=', 'Administrator');

        $totalPersonnel = (clone $personnelQuery)->count();

        // Employment status is not the same as account activation.
        $activePersonnel = (clone $personnelQuery)
            ->join(
                'employment_statuses',
                'users.employment_status_id',
                '=',
                'employment_statuses.id'
            )
            ->where('employment_statuses.status_name', 'Active')
            ->count();

        $personnelDistribution = (clone $personnelQuery)
            ->join(
                'employment_types',
                'users.employment_type_id',
                '=',
                'employment_types.id'
            )
            ->select(
                'employment_types.type_name',
                DB::raw('COUNT(users.id) as total')
            )
            ->groupBy('employment_types.id', 'employment_types.type_name')
            ->orderBy('employment_types.type_name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Task Statistics
        |--------------------------------------------------------------------------
        */

        $activeTasks = DB::table('tasks')
            ->join('task_statuses', 'tasks.status_id', '=', 'task_statuses.id')
            ->whereIn('task_statuses.status_name', [
                'Pending',
                'In Progress',
            ])
            ->count();

        $completedTasks = DB::table('tasks')
            ->join('task_statuses', 'tasks.status_id', '=', 'task_statuses.id')
            ->where('task_statuses.status_name', 'Completed')
            ->count();

        $taskStatusCounts = DB::table('task_statuses')
            ->leftJoin(
                'tasks',
                'task_statuses.id',
                '=',
                'tasks.status_id'
            )
            ->select(
                'task_statuses.status_name',
                DB::raw('COUNT(tasks.id) as total')
            )
            ->groupBy('task_statuses.id', 'task_statuses.status_name')
            ->pluck('total', 'status_name');

        /*
        |--------------------------------------------------------------------------
        | Calendar Statistics
        |--------------------------------------------------------------------------
        */

        $pendingEventApprovals = DB::table('events')
            ->join(
                'event_statuses',
                'events.event_status_id',
                '=',
                'event_statuses.id'
            )
            ->where('event_statuses.status_name', 'Pending')
            ->count();

        $pendingEventRequests = DB::table('events')
            ->join('users', 'events.created_by', '=', 'users.id')
            ->join(
                'event_statuses',
                'events.event_status_id',
                '=',
                'event_statuses.id'
            )
            ->where('event_statuses.status_name', 'Pending')
            ->select(
                'events.id',
                'events.title',
                'events.start_datetime',
                'events.venue',
                'users.name as requester_name'
            )
            ->orderBy('events.start_datetime')
            ->limit(5)
            ->get();

        $upcomingEvents = DB::table('events')
            ->join(
                'event_statuses',
                'events.event_status_id',
                '=',
                'event_statuses.id'
            )
            ->where('event_statuses.status_name', 'Approved')
            ->where('events.start_datetime', '>=', now())
            ->select(
                'events.id',
                'events.title',
                'events.start_datetime',
                'events.end_datetime',
                'events.venue'
            )
            ->orderBy('events.start_datetime')
            ->limit(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Recent Activities
        |--------------------------------------------------------------------------
        */

        // Activity logs will be connected when that module is implemented.
        $recentActivities = collect();

        return view('admin.admindashboard', compact(
            'totalPersonnel',
            'activePersonnel',
            'personnelDistribution',
            'activeTasks',
            'completedTasks',
            'taskStatusCounts',
            'pendingEventApprovals',
            'pendingEventRequests',
            'upcomingEvents',
            'recentActivities'
        ));
    }
}
