@extends('layouts.app')


@section('content')
    <h3>Student Details</h3>
    <div class="card p-3">
        <p><strong>Name:</strong> {{ $student->name }}</p>
        <p><strong>Email:</strong> {{ $student->email }}</p>
        <p><strong>Roll:</strong> {{ $student->roll }}</p>
        <p><strong>Course:</strong> {{ $student->course ?? '-' }}</p>
        <p><strong>Age:</strong> {{ $student->age ?? '-' }}</p>
        @if ($student->photo)
            <p><strong>Photo:</strong><br>
                <img src="{{ asset('storage/' . $student->photo) }}" width="150">
            </p>
        @endif
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </div>
@endsection
