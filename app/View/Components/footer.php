<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Sosmed;

class footer extends Component
{
    public $socials;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->socials = Sosmed::first();
    }   

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.footer');
    }
}
