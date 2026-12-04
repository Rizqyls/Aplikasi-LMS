<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Classroom;
use App\Models\ForumThread;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Dashboard Tendik (/tendik/dashboard) sesuai PRD 3.2.
     */
    public function tendik(): View
    {
        return view('dashboard.tendik', [
            'activeLecturersCount' => User::where('role', 'dosen')->where('is_active', true)->count(),
            'activeStudentsCount' => User::where('role', 'mahasiswa')->where('is_active', true)->count(),
            'classroomsCount' => Classroom::count(),
            'recentLogs' => ActivityLog::with('user')->latest('created_at')->limit(10)->get(),
        ]);
    }

    /**
     * Dashboard Dosen (/dosen/dashboard) sesuai PRD 3.2.
     */
    public function dosen(Request $request): View
    {
        $lecturer = $request->user();

        $classrooms = Classroom::where('lecturer_id', $lecturer->id)
            ->withCount(['students', 'assignments', 'materials'])
            ->latest()
            ->get();

        $classIds = $classrooms->pluck('id');

        $totalStudents = $classrooms->sum('students_count');
        $totalAssignments = Assignment::whereIn('class_id', $classIds)->count();

        $pendingSubmissions = Submission::with(['assignment.classroom', 'student'])
            ->whereHas('assignment', fn ($q) => $q->whereIn('class_id', $classIds))
            ->whereIn('status', ['Submitted', 'Late'])
            ->latest('submitted_at')
            ->limit(8)
            ->get();

        $recentThreads = ForumThread::with(['classroom', 'author'])
            ->whereIn('class_id', $classIds)
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('dashboard.dosen', [
            'classrooms' => $classrooms,
            'activeClassesCount' => $classrooms->count(),
            'totalStudentsCount' => $totalStudents,
            'totalAssignmentsCount' => $totalAssignments,
            'pendingSubmissions' => $pendingSubmissions,
            'recentThreads' => $recentThreads,
        ]);
    }

    /**
     * Dashboard Mahasiswa (/mahasiswa/dashboard) sesuai PRD 3.2.
     */
    public function mahasiswa(Request $request): View
    {
        $student = $request->user();

        $classrooms = $student->enrolledClassrooms()
            ->with('lecturer')
            ->withCount(['assignments', 'materials'])
            ->get();

        $classIds = $classrooms->pluck('id');

        $assignments = Assignment::with([
            'classroom',
            'submissions' => fn ($q) => $q->where('student_id', $student->id),
        ])
            ->whereIn('class_id', $classIds)
            ->orderBy('deadline')
            ->get();

        $unsubmittedAssignments = $assignments->filter(
            fn (Assignment $a) => $a->submissions->isEmpty()
        );

        $pendingTasksCount = $unsubmittedAssignments->filter(
            fn (Assignment $a) => ! $a->isClosed()
        )->count();

        $overdueUnsubmitted = $unsubmittedAssignments->filter(
            fn (Assignment $a) => $a->isClosed()
        );

        $lateSubmissionsCount = $assignments->filter(
            fn (Assignment $a) => $a->submissions->first()?->status === 'Late'
        )->count();

        $recentAnnouncements = Announcement::with('classroom')
            ->whereIn('class_id', $classIds)
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('dashboard.mahasiswa', [
            'classrooms' => $classrooms,
            'activeClassesCount' => $classrooms->count(),
            'pendingTasksCount' => $pendingTasksCount,
            'lateCount' => $lateSubmissionsCount + $overdueUnsubmitted->count(),
            'overdueUnsubmittedCount' => $overdueUnsubmitted->count(),
            'upcomingAssignments' => $assignments->take(8),
            'recentAnnouncements' => $recentAnnouncements,
        ]);
    }
}
