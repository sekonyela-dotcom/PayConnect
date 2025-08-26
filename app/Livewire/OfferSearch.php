<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Offer;
use Illuminate\Support\Facades\Auth;

class OfferSearch extends Component
{
    public $search = '';

    public function render()
    {
        $offers = collect();

        if (trim($this->search) !== '') {
            $offers = Offer::where('user_id', Auth::id())
                ->where(function ($q) {
                    $q->where('company_name', 'like', '%' . $this->search . '%')
                      ->orWhere('title', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%')
                      ->orWhere('location', 'like', '%' . $this->search . '%');
                })
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('livewire.offer-search', compact('offers'));
    }
}




