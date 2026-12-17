<?php

namespace App\Http\Controllers;

use App\Models\FundingOption;
use App\Support\OptionForms;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FundingOptionController extends Controller
{
    /**
     * List every funding option.
     */
    public function index(): View
    {
        return view('dashboard.options.index', [
            'family' => 'funding-options',
            'title' => 'Funding Options',
            'items' => FundingOption::query()->orderBy('id')->get(),
        ]);
    }

    /**
     * Blank create form.
     */
    public function create(): View
    {
        return $this->form(new FundingOption);
    }

    /**
     * Persist a new funding option.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateOption($request);
        $option = FundingOption::query()->create($this->prepare($data));

        return redirect()->route('funding-options.edit', $option)->with('status', 'option-saved');
    }

    /**
     * Edit form.
     */
    public function edit(FundingOption $fundingOption): View
    {
        return $this->form($fundingOption);
    }

    /**
     * Persist edits.
     */
    public function update(Request $request, FundingOption $fundingOption): RedirectResponse
    {
        $data = $this->validateOption($request, $fundingOption->id);
        $fundingOption->update($this->prepare($data));

        return redirect()->route('funding-options.edit', $fundingOption)->with('status', 'option-saved');
    }

    /**
     * Delete a funding option.
     */
    public function destroy(FundingOption $fundingOption): RedirectResponse
    {
        $fundingOption->delete();

        return redirect()->route('funding-options.index')->with('status', 'option-deleted');
    }

    /**
     * Shared section-based form view.
     */
    protected function form(FundingOption $option): View
    {
        return view('dashboard.options.form', [
            'family' => 'funding-options',
            'title' => 'Funding Options',
            'sections' => OptionForms::funding(),
            'option' => $option,
            'isNew' => ! $option->exists,
        ]);
    }

    /**
     * Validate the flat `data[...]` form bag.
     *
     * @return array<string, mixed>
     */
    protected function validateOption(Request $request, ?int $ignoreId = null): array
    {
        $fields = OptionForms::fields(OptionForms::funding());

        $rules = [
            'data.name' => ['required', 'string', 'max:200'],
            'data.slug' => [
                'required', 'string', 'max:200', 'regex:/^[a-z0-9-]+$/',
                Rule::unique('funding_options', 'slug')->ignore($ignoreId),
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
        $content = [];

        foreach ($bag as $key => $value) {
            if (in_array($key, ['name', 'slug', 'meta_title', 'meta_desc'], true)) {
                continue;
            }
            $content[$key] = $value;
        }

        return [
            'slug' => $bag['slug'],
            'name' => $bag['name'],
            'meta_title' => $bag['meta_title'] ?? null,
            'meta_description' => $bag['meta_desc'] ?? null,
            'card' => [
                'icon' => $content['card_icon'] ?? null,
                'badge' => $content['card_badge'] ?? null,
                'title' => $content['card_title'] ?? null,
                'desc' => $content['card_desc'] ?? null,
                'b1' => $content['card_b1'] ?? null,
                'b2' => $content['card_b2'] ?? null,
                'b3' => $content['card_b3'] ?? null,
            ],
            'content' => array_diff_key($content, array_flip([
                'card_icon', 'card_badge', 'card_title', 'card_desc', 'card_b1', 'card_b2', 'card_b3',
            ])),
            'published' => (bool) ($data['published'] ?? false),
        ];
    }
}
