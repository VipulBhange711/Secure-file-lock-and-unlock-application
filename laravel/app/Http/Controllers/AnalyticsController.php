<?php

namespace App\Http\Controllers;

use App\Models\SecurityEvent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $now = now();
        $from = $now->copy()->subDays(30);
        $prevFrom = $from->copy()->subDays(30);
        $prevTo = $from->copy();

        $encryptions = SecurityEvent::query()
            ->whereIn('event_type', ['vault_record_locked', 'vault_bulk_upload'])
            ->where('created_at', '>=', $from)
            ->count();
        $encryptionsPrev = SecurityEvent::query()
            ->whereIn('event_type', ['vault_record_locked', 'vault_bulk_upload'])
            ->whereBetween('created_at', [$prevFrom, $prevTo])
            ->count();

        $loginSuccess = SecurityEvent::query()
            ->where('event_type', 'login_success')
            ->where('created_at', '>=', $from)
            ->count();
        $loginSuccessPrev = SecurityEvent::query()
            ->where('event_type', 'login_success')
            ->whereBetween('created_at', [$prevFrom, $prevTo])
            ->count();

        $loginFailed = SecurityEvent::query()
            ->where('event_type', 'login_failed')
            ->where('created_at', '>=', $from)
            ->count();
        $loginFailedPrev = SecurityEvent::query()
            ->where('event_type', 'login_failed')
            ->whereBetween('created_at', [$prevFrom, $prevTo])
            ->count();

        $activeUsers = User::query()
            ->where('status', 'active')
            ->whereNotNull('last_login_at')
            ->where('last_login_at', '>=', $from)
            ->count();
        $activeUsersPrev = User::query()
            ->where('status', 'active')
            ->whereNotNull('last_login_at')
            ->whereBetween('last_login_at', [$prevFrom, $prevTo])
            ->count();

        $kpis = [
            'encryptions' => $encryptions,
            'encryptions_delta' => $this->deltaPercent($encryptions, $encryptionsPrev),
            'login_success' => $loginSuccess,
            'login_success_delta' => $this->deltaPercent($loginSuccess, $loginSuccessPrev),
            'login_failed' => $loginFailed,
            'login_failed_delta' => $this->deltaPercent($loginFailed, $loginFailedPrev),
            'active_users' => $activeUsers,
            'active_users_delta' => $this->deltaPercent($activeUsers, $activeUsersPrev),
        ];

        $storagePath = storage_path();
        $totalDisk = @disk_total_space($storagePath) ?: 0;
        $freeDisk = @disk_free_space($storagePath) ?: 0;
        $usedDisk = max(0, $totalDisk - $freeDisk);
        $storagePercent = $totalDisk > 0 ? (int) round(($usedDisk / $totalDisk) * 100) : 0;

        $memoryLimit = ini_get('memory_limit');
        $memoryLimitBytes = $this->parseIniBytes($memoryLimit);
        $memoryUsage = memory_get_usage(true);
        $memoryPercent = $memoryLimitBytes > 0 ? (int) round(($memoryUsage / $memoryLimitBytes) * 100) : 0;

        $load = function_exists('sys_getloadavg') ? sys_getloadavg() : null;
        $cpuPercent = is_array($load) && isset($load[0]) ? (int) max(0, min(100, round($load[0] * 25))) : 0;

        $eventsLastMinute = SecurityEvent::query()->where('created_at', '>=', $now->copy()->subMinute())->count();
        $trafficPercent = (int) max(0, min(100, round(($eventsLastMinute / 50) * 100)));

        $metrics = [
            'cpu' => $cpuPercent,
            'memory' => $memoryPercent,
            'storage' => $storagePercent,
            'traffic' => $trafficPercent,
        ];

        $months = collect(range(5, 0))->map(fn ($i) => $now->copy()->startOfMonth()->subMonths($i));
        $labels = $months->map(fn ($d) => $d->format('M'))->values();
        $activity = $months->map(function ($d) {
            return SecurityEvent::query()
                ->whereYear('created_at', $d->year)
                ->whereMonth('created_at', $d->month)
                ->count();
        })->values();

        $fileTypes = SecurityEvent::query()
            ->where('event_type', 'vault_bulk_upload')
            ->whereNotNull('vault_record_id')
            ->with('vaultRecord')
            ->latest()
            ->limit(200)
            ->get()
            ->map(fn ($e) => strtoupper(pathinfo((string) ($e->vaultRecord?->original_filename ?? ''), PATHINFO_EXTENSION) ?: 'OTHER'))
            ->countBy()
            ->sortDesc()
            ->take(5);

        $fileTypeLabels = $fileTypes->keys()->values();
        $fileTypeData = $fileTypes->values()->values();

        $week = collect(range(6, 0))->map(fn ($i) => $now->copy()->subDays($i));
        $weekLabels = $week->map(fn ($d) => $d->format('D'))->values();
        $successByDay = $week->map(fn ($d) => SecurityEvent::query()->where('event_type', 'login_success')->whereDate('created_at', $d->toDateString())->count())->values();
        $failedByDay = $week->map(fn ($d) => SecurityEvent::query()->where('event_type', 'login_failed')->whereDate('created_at', $d->toDateString())->count())->values();

        $chartData = [
            'analytics' => [
                'monthlyActivity' => [
                    'labels' => $labels,
                    'data' => $activity,
                ],
                'fileTypes' => [
                    'labels' => $fileTypeLabels,
                    'data' => $fileTypeData,
                ],
                'loginRadar' => [
                    'labels' => $weekLabels,
                    'success' => $successByDay,
                    'failure' => $failedByDay,
                ],
            ],
        ];

        return view('pages.analytics', [
            'kpis' => $kpis,
            'metrics' => $metrics,
            'chartData' => $chartData,
        ]);
    }

    public function export(Request $request)
    {
        $events = SecurityEvent::query()
            ->with(['user', 'vaultRecord'])
            ->latest()
            ->limit(2000)
            ->get();

        $lines = [];
        $lines[] = ['timestamp', 'event_type', 'success', 'user_email', 'resource', 'ip_address'];

        foreach ($events as $event) {
            $lines[] = [
                $event->created_at->toDateTimeString(),
                $event->event_type,
                $event->success ? '1' : '0',
                $event->user?->email ?? '',
                $event->vaultRecord?->label ?? '',
                $event->ip_address ?? '',
            ];
        }

        $csv = collect($lines)->map(fn ($row) => collect($row)->map(function ($value) {
            $v = (string) $value;
            $v = str_replace('"', '""', $v);
            return "\"{$v}\"";
        })->implode(','))->implode("\r\n");

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="security-logs.csv"',
        ]);
    }

    private function parseIniBytes(string|false $value): int
    {
        if ($value === false) {
            return 0;
        }

        $value = trim($value);
        if ($value === '' || $value === '-1') {
            return 0;
        }

        $unit = strtoupper(substr($value, -1));
        $number = (int) $value;

        return match ($unit) {
            'G' => $number * 1024 * 1024 * 1024,
            'M' => $number * 1024 * 1024,
            'K' => $number * 1024,
            default => (int) $value,
        };
    }

    private function deltaPercent(int $current, int $previous): int
    {
        if ($previous === 0) {
            return $current > 0 ? 100 : 0;
        }

        return (int) round((($current - $previous) / $previous) * 100);
    }
}
