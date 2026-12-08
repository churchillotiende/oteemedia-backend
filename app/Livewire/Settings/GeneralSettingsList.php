<?php

namespace App\Livewire\Settings;

use App\Models\GeneralSetting;
use Livewire\Component;

class GeneralSettingsList extends Component
{
    public $deleteId;

    public function render()
    {
        $settings = GeneralSetting::orderBy('name')->paginate(10);

        return view('livewire.settings.general-settings-list', compact('settings'));
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        $setting = GeneralSetting::findorfail($this->deleteId);

        $setting->delete();
        session()->flash('message.success', ' General Setting has been deleted successfully!');

        return redirect()->route('general-settings.list');

    }
}
