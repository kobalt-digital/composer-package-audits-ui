<?php

namespace Kobalt\AuditsUi\View\Components;

use Closure;
use Illuminate\View\Component;
use Kobalt\AuditsUi\AuditsModel;
use Illuminate\Contracts\View\View;

class Layout extends Component
{

    public $models;

    public $current;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->models = AuditsModel::all();

        $this->current = $this->models->filter(fn ($model) => $model->slug === request()->route('model'))->first();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|Closure|string
     */
    public function render(): View|string|Closure
    {
        return view('audits-ui::components.layouts.base');
    }
}
