<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Major;
use App\Models\Subject;
use Illuminate\Http\Request;

class LatihanController extends Controller
{
    // Query 1: Semua mahasiswa beserta jurusan dan mata kuliahnya
    public function semuaMahasiswa()
    {
        $students = Student::with(['major', 'subjects'])->get();
        return view('latihan.semua_mahasiswa', compact('students'));
    }

    // Query 2: Jurusan yang memiliki mahasiswa terbanyak
    public function jurusanTerbanyak()
    {
        $majors = Major::withCount('students')
                    ->orderBy('students_count', 'desc')
                    ->get();
        return view('latihan.jurusan_terbanyak', compact('majors'));
    }

    // Query 3: Mata kuliah yang diambil mahasiswa tertentu
    public function mataKuliahMahasiswa($id)
    {
        $student = Student::with(['major', 'subjects'])->findOrFail($id);
        $students = Student::all();
        return view('latihan.matkul_mahasiswa', compact('student', 'students'));
    }

    // Query 4: Total SKS setiap mahasiswa
    public function totalSks()
    {
        $students = Student::with('subjects')->get();
        return view('latihan.total_sks', compact('students'));
    }
}