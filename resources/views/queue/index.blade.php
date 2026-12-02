@extends('layouts.app')

@section('title', 'QueueFlow - Antrian Pasien Rumah Sakit')

@section('nav-actions')
    @auth
        <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard Admin</a>
    @else
        <a href="{{ route('admin.login') }}" class="nav-link">Login Admin</a>
    @endauth
@endsection

@section('content')
    <div class="page-header">
        <h1 class="page-title">QueueFlow</h1>
        <p class="page-desc">Sistem informasi pemantauan antrian pasien rumah sakit secara langsung.</p>
    </div>

    <div class="current-queue-card">
        <div class="current-label">Nomor Antrian Saat Ini</div>
        <div id="current-queue-number" class="current-number">
            {{ $currentQueue ? $currentQueue->queue_number : '-' }}
        </div>
        <div id="current-patient-name" class="current-patient">
            {{ $currentQueue ? $currentQueue->patient_name : 'Belum ada antrian yang dipanggil' }}
        </div>
        <div id="last-updated" class="update-info">
            Diperbarui otomatis setiap 2 detik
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
                    </tr>
                </thead>
                <tbody id="queue-table-body">
                    @forelse ($queues as $queue)
                        <tr class="{{ $queue->status === 'called' ? 'row-called' : '' }}">
                            <td>{{ $queue->queue_number }}</td>
                            <td>{{ $queue->patient_name }}</td>
                            <td>
                                @if ($queue->status === 'called')
                                    <span class="badge badge-called">Dipanggil</span>
                                @elseif ($queue->status === 'waiting')
                                    <span class="badge badge-waiting">Menunggu</span>
                                @else
                                    <span class="badge badge-passed">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">Belum ada data antrian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const statusEndpoint = "{{ route('queues.status') }}";
    const currentNumberEl = document.getElementById('current-queue-number');
    const currentPatientEl = document.getElementById('current-patient-name');
    const lastUpdatedEl = document.getElementById('last-updated');
    const tableBodyEl = document.getElementById('queue-table-body');

    function getStatusBadge(status) {
        const span = document.createElement('span');
        span.classList.add('badge');

        if (status === 'called') {
            span.classList.add('badge-called');
            span.textContent = 'Dipanggil';
        } else if (status === 'waiting') {
            span.classList.add('badge-waiting');
            span.textContent = 'Menunggu';
        } else {
            span.classList.add('badge-passed');
            span.textContent = 'Selesai';
        }

        return span;
    }

    function renderQueues(data) {
        if (data.current_queue) {
            currentNumberEl.textContent = data.current_queue.queue_number;
            currentPatientEl.textContent = data.current_queue.patient_name;
        } else {
            currentNumberEl.textContent = '-';
            currentPatientEl.textContent = 'Belum ada antrian yang dipanggil';
        }

        if (data.updated_at) {
            lastUpdatedEl.textContent = 'Terakhir diperbarui: ' + data.updated_at + ' (otomatis setiap 2 detik)';
        }

        tableBodyEl.innerHTML = '';

        if (!data.queues || data.queues.length === 0) {
            const emptyRow = document.createElement('tr');
            const emptyCell = document.createElement('td');
            emptyCell.colSpan = 3;
            emptyCell.className = 'text-center';
            emptyCell.textContent = 'Belum ada data antrian.';
            emptyRow.appendChild(emptyCell);
            tableBodyEl.appendChild(emptyRow);
            return;
        }

        data.queues.forEach(function (queue) {
            const row = document.createElement('tr');
            if (queue.status === 'called') {
                row.className = 'row-called';
            }

            const numberCell = document.createElement('td');
            numberCell.textContent = queue.queue_number;

            const nameCell = document.createElement('td');
            nameCell.textContent = queue.patient_name;

            const statusCell = document.createElement('td');
            statusCell.appendChild(getStatusBadge(queue.status));

            row.appendChild(numberCell);
            row.appendChild(nameCell);
            row.appendChild(statusCell);

            tableBodyEl.appendChild(row);
        });
    }

    async function fetchQueueStatus() {
        try {
            const response = await fetch(statusEndpoint, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();
            renderQueues(data);
        } catch (error) {
            // Abaikan error sementara saat polling agar tetap berjalan pada interval berikutnya.
        }
    }

    setInterval(fetchQueueStatus, 2000);
</script>
@endpush
