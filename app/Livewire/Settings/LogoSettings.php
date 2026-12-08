<?php

namespace App\Livewire\Settings;

use App\Models\LogoSetting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class LogoSettings extends Component
{
    use WithFileUploads;

    public $print_logo;

    public $app_logo;

    public $existing_app_logo;

    public $existing_print_logo;

    public $saved_print_logo;

    public $saved_app_logo;

    public function mount()
    {
        $this->existing_print_logo = LogoSetting::where('name', 'Print Logo')->first();
        $this->existing_app_logo = LogoSetting::where('name', 'App Logo')->first();
        if (isset($this->existing_print_logo)) {
            $this->saved_print_logo = Storage::url($this->existing_print_logo->image_url);
        }
        if (isset($this->existing_app_logo)) {
            $this->saved_app_logo = Storage::url($this->existing_app_logo->image_url);
        }
    }

    public function submit()
    {
        // dd("Hit update logo");

        Log::info('Hit update logo');
        if ($this->existing_print_logo && $this->print_logo) {
            $this->existing_print_logo->image_url = $this->print_logo->store('public/print');
            $this->existing_print_logo->save();
            Log::info('Hit update logo1');
        }
        if ($this->existing_app_logo && $this->app_logo) {
            $this->existing_app_logo->image_url = $this->print_logo->store('public/app');
            $this->existing_app_logo->save();
            Log::info('Hit update logo2');
        }

        if ($this->print_logo) {

            LogoSetting::create([
                'name' => 'Print Logo',
                'image_url' => $this->print_logo->store('public/print'),
            ]);
            Log::info('Hit update logo3');
        }

        if ($this->app_logo) {
            LogoSetting::create([
                'name' => 'App Logo',
                'image_url' => $this->app_logo->store('public/app'),
            ]);
            Log::info('Hit update logo4');
        }

        Log::info('Hit update logo5');
        session()->flash('message.success', 'Logo Saved Successfully');

        return redirect()->route('logo-settings');
    }

    public function render()
    {
        return view('livewire.settings.logo-settings');
    }
}
