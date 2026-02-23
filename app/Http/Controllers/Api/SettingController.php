<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSettingRequest;
use App\Http\Requests\UpdateSettingRequest;
use App\Http\Resources\SettingResource;
use App\Services\SettingService;
use App\Models\Setting;

use Exception;

class SettingController extends Controller
{
    protected $service;

    public function __construct(SettingService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $settings = $this->service->getAll();

        return ResponseHelper::success(
            'Settings retrieved successfully',
            SettingResource::collection($settings)
        );
    }

    public function store(StoreSettingRequest $request)
    {
        $setting = $this->service->store($request->validated());

        return ResponseHelper::success(
            'Setting created successfully',
            new SettingResource($setting),
            201
        );
    }

    public function update(UpdateSettingRequest $request)
    {
        try {
            $updated = $this->service->updateMultiple(
                $request->validated()['settings']
            );

            return ResponseHelper::success(
                'Settings updated successfully',
                SettingResource::collection($updated)
            );
        } catch (Exception $e) {
            return ResponseHelper::error($e->getMessage());
        }
    }
    public function destroy(Setting $setting)
    {
        $remainingSettings = $this->service->deleteById($setting->id);

        return ResponseHelper::success(
            'Setting deleted successfully',
            $remainingSettings
        );
    }
}