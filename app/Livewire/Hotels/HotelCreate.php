<?php

namespace App\Livewire\Hotels;

use App\Models\Hotel;
use Livewire\Component;
use Livewire\Attributes\Validate;

class HotelCreate extends Component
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

    public function render()
    {
        return view('livewire.hotels.hotel-create');
    }


    public function create() {
        $this->validate();
        Hotel::create($this->all());
        return $this->redirect('/hotels', navigate:true);
    }
}
