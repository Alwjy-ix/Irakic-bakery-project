<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PromotionRequest;
use App\Models\Promotion;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploadService
    ) {}

    public function index(): View
    {
        $promotions = Promotion::query()->latest()->paginate(10);

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create(): View
    {
        return view('admin.promotions.create');
    }

    public function store(PromotionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $imagePath = $request->hasFile('image')
            ? $this->imageUploadService->store($request->file('image'), 'promotions')
            : null;

        Promotion::query()->create([
            'title' => $data['title'],
            'description' => $data['description'],
            'period' => $data['period'] ?? null,
            'is_active' => $request->boolean('is_active', true),
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promosi berhasil ditambahkan.');
    }

    public function edit(Promotion $promotion): View
    {
        return view('admin.promotions.edit', compact('promotion'));
    }

    public function update(PromotionRequest $request, Promotion $promotion): RedirectResponse
    {
        $data = $request->validated();
        $imagePath = $promotion->image;

        if ($request->hasFile('image')) {
            $imagePath = $this->imageUploadService->replace(
                $request->file('image'),
                $promotion->image,
                'promotions'
            );
        }

        $promotion->update([
            'title' => $data['title'],
            'description' => $data['description'],
            'period' => $data['period'] ?? null,
            'is_active' => $request->boolean('is_active'),
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promosi berhasil diperbarui.');
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        $this->imageUploadService->delete($promotion->image);
        $promotion->delete();

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promosi berhasil dihapus.');
    }
}
