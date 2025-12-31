<?php

namespace App\Http\Controllers;

use App\Models\FormTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FormTemplateController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'schema' => 'required|array',
        ]);

        $data['created_by'] = Auth::id();

        return FormTemplate::create($data);
    }

    public function show($id)
    {
        return FormTemplate::findOrFail($id);
    }

    public function index()
    {
        return FormTemplate::all();
    }
}
