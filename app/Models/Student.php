<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Student extends Model
{
    use hasfactory;
    protected $fillable = ['name', 'birthdate','gender','classroom_id', 'teacher_id', 'image'];
    public function classroom(){
        return $this->belongsTo(Classroom::class);
    }
    public function teacher()
{
    return $this->belongsTo(Teacher::class);
}
}
