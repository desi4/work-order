<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Validation\EmployeeRules;
use Config\Services;

class EmployeeController extends BaseController
{
    protected $employee;
    public function __construct()
    {
        $this->employee = new EmployeeModel();
    }

    public function index()
    {
        return view('employees/index', [
            'employees'   => $this->employee
                            ->orderBy('updated_at', 'DESC')
                            ->paginate(5),
            'pager'      => $this->employee->pager
        ]);
    }

    public function create()
    {
        return view('employees/create', [
            'validation' => Services::validation()
        ]);
    }

    /**
     * @throws \ReflectionException
     */
    public function store()
    {
        $rules = (new EmployeeRules())->rules();

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator)
                ->with('error', 'Failed to add employee');
        }

        $this->employee->save($this->request->getPost());
        return redirect()
            ->to('/employees')
            ->with('success', 'Employee added successfully');
    }

    public function edit($id)
    {
        return view('employees/edit', [
           'employee'   => $this->employee->find($id),
           'validation' => Services::validation()
        ]);
    }

    public function update($id)
    {
        $rules = (new EmployeeRules())->rules();
        $rules['email']['rules'] = "required|valid_email|is_unique[employees.email,id,{$id}]";

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator)
                ->with('error', 'Failed to update employee');
        }

        $this->employee->update($id, $this->request->getPost());
        return redirect()
            ->to('/employees')
            ->with('success', 'Employee updated successfully');
    }

    public function delete($id)
    {
        if (! $this->employee->delete($id)) {
            return redirect()->to('/employees')
                ->with('error', 'Failed to delete employee');
        }

        return redirect()->to('/employees')
            ->with('success', 'Employee deleted successfully');
    }
}