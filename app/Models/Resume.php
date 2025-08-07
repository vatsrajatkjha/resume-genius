<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'full_name',
        'email',
        'phone',
        'address',
        'website',
        'linkedin',
        'github',
        'summary',
        'education',
        'experience',
        'skills',
    ];

    protected $casts = [
        'education' => 'array',
        'experience' => 'array',
        'skills' => 'array',
    ];

    public function getPersonalInfoAttribute()
    {
        return [
            'fullName' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'website' => $this->website,
            'linkedin' => $this->linkedin,
            'github' => $this->github,
        ];
    }

    public function setPersonalInfoAttribute($value)
    {
        $this->full_name = $value['fullName'] ?? '';
        $this->email = $value['email'] ?? '';
        $this->phone = $value['phone'] ?? '';
        $this->address = $value['address'] ?? '';
        $this->website = $value['website'] ?? '';
        $this->linkedin = $value['linkedin'] ?? '';
        $this->github = $value['github'] ?? '';
    }
}
