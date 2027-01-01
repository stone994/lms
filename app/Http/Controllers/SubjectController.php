<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubjectProgram;
use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Subject;
use Yajra\DataTables\Facades\DataTables;
class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    return view('subjects.index');
}
    public function getSubjects(){
        
        $subjects = Subject::query();
        return DataTables::eloquent($subjects)
        ->addcolumn('edit',function($subjects){
              return '<a href="' . route('subjects.edit', $subjects->id) . '" class="bg-blue-600 text-white px-3 py-2 rounded-lg">Edit</a>';
        })
        ->addColumn('delete',function($subjects){
            return '
                    <form action="' . route('subjects.destroy', $subjects->id) . '"
                        method="POST"
                        onsubmit="return confirm(\'Are you sure you want to delete this subject?\')">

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
        return view('subjects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SubjectProgram $request)
    {
        Subject::create($request->validated());
        return redirect()->route('subjects.index')->with('success','program created successfully');


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $subject = Subject::findOrFail($id);
        return view('subjects.show', compact('subject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(string $id)
{
    $subject = Subject::findOrFail($id); 

    return view('subjects.edit', compact('subject'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(SubjectProgram $request, string $id)
    {
        
           $subject = Subject::findOrFail($id);
          $subject->update($request->validated());
          return redirect()->route('subjects.index')->with('success','program created successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subject = Subject::findOrFail($id);
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully.');
    }
}
