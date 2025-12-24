<?php

namespace App\Validation;

class EmployeeRules
{
    public function rules()
    {
        return [
            'name' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Name is required',
                    'min_length' => 'Name must be at least 3 characters'
                ]
            ],
            'email' => [
                'rules' => 'required|valid_email|is_unique[employees.email,id,{id}]',
                'errors' => [
                    'required' => 'E-mail is required',
                    'valid_email' => 'E-mail is not valid',
                    'is_unique' => 'E-mail already exists'
                ]
            ],
            'position' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Position is required'
                ]
            ]
        ];
    }
}