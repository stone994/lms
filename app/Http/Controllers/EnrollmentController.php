<?php
namespace App\Http\Controllers;
use App\Http\Requests\EnrollmentRequest;
use App\Models\Program;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Enrollment;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    /**
     * Display all enrollments.
     */
    public function index()
    {
        return view('enrollments.index');
    }

    /**
     * Get enrollment data for Yajra DataTables.
     */
    public function getEnrollment()
    {
        $enrollments = Enrollment::with([
            'program',
            'student',
            'semester',
            'subjects'
        ]);

        return DataTables::eloquent($enrollments)

            ->addColumn('image', function ($enrollment) {
                return $enrollment->path
                    ? asset('storage/' . $enrollment->path)
                    : null;
            })

            ->addColumn('subject_names', function ($enrollment) {
                return $enrollment->subjects
                    ->pluck('name')
                    ->implode(', ');
            })

            ->addColumn('edit', function ($enrollment) {
                 return '<a href="' . route('enrollments.edit', $enrollment->id) . '" class="bg-blue-600 text-white px-3 py-2 rounded-lg">Edit</a>';
            })

            ->addColumn('delete', function ($enrollment) {
                return '
                    <form action="' . route('enrollments.destroy', $enrollment->id) . '"
                        method="POST"
                        onsubmit="return confirm(\'Are you sure you want to delete this enrollment?\')">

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
     * Show create enrollment form.
     */
   public function create()
{
    $programs = Program::all();
    $students = Student::all();
    $semesters = Semester::all();
    $subjects = Subject::all();

    return view('enrollments.create', compact(
        'programs',
        'students',
        'semesters',
        'subjects'
    ));
}

    /**
     * Store new enrollment.
     */
    public function store(EnrollmentRequest $request)
    {
        $enrollment = Enrollment::create($request->validated());

        $enrollment->subjects()->sync(
            $request->input('subject_ids', [])
        );

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment created successfully.');
    }

    /**
     * Display single enrollment.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show edit enrollment form.
     */
    public function edit(string $id)
    {
        $enrollment = Enrollment::with('subjects')->findOrFail($id);

        $programs = Program::all();
        $students = Student::all();
        $semesters = Semester::all();
        $subjects = Subject::all();

        return view('enrollments.edit', get_defined_vars());
    }

    /**
     * Update enrollment.
     */
    public function update(EnrollmentRequest $request, string $id)
    {
        $enrollment = Enrollment::findOrFail($id);

        $enrollment->update($request->validated());

        $enrollment->subjects()->sync(
            $request->input('subject_ids', [])
        );

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment updated successfully.');
    }

    /**
     * Delete enrollment.
     */
    public function destroy(string $id)
    {
        $enrollment = Enrollment::findOrFail($id);

        $enrollment->subjects()->detach();

        $enrollment->delete();

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment deleted successfully.');
    }
}
