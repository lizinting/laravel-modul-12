<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    public function index()
{
    $pageTitle = 'Employee List';

    $employees = DB::table('employees')
        ->leftJoin('positions', 'employees.position_id', '=', 'positions.id')
        ->select(
            'employees.*',
            'employees.id as employee_id',
            'positions.name as position_name'
        )
        ->get();

    return view('employee.index', [
        'pageTitle' => $pageTitle,
        'employees' => $employees
    ]);
}

    public function create()
{
    $pageTitle = 'Create Employee';

    $positions = DB::table('positions')->get();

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

        DB::insert('
            insert into employees (firstname, lastname, email, age, position_id, created_at, updated_at)
            values (?, ?, ?, ?, ?, ?, ?)
        ', [
            $request->firstName,
            $request->lastName,
            $request->email,
            $request->age,
            $request->position,
            now(),
            now()
        ]);

        return redirect()->route('employees.index');
    }


public function show(string $id)
{
    $pageTitle = 'Employee Detail';

    $employee = DB::table('employees')
        ->leftJoin('positions', 'employees.position_id', '=', 'positions.id')
        ->select(
            'employees.*',
            'employees.id as employee_id',
            'positions.name as position_name'
        )
        ->where('employees.id', $id)
        ->first();

    return view('employee.show', compact('pageTitle', 'employee'));
}


   public function edit(string $id)
{
    $pageTitle = 'Edit Employee';

    $employee = DB::table('employees')
        ->where('id', $id)
        ->first();

    $positions = DB::table('positions')->get();

    return view('employee.edit', compact('pageTitle', 'employee', 'positions'));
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

    DB::table('employees')
        ->where('id', $id)
        ->update([
            'firstname' => $request->firstName,
            'lastname' => $request->lastName,
            'email' => $request->email,
            'age' => $request->age,
            'position_id' => $request->position,
            'updated_at' => now()
        ]);

    return redirect()->route('employees.index');
}

   public function destroy(string $id)
{

    DB::table('employees')
        ->where('id', $id)
        ->delete();

    return redirect()->route('employees.index');
}
}
