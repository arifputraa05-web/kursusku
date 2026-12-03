<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;

class PublicRegistrationController extends Controller
{
    public function create()
    {
        $courses = Course::orderBy('name')->get();

        return view('public.register', compact('courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'course_id.required' => 'Course wajib dipilih.',
            'course_id.exists' => 'Course yang dipilih tidak valid.',
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'photo.image' => 'Foto participant harus berupa file gambar.',
            'photo.mimes' => 'Foto participant harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto participant maksimal 2 MB.',
        ]);

        $course = Course::findOrFail($validated['course_id']);

        if ($course->status !== 'open') {
            return back()
                ->withInput()
                ->withErrors([
                    'course_id' => 'Course ini sedang ditutup (status: ' . $course->status . ') dan tidak menerima pendaftaran.',
                ]);
        }

        $participant = Participant::where('email', $validated['email'])->first();

        if ($participant) {
            $alreadyEnrolled = Enrollment::where('participant_id', $participant->id)
                ->where('course_id', $course->id)
                ->exists();

            if ($alreadyEnrolled) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'email' => 'Email peserta ini sudah terdaftar pada course tersebut.',
                    ]);
            }
        }

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('participants', 'public')
            : null;

        if ($participant) {
            $updateData = [
                'name' => $validated['name'],
            ];

            if (!empty($validated['phone'])) {
                $updateData['phone'] = $validated['phone'];
            }

            if ($photoPath) {
                $updateData['photo'] = $photoPath;
            }

            $participant->update($updateData);
        } else {
            $participant = Participant::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'photo' => $photoPath,
            ]);
        }

        $enrollment = Enrollment::create([
            'participant_id' => $participant->id,
            'course_id' => $course->id,
            'status' => 'registered',
        ]);

        return redirect()
            ->route('public.register.result', $enrollment)
            ->with('success', 'Pendaftaran berhasil disimpan.');
    }

    public function result(Enrollment $enrollment)
    {
        $enrollment->load(['participant', 'course']);

        return view('public.registration-result', compact('enrollment'));
    }
}