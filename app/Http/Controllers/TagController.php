<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Repositories\SettingThemeRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    public function store(Request $request)
    {
        $this->authorizeAction('criar');
        $request->merge(['slug' => $this->makeSlug($request)]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:tags,slug'],
            'active' => ['nullable', 'boolean'],
            'sorting' => ['nullable', 'integer'],
        ]);

        $validated['active'] = $request->boolean('active');
        $validated['sorting'] = $validated['sorting'] ?? 0;
        Tag::create($validated);

        return $this->redirectToTags()->with('success', __('dashboard.response_item_create'));
    }

    public function update(Request $request, Tag $tag)
    {
        $this->authorizeAction('editar');
        $request->merge(['slug' => $this->makeSlug($request)]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('tags', 'slug')->ignore($tag->id),
            ],
            'active' => ['nullable', 'boolean'],
            'sorting' => ['nullable', 'integer'],
        ]);

        $validated['active'] = $request->boolean('active');
        $validated['sorting'] = $validated['sorting'] ?? 0;
        $tag->update($validated);

        return $this->redirectToTags()->with('success', __('dashboard.response_item_update'));
    }

    public function destroy(Tag $tag)
    {
        $this->authorizeAction('remover');
        $tag->delete();

        return $this->redirectToTags()->with('success', __('dashboard.response_item_delete'));
    }

    private function redirectToTags()
    {
        return redirect()->route('admin.dashboard.realEstate.index', ['tab' => 'tags']);
    }

    private function makeSlug(Request $request): string
    {
        $slug = $request->input('slug');
        $name = $request->input('name');
        $source = is_string($slug) && $slug !== ''
            ? $slug
            : (is_string($name) ? $name : '');

        return Str::slug($source);
    }

    private function authorizeAction(string $action): void
    {
        $settingTheme = (new SettingThemeRepository)->settingTheme();

        abort_unless(
            checkPermission('realEstates', 'imoveis.'.$action, $settingTheme) === true,
            403
        );
    }
}
