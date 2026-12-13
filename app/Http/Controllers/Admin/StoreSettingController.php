<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSettingRequest;
use App\Models\StoreSetting;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StoreSettingController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploadService
    ) {}

    public function edit(): View
    {
        $store = StoreSetting::current();

        return view('admin.store-settings.edit', compact('store'));
    }

    public function update(StoreSettingRequest $request): RedirectResponse
    {
        $store = StoreSetting::query()->first();
        $data = $request->validated();

        unset($data['logo'], $data['hero_banner']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->imageUploadService->replace(
                $request->file('logo'),
                $store?->logo,
                'store'
            );
        }

        if ($request->hasFile('hero_banner')) {
            $data['hero_banner'] = $this->imageUploadService->replace(
                $request->file('hero_banner'),
                $store?->hero_banner,
                'store'
            );
        }

        if ($store) {
            $store->update($data);
        } else {
            StoreSetting::query()->create($data);
        }

        return redirect()
            ->route('admin.store-settings.edit')
            ->with('success', 'Profil dan konten toko berhasil diperbarui.');
    }
}
