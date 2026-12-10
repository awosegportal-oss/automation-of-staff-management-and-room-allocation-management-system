<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccommodationCategoryRequest;
use App\Http\Requests\UpdateAccommodationCategoryRequest;
use App\Models\AccommodationCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccommodationCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'categories' => AccommodationCategory::latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(StoreAccommodationCategoryRequest $request): RedirectResponse
    {
        AccommodationCategory::create($request->validated());

        return redirect()->route('admin.categories.index')->with('status', 'Category created successfully.');
    }

    public function edit(AccommodationCategory $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(UpdateAccommodationCategoryRequest $request, $id): RedirectResponse
    {
        $category = AccommodationCategory::findOrFail($id);
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')->with('status', 'Category updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        $category = AccommodationCategory::findOrFail($id);

        if ($category->houses()->exists()) {
            return back()->withErrors(['name' => 'Cannot delete a category that has houses.']);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Category deleted successfully.');
    }
}
