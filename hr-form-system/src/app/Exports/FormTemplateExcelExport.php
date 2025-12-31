<?php

namespace App\Exports;

use App\Models\FormTemplate;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FormTemplateExcelExport implements FromArray, WithHeadings
{
    protected FormTemplate $form;

    public function __construct(int $formId)
    {
        $this->form = FormTemplate::findOrFail($formId);
    }

    public function headings(): array
    {
        return collect($this->form->schema)
            ->pluck('name')
            ->map(fn ($n) => Str::slug($n, '_'))
            ->toArray();
    }

    public function array(): array
    {
        return [];
    }
}
