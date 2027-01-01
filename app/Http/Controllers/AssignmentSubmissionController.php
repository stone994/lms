<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmissionRequest;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
class AssignmentSubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     return view('submissions.index');   
    }

   public function getsubmissions()
{
    $submissions = AssignmentSubmission::with(['assignment', 'student']);

    return DataTables::eloquent($submissions)

        ->editColumn('file_path', function ($submission) {
            return $submission->file_path
                ? asset('storage/' . $submission->file_path)
                : '';
        })

        ->addColumn('edit', function ($submission) {
            return '<a href="' . route('submissions.edit', $submission->id) . '" class="bg-blue-600 text-white px-3 py-2 rounded-lg">Edit</a>';
        })

        ->addColumn('delete', function ($submission) {
            return '
                    <form action="' . route('submissions.destroy', $submission->id) . '"
                        method="POST"
                        onsubmit="return confirm(\'Are you sure you want to delete this submission?\')">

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
        $students=Student::all();
        $assignments=Assignment::all();
        return view('submissions.create',compact('assignments','students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SubmissionRequest $request)
    {
        $data = $request->validated();

        unset($data['file_path']);

        if ($request->hasFile('file_path')) {

            $data['file_path'] = $request->file('file_path')
                ->store('submissions', 'public');
        }

        AssignmentSubmission::create($data);

        return redirect()
        ->route('submissions.index')
        ->with('success','submission created successfully');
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
        $submission = AssignmentSubmission::with('students','assignment')->findOrFail($id);
$students=Student::all();
        $assignments=Assignment::all();
        return view('submissions.edit',get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SubmissionRequest $request, string $id)
    {
         $submission = AssignmentSubmission::findOrFail($id);
       $data = $request->validated();

        // Remove uploaded file from normal update data.
        unset($data['file_path']);

        // Check whether a new file was uploaded.
        if ($request->hasFile('file_path')) {

            // Delete previous file.
            if ($submission->file_path) {
                Storage::disk('public')
                    ->delete($submission->file_path);
            }

            // Store new file.
            $data['file_path'] = $request->file('file_path')
                ->store('submissions', 'public');
                        $submission->update($data);

        return redirect()
        ->route('submissions.index')
        ->with('success','submission updated successfully');
    }}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $submissions = AssignmentSubmission::findOrFail($id);
       // Delete uploaded file.
        if ($submissions->file_path) {

            Storage::disk('public')
                ->delete($submissions->file_path);
        }

        // Delete database record.
        $submissions->delete();
         return redirect()->route('submissions.index')->with('success','submissions deleted successfully');
    }
}
