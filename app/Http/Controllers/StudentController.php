<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();

        return response()->json([
            'message' => 'Success',
            'data' => $students
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:students',
            'email' => 'required|email|unique:students',
            'jurusan' => 'required',
        ]);

        $student = Student::create($validated);

        return response()->json([
            'message' => 'Student created',
            'data' => $student
        ], 201);
    }

    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Success',
            'data' => $student
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Not found'
            ], 404);
        }

        $validated = $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:students,nim,' . $id,
            'email' => 'required|email|unique:students,email,' . $id,
            'jurusan' => 'required',
        ]);

        $student->update($validated);

        return response()->json([
            'message' => 'Updated',
            'data' => $student
        ], 200);
    }

    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Not found'
            ], 404);
        }

        $student->delete();

        return response()->json([
            'message' => 'Deleted'
        ], 200);
    }
}