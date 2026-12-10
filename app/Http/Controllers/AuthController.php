<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withInput($request->only('email', 'remember'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function dashboard()
    {
        $totalCourses = Course::count();
        $openCourses = Course::where('status', 'open')->count();
        $closedCourses = Course::where('status', 'closed')->count();
        $draftCourses = Course::where('status', 'draft')->count();
        $totalQuota = (int) Course::sum('quota');

        $totalEnrollments = Enrollment::count();

        $estimatedRevenue = (int) Enrollment::query()
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->where(function ($query) {
                $query->whereNull('enrollments.status')
                    ->orWhereNotIn('enrollments.status', ['cancelled', 'rejected', 'batal', 'ditolak']);
            })
            ->sum('courses.fee');

        // 3 KPI tambahan dari database
        $enrollmentsThisMonth = Enrollment::query()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $topCourse = Course::query()
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->orderBy('name')
            ->first();

        $topCourseLabel = ($topCourse && $topCourse->enrollments_count > 0)
            ? $topCourse->name
            : 'Belum ada data';

        $quotaUsageRate = $totalQuota > 0
            ? round(($totalEnrollments / $totalQuota) * 100, 1)
            : 0;

        // Data Grafik 1: Enrollment per Course (maksimal 8 course teratas)
        $chartCourseRows = Course::query()
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->orderBy('name')
            ->take(8)
            ->get();

        $enrollmentChartLabels = $chartCourseRows->pluck('name')->values();
        $enrollmentChartTotals = $chartCourseRows->pluck('enrollments_count')->map(fn ($v) => (int) $v)->values();

        // Data Grafik 2: Trend Enrollment 6 bulan terakhir (kronologis: terlama -> terbaru)
        $trendLabels = [];
        $trendTotals = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthDate = now()->copy()->startOfMonth()->subMonths($i);
            $trendLabels[] = $monthDate->translatedFormat('M Y');
            $trendTotals[] = (int) Enrollment::query()
                ->whereYear('created_at', $monthDate->year)
                ->whereMonth('created_at', $monthDate->month)
                ->count();
        }

        $courseAnalytics = Course::query()
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->orderBy('name')
            ->take(6)
            ->get();

        $enrollmentByStatus = Enrollment::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->orderByDesc('total')
            ->get();

        $recentEnrollments = Enrollment::query()
            ->with(['participant', 'course'])
            ->latest()
            ->take(5)
            ->get();

        return view('auth.dashboard', [
            'user' => Auth::user(),
            'analytics' => [
                'total_courses' => $totalCourses,
                'open_courses' => $openCourses,
                'closed_courses' => $closedCourses,
                'draft_courses' => $draftCourses,
                'total_quota' => $totalQuota,
                'total_enrollments' => $totalEnrollments,
                'estimated_revenue' => $estimatedRevenue,
                'enrollments_this_month' => $enrollmentsThisMonth,
                'top_course_label' => $topCourseLabel,
                'quota_usage_rate' => $quotaUsageRate,
                'enrollment_chart_labels' => $enrollmentChartLabels,
                'enrollment_chart_totals' => $enrollmentChartTotals,
                'trend_labels' => $trendLabels,
                'trend_totals' => $trendTotals,
                'course_analytics' => $courseAnalytics,
                'enrollment_by_status' => $enrollmentByStatus,
                'recent_enrollments' => $recentEnrollments,
            ],
        ]);
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        $user = User::where('email', $data['email'])->first();
        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $data['email']],
            ['token' => Str::random(60), 'created_at' => now()]
        );

        return redirect()->route('login')
            ->with('status', 'Password berhasil direset. Silakan login dengan password baru.');
    }

    // === FITUR KELOLA AKUN STAFF (KHUSUS ADMIN) ===

    public function staffIndex()
    {
        $staffs = User::orderBy('id')->get();
        return view('staff.index', compact('staffs'));
    }

    public function storeStaff(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'operator'])],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return redirect()->route('staff.index')->with('success', 'Akun staff berhasil ditambahkan.');
    }

    public function updateStaffRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', Rule::in(['admin', 'operator'])],
        ]);

        $user->update(['role' => $data['role']]);

        return redirect()->route('staff.index')->with('success', 'Role staff berhasil diperbarui.');
    }

    public function destroyStaff(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('staff.index')->with('error', 'Tidak dapat menghapus akun yang sedang login.');
        }

        $user->delete();

        return redirect()->route('staff.index')->with('success', 'Akun staff berhasil dihapus.');
    }
}