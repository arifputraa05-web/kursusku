<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $status = trim((string) $request->query('status'));
        $allowedStatuses = ['open', 'closed', 'draft'];

        $courses = Course::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->when(in_array($status, $allowedStatuses, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        if ($request->boolean('partial')) {
            return view('courses._results', compact('courses'));
        }

        return view('courses.index', compact('courses', 'search', 'status'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $media = $request->validate([
            'icon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:1024'],
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/ogg', 'max:20480'],
        ]);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('courses/icons', 'public');
        }

        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')->store('courses/videos', 'public');
        }

        $course = Course::create($data);

        AuditLogger::record(
            'CREATE',
            'Course',
            $course->id,
            "Menambahkan Course {$course->code} - {$course->name}."
        );

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function show(Course $course)
    {
        $course->loadCount('enrollments');

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $media = $request->validate([
            'icon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:1024'],
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/ogg', 'max:20480'],
        ]);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($course->image && Storage::disk('public')->exists($course->image)) {
                Storage::disk('public')->delete($course->image);
            }

            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        if ($request->hasFile('icon')) {
            if ($course->icon && Storage::disk('public')->exists($course->icon)) {
                Storage::disk('public')->delete($course->icon);
            }

            $data['icon'] = $request->file('icon')->store('courses/icons', 'public');
        }

        if ($request->hasFile('video')) {
            if ($course->video && Storage::disk('public')->exists($course->video)) {
                Storage::disk('public')->delete($course->video);
            }

            $data['video'] = $request->file('video')->store('courses/videos', 'public');
        }

        $course->update($data);

        AuditLogger::record(
            'UPDATE',
            'Course',
            $course->id,
            "Memperbarui Course {$course->code} - {$course->name}."
        );

        return to_route('courses.show', $course)
            ->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course)
    {
        $courseId = $course->id;
        $courseInfo = "{$course->code} - {$course->name}";
        $imagePath = $course->image;
        $iconPath = $course->icon;
        $videoPath = $course->video;

        $course->delete();

        foreach ([$imagePath, $iconPath, $videoPath] as $filePath) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
        }

        AuditLogger::record(
            'DELETE',
            'Course',
            $courseId,
            "Menghapus Course {$courseInfo}."
        );

        return to_route('courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }
}