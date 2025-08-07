<?php

namespace App\Http\Controllers;

use App\Models\Resume;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ResumeController extends Controller
{
    /**
     * Display the main resume builder page.
     */
    public function index(): View
    {
        return view('resume.index');
    }

    /**
     * Store a newly created resume.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->all();

        // If coming from the JS app, map personalInfo fields
        if (isset($data['personalInfo'])) {
            $data = array_merge($data, $data['personalInfo']);
            unset($data['personalInfo']);
        }

        $validated = $request->merge($data)->validate([
            'title' => 'nullable|string|max:255',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'github' => 'nullable|url|max:255',
            'summary' => 'nullable|string',
            'education' => 'nullable|array',
            'experience' => 'nullable|array',
            'skills' => 'nullable|array',
        ]);

        $resume = Resume::create($validated);

        return response()->json([
            'success' => true,
            'resume' => $resume,
            'message' => 'Resume saved successfully!'
        ]);
    }

    /**
     * Display the specified resume.
     */
    public function show(Resume $resume): JsonResponse
    {
        return response()->json([
            'success' => true,
            'resume' => $resume
        ]);
    }

    /**
     * Update the specified resume.
     */
    public function update(Request $request, Resume $resume): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'github' => 'nullable|url|max:255',
            'summary' => 'nullable|string',
            'education' => 'nullable|array',
            'experience' => 'nullable|array',
            'skills' => 'nullable|array',
        ]);

        $resume->update($validated);

        return response()->json([
            'success' => true,
            'resume' => $resume,
            'message' => 'Resume updated successfully!'
        ]);
    }

    /**
     * Generate LaTeX content from resume data.
     */
    public function generateLatex(Request $request): JsonResponse
    {
        $resumeData = $request->validate([
            'personalInfo' => 'required|array',
            'education' => 'nullable|array',
            'experience' => 'nullable|array',
            'skills' => 'nullable|array',
            'summary' => 'nullable|string',
        ]);

        $latexContent = $this->generateLatexFromResume($resumeData);

        return response()->json([
            'success' => true,
            'latex' => $latexContent
        ]);
    }

    /**
     * Export resume to Overleaf.
     */
    public function exportToOverleaf(Request $request): JsonResponse
    {
        $resumeData = $request->validate([
            'personalInfo' => 'required|array',
            'education' => 'nullable|array',
            'experience' => 'nullable|array',
            'skills' => 'nullable|array',
            'summary' => 'nullable|string',
        ]);

        $latexContent = $this->generateLatexFromResume($resumeData);
        // Do NOT urlencode or add plus signs. Just use the raw LaTeX string.
        $encodedContent = $latexContent;

        return response()->json([
            'success' => true,
            'overleaf_url' => 'https://www.overleaf.com/docs',
            'encoded_content' => $encodedContent,
            'message' => 'Ready to export to Overleaf!'
        ]);
    }

    /**
     * Generate LaTeX content from resume data using RenderCV style.
     */
    private function generateLatexFromResume(array $resumeData): string
    {
        $personalInfo = $resumeData['personalInfo'];
        $education = $resumeData['education'] ?? [];
        $experience = $resumeData['experience'] ?? [];
        $skills = $resumeData['skills'] ?? [];
        $summary = $resumeData['summary'] ?? '';

        $fullName = $personalInfo['fullName'] ?? 'Your Name';
        $email = $personalInfo['email'] ?? 'your.email@example.com';
        $phone = $personalInfo['phone'] ?? 'Your Phone';
        $address = $personalInfo['address'] ?? 'Your Location';
        $website = $personalInfo['website'] ?? '';
        $linkedin = $personalInfo['linkedin'] ?? '';
        $github = $personalInfo['github'] ?? '';

        $latex = $this->getLatexPreamble($fullName);
        
        // Header section
        $latex .= "\\begin{document}\n";
        $latex .= "    \\newcommand{\\AND}{\\unskip\n";
        $latex .= "        \\cleaders\\copy\\ANDbox\\hskip\\wd\\ANDbox\n";
        $latex .= "        \\ignorespaces\n";
        $latex .= "    }\n";
        $latex .= "    \\newsavebox\\ANDbox\n";
        $latex .= "    \\sbox\\ANDbox{\$|\$}\n\n";

        $latex .= "    \\begin{header}\n";
        $latex .= "        \\fontsize{25 pt}{25 pt}\\selectfont " . $this->escapeLatex($fullName) . "\n\n";
        $latex .= "        \\vspace{5 pt}\n\n";
        $latex .= "        \\normalsize\n";
        
        // Contact information with dynamic linking
        $contactItems = [];
        if (!empty($address)) {
            $contactItems[] = "\\mbox{" . $this->escapeLatex($address) . "}";
        }
        if (!empty($email)) {
            $contactItems[] = "\\mbox{\\hrefWithoutArrow{mailto:" . $email . "}{" . $this->escapeLatex($email) . "}}";
        }
        if (!empty($phone)) {
            $contactItems[] = "\\mbox{\\hrefWithoutArrow{tel:" . str_replace(' ', '-', $phone) . "}{" . $this->escapeLatex($phone) . "}}";
        }
        if (!empty($website)) {
            $websiteClean = str_replace(['http://', 'https://'], '', $website);
            $contactItems[] = "\\mbox{\\hrefWithoutArrow{" . $website . "}{" . $this->escapeLatex($websiteClean) . "}}";
        }
        if (!empty($linkedin)) {
            $linkedinClean = str_replace(['http://', 'https://'], '', $linkedin);
            $contactItems[] = "\\mbox{\\hrefWithoutArrow{" . $linkedin . "}{" . $this->escapeLatex($linkedinClean) . "}}";
        }
        if (!empty($github)) {
            $githubClean = str_replace(['http://', 'https://'], '', $github);
            $contactItems[] = "\\mbox{\\hrefWithoutArrow{" . $github . "}{" . $this->escapeLatex($githubClean) . "}}";
        }

        $latex .= "        " . implode("%\n        \\kern 5.0 pt%\n        \\AND%\n        \\kern 5.0 pt%\n        ", $contactItems) . "%\n";
        $latex .= "    \\end{header}\n\n";
        $latex .= "    \\vspace{5 pt - 0.3 cm}\n\n";

        // Summary section
        if (!empty($summary)) {
            $latex .= "    \\section{Summary}\n\n";
            $latex .= "        \\begin{onecolentry}\n";
            $latex .= "            " . $this->escapeLatex($summary) . "\n";
            $latex .= "        \\end{onecolentry}\n\n";
        }

        // Education section
        if (!empty($education)) {
            $latex .= "    \\section{Education}\n\n";
            
            foreach ($education as $index => $edu) {
                if ($index > 0) {
                    $latex .= "        \\vspace{0.2 cm}\n\n";
                }

                $dateRange = '';
                if (!empty($edu['startDate']) || !empty($edu['endDate'])) {
                    $startDate = $edu['startDate'] ?? '';
                    $endDate = $edu['endDate'] ?? '';
                    $dateRange = $this->escapeLatex($startDate) . (!empty($startDate) && !empty($endDate) ? ' – ' : '') . $this->escapeLatex($endDate);
                }

                $institutionDegree = '';
                if (!empty($edu['institution'])) {
                    $institutionDegree .= "\\textbf{" . $this->escapeLatex($edu['institution']) . "}";
                }
                if (!empty($edu['degree'])) {
                    $institutionDegree .= (!empty($institutionDegree) ? ', ' : '') . $this->escapeLatex($edu['degree']);
                }
                if (!empty($edu['fieldOfStudy'])) {
                    $institutionDegree .= (!empty($institutionDegree) ? ' in ' : '') . $this->escapeLatex($edu['fieldOfStudy']);
                }

                $latex .= "        \\begin{twocolentry}{\n";
                $latex .= "            " . $dateRange . "\n";
                $latex .= "        }\n";
                $latex .= "            " . $institutionDegree . "\\end{twocolentry}\n\n";

                // Add highlights if available
                $highlights = [];
                if (!empty($edu['gpa'])) {
                    $highlights[] = "GPA: " . $this->escapeLatex($edu['gpa']);
                }
                if (!empty($edu['achievements']) && is_array($edu['achievements'])) {
                    $highlights = array_merge($highlights, $edu['achievements']);
                }

                if (!empty($highlights)) {
                    $latex .= "        \\vspace{0.10 cm}\n";
                    $latex .= "        \\begin{onecolentry}\n";
                    $latex .= "            \\begin{highlights}\n";
                    foreach ($highlights as $highlight) {
                        $latex .= "                \\item " . $this->escapeLatex($highlight) . "\n";
                    }
                    $latex .= "            \\end{highlights}\n";
                    $latex .= "        \\end{onecolentry}\n";
                }
            }
            $latex .= "\n";
        }

        // Experience section
        if (!empty($experience)) {
            $latex .= "    \\section{Experience}\n\n";
            
            foreach ($experience as $index => $exp) {
                if ($index > 0) {
                    $latex .= "        \\vspace{0.2 cm}\n\n";
                }

                $dateRange = '';
                if (!empty($exp['startDate'])) {
                    $endDate = (!empty($exp['current']) && $exp['current']) ? 'Present' : ($exp['endDate'] ?? '');
                    $dateRange = $this->escapeLatex($exp['startDate']) . (!empty($endDate) ? ' – ' : '') . $this->escapeLatex($endDate);
                }

                $positionCompany = '';
                if (!empty($exp['position'])) {
                    $positionCompany .= "\\textbf{" . $this->escapeLatex($exp['position']) . "}";
                }
                if (!empty($exp['company'])) {
                    $positionCompany .= (!empty($positionCompany) ? ', ' : '') . $this->escapeLatex($exp['company']);
                }
                if (!empty($exp['location'])) {
                    $positionCompany .= (!empty($positionCompany) ? ' -- ' : '') . $this->escapeLatex($exp['location']);
                }

                $latex .= "        \\begin{twocolentry}{\n";
                $latex .= "            " . $dateRange . "\n";
                $latex .= "        }\n";
                $latex .= "            " . $positionCompany . "\\end{twocolentry}\n\n";

                // Add job descriptions
                if (!empty($exp['description']) && is_array($exp['description'])) {
                    $latex .= "        \\vspace{0.10 cm}\n";
                    $latex .= "        \\begin{onecolentry}\n";
                    $latex .= "            \\begin{highlights}\n";
                    foreach ($exp['description'] as $desc) {
                        $latex .= "                \\item " . $this->escapeLatex($desc) . "\n";
                    }
                    $latex .= "            \\end{highlights}\n";
                    $latex .= "        \\end{onecolentry}\n";
                }
            }
            $latex .= "\n";
        }

        // Skills section
        if (!empty($skills)) {
            $latex .= "    \\section{Skills}\n\n";
            
            // Group skills by category
            $categories = [];
            foreach ($skills as $skill) {
                $category = $skill['category'] ?? 'General';
                if (!isset($categories[$category])) {
                    $categories[$category] = [];
                }
                $categories[$category][] = $skill['name'] ?? '';
            }

            $categoryIndex = 0;
            foreach ($categories as $category => $skillNames) {
                if ($categoryIndex > 0) {
                    $latex .= "        \\vspace{0.2 cm}\n\n";
                }
                
                $latex .= "        \\begin{onecolentry}\n";
                $latex .= "            \\textbf{" . $this->escapeLatex(ucfirst($category)) . ":} " . implode(', ', array_map([$this, 'escapeLatex'], array_filter($skillNames))) . "\n";
                $latex .= "        \\end{onecolentry}\n";
                
                $categoryIndex++;
            }
            $latex .= "\n";
        }

        $latex .= "\\end{document}";

        return $latex;
    }

    /**
     * Get the LaTeX preamble with all necessary packages and styling.
     */
    private function getLatexPreamble(string $fullName): string
    {
        return "\\documentclass[10pt, letterpaper]{article}

% Packages:
\\usepackage[
    ignoreheadfoot, % set margins without considering header and footer
    top=2 cm, % seperation between body and page edge from the top
    bottom=2 cm, % seperation between body and page edge from the bottom
    left=2 cm, % seperation between body and page edge from the left
    right=2 cm, % seperation between body and page edge from the right
    footskip=1.0 cm, % seperation between body and footer
    % showframe % for debugging 
]{geometry} % for adjusting page geometry
\\usepackage{titlesec} % for customizing section titles
\\usepackage{tabularx} % for making tables with fixed width columns
\\usepackage{array} % tabularx requires this
\\usepackage[dvipsnames]{xcolor} % for coloring text
\\definecolor{primaryColor}{RGB}{0, 0, 0} % define primary color
\\usepackage{enumitem} % for customizing lists
\\usepackage{fontawesome5} % for using icons
\\usepackage{amsmath} % for math
\\usepackage[
    pdftitle={" . $this->escapeLatex($fullName) . "'s CV},
    pdfauthor={" . $this->escapeLatex($fullName) . "},
    pdfcreator={LaTeX with Professional Resume Builder},
    colorlinks=true,
    urlcolor=primaryColor
]{hyperref} % for links, metadata and bookmarks
\\usepackage[pscoord]{eso-pic} % for floating text on the page
\\usepackage{calc} % for calculating lengths
\\usepackage{bookmark} % for bookmarks
\\usepackage{lastpage} % for getting the total number of pages
\\usepackage{changepage} % for one column entries (adjustwidth environment)
\\usepackage{paracol} % for two and three column entries
\\usepackage{ifthen} % for conditional statements
\\usepackage{needspace} % for avoiding page brake right after the section title
\\usepackage{iftex} % check if engine is pdflatex, xetex or luatex

% Ensure that generate pdf is machine readable/ATS parsable:
\\ifPDFTeX
    \\input{glyphtounicode}
    \\pdfgentounicode=1
    \\usepackage[T1]{fontenc}
    \\usepackage[utf8]{inputenc}
    \\usepackage{lmodern}
\\fi

\\usepackage{charter}

% Some settings:
\\raggedright
\\AtBeginEnvironment{adjustwidth}{\\partopsep0pt} % remove space before adjustwidth environment
\\pagestyle{empty} % no header or footer
\\setcounter{secnumdepth}{0} % no section numbering
\\setlength{\\parindent}{0pt} % no indentation
\\setlength{\\topskip}{0pt} % no top skip
\\setlength{\\columnsep}{0.15cm} % set column seperation
\\pagenumbering{gobble} % no page numbering

\\titleformat{\\section}{\\needspace{4\\baselineskip}\\bfseries\\large}{}{0pt}{}[\\vspace{1pt}\\titlerule]

\\titlespacing{\\section}{
    % left space:
    -1pt
}{
    % top space:
    0.3 cm
}{
    % bottom space:
    0.2 cm
} % section title spacing

\\renewcommand\\labelitemi{\$\\vcenter{\\hbox{\\small\$\\bullet\$}}\$} % custom bullet points
\\newenvironment{highlights}{
    \\begin{itemize}[
        topsep=0.10 cm,
        parsep=0.10 cm,
        partopsep=0pt,
        itemsep=0pt,
        leftmargin=0 cm + 10pt
    ]
}{
    \\end{itemize}
} % new environment for highlights

\\newenvironment{highlightsforbulletentries}{
    \\begin{itemize}[
        topsep=0.10 cm,
        parsep=0.10 cm,
        partopsep=0pt,
        itemsep=0pt,
        leftmargin=10pt
    ]
}{
    \\end{itemize}
} % new environment for highlights for bullet entries

\\newenvironment{onecolentry}{
    \\begin{adjustwidth}{
        0 cm + 0.00001 cm
    }{
        0 cm + 0.00001 cm
    }
}{
    \\end{adjustwidth}
} % new environment for one column entries

\\newenvironment{twocolentry}[2][]{
    \\onecolentry
    \\def\\secondColumn{#2}
    \\setcolumnwidth{\\fill, 4.5 cm}
    \\begin{paracol}{2}
}{
    \\switchcolumn \\raggedleft \\secondColumn
    \\end{paracol}
    \\endonecolentry
} % new environment for two column entries

\\newenvironment{threecolentry}[3][]{
    \\onecolentry
    \\def\\thirdColumn{#3}
    \\setcolumnwidth{, \\fill, 4.5 cm}
    \\begin{paracol}{3}
    {\\raggedright #2} \\switchcolumn
}{
    \\switchcolumn \\raggedleft \\thirdColumn
    \\end{paracol}
    \\endonecolentry
} % new environment for three column entries

\\newenvironment{header}{
    \\setlength{\\topsep}{0pt}\\par\\kern\\topsep\\centering\\linespread{1.5}
}{
    \\par\\kern\\topsep
} % new environment for the header

\\newcommand{\\placelastupdatedtext}{% \\placetextbox{<horizontal pos>}{<vertical pos>}{<stuff>}
  \\AddToShipoutPictureFG*{% Add <stuff> to current page foreground
    \\put(
        \\LenToUnit{\\paperwidth-2 cm-0 cm+0.05cm},
        \\LenToUnit{\\paperheight-1.0 cm}
    ){\\vtop{{\\null}\\makebox[0pt][c]{
        \\small\\color{gray}\\textit{Last updated in " . date('F Y') . "}\\hspace{\\widthof{Last updated in " . date('F Y') . "}}
    }}}%
  }%
}%

% save the original href command in a new command:
\\let\\hrefWithoutArrow\\href

% new command for external links:

";
    }

    /**
     * Escape LaTeX special characters.
     */
    private function escapeLatex(string $text): string
    {
        if (empty($text)) return '';
        
        return str_replace(
            ['\\', '{', '}', '$', '%', '&', '#', '^', '_', '~', "\n"],
            ['\\textbackslash{}', '\\{', '\\}', '\\$', '\\%', '\\&', '\\#', '\\^{}', '\\_', '\\~{}', ' '],
            trim($text)
        );
    }
}