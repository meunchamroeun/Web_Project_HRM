<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Position;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PositionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $positions = Position::with('department')->orderBy('position_id', 'DESC')->paginate(10);

        return view('backend.settings.positions.index', compact('positions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::orderBy('department_name', 'ASC')->get();

        return view('backend.settings.positions.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'position_title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'level' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,department_id',
            'is_managerial' => 'boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'position_title' => $validated['position_title'],
            'description' => $validated['description'] ?? null,
            'level' => $validated['level'] ?? null,
            'department_id' => $validated['department_id'],
            'is_managerial' => $validated['is_managerial'] ?? false,
        ];

        // Handle photo upload
        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            try {
                $file = $request->file('photo');
                $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());

                // Create directory if it doesn't exist
                $uploadPath = public_path('uploads/positions');
                if (!File::exists($uploadPath)) {
                    File::makeDirectory($uploadPath, 0755, true);
                }

                $file->move($uploadPath, $filename);
                $data['photo'] = $filename;
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to upload photo: ' . $e->getMessage());
            }
        }

        Position::create($data);

        session()->flash('toast_success', 'Position created successfully!');

        return redirect()->route('positions.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Position $position)
    {
        $position->load('department');

        return view('backend.settings.positions.view', compact('position'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Position $position)
    {
        $departments = Department::orderBy('department_name', 'ASC')->get();

        return view('backend.settings.positions.edit', compact('position', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Position $position)
    {
        $validated = $request->validate([
            'position_title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'level' => 'nullable|string|max:50',
            'department_id' => 'required|exists:departments,department_id',
            'is_managerial' => 'boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'position_title' => $validated['position_title'],
            'description' => $validated['description'] ?? null,
            'level' => $validated['level'] ?? null,
            'department_id' => $validated['department_id'],
            'is_managerial' => $validated['is_managerial'] ?? false,
        ];

        // Handle photo upload
        if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            try {
                // Delete old photo if exists
                $uploadPath = public_path('uploads/positions');
                if ($position->photo && File::exists($uploadPath . '/' . $position->photo)) {
                    File::delete($uploadPath . '/' . $position->photo);
                }

                $file = $request->file('photo');
                $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());

                // Create directory if it doesn't exist
                if (!File::exists($uploadPath)) {
                    File::makeDirectory($uploadPath, 0755, true);
                }

                $file->move($uploadPath, $filename);
                $data['photo'] = $filename;
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to upload photo: ' . $e->getMessage());
            }
        }

        $position->update($data);

        session()->flash('toast_success', 'Position updated successfully!');

        return redirect()->route('positions.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Position $position)
    {
        // Delete photo if exists
        $uploadPath = public_path('uploads/positions');
        if ($position->photo && File::exists($uploadPath . '/' . $position->photo)) {
            File::delete($uploadPath . '/' . $position->photo);
        }

        $position->delete();

        session()->flash('toast_success', 'Position deleted successfully!');

        return redirect()->route('positions.index');
    }
}
