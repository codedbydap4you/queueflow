@extends('layouts.app')

@section('title', 'Dashboard Admin - QueueFlow')

@section('nav-actions')
    <span class="nav-user">{{ auth()->user()->name }}</span>
    <a href="{{ route('home') }}" class="nav-link">Lihat Halaman Publik</a>
    <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
        @csrf
        <button type="submit" class="btn btn-outline btn-sm">Logout</button>
    </form>
@endsection

@section('content')
    <div class="page-header">
        <h1 class="page-title">Dashboard Admin</h1>
        <p class="page-desc">Kelola pemanggilan nomor antrian pasien rumah sakit.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-info">
            {{ session('status') }}
        </div>
    @endif

    <div class="current-queue-card">
        <div class="current-label">Nomor Antrian Sedang Dipanggil</div>
        <div class="current-number">
            {{ $currentQueue ? $currentQueue->queue_number : '-' }}
        </div>
        <div class="current-patient">
            {{ $currentQueue ? $currentQueue->patient_name : 'Tidak ada antrian yang sedang dipanggil' }}
        </div>

        <div class="controls-row">
            <form action="{{ route('admin.queues.previous') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-navy" {{ ! $hasPrevious ? 'disabled' : '' }}>
                    PREVIOUS
                </button>
            </form>

            <form action="{{ route('admin.queues.next') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary" {{ ! $hasNext ? 'disabled' : '' }}>
                    NEXT
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Daftar Seluruh Antrian</h2>

        <div class="table-wrapper">
            <table class="queue-table">
                <thead>
                    <tr>
                        <th>Nomor Antrian</th>
                        <th>Nama Pasien</th>
                        <th>Status</th>
                        <th>Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($queues as $queue)
                        <tr class="{{ $queue->status === 'called' ? 'row-called' : '' }}">
                            <td>{{ $queue->queue_number }}</td>
                            <td>{{ $queue->patient_name }}</td>
                            <td>
                                @if ($queue->status === 'called')
                                    <span class="badge badge-called">called</span>
                                @elseif ($queue->status === 'waiting')
                                    <span class="badge badge-waiting">waiting</span>
                                @else
                                    <span class="badge badge-passed">passed</span>
                                @endif
                            </td>
                            <td>{{ $queue->admin?->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data antrian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
