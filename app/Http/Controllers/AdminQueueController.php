<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminQueueController extends Controller
{
    /**
     * Menampilkan dashboard admin beserta antrian aktif dan seluruh daftar antrian.
     */
    public function index(): View
    {
        $currentQueue = Queue::where('status', 'called')
            ->orderBy('id')
            ->first();

        $queues = Queue::with('admin')
            ->orderBy('id')
            ->get();

        $hasPrevious = Queue::where('status', 'passed')->exists();
        $hasNext = Queue::where('status', 'waiting')->exists() || $currentQueue !== null;

        return view('admin.dashboard', compact('currentQueue', 'queues', 'hasPrevious', 'hasNext'));
    }

    /**
     * Tombol NEXT: ubah antrian aktif (called) menjadi passed, lalu panggil antrian waiting berikutnya.
     */
    public function next(): RedirectResponse
    {
        $result = DB::transaction(function () {
            $adminId = Auth::id();

            $currentQueues = Queue::where('status', 'called')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $nextQueue = Queue::where('status', 'waiting')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if ($currentQueues->isEmpty() && ! $nextQueue) {
                return 'Semua antrian sudah selesai dipanggil.';
            }

            foreach ($currentQueues as $queue) {
                $queue->update([
                    'status' => 'passed',
                    'admin_id' => $adminId,
                ]);
            }

            if ($nextQueue) {
                $nextQueue->update([
                    'status' => 'called',
                    'admin_id' => $adminId,
                ]);

                return "Memanggil antrian {$nextQueue->queue_number} ({$nextQueue->patient_name}).";
            }

            return 'Antrian terakhir telah ditandai selesai. Tidak ada antrian berikutnya.';
        });

        return redirect()->route('admin.dashboard')->with('status', $result);
    }

    /**
     * Tombol PREVIOUS: kembalikan antrian aktif (called) menjadi waiting, lalu panggil kembali antrian passed sebelumnya.
     */
    public function previous(): RedirectResponse
    {
        $result = DB::transaction(function () {
            $adminId = Auth::id();

            $currentQueues = Queue::where('status', 'called')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $previousQueue = Queue::where('status', 'passed')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (! $previousQueue) {
                return 'Tidak ada antrian sebelumnya yang dapat dipanggil kembali.';
            }

            foreach ($currentQueues as $queue) {
                $queue->update([
                    'status' => 'waiting',
                    'admin_id' => $adminId,
                ]);
            }

            $previousQueue->update([
                'status' => 'called',
                'admin_id' => $adminId,
            ]);

            return "Kembali memanggil antrian {$previousQueue->queue_number} ({$previousQueue->patient_name}).";
        });

        return redirect()->route('admin.dashboard')->with('status', $result);
    }
}
