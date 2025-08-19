<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nis'         => 'required|string|max:50|unique:students,nis',
            'nama'        => 'required|string|max:100',
            'kelas'       => 'nullable|string|max:50',
            'disiplin'    => 'required|integer|min:0|max:100',
            'sikap'       => 'required|integer|min:0|max:100',
            'nilai_rapor' => 'required|integer|min:0|max:100',
        ]);
        Student::create($data);
        return redirect()->route('students.index')->with('ok','Data siswa ditambahkan.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'nis'         => 'required|string|max:50|unique:students,nis,'.$student->id,
            'nama'        => 'required|string|max:100',
            'kelas'       => 'nullable|string|max:50',
            'disiplin'    => 'required|integer|min:0|max:100',
            'sikap'       => 'required|integer|min:0|max:100',
            'nilai_rapor' => 'required|integer|min:0|max:100',
        ]);
        $student->update($data);
        return redirect()->route('students.index')->with('ok','Data siswa diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return back()->with('ok', 'Data siswa dihapus.');
    }
}
