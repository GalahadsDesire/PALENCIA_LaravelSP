@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4 class="mb-0">Student Details</h4>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label"><strong>ID</strong></label>
                    <p>{{ $student['id'] }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label"><strong>Name</strong></label>
                    <p>{{ $student['name'] }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label"><strong>Course</strong></label>
                    <p>{{ $student['course'] }}</p>
                </div>
                <div class="mb-3">
                    <label class="form-label"><strong>Year Level</strong></label>
                    <p>{{ $student['yearLevel'] }}</p>
                </div>
            </div>
            <div class="card-footer bg-light">
                <a href="/students/{{ $student['id'] }}/edit" class="btn btn-primary">Edit</a>
                <a href="/students" class="btn btn-secondary ms-2">Back</a>
            </div>
        </div>
    </div>
</div>
@endsection
