<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FormTemplate;
use Illuminate\Support\Facades\Auth;

class FormBuilderController extends Controller
{
    public function create()
    {
        return view('admin.form-builder');
    }
    public function show($id) {
        $form = FormTemplate::with('submissions')->findOrFail($id);
    return view('admin.submissions-table', compact('form'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'schema' => 'required|array',
        ]);

        FormTemplate::create([
            'title' => $request->title,
            'schema' => $request->schema,
            'created_by' => Auth::id(),
        ]);

        return redirect('/admin/forms/create');
    }
}
