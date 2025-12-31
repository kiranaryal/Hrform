@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h4>Form Templates</h4>
    <a href="/admin/forms/create" class="btn btn-primary">Create Form</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($forms as $form)
        <tr>
            <td>{{ $form->id }}</td>
            <td>{{ $form->title }}</td>
            <td>
                <a href="/forms/{{ $form->id }}" class="btn btn-sm btn-secondary">View</a>

                <a href="/admin/forms/{{ $form->id }}/template" class="btn btn-sm btn-secondary">
                    Download Template
                </a>

                <a href="/admin/forms/{{ $form->id }}/export" class="btn btn-sm btn-success">
                    Export Excel
                </a>

                <a href="/admin/forms/{{ $form->id }}/import" class="btn btn-sm btn-warning">
                    Import Excel
                </a>
                
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
