@extends('layouts.public')

@section('title', 'Kontakt - ' . config('app.name', 'OSK L-auto'))

@section('content')
    <section class="bg-white border-bottom py-4 mb-4">
        <div class="container">
            <h1 class="h2 fw-bold mb-2">Kontakt i zapisy</h1>
            <p class="text-muted mb-0">Masz pytania lub chcesz zapisać się na kurs? Skontaktuj się z biurem {{ config('app.name', 'OSK L-auto') }}.</p>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-4">Dane biura OSK</h4>

                            <div class="mb-3">
                                <div class="text-muted small text-uppercase fw-bold">Nazwa ośrodka</div>
                                <div class="fw-semibold">{{ config('app.name', 'OSK L-auto') }}</div>
                            </div>

                            <div class="mb-3">
                                <div class="text-muted small text-uppercase fw-bold">Adres biura</div>
                                <div>ul. Szkoleniowa 15, 35-001 Rzeszów</div>
                            </div>

                            <div class="mb-3">
                                <div class="text-muted small text-uppercase fw-bold">Telefon</div>
                                <div><a href="tel:+48111222333" class="text-decoration-none">+48 111 222 333</a></div>
                            </div>

                            <div class="mb-3">
                                <div class="text-muted small text-uppercase fw-bold">Adres e-mail</div>
                                <div><a href="mailto:kontakt@osk-lauto.pl" class="text-decoration-none">kontakt@osk-lauto.pl</a></div>
                            </div>

                            <div>
                                <div class="text-muted small text-uppercase fw-bold">Godziny otwarcia biura</div>
                                <div>Poniedziałek – Piątek: 08:00 – 17:00</div>
                                <div>Sobota: 09:00 – 13:00</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-3">Planujesz zapisać się na kurs?</h4>
                            <p class="text-muted mb-3">Aby przyspieszyć formalności podczas wizyty w biurze, zabierz ze sobą:</p>

                            <ul class="list-unstyled mb-4">
                                <li class="d-flex align-items-start gap-2 mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="text-primary flex-shrink-0 mt-1" viewBox="0 0 16 16">
                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                    </svg>
                                    <span><strong>Numer PKK (Profil Kandydata na Kierowcę)</strong> – wyrobisz go bezpłatnie w wydziale komunikacji.</span>
                                </li>
                                <li class="d-flex align-items-start gap-2 mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="text-primary flex-shrink-0 mt-1" viewBox="0 0 16 16">
                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                    </svg>
                                    <span><strong>Dowód osobisty lub paszport.</strong></span>
                                </li>
                                <li class="d-flex align-items-start gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="text-primary flex-shrink-0 mt-1" viewBox="0 0 16 16">
                                        <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0m-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                                    </svg>
                                    <span><strong>Zgodę rodzica/opiekuna</strong> – jeśli nie masz jeszcze ukończonych 18 lat.</span>
                                </li>
                            </ul>

                            <div class="alert alert-light border mb-0 small">
                                <strong>Nie masz jeszcze numeru PKK?</strong> Zadzwoń lub przyjdź do biura – pomożemy Ci załatwić badania lekarskie i wszystkie formalności krok po kroku.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
