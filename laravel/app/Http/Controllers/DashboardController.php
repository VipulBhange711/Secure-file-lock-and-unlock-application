<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\SecurityEvent;
use App\Models\User;
use App\Models\VaultRecord;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $recordsQuery = VaultRecord::query();
        $eventsQuery = SecurityEvent::query();

        if ($user?->role?->name !== 'admin') {
            $recordsQuery->where('owner_user_id', $user->id);
            $eventsQuery->where('user_id', $user->id);
        }

        $lockedFiles = (clone $recordsQuery)->where('is_locked', true)->count();
        $decryptedToday = (clone $eventsQuery)->where('event_type', 'vault_record_unlocked')->whereDate('created_at', now()->toDateString())->count();
        $alertsCount = SecurityEvent::query()->where('event_type', 'login_failed')->where('created_at', '>=', now()->subDay())->count();

        $storageBytes = (clone $recordsQuery)->sum('size_bytes');
        $storageGb = round($storageBytes / 1000000000, 1);

        $recentEvents = SecurityEvent::query()
            ->with(['user', 'vaultRecord'])
            ->latest()
            ->limit(10)
            ->get();

        $months = collect(range(5, 0))->map(fn ($i) => now()->startOfMonth()->subMonths($i));
        $labels = $months->map(fn ($d) => $d->format('M'))->values();

        $locks = $months->map(function ($d) use ($eventsQuery) {
            return (clone $eventsQuery)
                ->whereIn('event_type', ['vault_record_locked', 'vault_bulk_upload'])
                ->whereYear('created_at', $d->year)
                ->whereMonth('created_at', $d->month)
                ->count();
        })->values();

        $unlocks = $months->map(function ($d) use ($eventsQuery) {
            return (clone $eventsQuery)
                ->where('event_type', 'vault_record_unlocked')
                ->whereYear('created_at', $d->year)
                ->whereMonth('created_at', $d->month)
                ->count();
        })->values();

        $roles = Role::query()->orderBy('display_name')->get();
        $roleCounts = $roles->map(function ($role) {
            return User::query()->where('role_id', $role->id)->count();
        })->values();

        $chartData = [
            'dashboard' => [
                'fileOps' => [
                    'labels' => $labels,
                    'locks' => $locks,
                    'unlocks' => $unlocks,
                ],
                'accessLevels' => [
                    'labels' => $roles->pluck('display_name')->values(),
                    'data' => $roleCounts,
                ],
            ],
        ];

        $firstName = $user?->name ? explode(' ', trim($user->name))[0] : 'User';

        return view('pages.dashboard', [
            'firstName' => $firstName,
            'alertsCount' => $alertsCount,
            'stats' => [
                'locked_files' => $lockedFiles,
                'decrypted_today' => $decryptedToday,
                'security_alerts' => $alertsCount,
                'vault_storage_gb' => number_format($storageGb, 1),
            ],
            'recentEvents' => $recentEvents,
            'chartData' => $chartData,
        ]);
    }
}
