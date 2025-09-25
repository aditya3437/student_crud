@extends('layouts.app')


@section('content')
    <h3>Edit Student</h3>


    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('students.update', $student) }}" method="Post" enctype="multipart/form-data">
        @csrf
    @method('PUT')
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ $student->name }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ $student->email }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Roll</label>
            <input type="text" name="roll" class="form-control" value="{{ $student->roll }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control" value="{{ $student->age }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Course</label>
            <input type="text" name="course" class="form-control" value="{{ $student->course }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Profile Photo</label>
            <input type="file" name="photo" class="form-control">
            @if (isset($student) && $student->photo)
                <img src="{{ asset('storage/' . $student->photo) }}" alt="Photo" width="100" class="mt-2">
            @endif
        </div>
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
