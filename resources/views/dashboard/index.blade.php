@extends('layouts.app')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard Operasional')

@section('page-description', 'Ringkasan pelayanan, okupansi, fasilitas, dan maintenance.')

@section('content')

<div class="row g-3 mb-4">

    @foreach([
        ['Pasien', $patients, 'fa-solid fa-users'],
        ['Dokter Aktif', $doctors, 'fa-solid fa-user-doctor'],
        ['Kunjungan Hari Ini', $todayVisits, 'fa-solid fa-stethoscope'],
        ['Rawat Inap Aktif', $activeAdmissions, 'fa-solid fa-bed-pulse'],
        ['Bed Terisi', $occupiedBeds . '/' . $totalBeds, 'fa-solid fa-bed'],
        ['BOR', $bor . '%', 'fa-solid fa-chart-pie'],
    ] as $x)

        <div class="col-6 col-xl-2">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div
                        class="d-inline-flex align-items-center justify-content-center
                               bg-success-subtle text-success rounded-3 mb-3"
                        style="width: 48px; height: 48px;"
                    >
                        <i class="{{ $x[2] }} fs-4"></i>
                    </div>

                    <div class="text-secondary small">
                        {{ $x[0] }}
                    </div>

                    <div class="fs-3 fw-bold">
                        {{ $x[1] }}
                    </div>

                </div>

            </div>

        </div>

    @endforeach

</div>


<div class="row g-4">

    {{-- FASILITAS RUSAK --}}
    <div class="col-xl-6">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white">

                <h2 class="h5 mb-0 d-flex align-items-center">

                    <span
                        class="d-inline-flex align-items-center justify-content-center
                               bg-danger-subtle text-danger rounded-3 me-2"
                        style="width: 38px; height: 38px;"
                    >
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </span>

                    Fasilitas Rusak

                </h2>

            </div>

            <div class="list-group list-group-flush">

                @forelse($damagedFacilities as $f)

                    <div class="list-group-item d-flex justify-content-between align-items-center">

                        <div>

                            <strong>
                                {{ $f->catalog->name }}
                            </strong>

                            <small class="d-block text-secondary">
                                {{ $f->room->name }}
                            </small>

                        </div>

                        <span class="badge text-bg-danger">
                            Rusak
                        </span>

                    </div>

                @empty

                    <div class="p-4 text-secondary text-center">

                        <i class="fa-solid fa-circle-check fs-3 text-success d-block mb-2"></i>

                        Tidak ada fasilitas rusak.

                    </div>

                @endforelse

            </div>

        </div>

    </div>


    {{-- MAINTENANCE --}}
    <div class="col-xl-6">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white">

                <h2 class="h5 mb-0 d-flex align-items-center">

                    <span
                        class="d-inline-flex align-items-center justify-content-center
                               bg-warning-subtle text-warning rounded-3 me-2"
                        style="width: 38px; height: 38px;"
                    >
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </span>

                    Maintenance Terdekat

                </h2>

            </div>

            <div class="list-group list-group-flush">

                @forelse($upcomingMaintenance as $m)

                    <div class="list-group-item">

                        <div class="d-flex align-items-start gap-2">

                            <i class="fa-solid fa-wrench text-warning mt-1"></i>

                            <div>

                                <strong>
                                    {{ $m->roomFacility?->catalog?->name ?? $m->bed?->name }}
                                </strong>

                                <small class="d-block text-secondary">

                                    {{ $m->scheduled_at->format('d M Y H:i') }}

                                    @if($m->description)
                                        · {{ $m->description }}
                                    @endif

                                </small>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="p-4 text-secondary text-center">

                        <i class="fa-solid fa-calendar-check fs-3 text-success d-block mb-2"></i>

                        Belum ada jadwal maintenance.

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>

@endsection