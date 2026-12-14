<?php

namespace App\Http\Controllers;

use App\Services\RewardService;
use Illuminate\Http\Request;

class RewardPageController extends Controller
{
    private function defaultPointData(): array
    {
        return [
            'total_points' => 0,
            'member_level' => 'Bronze',
            'next_level' => null,
            'current_level_benefit' => 'Poin normal dari setiap transaksi.',
            'points_to_next_level' => 0,
            'progress_percentage' => 0,
            'stats' => [
                'points_from_purchase' => 0,
                'points_from_donation' => 0,
                'redeemed_points' => 0,
            ],
            'histories' => [],
        ];
    }

    public function index(Request $request, RewardService $rewardService)
    {
        $user = $request->user();

        $pointData = $this->defaultPointData();
        $rewardBooks = [];

        $pointResult = $rewardService->getUserPoints($user);

        if (($pointResult['success'] ?? false) === true && !empty($pointResult['data'])) {
            $pointData = array_merge($pointData, $pointResult['data']);

            $pointData['stats'] = array_merge(
                $this->defaultPointData()['stats'],
                $pointResult['data']['stats'] ?? []
            );
        }

        $rewardResult = $rewardService->getRewardBooks();

        if (($rewardResult['success'] ?? false) === true && !empty($rewardResult['data'])) {
            $rewardBooks = $rewardResult['data'];
        }

        return view('reward.exchange', [
            'pointData' => $pointData,
            'rewardBooks' => $rewardBooks,

            // variabel cadangan kalau view lama masih pakai ini
            'totalPoints' => $pointData['total_points'] ?? 0,
            'userPoints' => $pointData['total_points'] ?? 0,
        ]);
    }

    public function redeem(Request $request, RewardService $rewardService)
    {
        $request->validate([
            'reward_book_id' => ['required', 'integer'],
        ]);

        $result = $rewardService->redeemReward(
            $request->user(),
            (int) $request->reward_book_id
        );

        if (($result['success'] ?? false) === true) {
            return redirect()
                ->route('reward.redirect')
                ->with('success', $result['message'] ?? 'Reward berhasil ditukar.');
        }

        return redirect()
            ->route('reward.redirect')
            ->with('error', $result['message'] ?? 'Gagal menukar reward.');
    }
}