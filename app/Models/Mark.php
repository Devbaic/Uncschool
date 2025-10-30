<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Mark extends Model
{
    use HasFactory;
    protected $table='marks';
    protected $fillable=['student_id','exam_id','marks_obtained'];
  public function students()
{
    return $this->belongsTo(User::class, 'student_id')
                ->where('role_id', '3');
}


// And for exam:
    public function exams() {
    return $this->belongsTo(Exam::class, 'exam_id'); // explicit foreign key
}

}
