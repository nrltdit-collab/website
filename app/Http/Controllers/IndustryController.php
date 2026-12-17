<?php

namespace App\Http\Controllers;

use App\Models\Industry;
use App\Support\OptionForms;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class IndustryController extends Controller
{
    /**
     * List every industry.
     */
    public function index(): View
    {
        return view('dashboard.options.index', [
            'family' => 'industries',
            'title' => 'Industries',
            'items' => Industry::query()->orderBy('id')->get(),
        ]);
    }

    /**
     * Blank create form.
     */
    public function create(): View
    {
        return $this->form(new Industry);
    }

    /**
     * Persist a new industry.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateItem($request);
        $item = Industry::query()->create($this->prepare($data));

        return redirect()->route('industries.edit', $item)->with('status', 'option-saved');
    }

    /**
     * Edit form.
     */
    public function edit(Industry $industry): View
    {
        return $this->form($industry);
    }

    /**
     * Persist edits.
     */
    public function update(Request $request, Industry $industry): RedirectResponse
    {
        $data = $this->validateItem($request, $industry->id);
        $industry->update($this->prepare($data));

        return redirect()->route('industries.edit', $industry)->with('status', 'option-saved');
    }

    /**
     * Delete an industry.
     */
    public function destroy(Industry $industry): RedirectResponse
    {
        $industry->delete();

        return redirect()->route('industries.index')->with('status', 'option-deleted');
    }

    /**
     * Shared section-based form view.
     */
    protected function form(Industry $option): View
    {
        return view('dashboard.options.form', [
            'family' => 'industries',
            'title' => 'Industries',
            'sections' => OptionForms::industry(),
            'option' => $option,
            'isNew' => ! $option->exists,
        ]);
    }

    /**
     * Validate the flat `data[...]` form bag.
     *
     * @return array<string, mixed>
     */
    protected function validateItem(Request $request, ?int $ignoreId = null): array
    {
        $fields = OptionForms::fields(OptionForms::industry());

        $rules = [
            'data.name' => ['required', 'string', 'max:200'],
            'data.slug' => [
                'required', 'string', 'max:200', 'regex:/^[a-z0-9-]+$/',
                Rule::unique('industries', 'slug')->ignore($ignoreId),
            ],
            'data.meta_title' => ['nullable', 'string', 'max:250'],
            'data.meta_desc' => ['nullable', 'string', 'max:1000'],
            'published' => ['nullable', 'boolean'],
        ];

        foreach (array_keys($fields) as $key) {
            if (str_starts_with($key, 'meta_') || in_array($key, ['name', 'slug'], true)) {
                continue;
            }
            $max = str_starts_with($key, 'rel_') ? 200 : 4000;
            $rules['data.' . $key] = ['nullable', 'string', 'max:' . $max];
        }

        return $request->validate($rules);
    }

    /**
     * Split the flat bag into columns + content map.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function prepare(array $data): array
    {
        $bag = $data['data'] ?? [];
        $card = [];
        $content = [];

        foreach ($bag as $key => $value) {
            if (in_array($key, ['name', 'slug', 'meta_title', 'meta_desc'], true)) {
                continue;
            }
            if (str_starts_with($key, 'card_')) {
                $card[substr($key, 5)] = $value;
                continue;
            }
            $content[$key] = $value;
        }

        return [
            'slug' => $bag['slug'],
            'name' => $bag['name'],
            'meta_title' => $bag['meta_title'] ?? null,
            'meta_description' => $bag['meta_desc'] ?? null,
            'card' => $card ?: null,
            'content' => $content,
            'published' => (bool) ($data['published'] ?? false),
        ];
    }
}
