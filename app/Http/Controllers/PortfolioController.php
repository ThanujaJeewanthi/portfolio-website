<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $data = [
            'name' => 'Thanuja Jeewanthi',
            'title' => 'Cloud Engineer Intern',
            'tagline' => 'Aspiring Cloud Engineer | Full-Stack Developer | AWS Enthusiast',
            'location' => 'Balangoda, Sri Lanka',
            'email' => 'thanujajeewanthi@outlook.com',
            'phone' => '+94 76 2929 812',
            'github' => 'https://github.com/ThanujaJeewanthi/',
            'linkedin' => 'https://www.linkedin.com/in/thanuja-jeewanthi-6ba71a266/',
            'summary' => 'Computer Engineering undergraduate with hands-on experience in full-stack web development and deployment. Passionate about cloud technologies and currently expanding skills toward AWS certifications to pursue future roles in cloud engineering and software development.',
            'skills' => [
                'Programming Languages' => ['Java', 'Python', 'C++', 'JavaScript', 'PHP', 'HTML', 'CSS'],
                'Cloud & DevOps' => ['AWS', 'cPanel Deployment', 'Git', 'GitHub'],
                'Frameworks' => ['Laravel', 'React.js', 'Node.js', 'Bootstrap'],
                'Databases' => ['MySQL', 'MongoDB'],
                'Tools' => ['Jira', 'Figma', 'Jupyter Notebook'],
            ],
            'projects' => [
                [
                    'title' => 'Enterprise Multi-Company Task Management System',
                    'period' => 'Apr 2025 - Aug 2025',
                    'company' => 'ADD Solutions (PVT) Ltd',
                    'description' => 'Developed a comprehensive task management platform for multi-company operations with role-based access control and workflow automation. The system streamlines job creation, approval processes, task assignment, and resource management.',
                    'highlights' => [
                        'Multi-stage approval process with dynamic item quantity adjustments',
                        'Task extension requests with automated timeline updates',
                        'Job copying with complete task/item replication',
                        'Real-time status tracking and interactive timeline visualization',
                        'Role-specific dashboards with analytics',
                        'Reduced manual coordination overhead by 60%'
                    ],
                    'tech' => ['Laravel', 'PHP', 'MySQL', 'MVC', 'RBAC', 'Middleware'],
                    'github' => 'https://github.com/ThanujaJeewanthi/task_manger_2'
                ],
                [
                    'title' => 'Max Auto Car Service Station Website',
                    'period' => 'Feb 2025 - Aug 2025',
                    'company' => 'ADD Solutions (PVT) Ltd',
                    'description' => 'Designed and built a secure, responsive website for a real client with comprehensive admin panel. Implemented custom MVC architecture using pure PHP and MySQL.',
                    'highlights' => [
                        'Database schema design with normalized tables and referential integrity',
                        'Custom MVC architecture without framework assistance',
                        'Multi-layer security with prepared statements and CSRF protection',
                        'Responsive design for mobile, tablet, and desktop',
                        'Intuitive admin panel for non-technical users',
                        'Deployed at https://maxauto.addsolutions.biz/'
                    ],
                    'tech' => ['PHP', 'MySQL', 'Bootstrap', 'JavaScript', 'CSS Grid', 'cPanel'],
                    'github' => 'https://github.com/ThanujaJeewanthi/maxAuto_Laravel'
                ],
                [
                    'title' => 'University Exam Hall Booking System',
                    'period' => '2024',
                    'company' => 'University of Jaffna',
                    'description' => 'Developed the frontend of an exam hall booking system using React, creating responsive and user-friendly interfaces in a collaborative team environment.',
                    'highlights' => [
                        'Responsive UI with React components',
                        'User-friendly interface design',
                        'Team collaboration as dedicated frontend engineer'
                    ],
                    'tech' => ['React.js', 'JavaScript', 'HTML', 'CSS', 'C#', 'MySQL'],
                    'github' => null
                ],
                [
                    'title' => 'Impact of Air Pollution on Gene Expression',
                    'period' => 'Ongoing',
                    'company' => 'Final Year Research Project',
                    'description' => 'Developed predictive models to analyze air pollution\'s effects on gene expression related to respiratory health using machine learning.',
                    'highlights' => [
                        'Feature selection and classification algorithms',
                        'Data analysis and visualization',
                        'Predictive modeling for health impacts'
                    ],
                    'tech' => ['Python', 'Pandas', 'Scikit-learn', 'NumPy', 'Matplotlib', 'Seaborn'],
                    'github' => null
                ]
            ],
            'certifications' => [
                'React: Creating and Hosting a Full-Stack Site',
                'edX Verified Certificate for Python Basics for Data Science',
                'edX Verified Certificate for AI for Everyone: Master the Basics',
                'Career Essentials in Software Development by Microsoft and LinkedIn',
                'AWS Cloud Practitioner Essentials'
            ],
            'achievements' => [
                [
                    'title' => 'ACES Coders V11.0',
                    'description' => '12 hours Programming Competition 2023',
                    'rank' => 'All Island Rank: 22'
                ],
                [
                    'title' => 'IEEE Xtreme v17.0',
                    'description' => '24 hours Programming Competition 2023',
                    'rank' => null
                ]
            ]
        ];

        return view('home', $data);
    }
}
