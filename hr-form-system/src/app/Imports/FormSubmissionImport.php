<?php

namespace App\Imports;

use App\Models\FormTemplate;
use App\Models\FormSubmission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Throwable;

class FormSubmissionImport implements ToCollection, WithHeadingRow
{
    protected int $formId;
    protected array $schema;
    protected array $expectedHeaders;

    public function __construct(int $formId)
    {
        $this->formId = $formId;

        $this->schema = FormTemplate::findOrFail($formId)->schema;

        $this->expectedHeaders = collect($this->schema)
            ->pluck('name')
            ->toArray();
    }

    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            return;
        }

        DB::beginTransaction();

        try {

            $excelHeaders = array_keys($rows->first()->toArray());

            $normalizedExpected = collect($this->expectedHeaders)
                ->map(fn ($h) => Str::slug($h, '_'))
                ->toArray();

            if ($excelHeaders !== $normalizedExpected) {
                throw ValidationException::withMessages([
                    'file' => ['Excel columns do not match form schema']
                ]);
            }

            foreach ($rows as $index => $row) {

                foreach ($this->schema as $field) {

                    $key = Str::slug($field['name'], '_');
                    $value = $row[$key] ?? null;

                    if (!$this->validateType($field['type'], $value)) {
                        throw ValidationException::withMessages([
                            'file' => [
                                "Invalid value for '{$field['name']}' at row ".($index + 2)
                            ]
                        ]);
                    }
                }

                FormSubmission::create([
                    'form_template_id' => $this->formId,
                    'user_id' => Auth::id(),
                    'data' => $row->toArray(),
                ]);
            }

            DB::commit();

        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    protected function validateType(string $type, mixed $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        return match ($type) {
            'text' => is_string($value),
            'number' => is_numeric($value),
            'date' => strtotime($value) !== false,
            'email' => filter_var($value, FILTER_VALIDATE_EMAIL),
            'boolean' => in_array($value, [0, 1, true, false, '0', '1'], true),
            default => true,
        };
    }
}
