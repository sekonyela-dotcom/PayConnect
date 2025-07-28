<?php

namespace App\Http\Controllers;

use App\Models\Roles;
use Illuminate\Http\Request;

class RolesController extends Controller
{
    // Create role
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:500'
        ]);

        Roles::create($request->only('name', 'description'));

        return redirect()->route('roles.view')->with('success', 'Role added successfully!');
    }
    public function showAll() {
        $roles = Roles::all();
        return view('roles', compact('roles'));
    }

    // Edit form
    public function edit($id)
    {
        $role = Roles::findOrFail($id);
        return view('edit-role', compact('role'));
    }

    // Update role
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:500',
        ]);

        $role = Roles::findOrFail($id);
        $role->update($request->only('name', 'description'));

        return redirect()->route('roles.view')->with('success', 'Role updated successfully.');
    }

    // Delete role
    public function destroy($id)
    {
        $role = Roles::findOrFail($id);
        $role->delete();

        return redirect()->route('roles.view')->with('success', 'Role deleted successfully.');
    }


    public function search(Request $request)
    {
        $search = $request->input('search');

        // Use LIKE query to match any role names that contain the search string
        $roles = Roles::where('name', 'LIKE', '%' . $search . '%')
                    ->orderBy('name')
                    ->get(['id', 'name']); // Only get necessary fields

        return response()->json($roles);
    }

}


