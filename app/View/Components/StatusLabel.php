<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatusLabel extends Component
{
    public string $label;
    /**
     * Create a new component instance.
     */
    public function __construct(string $status)
    {
        $this->label = match ($status) {
            'pending' => '承認待',
            'approved' => '承認済',
            'rejected' => '非承認',
        };
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.status-label');
    }
}
