<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Subject;
use App\Http\Requests\ProgramRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\DataTables\Facades\DataTables;
class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('programs.index');
    }
    public function getPrograms(){
        $programs = Program::query();

        return Datatables::eloquent($programs)
         ->addColumn('edit', function ($programs) {
                 return '<a href="' . route('programs.edit', $programs->id) . '" class="bg-blue-600 text-white px-3 py-2 rounded-lg">Edit</a>';
            })
            ->addColumn('delete', function ($programs) {
                 return '
                    <form action="' . route('programs.destroy', $programs->id) . '"
                        method="POST"
                        onsubmit="return confirm(\'Are you sure you want to delete this program?\')">

                        ' . csrf_field() . '
                        ' . method_field('DELETE') . '

                        <button type="submit"
                            class="bg-red-600 text-white px-3 py-2 rounded-lg">
                            Delete
                        </button>
                    </form>
                ';
            })
            ->addColumn('print', function ($programs) {
                return route('programs.print', $programs->id);
            })
                        ->rawColumns(['edit', 'delete'])  
            ->toJson();
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        $subjects = Subject::all();
        return view('programs.create', compact('subjects'));
    }
    
      public function printPdf($id)
    {
        $program = Program::findOrFail($id);

        $pdf = Pdf::loadView('programs.print', compact('program'));

        return $pdf->stream('program-' . $program->id . '.pdf');
    }


    /*
     * Store a newly created resource in storage.
     */
public function store(ProgramRequest $request)
{
    $program = Program::create($request->validated());

    $program->subjects()->sync(
        $request->input('subject_ids', [])
    );

    return redirect()
        ->route('programs.index')
        ->with('status', 'Program created successfully.');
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
        $program = Program::findOrFail($id);
        $subjects = Subject::all(); 
        
        return view('programs.edit', compact('program', 'subjects'));
    }
    /**
     * Update the specified resource in storage.
     */

    public function update(ProgramRequest $request, string $id)
    {
        $program = Program::findOrFail($id);

        $program->update($request->validated());
        
        $program->subjects()->sync($request->input('subject_ids', []));

        return redirect()->route('programs.index')->with('success', 'Program updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
     public function destroy(string $id)
    {
        $program = Program::findOrFail($id);
        $program->delete();

        return redirect()->route('programs.index')->with('success', 'program deleted successfully.');
    }
}
