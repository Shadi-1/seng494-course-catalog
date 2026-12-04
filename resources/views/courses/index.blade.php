@extends('layouts.app')

@section('title', 'All Courses')

@section('content')
    <h1>Available Courses</h1>

    @if($courses->isEmpty())
        <p>No courses found.</p>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px;">
            @foreach($courses as $course)
                <x-course-card :course="$course" />
            @endforeach
        </div>
    @endif
@endsection