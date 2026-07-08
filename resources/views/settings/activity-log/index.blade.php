@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas')
@section('page-sub', 'Catatan audit sistem keuangan')

@section('content')
<div class="glass toolbar mb-3">
    {{-- Gunakan justify-content-between agar elemen tersebar ke ujung --}}
    <form method="GET" action="{{ route('activity-log.index') }}" class="row g-2 align-items-center w-100">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-glass" placeholder="Cari aktivitas...">
        </div>
        {{-- Gunakan col d-flex dan justify-content-end untuk melempar tombol ke kanan --}}
        <div class="col d-flex justify-content-end">
            <button type="submit" class="btn btn-gold px-4">
                <i class="bi bi-search me-1"></i> Cari
            </button>
        </div>
    </form>
</div>

<div class="glass p-4">
    <div class="table-responsive">
        <table class="table table-glass">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Aktivitas</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td class="text-muted" style="font-size: .8rem;">
                        {{ $log->created_at->translatedFormat('d M Y, H:i') }}
                    </td>
                    <td>
                        <span class="fw-bold">{{ $log->causer->name ?? 'System' }}</span>
                        <br><small class="role-badge">{{ $log->causer->role ?? '-' }}</small>
                    </td>
                    <td>{{ $log->description }}</td>
                    <td><code class="text-muted">{{ request()->ip() }}</code></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $logs->links() }}
</div>
@endsection
