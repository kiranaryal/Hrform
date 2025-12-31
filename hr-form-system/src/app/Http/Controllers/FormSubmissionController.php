<?php

namespace App\Http\Controllers;

use App\Models\FormTemplate;
use App\Models\FormSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FormSubmissionExport;
use App\Imports\FormSubmissionImport;

class FormSubmissionController extends Controller
{
    public function store(Request $request, $id)
    {
        $template = FormTemplate::findOrFail($id);

        return FormSubmission::create([
            'form_template_id' => $template->id,
            'user_id' => Auth::id(),
            'data' => $request->all(),
        ]);
    }

    public function export($id)
    {
        return Excel::download(
            new FormSubmissionExport($id),
            'form_'.$id.'_submissions.xlsx'
        );
    }

public function import(Request $request, $id)
{
    try {
        Excel::import(
            new FormSubmissionImport($id),
            $request->file('file')
        );
    } catch (\Throwable $e) {
        return response()->json([
            'error' => 'Excel columns do not match form schema'
        ], 422);
    }

    return response()->json(['status' => 'imported']);
}

}
