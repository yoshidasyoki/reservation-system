<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sort extends Component
{
    public string $sort;
    public string $order;
    public string $label;
    public array $queryParams = [];

    /**
     * Create a new component instance.
     */
    public function __construct(string $label, string $sort) {
        $this->sort = $sort;
        $this->label = $label;

        $currentOrder = request()->query('order');
        $order = match($currentOrder) {
            'asc' => $this->order = 'desc',
            'desc' => $this->order = 'asc',
            default => $this->order = 'asc',
        };

        $this->queryParams = ['sort' => $sort, 'order' => $order];
        if (request()->query('page')) {
            $this->queryParams['page'] = request()->query('page');
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.sort');
    }
}
