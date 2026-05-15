<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    /**
     * Display admin staff list
     */
    public function staff()
    {
        $staff = Staff::latest()->get();
        return view('projects.staff', compact('staff'));
    }

    /**
     * Store new staff
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'role'  => 'required|string|max:255',
            'bio'   => 'required|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // upload image to storage/app/public/staff
        $path = $request->file('image')->store('staff', 'public');

        Staff::create([
            'name'  => $request->name,
            'role'  => $request->role,
            'bio'   => $request->bio,
            'image' => $path,
        ]);

        return redirect()->route('projects.staff')->with('success', 'Staff added successfully.');
    }

    /**
     * Delete staff
     */
    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);

        // delete image file
        if ($staff->image && Storage::disk('public')->exists($staff->image)) {
            Storage::disk('public')->delete($staff->image);
        }

        $staff->delete();

        return redirect()->route('projects.staff')->with('success', 'Staff deleted successfully.');
    }

    /**
     * Public About page
     */
    public function about()
    {
        $staff = Staff::latest()->get();
        return view('about', compact('staff'));
    }
}
