<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index', [
            'categories' => Category::expense()->orderBy('id')->get(),
            'settings' => Setting::pluck('setting_value', 'setting_key'),
        ]);
    }

    public function update(Request $r)
    {
        $d = $r->validate(['app_name' => ['required', 'string', 'max:40']]);
        Setting::put('app_name', $d['app_name']);
        Setting::put('reduce_motion', $r->boolean('reduce_motion') ? '1' : '0');

        return back()->with('status', 'Pengaturan disimpan.');
    }

    public function storeCategory(Request $r)
    {
        $d = $r->validate(['name' => ['required', 'string', 'max:60', Rule::unique('categories', 'name')->where('type', 'EXPENSE')]]);
        Category::create(['type' => 'EXPENSE', 'name' => $d['name']]);

        return back()->with('status', 'Kategori ditambahkan.');
    }

    public function toggleCategory(Category $category)
    {
        $category->update(['is_active' => ! $category->is_active]);

        return back();
    }
}
