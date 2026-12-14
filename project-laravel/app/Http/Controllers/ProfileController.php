<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\RewardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request, RewardService $rewardService): View
    {
        $user = $request->user();

        $pointData = [
            'total_points' => 0,
            'member_level' => 'Bronze',
            'current_level_benefit' => 'Poin normal dari setiap transaksi.',
            'points_to_next_level' => 0,
            'progress_percentage' => 0,
            'stats' => [
                'points_from_purchase' => 0,
                'points_from_donation' => 0,
                'redeemed_points' => 0,
            ],
        ];

        try {
            if (method_exists($rewardService, 'getUserPoints')) {
                $result = $rewardService->getUserPoints($user);

                if (($result['success'] ?? false) && !empty($result['data'])) {
                    $pointData = array_merge($pointData, $result['data']);
                }
            }
        } catch (\Throwable $e) {
            // Kalau microservice mati/error, halaman profile tetap bisa dibuka.
        }

        return view('profile.edit', [
            'user' => $user,
            'pointData' => $pointData,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}