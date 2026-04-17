<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Repositories\StudentRepositoryInterface;

class StudentController extends Controller {
    protected $repo;
    public function __construct(StudentRepositoryInterface $repo) { $this->repo = $repo; } [cite: 87]

    public function index() { return response()->json($this->repo->all()); } [cite: 92]
    public function getSubjects($id) { return response()->json($this->repo->find($id)->subjects); } [cite: 94]
    public function register($id, $subjectId) { 
        $this->repo->registerSubject($id, $subjectId);
        return response()->json(['message' => 'Success']); 
    } [cite: 95]
}