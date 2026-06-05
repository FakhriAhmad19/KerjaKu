<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceReview extends Model
{
    protected $fillable = [
        'employee_id',
        'reviewer_id',
        'period',
        'kpi_score',
        'notes'
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function getGradeAttribute(): string
    {
        $score = $this->kpi_score;
        if ($score >= 90) return 'A (Sangat Baik)';
        if ($score >= 80) return 'B (Baik)';
        if ($score >= 70) return 'C (Cukup)';
        if ($score >= 60) return 'D (Kurang)';
        return 'E (Buruk)';
    }

    public function getGradeBadgeClassAttribute(): string
    {
        $score = $this->kpi_score;
        if ($score >= 90) return 'bg-emerald-100 text-emerald-800';
        if ($score >= 80) return 'bg-blue-100 text-blue-800';
        if ($score >= 70) return 'bg-amber-100 text-amber-800';
        if ($score >= 60) return 'bg-orange-100 text-orange-800';
        return 'bg-rose-100 text-rose-800';
    }
}
