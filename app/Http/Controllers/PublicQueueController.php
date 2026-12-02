<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PublicQueueController extends Controller
{
    /**
     * Menampilkan halaman utama antrian publik (tanpa login).
     */
    public function index(): View
    {
        $currentQueue = Queue::where('status', 'called')
            ->orderBy('id')
            ->first();

        $queues = Queue::orderBy('id')->get();

        return view('queue.index', compact('currentQueue', 'queues'));
    }

    /**
     * Endpoint JSON untuk polling pembaruan antrian setiap 2 detik.
     */
    public function status(): JsonResponse
    {
        $currentQueue = Queue::where('status', 'called')
            ->orderBy('id')
            ->first();

        $queues = Queue::orderBy('id')
            ->get(['id', 'queue_number', 'patient_name', 'status']);

        return response()->json([
            'current_queue' => $currentQueue ? [
                'id' => $currentQueue->id,
                'queue_number' => $currentQueue->queue_number,
                'patient_name' => $currentQueue->patient_name,
                'status' => $currentQueue->status,
            ] : null,
            'queues' => $queues->map(function (Queue $queue) {
                return [
                    'id' => $queue->id,
                    'queue_number' => $queue->queue_number,
                    'patient_name' => $queue->patient_name,
                    'status' => $queue->status,
                ];
            })->values(),
            'updated_at' => now()->format('H:i:s'),
        ]);
    }
}
