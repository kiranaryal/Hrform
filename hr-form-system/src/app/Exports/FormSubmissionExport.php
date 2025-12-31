<?php

namespace App\Exports;

use App\Models\FormTemplate;
use App\Models\FormSubmission;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FormSubmissionExport implements FromArray, WithHeadings
{
    protected int $formId;
    protected array $headers;

    public function __construct(int $formId)
    {
        $this->formId = $formId;

        $this->headers = collect(
            FormTemplate::findOrFail($formId)->schema
        )->pluck('name')->toArray();
    }

    public function headings(): array
    {
        return $this->headers;
    }

    public function array(): array
    {
        return FormSubmission::where('form_template_id', $this->formId)
            ->get()
            ->map(function ($submission) {
                return collect($this->headers)
                    ->map(fn ($h) => $submission->data[$h] ?? null)
                    ->toArray();
            })
            ->toArray();
    }
}
