<?php

namespace App\Http\Controllers\OrgAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Organization;
use App\Services\ImageService;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    protected ImageService $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function edit()
    {
        $organization = Organization::findOrFail(session('admin_organization_id'));
        return view('admin.settings.edit', compact('organization'));
    }

    public function update(Request $request)
    {
        $organization = Organization::findOrFail(session('admin_organization_id'));

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:organizations,name,' . $organization->id,
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:5120',
            'emails' => 'nullable|array',
            'emails.*.email' => 'nullable|email',
            'emails.*.description' => 'nullable|string|max:255',
            'phones' => 'nullable|array',
            'phones.*.phone' => 'nullable|string|max:20',
            'phones.*.description' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Nama organisasi harus diisi.',
            'name.unique' => 'Nama organisasi sudah digunakan.',
            'logo.image' => 'Logo harus berupa file gambar.',
            'logo.max' => 'Ukuran logo maksimal 5MB.',
        ]);

        if ($request->hasFile('logo')) {
            $this->imageService->deleteOldLogo($organization->logo);
            $organization->logo = $this->imageService->handleLogoUpload($request->file('logo'));
        }

        // Filter out empty entries
        $emails = collect($validated['emails'] ?? [])->filter(fn($e) => !empty($e['email']))->values()->all();
        $phones = collect($validated['phones'] ?? [])->filter(fn($p) => !empty($p['phone']))->values()->all();

        $organization->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'email' => $emails ?: null,
            'phone' => $phones ?: null,
            'logo' => $organization->logo,
        ]);

        ActivityLog::log('update_settings', "Memperbarui pengaturan organisasi: {$organization->name}", $organization->id);

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Pengaturan organisasi berhasil diperbarui.');
    }
}
