<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Exports\FormSubmissionExport;
use App\Imports\FormSubmissionImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class FormSubmissionWebController extends Controller
{
    public function export($id)
    {
        return Excel::download(
            new FormSubmissionExport($id),
            'form_'.$id.'_submissions.xlsx'
        );
    }

    public function showImport($id)
    {
        return view('admin.form-import', compact('id'));
    }

 public function import(Request $request, $id)
{
    $request->validate([
        'file' => 'required|file|mimes:xlsx,xls'
    ]);

    try {
        Excel::import(new FormSubmissionImport($id), $request->file('file'));
    } catch (\Throwable $e) {
        return back()->withErrors(['file' => $e->getMessage()]);
    }

    return back();
}

}
