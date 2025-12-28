<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Models\WorkTime;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function show()
    {
        return view('dashboard');
    }
    public function getData(Request $request)
    {
        $projectId = $request->query('project');

        $employeesQuery = Employee::query();
        $projectsQuery = Project::query();
        $workTimesQuery = WorkTime::with(['employee', 'project', 'modul']);
        
        if ($projectId && $projectId !== 'all') {
            $workTimesQuery->where('project_id', $projectId);
        }

        $employees = $employeesQuery->get()->map(function ($employee) use ($projectId) {
            $hourCost = $employee->salary > 0 ? round($employee->salary / 200, 2) : 0;
            
            if ($projectId && $projectId !== 'all') {
                $workedOnProject = WorkTime::where('emp_id', $employee->id)
                    ->where('project_id', $projectId)
                    ->exists();
                
                if (!$workedOnProject) {
                    return null;
                }
            }
            
            return [
                'id' => $employee->id,
                'name' => $employee->name,
                'salary' => $employee->salary,
                'hour_cost' => $hourCost,
            ];
        })->filter()->values();

        $projects = $projectsQuery->get()->map(function ($project) use ($projectId) {
            if ($projectId && $projectId !== 'all' && $project->id != $projectId) {
                return null;
            }

            $workTimes = WorkTime::where('project_id', $project->id)
                ->with('employee')
                ->get();

            if ($workTimes->isEmpty()) {
                return null;
            }

            $dates = $workTimes->pluck('date')->unique()->sort();
            $startDate = $dates->first();
            $endDate = $dates->last();
            $totalDays = $dates->count();
            $totalEmployees = $workTimes->pluck('emp_id')->unique()->count();
            
            $totalCost = $workTimes->sum(function ($workTime) {
                $hourCost = $workTime->employee->salary > 0 ? $workTime->employee->salary / 200 : 0;
                return $workTime->hours * $hourCost;
            });

            return [
                'id' => $project->id,
                'name' => $project->name,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'total_days' => $totalDays,
                'total_employees' => $totalEmployees,
                'total_cost' => round($totalCost, 2),
            ];
        })->filter()->values();

        $workTimes = $workTimesQuery->get()->map(function ($workTime) {
            return [
                'id' => $workTime->id,
                'date' => $workTime->date,
                'employee' => $workTime->employee->name ?? 'N/A',
                'project' => $workTime->project->name ?? 'N/A',
                'modul' => $workTime->modul->name ?? 'N/A',
                'hours' => $workTime->hours,
            ];
        });

        $modulesQuery = WorkTime::with(['employee', 'project', 'modul']);
        
        if ($projectId && $projectId !== 'all') {
            $modulesQuery->where('project_id', $projectId);
        }
        
        $modules = $modulesQuery->get()
            ->groupBy('emp_id')
            ->map(function ($employeeWorkTimes, $empId) {
                $employee = $employeeWorkTimes->first()->employee;
                
                return $employeeWorkTimes->groupBy('modul_id')->map(function ($modulWorkTimes) use ($employee) {
                    $modul = $modulWorkTimes->first()->modul;
                    $project = $modulWorkTimes->first()->project;
                    $totalHours = $modulWorkTimes->sum('hours');
                    
                    return [
                        'employee' => $employee->name ?? 'N/A',
                        'modul_name' => $modul->name ?? 'N/A',
                        'project' => $project->name ?? 'N/A',
                        'hours' => $totalHours,
                    ];
                })->values();
            })
            ->flatten(1)
            ->values();

        return response()->json([
            'employees' => $employees,
            'projects' => $projects,
            'workTimes' => $workTimes,
            'modules' => $modules,
        ]);
    }

    public function data()
    {
        return response()->json([
            'employees' => Employee::all(),
            'projects'  => Project::withCount('workTimes')->get(),
            'workTimes' => WorkTime::with(['employee','project','modul'])->get(),
        ]);
    }
}
