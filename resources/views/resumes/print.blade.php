<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $resume->full_name }} - Resume</title>
    <style>
        @page {
            margin: 0.5in 0.5in;
            size: letter portrait; /* Or A4 */
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt; /* Standard resume size */
            color: #000;
            line-height: 1.3;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: left;
            text-transform: uppercase;
            font-size: 18pt;
            font-weight: bold;
            margin: 0 0 5px 0;
        }
        .contact-info {
            text-align: left;
            font-size: 10pt;
            margin-bottom: 15px;
        }
        .contact-info div {
            margin-bottom: 2px;
        }
        .contact-info span.label {
            font-weight: bold;
            margin-right: 5px;
        }
        .section-header {
            text-transform: uppercase;
            font-weight: bold;
            font-size: 11pt;
            border-bottom: 1px solid #000;
            margin-top: 15px;
            margin-bottom: 8px;
            padding-bottom: 2px;
        }
        .entry {
            margin-bottom: 8px;
        }
        .entry-header {
            /* clear fixes */
            overflow: hidden; 
            margin-bottom: 2px;
        }
        .company-name {
            float: left;
            font-weight: bold;
        }
        .location {
            float: right;
            font-style: italic; /* Common in classic */
        }
        .job-title {
            float: left;
            font-style: italic;
            clear: both; /* Ensure next line */
        }
        /* Alternative Layout: Company and Date on line 1, Role on line 2? 
           User reference: "Dates are right aligned on same line as company or job title." 
           Standard Classic: 
           Line 1: Company (Left) --- Date (Right) OR Location (Right)
           Line 2: Title (Left) --- Date (Right)
           Let's do:
           Line 1: CompanyName (Left) --- Location (Right)
           Line 2: JobTitle (Left) --- Date (Right)
        */
        .role-line {
            overflow: hidden;
            clear: both;
        }
        .role-title {
            float: left;
            font-weight: bold; /* or italic based on preference */
            font-style: italic;
        }
        .date {
            float: right;
        }
        
        ul {
            margin: 2px 0 5px 0;
            padding-left: 18px;
        }
        li {
            margin-bottom: 2px;
            text-align: justify;
        }
        
        /* Clearfix utility */
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        a {
            color: #000;
            text-decoration: none;
        }
        .the-name {
            text-align: center;
        }
        .resume-link {
            text-decoration: underline;
            color: #1673dfff;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <h1 class="the-name">{{ $resume->full_name }}</h1>
    
    <div class="contact-info">
        @if($resume->email)
            <div><span class="label">Email:</span> {{ $resume->email }}</div>
        @endif
        @if($resume->phone)
            <div><span class="label">Phone:</span> {{ $resume->phone }}</div>
        @endif
        @if($resume->linkedin)
            <div><span class="label">LinkedIn:</span> <a href="{{ $resume->linkedin }}" class="resume-link">{{ preg_replace('#^https?://#', '', $resume->linkedin) }}</a></div>
        @endif
        @if($resume->github)
            <div><span class="label">GitHub:</span> <a href="{{ $resume->github }}" class="resume-link">{{ preg_replace('#^https?://#', '', $resume->github) }}</a></div>
        @endif
        @if($resume->website)
            <div><span class="label">Portfolio:</span> <a href="{{ $resume->website }}" class="resume-link">{{ preg_replace('#^https?://#', '', $resume->website) }}</a></div>
        @endif

    </div>

    <!-- Summary -->
    @if($resume->professional_summary)
        <div class="section-header">Professional Summary</div>
        <div style="text-align: justify;">
            {{ $resume->professional_summary }}
        </div>
    @endif

    <!-- Skills (If specific section desired) -->
    @if($resume->skills->count() > 0)
        <div class="section-header">Technical Skills</div>
        <div>
            @php
                $categorized = $resume->skills->groupBy('category');
            @endphp
            @if($categorized->count() > 1 || $resume->skills->first()->category)
                @foreach($categorized as $category => $skills)
                    <div>
                        <span style="font-weight: bold;">{{ $category ?: 'Skills' }}:</span>
                        {{ $skills->pluck('name')->join(', ') }}
                    </div>
                @endforeach
            @else
                {{ $resume->skills->pluck('name')->join(', ') }}
            @endif
        </div>
    @endif

    <!-- Experience -->
    @if($resume->workExperiences->count() > 0)
        <div class="section-header">Experience</div>
        @foreach($resume->workExperiences as $work)
            <div class="entry">
                <div class="entry-header clearfix">
                    <span class="company-name">{{ $work->company }}</span>
                    <span class="location">{{ $work->location }}</span>
                </div>
                <div class="role-line clearfix">
                    <span class="role-title">{{ $work->job_title }}</span>
                    <span class="date">
                        {{ \Carbon\Carbon::parse($work->start_date)->format('M Y') }} – 
                        {{ $work->is_current ? 'Present' : \Carbon\Carbon::parse($work->end_date)->format('M Y') }}
                    </span>
                </div>
                @if($work->achievements && count($work->achievements) > 0)
                    <ul>
                        @foreach($work->achievements as $achievement)
                            <li>{{ $achievement }}</li>
                        @endforeach
                    </ul>
                @elseif($work->description)
                     <div style="margin-top:2px;">{{ $work->description }}</div>
                @endif
            </div>
        @endforeach
    @endif

    <!-- Education -->
    @if($resume->educations->count() > 0)
        <div class="section-header">Education</div>
        @foreach($resume->educations as $edu)
            <div class="entry">
                 <div class="entry-header clearfix">
                    <span class="company-name">{{ $edu->institution }}</span>
                    <span class="location">{{ $edu->location }}</span>
                </div>
                <div class="role-line clearfix">
                    <span class="role-title">{{ $edu->degree }} @if($edu->field_of_study) in {{ $edu->field_of_study }} @endif</span>
                    <span class="date">
                        {{ \Carbon\Carbon::parse($edu->start_date)->format('Y') }} – 
                        {{ $edu->is_current ? 'Present' : \Carbon\Carbon::parse($edu->end_date)->format('Y') }}
                    </span>
                </div>
                @if($edu->gpa)
                    <div style="font-size: 9pt;">GPA: {{ $edu->gpa }}</div>
                @endif
            </div>
        @endforeach
    @endif

    <!-- Certifications -->
    @if($resume->certifications->count() > 0)
        <div class="section-header">Certifications</div>
        @foreach($resume->certifications as $cert)
            <div class="entry">
                <div class="entry-header clearfix">
                    <span class="company-name">{{ $cert->name }}</span>
                    <span class="date">
                        {{ $cert->issuing_organization }} 
                        @if($cert->issue_date) • {{ \Carbon\Carbon::parse($cert->issue_date)->format('M Y') }} @endif
                    </span>
                </div>
            </div>
        @endforeach
    @endif

</body>
</html>
