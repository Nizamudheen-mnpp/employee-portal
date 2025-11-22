<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with('languages')->get();
        return $employees;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateEmployeeRequest $request)
    {

        $createEmployee = Employee::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'willing_to_work' => $request->willing_to_work,
        ]);
        $createEmployee->languages()->sync($request->languages_known);
        return $createEmployee;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::findOrFail($id);
        return $employee;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->first_name = $request->first_name;
        $employee->last_name = $request->last_name;
        $employee->willing_to_work = $request->willing_to_work;
        $employee->save();
        // $updateEmployee = Employee::where('id',$id)
        // ->update(attributes: [
        //     'first_name' => $request->first_name,
        //     'last_name' => $request->last_name,
        //     'willing_to_work' => $request->willing_to_work,
        // ]);
        $employee->languages()->sync($request->languages_known);
        return $employee;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        return $employee->delete();
    }
}
