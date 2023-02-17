<?php

namespace Kobalt\AuditsUi\View\Components;

use Closure;
use Mistralys\Diff\Diff;
use Illuminate\View\Component;
use Kobalt\AuditsUi\AuditsModel;
use Mistralys\Diff\DiffException;
use Illuminate\Contracts\View\View;

class Changes extends Component
{

    public $characters;

    /**
     * Create a new component instance.
     *
     * @return void
     * @throws DiffException
     */
    public function __construct($old, $new)
    {
        $diff = Diff::compareStrings($old, $new);
        $diff->setCompareCharacters(true);

        $this->characters = collect($diff->toArray());
        //$this->characters = collect($diff->toArray())->filter(fn($item) => $item[1] !== 1);
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|string|Closure
     */
    public function render(): View|string|Closure
    {
        return view('audits-ui::components.changes');
    }
}
