<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Section;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SectionSettingRequest;
use App\Models\SectionSetting;

class SectionSettingController extends Controller
{
    public function edit()
    {
        $settings = collect(Section::cases())
            ->mapWithKeys(fn (Section $s) => [$s->value => SectionSetting::forSection($s)]);

        return view('admin.sections.edit', compact('settings'));
    }

    public function update(SectionSettingRequest $request)
    {
        foreach (Section::cases() as $section) {
            SectionSetting::forSection($section)->update($request->validated()[$section->value]);
        }

        return back()->with('status', 'Score settings saved.');
    }
}