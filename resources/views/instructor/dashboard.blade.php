<x-app-layout>
    <x-slot name="header">
        <h2 class="h4 mb-0">Panel Instruktora - Podsumowanie</h2>
    </x-slot>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card shadow-sm border-0 bg-dark text-white">
                <div class="card-body py-4">
                    <h4 class="mb-1">Witaj na zmianie, {{ Auth::user()->name }}!</h4>
                    <p class="mb-0 text-white-50">Twoja rola w systemie: <strong>{{ Auth::user()->role_translated }}</strong>.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 border-start border-4 border-primary h-100">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Twoje jazdy na dzisiaj</div>
                    <div class="h3 mb-0 fw-bold text-dark">{{ $todayLessons }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mt-3 mt-md-0">
            <div class="card shadow-sm border-0 border-start border-4 border-success h-100">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Zrealizowane w tym miesiącu</div>
                    <div class="h3 mb-0 fw-bold text-dark">{{ $monthLessons }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mt-3 mt-md-0">
            <div class="card shadow-sm border-0 border-start border-4 border-info h-100">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Twoi unikalni kursanci</div>
                    <div class="h3 mb-0 fw-bold text-dark">{{ $uniqueStudents }}</div>
                </div>
            </div>
        </div>
    </div>

    @if($currentLesson || $pendingEvaluationLessons->isNotEmpty())
        <div class="card shadow-sm border-0 border-start border-4 border-warning mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold">Wymagają Twojej uwagi</h6>
            </div>
            <div class="list-group list-group-flush">
                @if($currentLesson)
                    <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2 py-3 bg-success bg-opacity-10">
                        <div>
                            <div class="mb-1">
                                <span class="badge bg-success me-1">Trwa teraz</span>
                                <span class="badge bg-secondary me-1">Kat. {{ $currentLesson->enrollment->course->category }}</span>
                                <strong>{{ substr($currentLesson->start_time, 0, 5) }} - {{ substr($currentLesson->end_time, 0, 5) }}</strong>
                            </div>
                            <div>
                                <strong>{{ $currentLesson->enrollment->user->name }} {{ $currentLesson->enrollment->user->surname }}</strong>
                                <span class="text-muted small ms-2">
                                    Tel: <a href="tel:{{ $currentLesson->enrollment->user->phone }}" class="text-muted text-decoration-none">{{ $currentLesson->enrollment->user->phone }}</a>
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('instructor.lessons.evaluate', $currentLesson) }}" class="btn btn-success btn-sm">
                            Otwórz kartę oceny
                        </a>
                    </div>
                @endif

                @foreach($pendingEvaluationLessons as $lesson)
                    <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                        <div>
                            <div class="mb-1">
                                <span class="badge bg-warning text-dark me-1">Jazda do oceny</span>
                                <span class="badge bg-secondary me-1">Kat. {{ $lesson->enrollment->course->category }}</span>
                                <span class="text-muted small">
                                    {{ $lesson->date->format('d.m.Y') }}, {{ substr($lesson->start_time, 0, 5) }} - {{ substr($lesson->end_time, 0, 5) }}
                                </span>
                            </div>
                            <div>
                                <strong>{{ $lesson->enrollment->user->name }} {{ $lesson->enrollment->user->surname }}</strong>
                                <span class="text-muted small ms-2">
                                    Tel: <a href="tel:{{ $lesson->enrollment->user->phone }}" class="text-muted text-decoration-none">{{ $lesson->enrollment->user->phone }}</a>
                                </span>
                            </div>
                        </div>
                        <a href="{{ route('instructor.lessons.evaluate', $lesson) }}" class="btn btn-warning btn-sm text-dark fw-semibold">
                            Oceń teraz
                        </a>
                    </div>
                @endforeach
            </div>
            @if($pendingEvaluationExtraCount > 0)
                <div class="card-footer bg-white small text-muted d-flex justify-content-between align-items-center">
                    <span>+ {{ $pendingEvaluationExtraCount }} kolejnych jazd do oceny w harmonogramie.</span>
                    <a href="{{ route('instructor.lessons.index', ['status' => 'scheduled']) }}" class="text-decoration-none fw-semibold">Przejdź do listy &rarr;</a>
                </div>
            @endif
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Najbliższe jazdy</h6>
                </div>
                <div class="list-group list-group-flush flex-grow-1">
                    @forelse($upcomingLessons as $index => $item)
                        <div class="list-group-item py-3">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 mb-1">
                                <div>
                                    <strong>{{ $item['lesson']->date->format('d.m.Y') }}</strong>
                                    <span class="text-muted small ms-1">{{ substr($item['lesson']->start_time, 0, 5) }} - {{ substr($item['lesson']->end_time, 0, 5) }}</span>
                                </div>
                                <div class="d-flex gap-1">
                                    @if($index === 0)
                                        <span class="badge bg-primary">Następna</span>
                                    @endif
                                    @if($item['day_label'])
                                        <span class="badge bg-info text-dark">{{ $item['day_label'] }}</span>
                                    @endif
                                    <span class="badge bg-secondary">Kat. {{ $item['lesson']->enrollment->course->category }}</span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 small">
                                <span class="fw-semibold">{{ $item['lesson']->enrollment->user->name }} {{ $item['lesson']->enrollment->user->surname }}</span>
                                <a href="tel:{{ $item['lesson']->enrollment->user->phone }}" class="text-muted text-decoration-none">{{ $item['lesson']->enrollment->user->phone }}</a>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-muted py-4">
                            Brak nadchodzących zaplanowanych jazd.
                        </div>
                    @endforelse
                </div>
                <div class="card-footer bg-white text-end">
                    <a href="{{ route('instructor.lessons.index', ['status' => 'scheduled']) }}" class="text-decoration-none small fw-semibold">Zobacz cały harmonogram &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Ostatnie jazdy</h6>
                </div>
                <div class="list-group list-group-flush flex-grow-1">
                  @forelse($recentLessons as $lesson)
                        <div class="list-group-item py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <div class="small text-muted mb-1">
                                    <strong>{{ $lesson->date->format('d.m.Y') }}</strong>
                                    ({{ substr($lesson->start_time, 0, 5) }} - {{ substr($lesson->end_time, 0, 5) }})
                                    <span class="badge bg-secondary ms-1">Kat. {{ $lesson->enrollment->course->category }}</span>
                                </div>
                                <div class="fw-semibold">{{ $lesson->enrollment->user->name }} {{ $lesson->enrollment->user->surname }}</div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                @if($lesson->status === 'completed')
                                    <span class="badge bg-success">Zakończona</span>
                                @else
                                    <span class="badge bg-warning text-dark">Nieobecność</span>
                                @endif
                                @if($lesson->enrollment->status !== 'completed')
                                    <a href="{{ route('instructor.lessons.evaluate', $lesson) }}" class="btn btn-sm btn-outline-primary">Edytuj</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-muted py-4">
                            Brak zakończonych jazd.
                        </div>
                    @endforelse
                </div>
                <div class="card-footer bg-white text-end">
                    <a href="{{ route('instructor.lessons.index', ['status' => 'completed']) }}" class="text-decoration-none small fw-semibold">Zobacz pełną historię &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h6 class="mb-0 fw-bold">Statusy Twoich jazd</h6>
                </div>
                <div class="card-body">
                    <canvas id="instructorStatusChart" style="max-height: 250px;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h6 class="mb-0 fw-bold">Ilość Twoich jazd (Ostatnie 7 dni)</h6>
                </div>
                <div class="card-body">
                    <canvas id="instructorLessonsChart" style="max-height: 250px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctxStatus = document.getElementById('instructorStatusChart').getContext('2d');
            new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: {!! $instructorStatusesLabels !!},
                    datasets: [{
                        data: {!! $instructorStatusesData !!},
                        backgroundColor: ['#198754', '#0d6efd', '#ffc107', '#dc3545'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });

            const ctxLessons = document.getElementById('instructorLessonsChart').getContext('2d');
            new Chart(ctxLessons, {
                type: 'bar',
                data: {
                    labels: {!! $instructorDatesJson !!},
                    datasets: [{
                        label: 'Liczba Twoich jazd',
                        data: {!! $instructorLessonsJson !!},
                        backgroundColor: '#198754',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1 } }
                    }
                }
            });
        });
    </script>
</x-app-layout>
