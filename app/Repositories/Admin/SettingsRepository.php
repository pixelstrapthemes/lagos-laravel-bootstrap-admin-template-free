<?php

namespace App\Repositories\Admin;

use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\DB;
use Prettus\Repository\Eloquent\BaseRepository;

class SettingsRepository extends BaseRepository
{
    public function model()
    {
        return Setting::class;
    }

    public function index()
    {
        $settings = $this->model->pluck('values')->first();
        $settingsId = $this->model->pluck('id')->first();

        return view('admin.settings.index', [
            'settings' => $settings,
            'settingsId' => $settingsId,
        ]);
    }

    public function update($request, $id)
    {
        DB::beginTransaction();
        try {

            $settings = $this->model->findOrFail($id);
            $requestData = $request->except(['_token', '_method']);

            if ($request->hasFile('general.light_logo')) {
                $lightLogo = $settings->addMediaFromRequest('general.light_logo')->toMediaCollection('light_logo');
                $lightLogoURL = $lightLogo->getUrl();
                $requestData['general']['light_logo'] = $lightLogoURL;
            } else {
                $requestData['general']['light_logo'] = $settings->values['general']['light_logo'];
            }

            if ($request->hasFile('general.dark_logo')) {
                $lightLogo = $settings->addMediaFromRequest('general.dark_logo')->toMediaCollection('dark_logo');
                $lightLogoURL = $lightLogo->getUrl();
                $requestData['general']['dark_logo'] = $lightLogoURL;
            } else {
                $requestData['general']['dark_logo'] = $settings->values['general']['dark_logo'];
            }

            if ($request->hasFile('general.favicon')) {
                $lightLogo = $settings->addMediaFromRequest('general.favicon')->toMediaCollection('favicon');
                $lightLogoURL = $lightLogo->getUrl();
                $requestData['general']['favicon'] = $lightLogoURL;
            } else {
                $requestData['general']['favicon'] = $settings->values['general']['favicon'];
            }

            if ($request->hasFile('general.footer_icon')) {
                $lightLogo = $settings->addMediaFromRequest('general.footer_icon')->toMediaCollection('footer_icon');
                $lightLogoURL = $lightLogo->getUrl();
                $requestData['general']['footer_icon'] = $lightLogoURL;
            } else {
                $requestData['general']['footer_icon'] = $settings->values['general']['footer_icon'];
            }

            $settings->update([
                'values' => $requestData,
            ]);

            DB::commit();
            return redirect()->route('admin.settings.index')->with('success', 'Settings Updated Successfully');

        } catch (Exception $e) {

            DB::rollback();
            return back()->with('error', $e->getMessage());
        }
    }
}
