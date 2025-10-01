@extends('layouts.app')

@section('title', 'Thanuja Jeewanthi - Cloud Engineer Intern')

@push('styles')
<style>
    /* Hero Section */
    .hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
    }

    .hero-content h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, #fff 0%, #0ea5e9 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-content .tagline {
        font-size: 1.5rem;
        color: var(--gray-light);
        margin-bottom: 2rem;
    }

    .hero-content .description {
        max-width: 700px;
        margin: 0 0 2rem;
        color: var(--gray-light);
        font-size: 1.1rem;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* About Section */
    .about-section {
        padding: 4rem 0;
    }

    .about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        align-items: center;
    }

    .about-content h3 {
        font-size: 1.5rem;
        color: var(--primary);
        margin-bottom: 1rem;
    }

    .about-content p {
        color: var(--gray-light);
        margin-bottom: 1.5rem;
    }

    .education-card {
        background: rgba(30, 41, 59, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1rem;
    }

    .education-card h4 {
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .education-card p {
        color: var(--gray-light);
        margin: 0.25rem 0;
    }

    /* Projects Section */
    .projects-section {
        padding: 4rem 0;
    }

    .projects-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
    }

    .project-card {
        background: rgba(30, 41, 59, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 2rem;
        transition: all 0.3s;
    }

    .project-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary);
        box-shadow: 0 20px 40px rgba(14, 165, 233, 0.2);
    }

    .project-header {
        margin-bottom: 1rem;
    }

    .project-header h3 {
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
        color: var(--white);
    }

    .project-meta {
        display: flex;
        justify-content: space-between;
        color: var(--gray);
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }

    .project-description {
        color: var(--gray-light);
        margin-bottom: 1rem;
    }

    .project-highlights {
        margin-bottom: 1rem;
    }

    .project-highlights ul {
        list-style: none;
        padding: 0;
    }

    .project-highlights li {
        color: var(--gray-light);
        padding: 0.5rem 0;
        padding-left: 1.5rem;
        position: relative;
    }

    .project-highlights li::before {
        content: '▹';
        position: absolute;
        left: 0;
        color: var(--primary);
        font-weight: bold;
    }

    .tech-stack {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .tech-tag {
        background: rgba(14, 165, 233, 0.2);
        color: var(--primary);
        padding: 0.25rem 0.75rem;
        border-radius: 12px;
        font-size: 0.85rem;
        border: 1px solid rgba(14, 165, 233, 0.3);
    }

    .project-links {
        display: flex;
        gap: 1rem;
    }

    .project-links a {
        color: var(--primary);
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s;
    }

    .project-links a:hover {
        color: var(--white);
    }

    /* Skills Section */
    .skills-section {
        padding: 4rem 0;
    }

    .skills-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .skill-category {
        background: rgba(30, 41, 59, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
    }

    .skill-category h3 {
        color: var(--primary);
        margin-bottom: 1rem;
        font-size: 1.2rem;
    }

    .skill-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .skill-tag {
        background: rgba(99, 102, 241, 0.2);
        color: var(--secondary);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        border: 1px solid rgba(99, 102, 241, 0.3);
    }

    /* Certifications Section */
    .certifications-section {
        padding: 4rem 0;
    }

    .certifications-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .cert-card {
        background: rgba(30, 41, 59, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .cert-icon {
        font-size: 2rem;
        color: var(--primary);
    }

    .cert-info h4 {
        color: var(--white);
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }

    /* Achievements Section */
    .achievements-section {
        padding: 4rem 0;
    }

    .achievements-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .achievement-card {
        background: rgba(30, 41, 59, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
    }

    .achievement-icon {
        font-size: 3rem;
        color: var(--primary);
        margin-bottom: 1rem;
    }

    .achievement-card h3 {
        color: var(--white);
        margin-bottom: 0.5rem;
    }

    .achievement-card p {
        color: var(--gray-light);
        margin-bottom: 0.5rem;
    }

    .achievement-rank {
        background: var(--gradient-2);
        color: var(--white);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        display: inline-block;
        font-weight: 600;
        margin-top: 0.5rem;
    }

    /* Contact Section */
    .contact-section {
        padding: 4rem 0;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(265px, 1fr));
        gap: 2rem;
    }

    .contact-card {
        background: rgba(30, 41, 59, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s;
    }

    .contact-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary);
    }

    .contact-icon {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 1rem;
    }

    .contact-card h3 {
        color: var(--white);
        margin-bottom: 0.5rem;
    }

    .contact-card a {
        color: var(--gray-light);
        text-decoration: none;
        transition: color 0.3s;
    }

    .contact-card a:hover {
        color: var(--primary);
    }

    @media (max-width: 768px) {
        .hero-content h1 {
            font-size: 2.5rem;
        }

        .hero-content .tagline {
            font-size: 1.2rem;
        }

        .about-grid {
            grid-template-columns: 1fr;
        }

        .projects-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container" style="width:100%;">
        <div style="display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 3rem;">
            <div class="hero-photo" style="flex: 0 0 260px; display: flex; justify-content: center; align-items: center;">
                <div style="position: relative; width: 260px; height: 260px;">
                    <img src="{{ asset('images/profile.png') }}"
                        alt="{{ $name }}"
                        style="border-radius: 50%; width: 100%; height: 100%; object-fit: cover; box-shadow: 0 12px 40px rgba(14,165,233,0.18); border: 6px solid #0ea5e9; background: linear-gradient(135deg, #0ea5e9 0%, #fff 100%);" />
                    {{-- <span style="position: absolute; bottom: 16px; right: 16px; background: #0ea5e9; color: #fff; padding: 0.4rem 1rem; border-radius: 20px; font-size: 1rem; font-weight: 600; box-shadow: 0 2px 8px rgba(14,165,233,0.15);">Cloud Engineer Intern</span> --}}
                </div>
            </div>
            <div class="hero-content" style="flex: 1; text-align: left;">
                <h1>{{ $name }}</h1>
                <p class="tagline">{{ $tagline }}</p>
                <p class="description">{{ $summary }}</p>
                <div class="hero-buttons" style="justify-content: flex-start;">
                    <a href="#projects" class="btn btn-primary">View Projects</a>
                    <a href="#contact" class="btn btn-outline">Get in Touch</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about-section">
    <div class="container">
        <h2 class="section-title">About Me</h2>
        <div class="about-grid">
            <div class="about-content">
                <h3>Background & Passion</h3>
                <p>At the Faculty of Engineering, University of Jaffna, I'm delving into the convergence of hardware and software technologies, where my role as a Computer Engineering undergraduate intersects with my enthusiasm for Network Security and Cloud Computing.</p>
                <p>I have a strong foundation in software engineering principles, especially in frontend technologies like React. My passion lies in cloud computing, AWS, and network security, built on the robust curriculum at my university.</p>
                <h3>Career Goals</h3>
                <p>I aspire to become a Cloud Engineer, leveraging my experience in full-stack development and expanding my expertise in AWS and cloud infrastructure. Currently pursuing AWS certifications to strengthen my cloud engineering capabilities.</p>
            </div>
            <div class="education-info">
                <div class="education-card">
                    <h4>BSc. Eng (Hons) in Computer Engineering</h4>
                    <p>University of Jaffna</p>
                    <p>2021 - Present</p>
                    <p><strong>GPA: 3.47/4.00</strong></p>
                </div>
                <div class="education-card">
                    <h4>Work Experience</h4>
                    <p><strong>Software Engineering Intern</strong></p>
                    <p>ADD Solutions (Pvt) Ltd, Colombo</p>
                    <p>Feb 2025 – Aug 2025 (24 weeks)</p>
                    <p>Developed Laravel applications, database systems, and deployed production-ready websites.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="projects-section">
    <div class="container">
        <h2 class="section-title">Featured Projects</h2>
        <div class="projects-grid">
            @foreach($projects as $project)
            <div class="project-card">
                <div class="project-header">
                    <h3>{{ $project['title'] }}</h3>
                    <div class="project-meta">
                        <span><i class="far fa-calendar"></i> {{ $project['period'] }}</span>
                        <span><i class="far fa-building"></i> {{ $project['company'] }}</span>
                    </div>
                </div>
                <p class="project-description">{{ $project['description'] }}</p>
                <div class="project-highlights">
                    <ul>
                        @foreach(array_slice($project['highlights'], 0, 3) as $highlight)
                        <li>{{ $highlight }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="tech-stack">
                    @foreach($project['tech'] as $tech)
                    <span class="tech-tag">{{ $tech }}</span>
                    @endforeach
                </div>
                @if($project['github'])
                <div class="project-links">
                    <a href="{{ $project['github'] }}" target="_blank"><i class="fab fa-github"></i> View Code</a>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="skills-section">
    <div class="container">
        <h2 class="section-title">Technical Skills</h2>
        <div class="skills-grid">
            @foreach($skills as $category => $skillList)
            <div class="skill-category">
                <h3>{{ $category }}</h3>
                <div class="skill-tags">
                    @foreach($skillList as $skill)
                    <span class="skill-tag">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Certifications Section -->
<section class="certifications-section">
    <div class="container">
        <h2 class="section-title">Certifications</h2>
        <div class="certifications-grid">
            @foreach($certifications as $cert)
            <div class="cert-card">
                <div class="cert-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <div class="cert-info">
                    <h4>{{ $cert }}</h4>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Achievements Section -->
<section class="achievements-section">
    <div class="container">
        <h2 class="section-title">Achievements</h2>
        <div class="achievements-grid">
            @foreach($achievements as $achievement)
            <div class="achievement-card">
                <div class="achievement-icon">
                    <i class="fas fa-trophy"></i>
                </div>
                <h3>{{ $achievement['title'] }}</h3>
                <p>{{ $achievement['description'] }}</p>
                @if($achievement['rank'])
                <span class="achievement-rank">{{ $achievement['rank'] }}</span>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact-section">
    <div class="container">
        <h2 class="section-title">Get In Touch</h2>
        <div class="contact-grid">
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Email</h3>
                <a href="mailto:{{ $email }}">{{ $email }}</a>
            </div>
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h3>Phone</h3>
                <a href="tel:{{ $phone }}">{{ $phone }}</a>
            </div>
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fab fa-github"></i>
                </div>
                <h3>GitHub</h3>
                <a href="{{ $github }}" target="_blank">@ThanujaJeewanthi</a>
            </div>
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fab fa-linkedin"></i>
                </div>
                <h3>LinkedIn</h3>
                <a href="{{ $linkedin }}" target="_blank">Connect with me</a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add scroll animation
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    document.querySelectorAll('.project-card, .skill-category, .cert-card, .achievement-card, .contact-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
</script>
@endpush
