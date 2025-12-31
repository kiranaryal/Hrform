@extends('layouts.app')

@section('content')

<h4>{{ $form->title }} — Submissions</h4>

@if($form->submissions->isEmpty())
<div class="alert alert-info">No submissions found.</div>
@else

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            @foreach($form->schema as $field)
                <th>{{ $field['label'] }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>

        @foreach($form->submissions as $submission)
        <tr>
            @foreach($form->schema as $field)
                @php
                    $key = Illuminate\Support\Str::slug($field['name'], '_');
                @endphp
                <td>
                    {{ $submission->data[$key] ?? '-' }}
                </td>
            @endforeach
        </tr>
        @endforeach

    </tbody>
</table>

@endif

@endsection
