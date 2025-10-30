<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Exam extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'date',
        'subject_id'
    ];
    public function subject(){
        return $this->belongsTo(Subject::class);
    }
}
