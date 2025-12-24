<?php

namespace App\Controllers;

use App\Models\AssetModel;
use App\Validation\AssetRules;
use Config\Services;

class AssetController extends BaseController
{
    protected $asset;
    public function __construct()
    {
        $this->asset = new AssetModel();
    }

    public function index()
    {
        return view('assets/index', [
            'assets'   => $this->asset
                            ->orderBy('updated_at', 'DESC')
                            ->paginate(5),
            'pager'      => $this->asset->pager
        ]);
    }

    public function create()
    {
        return view('assets/create', [
            'validation' => Services::validation()
        ]);
    }

    /**
     * @throws \ReflectionException
     */
    public function store()
    {
        $rules = (new assetRules())->rules();

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator)
                ->with('error', 'Failed to add asset');
        }

        $this->asset->save($this->request->getPost());
        return redirect()
            ->to('/assets')
            ->with('success', 'Asset added successfully');
    }

    public function edit($id)
    {
        return view('assets/edit', [
            'asset'   => $this->asset->find($id),
            'validation' => Services::validation()
        ]);
    }

    /**
     * @throws \ReflectionException
     */
    public function update($id)
    {
        $rules = (new assetRules())->rules();
        $rules['asset_code']['rules'] = "required|is_unique[assets.asset_code,id,{$id}]";

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator)
                ->with('error', 'Failed to update asset');
        }

        $this->asset->update($id, $this->request->getPost());
        return redirect()
            ->to('/assets')
            ->with('success', 'Asset updated successfully');
    }

    public function delete($id)
    {
        if (! $this->asset->delete($id)) {
            return redirect()->to('/assets')
                ->with('error', 'Failed to delete asset');
        }

        return redirect()->to('/assets')
            ->with('success', 'asset deleted successfully');
    } 
}