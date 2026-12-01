<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;

class EmployeeController extends Controller
{
    public function index(): JsonResponse
    {
        $employees = Employee::orderBy('name')->get();

        $thresholdDate = now()->startOfDay()->subYears(5);

        $employeeData = $employees->map(function ($employee) use ($thresholdDate) {
            $isEligible = $employee->status === 'active'
                && $employee->joining_date->lt($thresholdDate);

            return [
                'id' => $employee->id,
                'name' => $employee->name,
                'designation' => $employee->designation,
                'joining_date' => $employee->joining_date->toDateString(),
                'status' => $employee->status,
                'completed_years' => (int) $employee->joining_date->diffInYears(now()),
                'highlight_green' => $isEligible,
            ];
        });

        return response()->json([
            'success' => true,
            'summary' => [
                'total' => $employees->count(),
                'active' => $employees->where('status', 'active')->count(),
                'inactive' => $employees->where('status', 'inactive')->count(),
            ],
            'data' => $employeeData,
        ]);
    }
}