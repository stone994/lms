<?php
namespace App\Http\Controllers;

use App\Http\Requests\AssignmentRequest;
use App\Models\Assignment;
use App\Models\Subject;
use App\Models\Teacher;
use Yajra\DataTables\Facades\DataTables;

class AssignmentController extends Controller
{
    public function index()
    {
        return view('assignments.index');
    }

    public function getAssignments()
    {
        $assignments = Assignment::with(['subject', 'teacher']);

        return DataTables::eloquent($assignments)

            ->addColumn('edit', function ($assignment) {
                return '<a href="' . route('assignments.edit', $assignment->id) . '"
                    class="bg-blue-600 text-white px-3 py-2 rounded-lg">
                    Edit
                </a>';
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

    public function create()
    {
        $subjects = Subject::pluck('name', 'id');
        $teachers = Teacher::pluck('name', 'id');

        return view('assignments.create', compact('subjects', 'teachers'));
    }

    public function store(AssignmentRequest $request)
    {
        Assignment::create($request->validated());

        return redirect()
            ->route('assignments.index')
            ->with('success', 'Assignment created successfully!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $assignments = Assignment::with(['subject', 'teacher'])
            ->findOrFail($id);

        $subjects = Subject::pluck('name', 'id');
        $teachers = Teacher::pluck('name', 'id');

        return view('assignments.edit', compact(
            'assignments',
            'subjects',
            'teachers'
        ));
    }

    public function update(AssignmentRequest $request, string $id)
    {
        $assignment = Assignment::findOrFail($id);

        $assignment->update($request->validated());

        return redirect()
            ->route('assignments.index')
            ->with('success', 'Assignment updated successfully!');
    }

    public function destroy(string $id)
    {
        $assignment = Assignment::findOrFail($id);

        $assignment->delete();

        return redirect()
            ->route('assignments.index')
            ->with('success', 'Assignment deleted successfully!');
    }
}
