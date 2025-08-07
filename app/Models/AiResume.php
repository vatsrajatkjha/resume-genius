<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AiResume extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'full_name', 
        'email', 
        'phone', 
        'address',
        'website',
        'linkedin',
        'github',
        'professional_summary',
        'target_role',
        'experience_level',
        'template',
        'skills',
        'education',
        'certifications',
        'projects',
        'languages',
        'pdf_path'
    ];

    protected $casts = [
        'skills' => 'array',
        'education' => 'array',
        'certifications' => 'array',
        'projects' => 'array',
        'languages' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function workExperiences()
    {
        return $this->hasMany(WorkExperience::class);
    }

    /**
     * Get the formatted experience level for display
     */
    public function getFormattedExperienceLevelAttribute()
    {
        return ucfirst($this->experience_level ?? 'Entry');
    }

    /**
     * Get the formatted target role for display
     */
    public function getFormattedTargetRoleAttribute()
    {
        return $this->target_role ?? 'Professional';
    }

    /**
     * Check if resume has been generated as PDF
     */
    public function hasPdfGenerated()
    {
        return !empty($this->pdf_path) && file_exists(public_path($this->pdf_path));
    }

    /**
     * Get the PDF download URL
     */
    public function getPdfUrlAttribute()
    {
        return $this->hasPdfGenerated() ? asset($this->pdf_path) : null;
    }
}
