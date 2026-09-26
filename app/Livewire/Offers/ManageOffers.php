<?php

namespace App\Livewire\Offers;

use Livewire\Component;
use App\Models\Offer;

class ManageOffers extends Component
{
    public $title, $description, $discount_percentage, $start_date, $end_date, $is_active = true;
    public $offerId;
    public $isModalOpen = false;

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'discount_percentage' => 'required|numeric|min:0|max:100',
        'start_date' => 'nullable|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'is_active' => 'boolean',
    ];

    public function create()
    {
        $this->resetInputFields();
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $offer = Offer::findOrFail($id);
        $this->offerId = $id;
        $this->title = $offer->title;
        $this->description = $offer->description;
        $this->discount_percentage = $offer->discount_percentage;
        $this->start_date = $offer->start_date ? $offer->start_date->format('Y-m-d') : null;
        $this->end_date = $offer->end_date ? $offer->end_date->format('Y-m-d') : null;
        $this->is_active = $offer->is_active;
        $this->isModalOpen = true;
    }

    public function store()
    {
        $this->validate();

        Offer::updateOrCreate(['id' => $this->offerId], [
            'title' => $this->title,
            'description' => $this->description,
            'discount_percentage' => $this->discount_percentage,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->is_active,
        ]);

        session()->flash('message', $this->offerId ? 'تم تحديث بيانات العرض بنجاح.' : 'تم إضافة العرض الجديد بنجاح.');
        $this->closeModal();
    }

    public function delete($id)
    {
        Offer::find($id)->delete();
        session()->flash('message', 'تم حذف العرض بنجاح.');
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->offerId = null;
        $this->title = '';
        $this->description = '';
        $this->discount_percentage = '';
        $this->start_date = '';
        $this->end_date = '';
        $this->is_active = true;
    }

    public function render()
    {
        $offers = Offer::latest()->paginate(10);
        return view('livewire.offers.manage-offers', compact('offers'))->layout('layouts.app');
    }
}
