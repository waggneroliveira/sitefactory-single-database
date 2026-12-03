<?php

namespace App\Http\Controllers;

use App\Models\DirectionSection;
use Illuminate\Http\Request;

class DirectionSectionController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
        ]);

        $directionSection = DirectionSection::query()->firstOrNew();
        $isNew = !$directionSection->exists;
        $directionSection->fill($data)->save();

        $message = $isNew
            ? __('dashboard.response_item_create')
            : __('dashboard.response_item_update');

        return redirect()->back()->with('success', $message);
    }

    public function update(Request $request, DirectionSection $directionSection)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
        ]);

        $directionSection->fill($data)->save();

        return redirect()->back()->with(
            'success',
            __('dashboard.response_item_update')
        );
    }
}
