<?php

namespace App\Http\Controllers;

use App\Exceptions\ArchiveNotFoundException;
use App\Exceptions\UnauthorizedArchiveAccessException;
use App\Services\ArchiveTrackerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArchiveHistoryController extends Controller
{
    public function __construct(
        private readonly ArchiveTrackerService $trackerService
    ) {}

    /**
     * Menampilkan halaman Riwayat Arsip (Histori Aktivitas).
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'action', 'date_from', 'date_to']);
        $histories = $this->trackerService->getHistories($request->user(), $filters);

        return view('histories.index', compact('histories', 'filters'));
    }

    /**
     * Menampilkan halaman fitur unggulan Smart Archive Tracker.
     */
    public function tracker(Request $request): View
    {
        $selectedId = $request->filled('document_id') ? (int) $request->input('document_id') : null;
        $trackerData = $this->trackerService->getTrackerOverview($request->user(), $selectedId);

        return view('histories.tracker', $trackerData);
    }

    /**
     * Menandai dokumen sudah ditinjau ulang melalui Smart Archive Tracker.
     */
    public function markReviewed(Request $request, int $document): RedirectResponse
    {
        try {
            $updated = $this->trackerService->markAsReviewed($document, $request->user());

            return redirect()->route('tracker.index', ['document_id' => $updated->id])
                ->with('success', 'Dokumen "'.$updated->title.'" telah ditinjau ulang. Jatuh tempo berikutnya: '.$updated->review_due_at?->format('d M Y').'.');
        } catch (ArchiveNotFoundException $e) {
            abort(404, $e->getMessage());
        } catch (UnauthorizedArchiveAccessException $e) {
            abort(403, $e->getMessage());
        }
    }
}
