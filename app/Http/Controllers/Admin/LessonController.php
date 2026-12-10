<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Vehicle;
use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

class LessonController extends Controller
{
  public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $instructorId = $request->filled('instructor_id') ? (int) $request->query('instructor_id') : null;
        $status = in_array($request->query('status'), ['scheduled', 'completed', 'no_show', 'cancelled'], true)
            ? $request->query('status')
            : null;
        $date = $request->filled('date') ? (string) $request->query('date') : null;

        $query = Lesson::with(['enrollment.user', 'instructor', 'vehicle']);

       if ($search !== '') {
            $terms = array_filter(preg_split('/\s+/', $search));
            foreach ($terms as $term) {
                $query->where(function ($q) use ($term) {
                    $q->whereHas('enrollment.user', function ($uq) use ($term) {
                        $uq->where('name', 'like', "%{$term}%")
                           ->orWhere('surname', 'like', "%{$term}%");
                    })->orWhereHas('instructor', function ($iq) use ($term) {
                        $iq->where('name', 'like', "%{$term}%")
                           ->orWhere('surname', 'like', "%{$term}%");
                    })->orWhereHas('vehicle', function ($vq) use ($term) {
                        $vq->where('registration_number', 'like', "%{$term}%")
                           ->orWhere('brand', 'like', "%{$term}%")
                           ->orWhere('model', 'like', "%{$term}%");
                    });
                });
            }
        }

        if ($instructorId) {
            $query->where('instructor_id', $instructorId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($date) {
            $query->where('date', $date);
        }

        $lessons = $query->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(10)
            ->withQueryString();

        $instructors = User::where('role', 'instructor')->orderBy('surname')->get();

        return view('admin.lessons.index', compact('lessons', 'instructors', 'search', 'instructorId', 'status', 'date'));
    }
  public function create(): View
    {
        $enrollments = Enrollment::where(function ($q) {
                $q->whereHas('user', function ($query) {
                    $query->whereNull('deleted_at');
                })->whereHas('course', function ($query) {
                    $query->whereNull('deleted_at');
                });
            })
            ->with(['user', 'course'])
            ->where('status', 'in_progress')
            ->get()
            ->sortBy(fn ($e) => mb_strtolower($e->user->surname . ' ' . $e->user->name))
            ->values();

        $instructors = User::where('role', 'instructor')->with('assignedVehicle')->orderBy('surname')->get();
        $vehicles = Vehicle::orderBy('brand')->get();

        return view('admin.lessons.create', compact('enrollments', 'instructors', 'vehicles'));
    }

    public function store(StoreLessonRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $enrollment = Enrollment::findOrFail($data['enrollment_id']);
        $data['booked_by_id'] = $enrollment->user_id;

        Lesson::create($data);

        return redirect()->route('admin.lessons.index')
            ->with('success', 'Lekcja została zaplanowana pomyślnie.');
    }

    public function show(Lesson $lesson): View
    {
        $lesson->load(['enrollment.user', 'instructor', 'vehicle']);

        return view('admin.lessons.show', compact('lesson'));
    }

   public function edit(Lesson $lesson): View|RedirectResponse
    {
        if ($lesson->enrollment->status === 'completed') {
            return redirect()->route('admin.lessons.index')
                ->with('error', 'Nie można edytować jazd dla ukończonego kursu. Aby nanieść korektę, najpierw zmień status zapisu na W trakcie.');
        }

        $enrollments = Enrollment::where(function ($q) {
                $q->whereHas('user', function ($query) {
                    $query->whereNull('deleted_at');
                })->whereHas('course', function ($query) {
                    $query->whereNull('deleted_at');
                });
            })
            ->orWhere('id', $lesson->enrollment_id)
            ->with(['user', 'course'])
            ->get()
            ->sortBy(fn ($e) => mb_strtolower($e->user->surname . ' ' . $e->user->name))
            ->values();

        $instructors = User::where('role', 'instructor')->with('assignedVehicle')->orderBy('surname')->get();
        $vehicles = Vehicle::orderBy('brand')->get();

        return view('admin.lessons.edit', compact('lesson', 'enrollments', 'instructors', 'vehicles'));
    }

    public function update(UpdateLessonRequest $request, Lesson $lesson): RedirectResponse
    {
        if ($lesson->enrollment->status === 'completed') {
            return redirect()->route('admin.lessons.index')
                ->with('error', 'Nie można edytować jazd dla ukończonego kursu. Aby nanieść korektę, najpierw zmień status zapisu na W trakcie.');
        }

        $data = $request->validated();

        $enrollment = Enrollment::findOrFail($data['enrollment_id']);
        $data['booked_by_id'] = $enrollment->user_id;

        $lesson->update($data);

        return redirect()->route('admin.lessons.index')
            ->with('success', 'Lekcja została zaktualizowana.');
    }

    public function destroy(Lesson $lesson): RedirectResponse
    {
        if ($lesson->enrollment->status === 'completed') {
            return redirect()->route('admin.lessons.index')
                ->with('error', 'Nie można usuwać jazd dla ukończonego kursu. Aby nanieść korektę, najpierw zmień status zapisu na W trakcie.');
        }

        $lesson->delete();

        return redirect()->route('admin.lessons.index')
            ->with('success', 'Lekcja została usunięta.');
    }
}
