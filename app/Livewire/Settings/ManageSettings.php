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
    
    // SEO Properties
    public $seo_title;
    public $seo_description;
    public $seo_keywords;
    public $google_site_verification;
    
    public $logo;
    public $digital_signature;
    
    public $existing_logo;
    public $existing_signature;

    protected function rules()
    {
        return [
            'lab_name_ar' => 'nullable|string|max:255',
            'lab_name_en' => 'nullable|string|max:255',
            'phone_inquiries' => 'nullable|string|max:100',
            'phone_home_visits' => 'nullable|string|max:100',
            'lab_address' => 'nullable|string|max:500',
            'working_hours_sat_thu' => 'nullable|string|max:100',
            'working_hours_friday' => 'nullable|string|max:100',
            'instapay_details' => 'nullable|string|max:255',
            'management_info' => 'nullable|string|max:255',
            'disclaimer_notes' => 'nullable|string',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:500',
            'seo_keywords' => 'nullable|string|max:500',
            'google_site_verification' => 'nullable|string|max:255',
            'logo' => 'nullable|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'digital_signature' => 'nullable|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ];
    }

    public function mount()
    {
        $this->lab_name_ar = Setting::get('lab_name_ar', 'معمل الرحمن للتحاليل الطبية');
        $this->lab_name_en = Setting::get('lab_name_en', 'Al-Rahman Lab');
        $this->phone_inquiries = Setting::get('phone_inquiries', '01146788020');
        $this->phone_home_visits = Setting::get('phone_home_visits', '01146788020');
        $this->lab_address = Setting::get('lab_address', 'الخصوص - شارع الخصوص العمومي، محافظة القليوبية');
        $this->working_hours_sat_thu = Setting::get('working_hours_sat_thu', '09:00 AM - 11:00 PM');
        $this->working_hours_friday = Setting::get('working_hours_friday', '02:00 PM - 10:00 PM');
        $this->instapay_details = Setting::get('instapay_details');
        $this->management_info = Setting::get('management_info', 'د. ماهر محمد');
        $this->disclaimer_notes = Setting::get('disclaimer_notes');
        
        $this->seo_title = Setting::get('seo_title', 'معمل الرحمن للتحاليل الطبية - الخصوص | دقة وسرعة في النتائج وزيارات منزلية');
        $this->seo_description = Setting::get('seo_description', 'معمل الرحمن للتحاليل الطبية بالخصوص - أفضل معمل تحاليل طبية في الخصوص والقليوبية تحت إشراف نخبة من الأطباء المتخصصين. نتائج دقيقة، باقات تحاليل شاملة، وسحب عينات وزيارات منزلية مجانية.');
        $this->seo_keywords = Setting::get('seo_keywords', 'معمل الرحمن للتحاليل الطبية, معمل الرحمن الخصوص, معمل تحاليل في الخصوص, معمل الرحمن, معامل الخصوص, تحاليل طبية الخصوص, تحاليل دم الخصوص, زيارات منزلية للتحاليل بالخصوص, دكتور تحاليل الخصوص, باقات تحاليل الخصوص');
        $this->google_site_verification = Setting::get('google_site_verification', '');

        $this->existing_logo = Setting::get('lab_logo');
        $this->existing_signature = Setting::get('digital_signature');
    }

    public function removeSignature()
    {
        Setting::set('digital_signature', null, 'image');
        $this->existing_signature = null;
        $this->digital_signature = null;
        session()->flash('message', 'تم حذف التوقيع بنجاح.');
    }

    public function removeLogo()
    {
        Setting::set('lab_logo', null, 'image');
        $this->existing_logo = null;
        $this->logo = null;
        session()->flash('message', 'تم حذف الشعار بنجاح.');
    }

    public function save()
    {
        $this->validate();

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

        Setting::set('seo_title', $this->seo_title);
        Setting::set('seo_description', $this->seo_description);
        Setting::set('seo_keywords', $this->seo_keywords);
        Setting::set('google_site_verification', $this->google_site_verification);

        if ($this->logo) {
            $path = $this->logo->store('settings', 'public');
            Setting::set('lab_logo', $path, 'image');
            $this->existing_logo = $path;
            $this->logo = null;
        }

        if ($this->digital_signature) {
            $path = $this->digital_signature->store('settings', 'public');
            Setting::set('digital_signature', $path, 'image');
            $this->existing_signature = $path;
            $this->digital_signature = null;
        }

        session()->flash('message', 'تم حفظ وتحديث إعدادات المعمل بنجاح.');
    }

    public function render()
    {
        return view('livewire.settings.manage-settings')
            ->layout('layouts.app');
    }
}
