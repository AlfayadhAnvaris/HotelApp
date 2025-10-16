<?php

namespace App\Livewire\Hotels;

use App\Models\Hotel;
use Livewire\Component;
use Livewire\WithPagination;

class HotelList extends Component
{
 use WithPagination;
    public $search;
    public function render()
    {
        return view('livewire.hotels.hotel-list',[
            'hotels'=> Hotel::where('name', 'LIKE', '%'.$this->search.'%')->paginate(5)
        ]);
    }


    public function delete($id) {
        $hotel = Hotel::find($id);
        $hotel->delete();
        return $this->redirect('/hotels', navigate:true);
    }


    public function updatingSearch() {
        $this->gotoPage(1);
    }
}
