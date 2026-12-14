<?php

namespace App\Http\Controllers;

use App\Services\RewardService;
use Illuminate\Http\Request;

class AdminDonationController extends Controller
{
    public function index(RewardService $rewardService)
    {
        $result = $rewardService->getAdminDonations();

        $donations = collect($result['data'] ?? [])->map(function ($donation) {
            return [
                'id' => $donation['id'] ?? null,
                'user_id' => $donation['user_id'] ?? $donation['member_id'] ?? '-',
                'donor_name' => $donation['donor_name'] ?? $donation['name'] ?? '-',
                'donor_email' => $donation['donor_email'] ?? $donation['email'] ?? '-',
                'book_title' => $donation['book_title'] ?? $donation['title'] ?? $donation['book_name'] ?? '-',
                'category' => $donation['category'] ?? '-',
                'condition' => $donation['condition'] ?? '-',
                'description' => $donation['description'] ?? $donation['notes'] ?? '',
                'pickup_address' => $donation['pickup_address'] ?? $donation['address'] ?? '',
                'phone' => $donation['phone'] ?? $donation['phone_number'] ?? '',
                'status' => $donation['status'] ?? 'pending',
                'points_awarded' => (int) ($donation['points_awarded'] ?? $donation['points'] ?? 0),
                'rejection_reason' => $donation['rejection_reason'] ?? '',
                'created_at' => $donation['created_at'] ?? $donation['createdAt'] ?? null,
            ];
        });

        return view('admin.donations.index', [
            'donations' => $donations,
            'serviceStatus' => $result['success'] ?? false,
            'serviceMessage' => $result['message'] ?? null,
        ]);
    }

    public function approve(Request $request, int $id, RewardService $rewardService)
    {
        $validated = $request->validate([
            'points_awarded' => ['nullable', 'integer', 'min:0'],
        ]);

        $points = (int) ($validated['points_awarded'] ?? 20);

        $result = $rewardService->approveDonation($id, $points);

        if (!($result['success'] ?? false)) {
            return back()->with('error', $result['message'] ?? 'Donasi gagal disetujui.');
        }

        return back()->with('success', 'Donasi berhasil disetujui dan poin berhasil diberikan.');
    }

    public function reject(Request $request, int $id, RewardService $rewardService)
    {
        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $result = $rewardService->rejectDonation(
            $id,
            $validated['rejection_reason'] ?? 'Donasi belum memenuhi kriteria.'
        );

        if (!($result['success'] ?? false)) {
            return back()->with('error', $result['message'] ?? 'Donasi gagal ditolak.');
        }

        return back()->with('success', 'Donasi berhasil ditolak.');
    }
}