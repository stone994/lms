<?php
namespace App\Http\Controllers;

use App\Http\Requests\AttendanceRequest;
use App\Models\Attendance;
use App\Models\Enrollment;
use App\Models\Subject;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AttendenceController extends Controller
{
    public function index()
    {
        return view('attendances.index');
    }

    public function getData()
    {
        $attendances = Attendance::with([
            'enrollment.student',
            'subject'
        ]);
        return DataTables::eloquent($attendances)

            ->addColumn('enrollment_name', function ($attendance) {
                return $attendance->enrollment->student->name ?? 'N/A';
            })

            ->addColumn('subject_names', function ($attendance) {
                return $attendance->subject->name ?? 'N/A';
            })
->rawColumns(['edit', 'delete']) 
            ->toJson()
            ->make(true);
    }

    
    public function create()
    {
        $subjects = Subject::all();

        $enrollments = Enrollment::with('student')->get();

        return view('attendances.create', compact(
            'enrollments',
            'subjects'
        ));
    }

    
    public function store(AttendanceRequest $request)
    {
        $data = $request->validated();

        foreach ($data['subject_ids'] as $subjectId) {

            Attendance::create([
                'enrollment_id' => $data['enrollment_id'],
                'subject_id' => $subjectId,
                'date' => $data['date'],
                'status' => $data['status'],
            ]);
        }

        return redirect()
            ->route('attendances.index')
            ->with('success', 'Attendance created successfully.');
    }

    public function destroy(string $id)
    {
      
    }
}
