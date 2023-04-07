<?php

namespace Kobalt\AuditsUi\Controllers;

use Mistralys\Diff\Diff;
use Kobalt\AuditsUi\AuditsModel;
use Illuminate\Routing\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;

class AuditController extends Controller
{
    /**
     * @param $model
     * @param $model_id
     * @param $audit_id
     *
     * @return Application|Factory|View
     */
    public function show($model, $model_id, $audit_id): View|Factory|Application
    {
        $modelInfo = AuditsModel::find($model);

        if (!$modelInfo) {
            abort(404);
        }

        $item = $modelInfo->class::findOrFail($model_id);

        $audits = $item->audits()
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate();

        $audit = $audits->find($audit_id);

        //$diff = Diff::compareStrings('String 1', 'String 2');
        //$diff->setCompareCharacters(true);
        ////dd($diff->toHTML());

        return view('audits-ui::audits.model.audit.show', [
            'modelInfo' => $modelInfo,
            'audits' => $audits,
            'audit' => $audit,
            'item' => $item
        ]);
    }
}
