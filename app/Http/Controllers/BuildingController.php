<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuildingController extends Controller
{
    private function authorizeAdmin(): void
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Unauthorized. Only Campus Administrators can manage campus buildings.');
        }
    }

    public function index()
    {
        $this->authorizeAdmin();
        $buildings = Building::withCount('rooms')->orderBy('name')->get();
        $deletedBuildings = Building::onlyTrashed()->latest('deleted_at')->get();
        return view('buildings.index', compact('buildings', 'deletedBuildings'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('buildings.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'name' => 'required|string|max:120|unique:buildings,name',
            'code' => 'required|string|max:20|unique:buildings,code',
            'floors' => 'required|integer|min:1|max:20',
            'description' => 'nullable|string|max:500',
        ]);

        Building::create($validated);

        return redirect()->route('buildings.index')
            ->with('success', "Campus building '{$validated['name']}' added successfully!");
    }

    public function edit(Building $building)
    {
        $this->authorizeAdmin();
        return view('buildings.edit', compact('building'));
    }

    public function update(Request $request, Building $building)
    {
        $this->authorizeAdmin();
        $validated = $request->validate([
            'name' => 'required|string|max:120|unique:buildings,name,' . $building->id,
            'code' => 'required|string|max:20|unique:buildings,code,' . $building->id,
            'floors' => 'required|integer|min:1|max:20',
            'description' => 'nullable|string|max:500',
        ]);

        $building->update($validated);

        return redirect()->route('buildings.index')
            ->with('success', "Building '{$building->name}' updated successfully!");
    }

    public function destroy(Building $building)
    {
        $this->authorizeAdmin();
        if ($building->rooms()->count() > 0) {
            return back()->with('error', "Cannot delete '{$building->name}' because it still has assigned rooms.");
        }

        $name = $building->name;
        $building->delete();

        return redirect()->route('buildings.index')
            ->with('success', "Building '{$name}' moved to Archived / Deleted Buildings.");
    }

    public function restore($id)
    {
        $this->authorizeAdmin();
        $building = Building::onlyTrashed()->findOrFail($id);
        $building->restore();

        return redirect()->route('buildings.index')
            ->with('success', "♻️ Building '{$building->name}' has been retrieved and restored!");
    }
}