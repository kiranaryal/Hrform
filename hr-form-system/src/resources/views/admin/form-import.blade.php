@extends('layouts.app')

@section('content')

<h4>Import Excel</h4>

<form method="POST" enctype="multipart/form-data">
@csrf

<div class="mb-3">
    <input type="file" name="file" class="form-control">
</div>

<button class="btn btn-warning">Import</button>

@endsection
