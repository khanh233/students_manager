<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model {
    // Classroom hasMany Student [cite: 49]
    public function students() {
        return $this->hasMany(Student::class, 'class_id');
    }
}