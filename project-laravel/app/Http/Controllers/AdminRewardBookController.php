<?php

namespace App\Http\Controllers;

use App\Services\RewardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminRewardBookController extends Controller
{
    public function index(RewardService $rewardService)
    {
        $result = $rewardService->getRewardBooks();

        $rewardBooks = collect();

        if (!empty($result['success']) && !empty($result['data'])) {
            $rewardBooks = collect($result['data'])->map(function ($book) {
                return [
                    'id' => $book['id'] ?? null,
                    'title' => $book['title'] ?? $book['book_title'] ?? '-',
                    'author' => $book['author'] ?? '-',
                    'category' => $book['category'] ?? '-',
                    'points_required' => $book['points_required'] ?? $book['points'] ?? 0,
                    'stock' => $book['stock'] ?? 0,
                    'description' => $book['description'] ?? null,
                    'image_url' => $book['image_url'] ?? $book['cover_url'] ?? $book['image'] ?? null,
                    'is_active' => isset($book['is_active']) ? (bool) $book['is_active'] : true,
                ];
            });
        }

        return view('admin.reward-books.index', [
            'rewardBooks' => $rewardBooks,
            'serviceStatus' => $result['success'] ?? false,
            'serviceMessage' => $result['message'] ?? null,
        ]);
    }

    public function create()
    {
        return view('admin.reward-books.create');
    }

    public function store(Request $request, RewardService $rewardService)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'points_required' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string|max:2048',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('reward-books', 'public');
            $validated['image_url'] = asset('storage/' . $path);
        }

        $validated['is_active'] = $request->has('is_active');

        $result = $rewardService->storeRewardBook($validated);

        if (!($result['success'] ?? false)) {
            return back()
                ->withInput()
                ->withErrors([
                    'service' => $result['message'] ?? 'Gagal menambahkan reward book.',
                ]);
        }

        return redirect()
            ->route('admin.reward-books.index')
            ->with('success', 'Reward book berhasil ditambahkan.');
    }

    public function edit($id, RewardService $rewardService)
    {
        $result = $rewardService->getRewardBookDetail($id);

        if (!($result['success'] ?? false) || empty($result['data'])) {
            return redirect()
                ->route('admin.reward-books.index')
                ->withErrors([
                    'service' => $result['message'] ?? 'Data reward book tidak ditemukan.',
                ]);
        }

        $book = $result['data'];

        $rewardBook = [
            'id' => $book['id'] ?? $id,
            'title' => $book['title'] ?? $book['book_title'] ?? '',
            'author' => $book['author'] ?? '',
            'category' => $book['category'] ?? '',
            'points_required' => $book['points_required'] ?? $book['points'] ?? 0,
            'stock' => $book['stock'] ?? 0,
            'description' => $book['description'] ?? '',
            'image_url' => $book['image_url'] ?? $book['cover_url'] ?? $book['image'] ?? '',
            'is_active' => isset($book['is_active']) ? (bool) $book['is_active'] : true,
        ];

        return view('admin.reward-books.edit', compact('rewardBook'));
    }

    public function update(Request $request, $id, RewardService $rewardService)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'points_required' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image_url' => 'nullable|string|max:2048',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('reward-books', 'public');
            $validated['image_url'] = asset('storage/' . $path);
        }

        $validated['is_active'] = $request->has('is_active');

        $result = $rewardService->updateRewardBook($id, $validated);

        if (!($result['success'] ?? false)) {
            return back()
                ->withInput()
                ->withErrors([
                    'service' => $result['message'] ?? 'Gagal mengupdate reward book.',
                ]);
        }

        return redirect()
            ->route('admin.reward-books.index')
            ->with('success', 'Reward book berhasil diperbarui.');
    }

    public function destroy($id, RewardService $rewardService)
    {
        $result = $rewardService->deleteRewardBook($id);

        if (!($result['success'] ?? false)) {
            return redirect()
                ->route('admin.reward-books.index')
                ->withErrors([
                    'service' => $result['message'] ?? 'Gagal menghapus reward book.',
                ]);
        }

        return redirect()
            ->route('admin.reward-books.index')
            ->with('success', 'Reward book berhasil dihapus.');
    }
}