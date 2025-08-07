<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $resume->full_name }} - Resume</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #fff;
        }
        
        .resume-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            background: #fff;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .name {
            font-size: 2.5rem;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 10px;
        }
        
        .contact-info {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .section {
            margin-bottom: 30px;
        }
        
        .section-title {
            font-size: 1.3rem;
            font-weight: bold;
            color: #1e40af;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 8px;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .summary {
            font-style: italic;
            color: #4b5563;
            line-height: 1.8;
            text-align: justify;
        }
        
        .experience-item {
            margin-bottom: 25px;
            padding-left: 20px;
            border-left: 3px solid #dbeafe;
        }
        
        .job-title {
            font-size: 1.1rem;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 5px;
        }
        
        .company-info {
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }
        
        .date-range {
            color: #9ca3af;
            font-size: 0.8rem;
            font-style: italic;
            margin-bottom: 10px;
        }
        
        .job-description {
            color: #374151;
            line-height: 1.7;
            white-space: pre-line;
        }
        
        .skills-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .skill-tag {
            background: #dbeafe;
            color: #1e40af;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .education-item {
            margin-bottom: 20px;
        }
        
        .degree {
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 5px;
        }
        
        .institution {
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .achievements {
            margin-top: 10px;
            padding-left: 20px;
        }
        
        .achievement-item {
            margin-bottom: 5px;
            color: #4b5563;
            font-size: 0.9rem;
        }
        
        @media print {
            .resume-container {
                box-shadow: none;
                padding: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .resume-container {
                padding: 20px;
            }
            
            .name {
                font-size: 2rem;
            }
            
            .contact-info {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="resume-container">
        <!-- Header -->
        <div class="header">
            <div class="name">{{ $resume->full_name }}</div>
            <div class="contact-info">
                @if($resume->email)
                    <div class="contact-item">
                        <span>📧</span>
                        <span>{{ $resume->email }}</span>
                    </div>
                @endif
                @if($resume->phone)
                    <div class="contact-item">
                        <span>📞</span>
                        <span>{{ $resume->phone }}</span>
                    </div>
                @endif
                @if($resume->address)
                    <div class="contact-item">
                        <span>📍</span>
                        <span>{{ $resume->address }}</span>
                    </div>
                @endif
                @if($resume->website)
                    <div class="contact-item">
                        <span>🌐</span>
                        <span>{{ $resume->website }}</span>
                    </div>
                @endif
                @if($resume->linkedin)
                    <div class="contact-item">
                        <span>💼</span>
                        <span>{{ $resume->linkedin }}</span>
                    </div>
                @endif
                @if($resume->github)
                    <div class="contact-item">
                        <span>💻</span>
                        <span>{{ $resume->github }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Professional Summary -->
        @if($resume->professional_summary)
            <div class="section">
                <div class="section-title">Professional Summary</div>
                <div class="summary">{{ $resume->professional_summary }}</div>
            </div>
        @endif

        <!-- Work Experience -->
        @if($resume->workExperiences->count() > 0)
            <div class="section">
                <div class="section-title">Work Experience</div>
                @foreach($resume->workExperiences as $experience)
                    <div class="experience-item">
                        <div class="job-title">{{ $experience->job_title }}</div>
                        <div class="company-info">
                            {{ $experience->company }}
                            @if($experience->location)
                                - {{ $experience->location }}
                            @endif
                        </div>
                        <div class="date-range">{{ $experience->date_range }}</div>
                        <div class="job-description">{{ $experience->description }}</div>
                        
                        @if($experience->achievements && count($experience->achievements) > 0)
                            <div class="achievements">
                                @foreach($experience->achievements as $achievement)
                                    <div class="achievement-item">• {{ $achievement }}</div>
                                @endforeach
                            </div>
                        @endif
                        
                        @if($experience->technologies && count($experience->technologies) > 0)
                            <div style="margin-top: 10px;">
                                <strong>Technologies:</strong> {{ implode(', ', $experience->technologies) }}
                            </div>
                        @endif
                        
                        @if($experience->team_size)
                            <div style="margin-top: 5px;">
                                <strong>Team Size:</strong> {{ $experience->team_size }} people
                            </div>
                        @endif
                        
                        @if($experience->budget_managed)
                            <div style="margin-top: 5px;">
                                <strong>Budget Managed:</strong> {{ $experience->formatted_budget }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Skills -->
        @if($resume->skills && count($resume->skills) > 0)
            <div class="section">
                <div class="section-title">Skills</div>
                <div class="skills-container">
                    @foreach($resume->skills as $skill)
                        @php
                            $skillName = is_array($skill) ? ($skill['name'] ?? '') : $skill;
                        @endphp
                        @if($skillName)
                            <span class="skill-tag">{{ $skillName }}</span>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Education -->
        @if($resume->education && count($resume->education) > 0)
            <div class="section">
                <div class="section-title">Education</div>
                @foreach($resume->education as $edu)
                    <div class="education-item">
                        <div class="degree">
                            {{ $edu['degree'] ?? '' }}
                            @if(isset($edu['field_of_study']) && $edu['field_of_study'])
                                in {{ $edu['field_of_study'] }}
                            @endif
                        </div>
                        <div class="institution">
                            {{ $edu['institution'] ?? '' }}
                            @if(isset($edu['start_date']) || isset($edu['end_date']))
                                • {{ $edu['start_date'] ?? '' }} - {{ $edu['end_date'] ?? '' }}
                            @endif
                        </div>
                        @if(isset($edu['gpa']) && $edu['gpa'])
                            <div style="color: #6b7280; font-size: 0.9rem; margin-top: 5px;">
                                GPA: {{ $edu['gpa'] }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Certifications -->
        @if($resume->certifications && count($resume->certifications) > 0)
            <div class="section">
                <div class="section-title">Certifications</div>
                @foreach($resume->certifications as $cert)
                    <div class="education-item">
                        <div class="degree">{{ $cert['name'] ?? '' }}</div>
                        <div class="institution">
                            {{ $cert['issuer'] ?? '' }}
                            @if(isset($cert['date']))
                                • {{ $cert['date'] }}
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Projects -->
        @if($resume->projects && count($resume->projects) > 0)
            <div class="section">
                <div class="section-title">Projects</div>
                @foreach($resume->projects as $project)
                    <div class="experience-item">
                        <div class="job-title">{{ $project['name'] ?? '' }}</div>
                        @if(isset($project['description']))
                            <div class="job-description">{{ $project['description'] }}</div>
                        @endif
                        @if(isset($project['technologies']) && is_array($project['technologies']))
                            <div style="margin-top: 10px;">
                                <strong>Technologies:</strong> {{ implode(', ', $project['technologies']) }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Languages -->
        @if($resume->languages && count($resume->languages) > 0)
            <div class="section">
                <div class="section-title">Languages</div>
                <div class="skills-container">
                    @foreach($resume->languages as $language)
                        @php
                            $langName = is_array($language) ? ($language['name'] ?? '') : $language;
                            $langLevel = is_array($language) ? ($language['level'] ?? '') : '';
                        @endphp
                        @if($langName)
                            <span class="skill-tag">
                                {{ $langName }}
                                @if($langLevel)
                                    ({{ $langLevel }})
                                @endif
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</body>
</html>
