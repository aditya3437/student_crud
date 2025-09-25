@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between  mb-3">
        <form class="d-flex" method="GET" action="{{ route('students.index') }}">
            <input name='q' class="form-control me-2" type="search"
                placeholderon="Search by name or email or roll or course" value="{{ request('q') }}">
            <button class="btn btn-outline-secondary" type="submit">Search</button>
        </form>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Photo</th>
                <th>Name</th>
                <th>Email</th>
                <th>Roll</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>
                        @if ($student->photo)
                            <img src="{{ asset('storage/' . $student->photo) }}" width="50">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->roll }}</td>
                    <td>{{ $student->course }}</td>
                    <td>
                        <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                            style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $students->links() }}
@endsection
