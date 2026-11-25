<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $totalParticipants = Participant::count();
        $totalCourses = Course::count();
        $totalEnrollments = Enrollment::count();

        return view('home', compact('totalParticipants', 'totalCourses', 'totalEnrollments'));
    }
}