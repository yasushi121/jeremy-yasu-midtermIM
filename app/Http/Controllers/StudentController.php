<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('middle_name', 'like', "%$search%");
            });
        }

        if ($request->has('course')) {
            $query->where('course', $request->course);
        }

        if ($request->has('year_level')) {
            $query->where('year_level', $request->year_level);
        }

        return response()->json($query->get(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'middle_name'   => 'nullable|string|max:255',
            'email'         => 'required|email|unique:students,email',
            'phone_number'  => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender'        => 'nullable|in:Male,Female,Other',
            'course'        => 'nullable|string|max:255',
            'year_level'    => 'nullable|string|max:50',
            'address'       => 'nullable|string',
        ]);

        return response()->json(Student::create($validated), 201);
    }

    public function show(string $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        return response()->json($student, 200);
    }

    public function update(Request $request, string $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }

        $validated = $request->validate([
            'first_name'    => 'sometimes|string|max:255',
            'last_name'     => 'sometimes|string|max:255',
            'middle_name'   => 'nullable|string|max:255',
            'email'         => ['sometimes', 'email', Rule::unique('students')->ignore($student->id)],
            'phone_number'  => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender'        => 'nullable|in:Male,Female,Other',
            'course'        => 'nullable|string|max:255',
            'year_level'    => 'nullable|string|max:50',
            'address'       => 'nullable|string',
        ]);

        $student->update($validated);
        return response()->json($student, 200);
    }

    public function destroy(string $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }
        $student->delete();
        return response()->json(['message' => 'Student deleted successfully'], 200);
    }
}