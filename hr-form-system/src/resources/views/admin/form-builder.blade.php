@extends('layouts.app')

@section('content')

<h4>Create Form</h4>

<form method="POST" action="/admin/forms">
@csrf

<div class="mb-3">
    <label class="form-label">Form Title</label>
    <input name="title" class="form-control">
</div>

<div id="fields"></div>

<button type="button" class="btn btn-outline-primary mb-3" onclick="addField()">
    Add Field
</button>

<br>
<button class="btn btn-success">Save Form</button>
</form>

<script>
let index = 0

function addField() {
    document.getElementById('fields').insertAdjacentHTML('beforeend', `
        <div class="card mb-3 p-3">
            <div class="row">
                <div class="col">
                    <input name="schema[${index}][label]" class="form-control" placeholder="Label">
                </div>
                <div class="col">
                    <input name="schema[${index}][name]" class="form-control" placeholder="Field Name">
                </div>
                <div class="col">
                    <select name="schema[${index}][type]" class="form-select">
                        <option value="text">Text</option>
                        <option value="date">Date</option>
                        <option value="number">Number</option>
                    </select>
                </div>
            </div>
        </div>
    `)
    index++
}
</script>

@endsection
