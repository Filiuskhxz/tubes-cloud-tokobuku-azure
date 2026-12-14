<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;

class RewardService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            config('services.reward_service.url') ?: env('REWARD_SERVICE_URL', 'http://localhost:3000'),
            '/'
        );

        $this->apiKey = trim((string) (
            config('services.reward_service.api_key')
            ?: env('REWARD_SERVICE_API_KEY')
            ?: 'tokobuku-secret-key'
        ));
    }

    private function client()
    {
        return Http::timeout(10)
            ->acceptJson()
            ->withHeaders([
                'x-api-key' => $this->apiKey,
                'X-API-KEY' => $this->apiKey,
                'X-Reward-Service-Key' => $this->apiKey,
                'X-LiteraPlus-Key' => $this->apiKey,
                'Authorization' => 'Bearer ' . $this->apiKey,
            ]);
    }

    private function adminEndpoint(string $endpoint): string
    {
        $separator = str_contains($endpoint, '?') ? '&' : '?';

        return $this->baseUrl . $endpoint . $separator . 'api_key=' . urlencode($this->apiKey);
    }

    public function getUserPoints(User $user): array
    {
        try {
            $response = $this->client()->get($this->baseUrl . '/api/users/' . $user->id . '/points', [
                'name' => $user->name,
                'email' => $user->email,
            ]);

            \Log::info('Node response status: ' . $response->status());
            \Log::info('Node response body: ' . $response->body());


            if (!$response->successful()) {
                return $this->failedPointResponse('Gagal mengambil data poin dari microservice.');
            }

            $json = $response->json();

            return [
                'success' => true,
                'message' => $json['message'] ?? 'Data poin berhasil diambil.',
                'data' => $this->normalizePointData($json),
            ];
        } catch (\Throwable $e) {
            return $this->failedPointResponse($e->getMessage());
        }
    }

    public function getRewardBooks(): array
    {
        try {
            $response = $this->client()->get($this->baseUrl . '/api/reward-books');

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => 'Gagal mengambil data reward book.',
                    'data' => [],
                ];
            }

            $json = $response->json();

            return [
                'success' => true,
                'message' => $json['message'] ?? 'Reward book berhasil diambil.',
                'data' => $this->normalizeRewardBooks($json),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [],
            ];
        }
    }

    public function redeemReward(User $user, int $rewardBookId): array
    {
        try {
            $response = $this->client()->post($this->baseUrl . '/api/rewards/redeem', [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'reward_book_id' => $rewardBookId,
            ]);

            $json = $response->json();

            if ($response->successful()) {
                return [
                    'success' => $json['success'] ?? true,
                    'message' => $json['message'] ?? 'Reward berhasil ditukar.',
                    'data' => $json['data'] ?? null,
                ];
            }

            return [
                'success' => false,
                'message' => $json['message'] ?? 'Gagal menukar reward.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function getUserDonations(User $user): array
    {
        try {
            $response = $this->client()->get($this->baseUrl . '/api/users/' . $user->id . '/donations', [
                'name' => $user->name,
                'email' => $user->email,
            ]);

            if ($response->successful()) {
                $json = $response->json();

                return [
                    'success' => true,
                    'message' => $json['message'] ?? 'Data donasi berhasil diambil.',
                    'data' => $this->normalizeDonations($json),
                ];
            }

            $fallbackResponse = $this->client()->get($this->baseUrl . '/api/donations', [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]);

            if ($fallbackResponse->successful()) {
                $json = $fallbackResponse->json();

                return [
                    'success' => true,
                    'message' => $json['message'] ?? 'Data donasi berhasil diambil.',
                    'data' => $this->normalizeDonations($json),
                ];
            }

            return [
                'success' => false,
                'message' => 'Gagal mengambil riwayat donasi dari microservice.',
                'data' => [],
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [],
            ];
        }
    }

    public function createDonation(User $user, array $payload): array
    {
        try {
            $response = $this->client()->post($this->baseUrl . '/api/donations', array_merge($payload, [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'donor_name' => $user->name,
            ]));

            $json = $response->json();

            if ($response->successful()) {
                return [
                    'success' => $json['success'] ?? true,
                    'message' => $json['message'] ?? 'Donasi berhasil dikirim.',
                    'data' => $json['data'] ?? null,
                ];
            }

            return [
                'success' => false,
                'message' => $json['message'] ?? 'Gagal mengirim donasi.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Admin Reward Book CRUD
    |--------------------------------------------------------------------------
    */

    public function getAdminRewardBooks(): array
    {
        try {
            $response = $this->client()->get(
                $this->adminEndpoint('/api/admin/reward-books')
            );

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => $response->json('message') ?? 'Gagal mengambil data reward book.',
                    'data' => [],
                ];
            }

            $json = $response->json();

            return [
                'success' => $json['success'] ?? true,
                'message' => $json['message'] ?? 'Data reward book berhasil diambil.',
                'data' => $this->normalizeRewardBooks($json),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [],
            ];
        }
    }

    public function getRewardBookDetail(int $id): array
    {
        try {
            $response = $this->client()->get(
                $this->adminEndpoint('/api/admin/reward-books/' . $id)
            );

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => $response->json('message') ?? 'Reward book tidak ditemukan.',
                    'data' => null,
                ];
            }

            $json = $response->json();

            return [
                'success' => $json['success'] ?? true,
                'message' => $json['message'] ?? 'Detail reward book berhasil diambil.',
                'data' => $this->normalizeSingleRewardBook($json),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null,
            ];
        }
    }

    public function createRewardBook(array $payload): array
    {
        try {
            $response = $this->client()->post(
                $this->adminEndpoint('/api/admin/reward-books'),
                $payload
            );

            $json = $response->json();

            if ($response->successful()) {
                return [
                    'success' => $json['success'] ?? true,
                    'message' => $json['message'] ?? 'Reward book berhasil ditambahkan.',
                    'data' => $json['data'] ?? null,
                ];
            }

            return [
                'success' => false,
                'message' => $json['message'] ?? 'Reward book gagal ditambahkan.',
                'data' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null,
            ];
        }
    }

    public function updateRewardBook(int $id, array $payload): array
    {
        try {
            $response = $this->client()->put(
                $this->adminEndpoint('/api/admin/reward-books/' . $id),
                $payload
            );

            $json = $response->json();

            if ($response->successful()) {
                return [
                    'success' => $json['success'] ?? true,
                    'message' => $json['message'] ?? 'Reward book berhasil diperbarui.',
                    'data' => $json['data'] ?? null,
                ];
            }

            return [
                'success' => false,
                'message' => $json['message'] ?? 'Reward book gagal diperbarui.',
                'data' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => null,
            ];
        }
    }

    public function deleteRewardBook(int $id): array
    {
        try {
            $response = $this->client()->delete(
                $this->adminEndpoint('/api/admin/reward-books/' . $id)
            );

            $json = $response->json();

            if ($response->successful()) {
                return [
                    'success' => $json['success'] ?? true,
                    'message' => $json['message'] ?? 'Reward book berhasil dihapus.',
                ];
            }

            return [
                'success' => false,
                'message' => $json['message'] ?? 'Reward book gagal dihapus.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function getAdminDonations(): array
    {
        try {
            $response = $this->client()->get(
                $this->adminEndpoint('/api/admin/donations')
            );

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => $response->json('message') ?? 'Gagal mengambil data donasi.',
                    'data' => [],
                ];
            }

            $json = $response->json();

            return [
                'success' => $json['success'] ?? true,
                'message' => $json['message'] ?? 'Data donasi berhasil diambil.',
                'data' => $this->normalizeDonations($json),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'data' => [],
            ];
        }
    }

    public function approveDonation(int $id, int $points = 20): array
    {
        try {
            $response = $this->client()->patch(
                $this->adminEndpoint("/api/admin/donations/{$id}/approve"),
                [
                    'points_awarded' => $points,
                    'points' => $points,
                ]
            );

            $json = $response->json();

            if ($response->successful()) {
                return [
                    'success' => $json['success'] ?? true,
                    'message' => $json['message'] ?? 'Donasi berhasil disetujui.',
                    'data' => $json['data'] ?? null,
                ];
            }

            return [
                'success' => false,
                'message' => $json['message'] ?? 'Donasi gagal disetujui.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function rejectDonation(int $id, ?string $reason = null): array
    {
        try {
            $response = $this->client()->patch(
                $this->adminEndpoint("/api/admin/donations/{$id}/reject"),
                [
                    'rejection_reason' => $reason,
                    'reason' => $reason,
                ]
            );

            $json = $response->json();

            if ($response->successful()) {
                return [
                    'success' => $json['success'] ?? true,
                    'message' => $json['message'] ?? 'Donasi berhasil ditolak.',
                    'data' => $json['data'] ?? null,
                ];
            }

            return [
                'success' => false,
                'message' => $json['message'] ?? 'Donasi gagal ditolak.',
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    private function normalizePointData(array $json): array
    {
        $data = $json['data'] ?? $json;

        if (isset($data['pointData']) && is_array($data['pointData'])) {
            $data = $data['pointData'];
        }

        if (isset($json['pointData']) && is_array($json['pointData'])) {
            $data = $json['pointData'];
        }

        if (isset($json['points']) && is_array($json['points'])) {
            $data = $json['points'];
        }

        $totalPoints =
            $data['total_points']
            ?? $data['totalPoints']
            ?? $data['points']
            ?? $data['total']
            ?? 0;

        $stats = $data['stats'] ?? [];

        return [
            'total_points' => (int) $totalPoints,
            'member_level' => $data['member_level'] ?? $data['memberLevel'] ?? 'Bronze',
            'next_level' => $data['next_level'] ?? $data['nextLevel'] ?? null,
            'current_level_benefit' => $data['current_level_benefit'] ?? $data['currentLevelBenefit'] ?? 'Poin normal dari setiap transaksi.',
            'points_to_next_level' => (int) ($data['points_to_next_level'] ?? $data['pointsToNextLevel'] ?? 0),
            'progress_percentage' => (int) ($data['progress_percentage'] ?? $data['progressPercentage'] ?? 0),
            'stats' => [
                'points_from_purchase' => (int) ($stats['points_from_purchase'] ?? $stats['pointsFromPurchase'] ?? 0),
                'points_from_donation' => (int) ($stats['points_from_donation'] ?? $stats['pointsFromDonation'] ?? 0),
                'redeemed_points' => (int) ($stats['redeemed_points'] ?? $stats['redeemedPoints'] ?? 0),
            ],
            'histories' => $data['histories'] ?? $data['history'] ?? [],
        ];
    }

    private function normalizeRewardBooks(array $json): array
    {
        if (isset($json['data']) && is_array($json['data']) && array_is_list($json['data'])) {
            return $json['data'];
        }

        if (isset($json['data']['rewardBooks']) && is_array($json['data']['rewardBooks'])) {
            return $json['data']['rewardBooks'];
        }

        if (isset($json['data']['books']) && is_array($json['data']['books'])) {
            return $json['data']['books'];
        }

        if (isset($json['rewardBooks']) && is_array($json['rewardBooks'])) {
            return $json['rewardBooks'];
        }

        if (isset($json['books']) && is_array($json['books'])) {
            return $json['books'];
        }

        return [];
    }

    private function normalizeSingleRewardBook(array $json): ?array
    {
        if (isset($json['data']) && is_array($json['data']) && !array_is_list($json['data'])) {
            return $json['data'];
        }

        if (isset($json['rewardBook']) && is_array($json['rewardBook'])) {
            return $json['rewardBook'];
        }

        if (isset($json['book']) && is_array($json['book'])) {
            return $json['book'];
        }

        return null;
    }

    private function normalizeDonations(array $json): array
    {
        if (isset($json['data']) && is_array($json['data']) && array_is_list($json['data'])) {
            return $json['data'];
        }

        if (isset($json['data']['donations']) && is_array($json['data']['donations'])) {
            return $json['data']['donations'];
        }

        if (isset($json['donations']) && is_array($json['donations'])) {
            return $json['donations'];
        }

        return [];
    }

    private function failedPointResponse(string $message): array
    {
        return [
            'success' => false,
            'message' => $message,
            'data' => [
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
                'histories' => [],
            ],
        ];
    }
}