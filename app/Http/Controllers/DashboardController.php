<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Vehicle;
use App\Models\User;
use App\Services\CohortAnalysisService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(CohortAnalysisService $analysisService): View
    {
        $user = User::findOrFail(Auth::id());

        if ($user->role === 'admin') {
            $activeStudents = User::where('role', 'student')
                ->whereHas('enrollments', function ($query) {
                    $query->where('status', 'in_progress');
                })->count();

            $todayLessons = Lesson::where('date', Carbon::today())->count();
            $activeVehicles = Vehicle::where('status', 'active')->count();
            $instructorsCount = User::where('role', 'instructor')->count();

            $enrollments = Enrollment::whereHas('user')->with('course')->get();
            $categoryStats = $enrollments->groupBy(function ($enrollment) {
                return $enrollment->course ? $enrollment->course->category : 'Nieznana';
            })->map->count();

            $chartCategoriesLabels = $categoryStats->keys()->map(fn ($cat) => 'Kat. ' . $cat)->toJson();
            $chartCategoriesData = $categoryStats->values()->toJson();

            $dates = [];
            $lessonsData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $dates[] = $date->format('d.m');
                $lessonsData[] = Lesson::where('date', $date->toDateString())->count();
            }

            $chartDatesJson = json_encode($dates);
            $chartLessonsJson = json_encode($lessonsData);

            return view('admin.dashboard', compact(
                'activeStudents', 'todayLessons', 'activeVehicles', 'instructorsCount',
                'chartCategoriesLabels', 'chartCategoriesData',
                'chartDatesJson', 'chartLessonsJson'
            ));
        } elseif ($user->role === 'instructor') {
            $todayLessons = Lesson::where('instructor_id', $user->id)->where('date', Carbon::today())->count();

            $monthLessons = Lesson::where('instructor_id', $user->id)
                ->whereMonth('date', Carbon::now()->month)
                ->whereYear('date', Carbon::now()->year)
                ->where('status', 'completed')
                ->count();

            $uniqueStudents = Lesson::where('instructor_id', $user->id)->distinct('booked_by_id')->count('booked_by_id');

            $scheduledLessons = Lesson::with(['enrollment.user', 'enrollment.course', 'vehicle'])
                ->where('instructor_id', $user->id)
                ->where('status', 'scheduled')
                ->orderBy('date', 'asc')
                ->orderBy('start_time', 'asc')
                ->get();

            $now = Carbon::now();
            $currentLesson = null;
            $pendingEvaluationAll = collect();
            $upcomingAll = collect();

            foreach ($scheduledLessons as $lesson) {
                $dateStr = $lesson->date->format('Y-m-d');
                $startDt = Carbon::parse($dateStr . ' ' . $lesson->start_time);
                $endDt = Carbon::parse($dateStr . ' ' . $lesson->end_time);

                if ($now->betweenIncluded($startDt, $endDt) && $currentLesson === null) {
                    $currentLesson = $lesson;
                } elseif ($endDt->lt($now)) {
                    $pendingEvaluationAll->push($lesson);
                } else {
                    $upcomingAll->push($lesson);
                }
            }

            $pendingEvaluationLessons = $pendingEvaluationAll->reverse()->values()->take(5);
            $pendingEvaluationExtraCount = max(0, $pendingEvaluationAll->count() - 5);

            $todayStr = Carbon::today()->toDateString();
            $tomorrowStr = Carbon::tomorrow()->toDateString();

            $upcomingLessons = $upcomingAll->take(5)->values()->map(function ($lesson) use ($todayStr, $tomorrowStr) {
                $dStr = $lesson->date->format('Y-m-d');
                $dayLabel = $dStr === $todayStr ? 'Dzisiaj' : ($dStr === $tomorrowStr ? 'Jutro' : null);

                return [
                    'lesson' => $lesson,
                    'day_label' => $dayLabel,
                ];
            });

            $recentLessons = Lesson::with(['enrollment.user', 'enrollment.course'])
                ->where('instructor_id', $user->id)
                ->whereIn('status', ['completed', 'no_show'])
                ->orderBy('date', 'desc')
                ->orderBy('start_time', 'desc')
                ->take(5)
                ->get();


            $statusCounts = [
                'Zakończone' => Lesson::where('instructor_id', $user->id)->where('status', 'completed')->count(),
                'Zaplanowane' => Lesson::where('instructor_id', $user->id)->where('status', 'scheduled')->count(),
                'Nieobecności' => Lesson::where('instructor_id', $user->id)->where('status', 'no_show')->count(),
                'Odwołane' => Lesson::where('instructor_id', $user->id)->where('status', 'cancelled')->count(),
            ];
            $instructorStatusesLabels = json_encode(array_keys($statusCounts));
            $instructorStatusesData = json_encode(array_values($statusCounts));

            $dates = [];
            $instructorLessonsData = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::today()->subDays($i);
                $dates[] = $date->format('d.m');
                $instructorLessonsData[] = Lesson::where('instructor_id', $user->id)
                    ->where('date', $date->toDateString())
                    ->count();
            }
            $instructorDatesJson = json_encode($dates);
            $instructorLessonsJson = json_encode($instructorLessonsData);

            return view('instructor.dashboard', compact(
                'todayLessons', 'monthLessons', 'uniqueStudents',
                'currentLesson', 'pendingEvaluationLessons', 'pendingEvaluationExtraCount',
                'upcomingLessons', 'recentLessons',
                'instructorStatusesLabels', 'instructorStatusesData',
                'instructorDatesJson', 'instructorLessonsJson'
            ));
        }

       $enrollments = Enrollment::where('user_id', $user->id)
            ->with([
                'course',
                'exams',
                'lessons' => fn ($q) => $q->with(['instructor', 'vehicle'])->orderBy('date', 'asc')->orderBy('start_time', 'asc'),
            ])
            ->latest('enrolled_at')
            ->get();

        $studentCourses = $enrollments->map(function ($enrollment) use ($analysisService) {
            $drivenHours = $analysisService->getCompletedPracticeHours($enrollment);
            $requiredHours = $enrollment->course->required_practice_hours;
            $progressPercent = $requiredHours > 0 ? min(100, (int) round(($drivenHours / $requiredHours) * 100)) : 100;

            $upcomingLessons = $enrollment->lessons
                ->where('status', 'scheduled')
                ->filter(function ($lesson) {
                    return Carbon::parse($lesson->date->format('Y-m-d') . ' ' . $lesson->end_time)->isFuture();
                })
                ->values();

            return [
                'enrollment' => $enrollment,
                'driven_hours' => $drivenHours,
                'required_hours' => $requiredHours,
                'progress_percent' => $progressPercent,
                'upcoming_lessons' => $upcomingLessons,
                'has_graduation_card' => $analysisService->isEligibleForGraduationCard($enrollment),
            ];
        });

        return view('student.dashboard', compact('studentCourses'));
    }
}
