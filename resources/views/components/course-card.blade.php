@props(['course'])

<div style="border: 1px solid #ccc; border-radius: 8px; padding: 16px; background: #f9f9f9;">
    <span style="background: #e0e7ff; color: #1e40af; padding: 3px 8px; border-radius: 4px; font-weight: bold; font-size: 0.85rem;">
        {{ $course->code }}
    </span>
    <h3 style="margin: 10px 0;">
        <a href="{{ route('courses.show', $course->id) }}">{{ $course->title }}</a>
    </h3>
    <p style="margin: 4px 0;"><strong>Instructor:</strong> {{ $course->instructor->name }}</p>
    <p style="margin: 4px 0;"><strong>Credits:</strong> {{ $course->credits }}</p>
</div>