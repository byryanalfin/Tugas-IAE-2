<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    /**
     * [GET] List all students
     */
    public function index()
    {
        $students = Student::all();
        return response()->json([
            'success' => true,
            'message' => 'Daftar data mahasiswa',
            'data'    => $students
        ], 200);
    }

    /**
     * [POST] Create a student
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'  => 'required',
            'nim'   => 'required|unique:students',
            'major' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors()
            ], 422);
        }

        $student = Student::create($request->all());
        return response()->json([
            'success' => true,
            'message' => 'Mahasiswa berhasil ditambahkan',
            'data'    => $student
        ], 201);
    }

    /**
     * [GET] Get student by ID
     */
    public function show(string $id)
    {
        $student = Student::find($id);

        if ($student) {
            return response()->json([
                'success' => true,
                'message' => 'Detail mahasiswa ditemukan',
                'data'    => $student
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Mahasiswa tidak ditemukan'
        ], 404);
    }

    /**
     * [PUT/PATCH] Edit a student
     */
    public function update(Request $request, string $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan untuk diupdate'
            ], 404);
        }

        $student->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil diupdate',
            'data'    => $student
        ], 200);
    }

    /**
     * [DELETE] Delete a student
     */
    public function destroy(string $id)
    {
        $student = Student::find($id);

        if ($student) {
            $student->delete();
            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa berhasil dihapus'
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal menghapus, data tidak ditemukan'
        ], 404);
    }
}
