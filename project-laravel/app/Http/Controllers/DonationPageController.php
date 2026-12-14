<?php

namespace App\Http\Controllers;

use App\Services\RewardService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DonationPageController extends Controller
{
    public function index(RewardService $rewardService)
    {
        $result = $rewardService->getUserDonations(auth()->user());

        $donationHistories = [];

        if ($result['success']) {
            $donationHistories = collect($result['data'])->map(function ($donation) {
                return [
                    'id' => $donation['id'] ?? null,
                    'title' => $donation['book_title'] ?? '-',
                    'category' => $donation['category'] ?? '-',
                    'condition' => $donation['condition'] ?? '-',
                    'status' => $donation['status'] ?? 'pending',
                    'points' => $donation['points_awarded'] ?? 0,
                    'date' => isset($donation['created_at'])
                        ? Carbon::parse($donation['created_at'])->translatedFormat('d F Y')
                        : '-',
                ];
            })->toArray();
        }

        return view('reward.donation', compact('donationHistories'));
    }

    public function store(Request $request, RewardService $rewardService)
    {
        $validated = $request->validate([
            'book_title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'condition' => 'required|string|max:100',
            'quantity' => 'required|integer|min:1',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $result = $rewardService->createDonation(auth()->user(), $validated);

        if ($result['success']) {
            return redirect()
                ->route('donation.redirect')
                ->with('success', $result['message'] ?? 'Donasi berhasil diajukan.');
        }

        return redirect()
            ->route('donation.redirect')
            ->with('error', $result['message'] ?? 'Gagal mengajukan donasi.')
            ->withInput();
    }
}