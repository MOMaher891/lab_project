<?php

namespace App\Livewire\Settings;

use Livewire\Component;
use App\Models\Setting;
use Livewire\WithFileUploads;

class ManageSettings extends Component
{
    use WithFileUploads;

    public $lab_name_ar;
    public $lab_name_en;
    public $phone_inquiries;
    public $phone_home_visits;
    public $lab_address;
    public $working_hours_sat_thu;
    public $working_hours_friday;
    public $instapay_details;
    public $management_info;
    public $disclaimer_notes;
    
    public $logo;
    public $digital_signature;
    
    public $existing_logo;
    public $existing_signature;

    public function mount()
    {
        $this->lab_name_ar = Setting::get('lab_name_ar', 'معمل الرحمن');
        $this->lab_name_en = Setting::get('lab_name_en', 'Al-Rahman Lab');
        $this->phone_inquiries = Setting::get('phone_inquiries');
        $this->phone_home_visits = Setting::get('phone_home_visits');
        $this->lab_address = Setting::get('lab_address', 'شارع التحرير، وسط البلد، أمام المقر الرئيسي لبنك مصر.');
        $this->working_hours_sat_thu = Setting::get('working_hours_sat_thu', '09:00 AM - 11:00 PM');
        $this->working_hours_friday = Setting::get('working_hours_friday', '02:00 PM - 10:00 PM');
        $this->instapay_details = Setting::get('instapay_details');
        $this->management_info = Setting::get('management_info');
        $this->disclaimer_notes = Setting::get('disclaimer_notes');
        
        $this->existing_logo = Setting::get('lab_logo');
        $this->existing_signature = Setting::get('digital_signature');
    }

    public function save()
    {
        Setting::set('lab_name_ar', $this->lab_name_ar);
        Setting::set('lab_name_en', $this->lab_name_en);
        Setting::set('phone_inquiries', $this->phone_inquiries);
        Setting::set('phone_home_visits', $this->phone_home_visits);
        Setting::set('lab_address', $this->lab_address);
        Setting::set('working_hours_sat_thu', $this->working_hours_sat_thu);
        Setting::set('working_hours_friday', $this->working_hours_friday);
        Setting::set('instapay_details', $this->instapay_details);
        Setting::set('management_info', $this->management_info);
        Setting::set('disclaimer_notes', $this->disclaimer_notes);

        if ($this->logo) {
            $path = $this->logo->store('settings', 'public');
            Setting::set('lab_logo', $path, 'image');
            $this->existing_logo = $path;
        }

        if ($this->digital_signature) {
            $path = $this->digital_signature->store('settings', 'public');
            Setting::set('digital_signature', $path, 'image');
            $this->existing_signature = $path;
        }

        session()->flash('message', 'Settings updated successfully.');
    }

    public function render()
    {
        return view('livewire.settings.manage-settings')
            ->layout('layouts.app'); // Use Breeze's app layout
    }
}
