<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssignmentRequest;
use App\Models\Assignment;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class AssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('assignments.index');
    }

    public function getAssignments() {
        $assignments =Assignment::with([
            'subject',
            'teacher'
        ]);

        return DataTables::eloquent($assignments)
            ->addColumn('edit', function ($assignment) {
                return '<a href="' . route('assignments.edit', $assignment->id) . '" class="bg-blue-600 text-white px-3 py-2 rounded-lg">Edit</a>';
            })
            ->addColumn('delete', function ($assignment) {
                return '
                    <form action="' . route('assignments.destroy', $assignment->id) . '"
                        method="POST"
                        onsubmit="return confirm(\'Are you sure you want to delete this assignment?\')">

                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '

                        <button type="submit"
                            class="bg-red-600 text-white px-3 py-2 rounded-lg">
                            Delete
                        </button>
                    </form>
                ';
            })
            ->rawColumns(['edit', 'delete'])  
            ->toJson();
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subjects = Subject::pluck('name', 'id');
        $teachers = Teacher::pluck('name', 'id');

        return view('assignments.create',compact('subjects','teachers'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AssignmentRequest $request)
    {
        $assignments = Assignment::create($request->validated());

        return redirect()->route('assignments.index')->with('success','Assignment created successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $assignments = Assignment::with('subjects')->findOrFail($id);

        $subjects = Subject::pluck('name', 'id');
        $teachers = Teacher::pluck('name', 'id');

        return view('assignments.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AssignmentRequest $request, string $id)
    {
        $assignments = Assignment::findOrFail($id);
        $assignments->update($request->validated());
        
        $assignments->subjects()->sync($request->input('subject_ids,[]'));

        $assignments->teacher()->sync($request->input('teacher_ids',[]));

        return redirect()->route('assignments.index')->with('success','Assignment updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $assignments = Assignment::findOrFail($id);
        $assignments->subjects()->detach();
        $assignments->teachers()->detach();
        $assignments->delete();
        
        return redirect()->route('assignments.index')->with('success','Assignment deleted successfully!');
    }
}
