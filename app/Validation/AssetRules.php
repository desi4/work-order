<?php

namespace App\Validation;

class AssetRules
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
            'status' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Status is required',
                    'min_length' => 'Status must be selected'
                ]
            ],
            'asset_code' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Asset code is required'
                ]
            ],
        ];
    }
}