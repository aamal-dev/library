<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class SettingService
{
    // Get all settings
    public function getAll()
    {
        return Setting::all();
    }

    // Store a single setting
    public function store(array $data)
    {
        return Setting::create($data);
    }

    // Update multiple settings by id
    public function updateMultiple(array $settings)
    {
        // Start transaction for safety
        DB::beginTransaction();

        try {
            foreach ($settings as $item) {
                Setting::where('id', $item['id'])
                    ->update([
                        'name'  => $item['name'],
                        'value' => $item['value'],
                    ]);
            }

            DB::commit();

            // Return updated settings
            return Setting::whereIn('id', collect($settings)->pluck('id'))->get();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    public function deleteById(int $id)
{
    DB::beginTransaction();
    try {
        $setting = Setting::findOrFail($id);
        $setting->delete();

        // Return remaining settings
        $remaining = Setting::all();

        DB::commit();

        return $remaining;
    } catch (\Exception $e) {
        DB::rollBack();
        throw $e;
    }
}
}