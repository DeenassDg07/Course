<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuizResultAnswer extends Model
{
    public $timestamps = false;

    protected $fillable = ['quiz_result_id', 'question_id', 'answer_id', 'is_correct'];

    protected $casts = ['is_correct' => 'boolean'];

    public function result(): BelongsTo
    {
        return $this->belongsTo(QuizResult::class, 'quiz_result_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(QuizQuestion::class);
    }

    public function answer(): BelongsTo
    {
        return $this->belongsTo(QuizAnswer::class);
    }
}
