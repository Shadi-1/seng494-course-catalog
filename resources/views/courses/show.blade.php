@extends('layouts.app')

@section('title', $course->code . ' - ' . $course->title)

@section('content')
    <p><a href="{{ route('courses.index') }}">← Back to all courses</a></p>

    <span style="background: #e0e7ff; color: #1e40af; padding: 3px 8px; border-radius: 4px; font-weight: bold;">
        {{ $course->code }}
    </span>
    <h1>{{ $course->title }}</h1>

    <p><strong>Credits:</strong> {{ $course->credits }}</p>
    <p><strong>Description:</strong> {{ $course->description }}</p>

    @if($course->instructor)
        <div style="border: 1px solid #ccc; border-radius: 8px; padding: 16px; margin-top: 20px; background: #f9f9f9;">
            <h3 style="margin-top: 0;">Instructor Details</h3>
            <p><strong>Name:</strong> {{ $course->instructor->name }}</p>
            <p><strong>Department:</strong> {{ $course->instructor->department }}</p>
            <p><strong>Email:</strong> {{ $course->instructor->email }}</p>
        </div>
    @endif
@endsection