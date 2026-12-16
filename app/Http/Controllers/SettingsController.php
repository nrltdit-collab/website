<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Show the CMS settings screen.
     */
    public function edit(): View
    {
        return view('dashboard.settings', [
            'schema' => Setting::schema(),
        ]);
    }

    /**
     * Persist text settings plus optional logo uploads/removals.
     */
    public function update(Request $request): RedirectResponse
    {
        $rules = [];

        foreach (Setting::fields() as $key => $field) {
            if ($field['type'] === 'image') {
                continue;
            }

            $fieldRules = [
                ($field['required'] ?? false) ? 'required' : 'nullable',
                'string',
                'max:'.($field['max'] ?? 500),
            ];

            if ($field['type'] === 'url') {
                $fieldRules[] = 'url';
            }

            if ($field['type'] === 'email') {
                $fieldRules[] = 'email';
            }

            $rules["settings.$key"] = $fieldRules;
        }

        foreach (Setting::imageKeys() as $key) {
            $rules["files.$key"] = ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'];
            $rules["remove.$key"] = ['sometimes', 'boolean'];
        }

        $validated = $request->validate($rules);

        foreach (Setting::fields() as $key => $field) {
            if ($field['type'] === 'image') {
                continue;
            }

            $value = $validated['settings'][$key] ?? null;

            Setting::setValue($key, is_string($value) ? trim($value) : null);
        }

        foreach (Setting::imageKeys() as $key) {
            if (filled($validated['remove'][$key] ?? null)) {
                $this->deleteImage($key);
                Setting::setValue($key, null);

                continue;
            }

            $file = $request->file("files.$key");

            if ($file !== null && $file->isValid()) {
                $this->deleteImage($key);
                Setting::setValue($key, $file->store('logos', 'public'));
            }
        }

        return redirect()->route('settings.edit')->with('status', 'settings-updated');
    }

    /**
     * Delete the stored file for an image setting when one exists.
     */
    protected function deleteImage(string $key): void
    {
        $existing = Setting::value($key);

        if (is_string($existing) && $existing !== '') {
            Storage::disk('public')->delete($existing);
        }
    }
}
