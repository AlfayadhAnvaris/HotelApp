<?php

namespace App\Livewire\Hotels;

use App\Models\Hotel;
use Livewire\Attributes\Validate;
use Livewire\Component;

class HotelEdit extends Component
{

#[Validate('required', message:'harus diisi')]
#[Validate('min:3', message:'minimal 3 karakter')]
    public $name;
    #[Validate('required', message:'harus diisi')]

    public $phone;
    #[Validate('email', message:'email tidak valid')]


    public $email;
    #[Validate('required', message:'harus diisi')]

    public $address;
    #[Validate('required', message:'harus diisi')]

    public $stars;
    #[Validate('required', message:'harus diisi')]

    public $check_in_time;
    #[Validate('required', message:'harus diisi')]

    public $check_out_time;


    public $hotel;
    public function mount($id) {
        $this->hotel = Hotel::find($id);
        $this->name = $this->hotel->name;
        $this->phone = $this->hotel->phone;
        $this->email = $this->hotel->email;
        $this->address = $this->hotel->address;
        $this->stars = $this->hotel->stars;
        $this->check_in_time = $this->hotel->check_in_time;
        $this->check_out_time = $this->hotel->check_out_time;
    }
    public function render()
    {
        return view('livewire.hotels.hotel-edit');
    }

    public function update() {
        $this->validate();
        $this->hotel->update($this->all());
        return $this->redirect('/hotels', navigate:true);
    }
}
