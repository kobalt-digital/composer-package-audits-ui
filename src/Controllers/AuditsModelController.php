<?php

namespace Kobalt\AuditsUi\Controllers;

use Illuminate\Http\Request;
use ReflectionClass;
use Illuminate\Support\Str;
use OwenIt\Auditing\Auditable;
use Kobalt\AuditsUi\AuditsModel;
use Spatie\ModelInfo\ModelFinder;
use OwenIt\Auditing\Models\Audit;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;

class AuditsModelController extends Controller
{
    /**
     * @param Request $request
     * @param string $model
     *
     * @return Application|Factory|View
     */
    public function index(Request $request, string $model): View|Factory|Application
    {
        $auditModel = AuditsModel::find($model);

        $items = $auditModel->class::with($auditModel->relations->pluck('name')->toArray());

        if ($request->has('search') && $auditModel->attributes->firstWhere('type', 'string(255)')) {
            $items->where($auditModel->attributes->firstWhere('type', 'string(255)')->name, 'like', '%' . $request->get('search') . '%');
        }

        return view('audits-ui::audits.model.index', [
            'auditModel' => $auditModel,
            'items' => $items->paginate(),
        ]);
    }

    /**
     * @param $model
     * @param $model_id
     *
     * @return Application|Factory|View
     */
    public function show($model, $model_id): View|Factory|Application
    {
        $modelInfo = AuditsModel::find($model);

        $item = $modelInfo->class::find($model_id);

        $audits = $item->audits()
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate();

        return view('audits-ui::audits.model.show', [
            'modelInfo' => $modelInfo,
            'audits' => $audits,
            'item' => $item
        ]);
    }
}
