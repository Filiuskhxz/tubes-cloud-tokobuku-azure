<?php

namespace App\Http\Controllers;

use App\Services\RewardService;
use Carbon\Carbon;

class PointPageController extends Controller
{
    public function index(RewardService $rewardService)
    {
        $result = $rewardService->getUserPoints(auth()->user());

        if ($result['success'] && $result['data']) {
            $data = $result['data'];

            $pointData = [
                'total_points' => $data['total_points'] ?? 0,
                'member_level' => $data['member_level'] ?? 'Bronze',
                'current_level_min' => $data['current_level_min'] ?? 0,
                'next_level' => $data['next_level'] ?? 'Max Level',
                'next_level_min' => $data['next_level_min'] ?? ($data['total_points'] ?? 0),
                'points_to_next_level' => $data['points_to_next_level'] ?? 0,
                'progress_percentage' => $data['progress_percentage'] ?? 100,

                'stats' => [
                    'points_from_purchase' => $data['stats']['points_from_purchase'] ?? 0,
                    'points_from_donation' => $data['stats']['points_from_donation'] ?? 0,
                    'redeemed_points' => $data['stats']['redeemed_points'] ?? 0,
                ],

                'benefits' => [
                    $data['current_level_benefit'] ?? 'Poin normal dari setiap transaksi',
                ],

                'histories' => collect($data['histories'] ?? [])->map(function ($history) {
                    return [
                        'type' => $history['type'] ?? 'earn',
                        'source' => $this->formatSource($history['source'] ?? '-'),
                        'description' => $history['description'] ?? '-',
                        'points' => $history['points'] ?? 0,
                        'date' => isset($history['created_at'])
                            ? Carbon::parse($history['created_at'])->translatedFormat('d F Y')
                            : '-',
                    ];
                })->toArray(),

                'is_dummy' => false,
            ];
        } else {
            $pointData = $this->fallbackDummyData();
        }

        return view('reward.points', compact('pointData'));
    }

    private function formatSource(string $source): string
    {
        return match ($source) {
            'purchase' => 'Pembelian Buku',
            'donation' => 'Donasi Buku',
            'reward' => 'Reward Exchange',
            default => ucfirst($source),
        };
    }

    private function fallbackDummyData(): array
    {
        return [
            'total_points' => 0,
            'member_level' => 'Bronze',
            'current_level_min' => 0,
            'next_level' => 'Silver',
            'next_level_min' => 100,
            'points_to_next_level' => 100,
            'progress_percentage' => 0,

            'stats' => [
                'points_from_purchase' => 0,
                'points_from_donation' => 0,
                'redeemed_points' => 0,
            ],

            'benefits' => [
                'Poin normal dari setiap transaksi',
            ],

            'histories' => [],

            'is_dummy' => true,
        ];
    }
}