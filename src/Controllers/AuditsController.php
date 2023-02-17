<?php

namespace Kobalt\AuditsUi\Controllers;

use Kobalt\AuditsUi\AuditsModel;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;

class AuditsController extends Controller
{
    /**
     * @return Application|Factory|View
     */
    public function index(): View|Factory|Application
    {
        return view('audits-ui::audits.index', [
            'models' => AuditsModel::all()
        ]);
    }
}
