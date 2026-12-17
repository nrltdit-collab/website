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
     * Settings hub: a card for every global group and every page group.
     */
    public function edit(): View
    {
        return view('dashboard.settings', [
            'schema' => Setting::schema(),
        ]);
    }

    /**
     * One focused form for a single settings group.
     */
    public function show(string $group): View
    {
        $schema = Setting::schema();

        abort_unless(isset($schema[$group]), 404);

        return view('dashboard.settings-group', [
            'schema' => $schema,
            'groupKey' => $group,
            'group' => $schema[$group],
        ]);
    }

    /**
     * Persist text settings plus optional logo uploads/removals.
     *
     * When the form carries a `group` field only that group's settings
     * are validated and saved; without it every setting is saved (used
     * by full-form posts).
     */
    public function update(Request $request): RedirectResponse
    {
        $schema = Setting::schema();
        $postedGroup = $request->input('group');
        $scoped = is_string($postedGroup) && $postedGroup !== '' && isset($schema[$postedGroup]);

        $fields = Setting::fields();

        if ($scoped) {
            $fields = array_filter($fields, fn (array $field) => ($field['group'] ?? null) === $postedGroup);
        }

        $rules = [];
        $imageKeys = [];

        foreach ($fields as $key => $field) {
            if ($field['type'] === 'image') {
                $imageKeys[] = $key;

                continue;
            }

            $fieldRules = [
                ($field['required'] ?? false) ? 'required' : 'nullable',
                'string',
            ];

            if ($field['type'] === 'editor') {
                // Rich HTML is capped on its plain-text length, not its markup.
                $max = $field['max'] ?? 500;

                $fieldRules[] = function (string $attribute, mixed $value, \Closure $fail) use ($max): void {
                    if (is_string($value) && mb_strlen(Setting::plainText($value)) > $max) {
                        $fail("The {$attribute} field may not be greater than {$max} characters.");
                    }
                };
            } else {
                $fieldRules[] = 'max:'.($field['max'] ?? 500);
            }

            if ($field['type'] === 'url') {
                $fieldRules[] = 'url';
            }

            if ($field['type'] === 'email') {
                $fieldRules[] = 'email';
            }

            $rules["settings.$key"] = $fieldRules;
        }

        foreach ($imageKeys as $key) {
            $rules["files.$key"] = ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'];
            $rules["remove.$key"] = ['sometimes', 'boolean'];
        }

        $validated = $request->validate($rules);

        foreach ($fields as $key => $field) {
            if ($field['type'] === 'image') {
                continue;
            }

            $value = $validated['settings'][$key] ?? null;
            $value = is_string($value) ? trim($value) : null;

            if ($value !== null && $field['type'] === 'editor') {
                $value = Setting::sanitizeHtml($value);
            }

            Setting::setValue($key, $value);
        }

        foreach ($imageKeys as $key) {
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

        $redirectTo = $scoped ? route('settings.group', $postedGroup) : route('settings.edit');

        return redirect()->to($redirectTo)->with('status', 'settings-updated');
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
