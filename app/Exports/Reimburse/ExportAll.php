<?php

namespace App\Exports\Reimburse;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ExportAll implements WithMultipleSheets
{

    public function sheets(): array
    {
        return [
            new TransportExport(),
            new SalesExport(),
            // new TeknisiWorkshopExport(),
            // new SurveyExport(),
            // new MarketingExport(),
            new OperasionalExport(),
            new ProcurementExport(),
            // new CollectionExport(),
        ];
    }
}
