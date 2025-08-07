<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkExperience extends Model
{
    use HasFactory;

    protected $fillable = [
        'ai_resume_id', 
        'job_title', 
        'company', 
        'location',
        'start_date',
        'end_date',
        'is_current',
        'description',
        'achievements',
        'technologies',
        'team_size',
        'budget_managed'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean',
        'achievements' => 'array',
        'technologies' => 'array',
        'budget_managed' => 'decimal:2',
    ];

    public function aiResume()
    {
        return $this->belongsTo(AiResume::class);
    }

    /**
     * Get formatted date range
     */
    public function getDateRangeAttribute()
    {
        $start = $this->start_date->format('M Y');
        $end = $this->is_current ? 'Present' : ($this->end_date ? $this->end_date->format('M Y') : '');
        
        return $end ? "$start - $end" : $start;
    }

    /**
     * Get duration in years and months
     */
    public function getDurationAttribute()
    {
        $endDate = $this->is_current ? now() : $this->end_date;
        if (!$endDate) return '';
        
        $diff = $this->start_date->diff($endDate);
        $years = $diff->y;
        $months = $diff->m;
        
        if ($years > 0 && $months > 0) {
            return "$years year" . ($years > 1 ? 's' : '') . " $months month" . ($months > 1 ? 's' : '');
        } elseif ($years > 0) {
            return "$years year" . ($years > 1 ? 's' : '');
        } else {
            return "$months month" . ($months > 1 ? 's' : '');
        }
    }

    /**
     * Get formatted budget if available
     */
    public function getFormattedBudgetAttribute()
    {
        if (!$this->budget_managed) return null;
        
        if ($this->budget_managed >= 1000000) {
            return '$' . number_format($this->budget_managed / 1000000, 1) . 'M';
        } elseif ($this->budget_managed >= 1000) {
            return '$' . number_format($this->budget_managed / 1000, 1) . 'K';
        } else {
            return '$' . number_format($this->budget_managed);
        }
    }
}
