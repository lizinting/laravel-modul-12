<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Employee;
use App\Models\Position;

class EmployeeController extends Controller
{
  public function index()
{
    $pageTitle = 'Employee List';


   $employees = Employee::with('position')->get();

    return view('employee.index', [
        'pageTitle' => $pageTitle,
        'employees' => $employees
    ]);
}

 public function create()
{
    $pageTitle = 'Create Employee';

    $positions = Position::all();

    return view('employee.create', compact('pageTitle', 'positions'));
}

  public function store(Request $request)
{
    $messages = [
        'required' => ':Attribute harus diisi.',
        'email' => 'Isi :attribute dengan format yang benar.',
        'numeric' => 'Isi :attribute dengan angka.',
        'unique' => ':Attribute sudah digunakan.'
    ];

    $validator = Validator::make($request->all(), [
        'firstName' => 'required',
        'lastName' => 'required',
        'email' => 'required|email|unique:employees,email',
        'age' => 'required|numeric',
        'position' => 'required',
    ], $messages);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $employee = new Employee();
    $employee->firstname = $request->firstName;
    $employee->lastname = $request->lastName;
    $employee->email = $request->email;
    $employee->age = $request->age;
    $employee->position_id = $request->position;
    $employee->save();

    return redirect()->route('employees.index');
}


public function show(string $id)
{
    $pageTitle = 'Employee Detail';


  $employee = Employee::findOrFail($id);

    return view('employee.show', compact('pageTitle', 'employee'));
}

public function edit(string $id)
{
    $pageTitle = 'Edit Employee';


    $positions = Position::all();
   $employee = Employee::findOrFail($id);
    return view('employee.edit', compact('pageTitle', 'positions', 'employee'));
}

    public function update(Request $request, string $id)
{
    $messages = [
        'required' => ':Attribute harus diisi.',
        'email' => 'Isi :attribute dengan format yang benar.',
        'numeric' => 'Isi :attribute dengan angka.',
        'unique' => ':Attribute sudah digunakan.'
    ];

    $validator = Validator::make($request->all(), [
        'firstName' => 'required',
        'lastName' => 'required',
        'email' => 'required|email|unique:employees,email,' . $id,
        'age' => 'required|numeric',
        'position' => 'required',
    ], $messages);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

   $employee = Employee::findOrFail($id);
    $employee->firstname = $request->firstName;
    $employee->lastname = $request->lastName;
    $employee->email = $request->email;
    $employee->age = $request->age;
    $employee->position_id = $request->position;
    $employee->save();

    return redirect()->route('employees.index');
}
  public function destroy(string $id)
{

   $employee = Employee::findOrFail($id);
    $employee->delete();

    return redirect()->route('employees.index');
}
}
