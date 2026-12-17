<?php

namespace App\Services;

use App\Models\ArchiveHistory;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DashboardService
{
    /**
     * Mengambil seluruh metrik, data grafik, dokumen terbaru, dan aktivitas terbaru dari database.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(User $user): array
    {
        $accessibleDocuments = $this->accessibleDocumentsQuery($user);

        $stats = [
            'total_documents' => Document::count(),
            'public_documents' => Document::where('archive_type', Document::TYPE_PUBLIC)->count(),
            'confidential_documents' => Document::where('archive_type', Document::TYPE_CONFIDENTIAL)->count(),
            'my_confidential_documents' => Document::where('archive_type', Document::TYPE_CONFIDENTIAL)
                ->where('uploaded_by', $user->id)
                ->count(),
            'total_categories' => Category::count(),
            'total_classifications' => Classification::count(),
            'total_users' => User::count(),
        ];

        $recentDocuments = (clone $accessibleDocuments)
            ->with(['category', 'classification', 'uploader'])
            ->latest()
            ->limit(6)
            ->get();

        $recentHistories = $this->accessibleHistoriesQuery($user)
            ->with(['user', 'document'])
            ->latest()
            ->limit(7)
            ->get();

        $trackerAlerts = (clone $accessibleDocuments)
            ->with(['category', 'classification'])
            ->where(function (Builder $query): void {
                $query->whereIn('status', [Document::STATUS_REVIEW_NEEDED, Document::STATUS_EXPIRED])
                    ->orWhereDate('review_due_at', '<=', now()->addDays(30))
                    ->orWhereDate('expires_at', '<=', now()->addDays(30));
            })
            ->orderBy('review_due_at')
            ->limit(5)
            ->get();

        $categoryChart = $this->buildCategoryChartData($user);
        $statusChart = $this->buildStatusChartData($accessibleDocuments);

        return [
            'stats' => $stats,
            'recentDocuments' => $recentDocuments,
            'recentHistories' => $recentHistories,
            'trackerAlerts' => $trackerAlerts,
            'categoryChart' => $categoryChart,
            'statusChart' => $statusChart,
        ];
    }

    /**
     * Scope query dokumen sesuai hak akses role.
     */
    private function accessibleDocumentsQuery(User $user): Builder
    {
        $query = Document::query();

        if (! $user->isAdmin()) {
            $query->where(function (Builder $sub) use ($user): void {
                $sub->where('archive_type', Document::TYPE_PUBLIC)
                    ->orWhere('uploaded_by', $user->id);
            });
        }

        return $query;
    }

    /**
     * Scope query riwayat aktivitas sesuai hak akses role agar rahasia user lain tidak bocor.
     */
    private function accessibleHistoriesQuery(User $user): Builder
    {
        $query = ArchiveHistory::query();

        if (! $user->isAdmin()) {
            $query->where(function (Builder $sub) use ($user): void {
                $sub->where('user_id', $user->id)
                    ->orWhereHas('document', function (Builder $docQuery) use ($user): void {
                        $docQuery->where('archive_type', Document::TYPE_PUBLIC)
                            ->orWhere('uploaded_by', $user->id);
                    });
            });
        }

        return $query;
    }

    /**
     * @return array{labels: list<string>, counts: list<int>, colors: list<string>}
     */
    private function buildCategoryChartData(User $user): array
    {
        /** @var Collection<int, Category> $categories */
        $categories = Category::query()
            ->withCount(['documents as visible_documents_count' => function (Builder $query) use ($user): void {
                if (! $user->isAdmin()) {
                    $query->where(function (Builder $sub) use ($user): void {
                        $sub->where('archive_type', Document::TYPE_PUBLIC)
                            ->orWhere('uploaded_by', $user->id);
                    });
                }
            }])
            ->orderBy('name')
            ->get();

        return [
            'labels' => $categories->pluck('name')->values()->all(),
            'counts' => $categories->pluck('visible_documents_count')->map(fn ($v) => (int) $v)->values()->all(),
            'colors' => $categories->pluck('color')->values()->all(),
        ];
    }

    /**
     * @return array{labels: list<string>, counts: list<int>}
     */
    private function buildStatusChartData(Builder $accessibleDocuments): array
    {
        $active = (clone $accessibleDocuments)->where('status', Document::STATUS_ACTIVE)->count();
        $review = (clone $accessibleDocuments)->where('status', Document::STATUS_REVIEW_NEEDED)->count();
        $expired = (clone $accessibleDocuments)->where('status', Document::STATUS_EXPIRED)->count();
        $archived = (clone $accessibleDocuments)->where('status', Document::STATUS_ARCHIVED)->count();

        return [
            'labels' => ['Aktif', 'Perlu Tinjau', 'Kedaluwarsa', 'Diarsipkan'],
            'counts' => [$active, $review, $expired, $archived],
        ];
    }
}
