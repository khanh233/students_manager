<?php
namespace App\Repositories;
interface StudentRepositoryInterface {
    public function all();
    public function find($id);
    public function studentsByClass($className);
    public function registerSubject($studentId, $subjectId);
    public function getClassStats();
}