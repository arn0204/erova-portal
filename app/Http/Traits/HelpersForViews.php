<?php

namespace App\Http\Traits;

use Illuminate\Contracts\View\View;

trait HelpersForViews
{
    protected array $data = [];

    protected function view(string $view): View
    {
        return view($view, $this->data);
    }

    protected function title(?string $title): void
    {
        $this->data['title'] = $title;
    }
}
