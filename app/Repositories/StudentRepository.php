<?php
namespace App\Repositories;
use App\Models\Student;
use App\Models\Classroom;

class StudentRepository implements StudentRepositoryInterface {
    public function all() { return Student::with('classroom')->get(); } [cite: 81]
    public function find($id) { return Student::findOrFail($id); } [cite: 83]
    public function studentsByClass($className) { 
        return Student::whereHas('classroom', fn($q) => $q->where('class_name', $className))->get(); 
    } [cite: 84, 67]
    public function registerSubject($studentId, $subjectId) {
        return Student::findOrFail($studentId)->subjects()->attach($subjectId);
    } [cite: 85]
    public function getClassStats() { return Classroom::withCount('students')->get(); } [cite: 69]
}