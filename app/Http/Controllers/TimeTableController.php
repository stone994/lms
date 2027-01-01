<?php
namespace App\Http\Controllers;
use App\Models\Timetable;
use App\Models\TeacherSubjectAllocation;
use Illuminate\Http\Request;
use App\Http\Requests\RequestTime;
use Yajra\DataTables\Facades\DataTables;

class TimetableController extends Controller
{
    public function index()
    {
            $timetables = Timetable::with([
        'allocation.teacher',
        'allocation.subject',
        'allocation.semester'
    ])->get();

    return view('timetables.index', compact('timetables'));
    }

    public function GetTimetable(){
        $timetable = Timetable::with([
            'allocation.teacher',
            'allocation.subject',
            'allocation.semester'
        ])->select('timetables.*');

        return DataTables::eloquent($timetable)
        ->addColumn('teacher', function ($timetable) {
            return $timetable->allocation->teacher->name ?? 'N/A';
        })

->addColumn('edit', function ($timetable) {
                 return '<a href="' . route('timetables.edit', $timetable->id) . '" class="bg-blue-600 text-white px-3 py-2 rounded-lg">Edit</a>';
            })

            ->addColumn('delete', function ($timetable) {
                return '
                    <form action="' . route('timetables.destroy', $timetable->id) . '"
                        method="POST"
                        onsubmit="return confirm(\'Are you sure you want to delete this timetable?\')">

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
            ->toJson()
                    ->make(true);

    }
    public function create()
    {
        $allocations = TeacherSubjectAllocation::with('teacher')->get();

        return view('timetables.create', compact('allocations'));
    }

    public function store(RequestTime $request)
    {
        $data = $request->validated();

        Timetable::create($data);

        return redirect()
            ->route('timetables.index')
            ->with('success', 'Timetable created successfully!');
    }

    public function show(Timetable $timetable)
    {
        return view('timetables.show', compact('timetable'));
    }

    public function edit(Timetable $timetable)
    {
        $allocations = TeacherSubjectAllocation::with('teacher')->get();

        return view('timetables.edit', compact(
            'timetable',
            'allocations'
        ));
    }

    public function update(RequestTime $request, Timetable $timetable)
    {
        $timetable->update($request->validated());

        return redirect()
            ->route('timetables.index')
            ->with('success', 'Timetable updated successfully!');
    }

    public function destroy(Timetable $timetable)
    {
        $timetable->delete();

        return redirect()
            ->route('timetables.index')
            ->with('success', 'Timetable deleted successfully!');
    }
}
