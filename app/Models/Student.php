<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Student extends Model {
    public function classroom() { return $this->belongsTo(Classroom::class); } [cite: 59]
    public function subjects() { 
        return $this->belongsToMany(Subject::class)->withPivot(['score', 'registered_at']); 
    } [cite: 62]

    // Bài 5: Local Scope & Global Scope [cite: 72, 75]
    public function scopeActive($query) { return $query->whereHas('subjects'); }
    protected static function booted() {
        static::addGlobalScope('sortByName', function (Builder $builder) {
            $builder->orderBy('student_name', 'asc');
        });
    }
}