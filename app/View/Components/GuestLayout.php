<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        // PENTING: Ini menghubungkan <x-guest-layout> ke file resources/views/layouts/guest.blade.php
        return view('layouts.guest');
    }
}