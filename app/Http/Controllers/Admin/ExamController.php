<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Enrollment;
use App\Models\User;
use App\Http\Requests\StoreExamRequest;
use App\Http\Requests\UpdateExamRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;

class ExamController extends Controller
{
   public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $instructorId = $request->filled('instructor_id') ? (int) $request->query('instructor_id') : null;
        $type = in_array($request->query('type'), ['internal', 'state'], true)
            ? $request->query('type')
            : null;
        $category = in_array($request->query('category'), ['theory', 'practice'], true)
            ? $request->query('category')
            : null;
        $result = in_array($request->query('result'), ['passed', 'failed'], true)
            ? $request->query('result')
            : null;

        $query = Exam::with(['enrollment.user', 'enrollment.course', 'instructor']);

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
                    });
                });
            }
        }

        if ($instructorId) {
            $query->where('instructor_id', $instructorId);
        }

        if ($type) {
            $query->where('type', $type);
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($result) {
            $query->where('result', $result);
        }

        $exams = $query->orderBy('date', 'desc')->paginate(15)->withQueryString();
        $instructors = User::where('role', 'instructor')->orderBy('surname')->get();

        return view('admin.exams.index', compact('exams', 'instructors', 'search', 'instructorId', 'type', 'category', 'result'));
    }
  public function create(): View
    {
        $enrollments = Enrollment::whereHas('user', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->whereHas('course', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->with(['user', 'course'])
            ->get()
            ->sortBy(fn ($e) => mb_strtolower($e->user->surname . ' ' . $e->user->name))
            ->values();

        $instructors = User::where('role', 'instructor')->orderBy('surname')->get();

        return view('admin.exams.create', compact('enrollments', 'instructors'));
    }

    public function store(StoreExamRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $enrollment = Enrollment::findOrFail($data['enrollment_id']);
        if ($enrollment->status === 'completed') {
            return redirect()->route('admin.exams.index')
                ->with('error', 'Nie można dodawać egzaminów do ukończonego kursu. Aby nanieść korektę, najpierw zmień status zapisu na W trakcie.');
        }

        if ($data['type'] === 'state' || $data['category'] === 'theory') {
            $data['instructor_id'] = null;
        }

        Exam::create($data);

        return redirect()->route('admin.exams.index')
            ->with('success', 'Egzamin został pomyślnie dodany.');
    }

    public function edit(Exam $exam): View|RedirectResponse
    {
        if ($exam->enrollment->status === 'completed') {
            return redirect()->route('admin.exams.index')
                ->with('error', 'Nie można edytować egzaminów dla ukończonego kursu. Aby nanieść korektę, najpierw zmień status zapisu na W trakcie.');
        }

        $enrollments = Enrollment::where(function ($q) {
                $q->whereHas('user', function ($query) {
                    $query->whereNull('deleted_at');
                })->whereHas('course', function ($query) {
                    $query->whereNull('deleted_at');
                });
            })
            ->orWhere('id', $exam->enrollment_id)
            ->with(['user', 'course'])
            ->get()
            ->sortBy(fn ($e) => mb_strtolower($e->user->surname . ' ' . $e->user->name))
            ->values();

        $instructors = User::where('role', 'instructor')->orderBy('surname')->get();

        return view('admin.exams.edit', compact('exam', 'enrollments', 'instructors'));
    }

    public function update(UpdateExamRequest $request, Exam $exam): RedirectResponse
    {
        if ($exam->enrollment->status === 'completed') {
            return redirect()->route('admin.exams.index')
                ->with('error', 'Nie można edytować egzaminów dla ukończonego kursu. Aby nanieść korektę, najpierw zmień status zapisu na W trakcie.');
        }

        $data = $request->validated();

        if ($data['type'] === 'state' || $data['category'] === 'theory') {
            $data['instructor_id'] = null;
        }

        $exam->update($data);

        return redirect()->route('admin.exams.index')
            ->with('success', 'Dane egzaminu zostały zaktualizowane.');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        if ($exam->enrollment->status === 'completed') {
            return redirect()->route('admin.exams.index')
                ->with('error', 'Nie można usuwać egzaminów dla ukończonego kursu. Aby nanieść korektę, najpierw zmień status zapisu na W trakcie.');
        }

        $exam->delete();

        return redirect()->route('admin.exams.index')
            ->with('success', 'Egzamin został usunięty z systemu.');
    }
}
