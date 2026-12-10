<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])->latest()->get();
        $courses = Course::orderBy('name')->get();

        $stats = [
            'total_enrollments' => $enrollments->count(),
            'total_participants' => $enrollments->pluck('participant_id')->filter()->unique()->count(),
            'total_courses' => $courses->count(),
        ];

        return view('enrollments.index', compact('enrollments', 'courses', 'stats'));
    }

    public function create()
    {
        $participants = Participant::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();

        return view('enrollments.create', compact('participants', 'courses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')->where(fn ($q) => $q->where('participant_id', $request->participant_id)),
            ],
        ], [
            'course_id.unique' => 'Participant ini sudah terdaftar pada course tersebut.',
        ]);

        $data['status'] = 'registered';
        $enrollment = Enrollment::create($data);
        $enrollment->loadMissing(['participant', 'course']);

        AuditLogger::record(
            'CREATE',
            'Enrollment',
            $enrollment->id,
            'Mendaftarkan ' . ($enrollment->participant->name ?? 'Peserta') . ' ke Course ' . ($enrollment->course->name ?? 'Course') . '.'
        );

        return redirect()->route('enrollments.index')->with('success', 'Enrollment berhasil disimpan.');
    }

    public function edit(Enrollment $enrollment)
    {
        $enrollment->load(['participant', 'course']);
        $participants = Participant::orderBy('name')->get();
        $courses = Course::orderBy('name')->get();

        return view('enrollments.edit', compact('enrollment', 'participants', 'courses'));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate([
            'participant_id' => ['required', 'exists:participants,id'],
            'course_id' => [
                'required',
                'exists:courses,id',
                Rule::unique('enrollments')
                    ->where(fn ($q) => $q->where('participant_id', $request->participant_id))
                    ->ignore($enrollment->id),
            ],
            'status' => ['required', 'in:registered,confirmed,cancelled,completed'],
        ]);

        $enrollment->update($data);
        $enrollment->loadMissing(['participant', 'course']);

        AuditLogger::record(
            'UPDATE',
            'Enrollment',
            $enrollment->id,
            'Memperbarui enrollment ' . ($enrollment->participant->name ?? 'Peserta') . ' pada Course ' . ($enrollment->course->name ?? 'Course') . ' (status: ' . $enrollment->status . ').'
        );

        return redirect()->route('enrollments.index')->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    public function destroy(Enrollment $enrollment)
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);

        $enrollment->loadMissing(['participant', 'course']);
        $enrollmentId = $enrollment->id;
        $participantName = $enrollment->participant->name ?? 'Peserta';
        $courseName = $enrollment->course->name ?? 'Course';

        $enrollment->delete();

        AuditLogger::record(
            'DELETE',
            'Enrollment',
            $enrollmentId,
            "Menghapus enrollment {$participantName} pada Course {$courseName}."
        );

        return redirect()->route('enrollments.index')->with('success', 'Data pendaftaran berhasil dihapus.');
    }
}