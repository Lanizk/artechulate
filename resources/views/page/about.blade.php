@extends('layouts.app')

@section('title', 'About Us - Artechulate Solutions')

@section('styles')
<style>
    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, var(--dark-navy) 0%, var(--primary-blue) 100%);
        padding: 6rem 0 4rem;
        color: white;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 30% 50%, rgba(6, 182, 212, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 70% 80%, rgba(37, 99, 235, 0.15) 0%, transparent 50%);
    }
    
    .page-header-content {
        position: relative;
        z-index: 2;
    }
    
    .page-header h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    
    .page-header p {
        font-size: 1.2rem;
        color: rgba(255,255,255,0.9);
        max-width: 600px;
        margin: 0 auto;
    }
    
    /* Who We Are Section */
    .who-we-are-section {
        padding: 5rem 0;
        background-color: white;
    }
    
    .section-label {
        color: var(--accent-cyan);
        font-weight: 600;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1rem;
    }
    
    .content-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dark-navy);
        margin-bottom: 1.5rem;
        line-height: 1.3;
    }
    
    .content-text {
        color: #555;
        font-size: 1.1rem;
        line-height: 1.8;
        margin-bottom: 1.5rem;
    }
    
    .highlight-box {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.05), rgba(6, 182, 212, 0.05));
        border-left: 4px solid var(--primary-blue);
        padding: 1.5rem;
        border-radius: 8px;
        margin: 2rem 0;
    }
    
    .highlight-box p {
        margin: 0;
        color: #333;
        font-size: 1.1rem;
        font-style: italic;
    }
    
    .image-container {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }
    
    .image-container::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-cyan) 100%);
        opacity: 0.1;
        transform: rotate(45deg);
    }
    
    .illustration-placeholder {
        width: 100%;
        height: 500px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.1) 0%, rgba(6, 182, 212, 0.1) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 8rem;
        color: var(--primary-blue);
        position: relative;
    }
    
    /* Mission, Vision, Values Section */
    .mvv-section {
        padding: 5rem 0;
        background: linear-gradient(180deg, var(--bg-off-white) 0%, white 100%);
    }
    
    .mvv-card {
        background: white;
        border-radius: 15px;
        padding: 2.5rem;
        height: 100%;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border-top: 4px solid transparent;
    }
    
    .mvv-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(37, 99, 235, 0.2);
    }
    
    .mvv-card.mission {
        border-top-color: var(--primary-blue);
    }
    
    .mvv-card.vision {
        border-top-color: var(--accent-cyan);
    }
    
    .mvv-card.values {
        border-top-color: var(--dark-navy);
    }
    
    .mvv-icon {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 1.5rem;
        color: white;
    }
    
    .mvv-card.mission .mvv-icon {
        background: linear-gradient(135deg, var(--primary-blue), #1e40af);
    }
    
    .mvv-card.vision .mvv-icon {
        background: linear-gradient(135deg, var(--accent-cyan), #0891b2);
    }
    
    .mvv-card.values .mvv-icon {
        background: linear-gradient(135deg, var(--dark-navy), #0f172a);
    }
    
    .mvv-card h3 {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--dark-navy);
        margin-bottom: 1rem;
    }
    
    .mvv-card p {
        color: #666;
        line-height: 1.8;
        font-size: 1.05rem;
    }
    
    /* Core Values List */
    .values-list {
        list-style: none;
        padding: 0;
        margin-top: 1.5rem;
    }
    
    .values-list li {
        padding: 0.8rem 0;
        color: #555;
        font-size: 1rem;
        display: flex;
        align-items: start;
        gap: 0.8rem;
    }
    
    .values-list li i {
        color: var(--accent-cyan);
        font-size: 1.2rem;
        margin-top: 0.2rem;
    }
    
    .values-list li strong {
        color: var(--dark-navy);
    }
    
    /* Team Section */
    .team-section {
        padding: 5rem 0;
        background-color: white;
    }
    
    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dark-navy);
        margin-bottom: 1rem;
        text-align: center;
    }
    
    .section-subtitle {
        font-size: 1.1rem;
        color: #666;
        text-align: center;
        margin-bottom: 3rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .team-member {
        text-align: center;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }
    
    .team-member:hover {
        transform: translateY(-5px);
    }
    
    .team-avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        margin: 0 auto 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: white;
        font-weight: 600;
        position: relative;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .team-avatar.ceo {
        background: linear-gradient(135deg, var(--primary-blue), var(--accent-cyan));
    }
    
    .team-avatar.cto {
        background: linear-gradient(135deg, var(--dark-navy), var(--primary-blue));
    }
    
    .team-avatar.lead {
        background: linear-gradient(135deg, var(--accent-cyan), #0891b2);
    }
    
    .team-member h4 {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--dark-navy);
        margin-bottom: 0.5rem;
    }
    
    .team-member .role {
        color: var(--primary-blue);
        font-weight: 500;
        margin-bottom: 0.8rem;
    }
    
    .team-member p {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.6;
    }
    
    /* Stats Banner */
    .stats-banner {
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-navy) 100%);
        padding: 4rem 0;
        color: white;
        margin: 3rem 0;
    }
    
    .stat-box {
        text-align: center;
        padding: 1.5rem;
    }
    
    .stat-number {
        font-size: 3rem;
        font-weight: 700;
        color: var(--accent-cyan);
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .stat-label {
        font-size: 1.1rem;
        color: rgba(255,255,255,0.9);
    }
    
    /* CTA Section */
    .cta-about {
        padding: 4rem 0;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.05), rgba(6, 182, 212, 0.05));
        text-align: center;
    }
    
    .cta-about h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dark-navy);
        margin-bottom: 1.5rem;
    }
    
    .cta-about p {
        font-size: 1.2rem;
        color: #666;
        margin-bottom: 2rem;
    }
    
    .btn-custom-primary {
        background-color: var(--primary-blue);
        color: white;
        padding: 1rem 2.5rem;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-custom-primary:hover {
        background-color: var(--dark-navy);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(37, 99, 235, 0.3);
        color: white;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 2.2rem;
        }
        
        .content-title {
            font-size: 2rem;
        }
        
        .illustration-placeholder {
            height: 300px;
            font-size: 5rem;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
        }
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="page-header-content">
        <div class="container">
            <h1>About Artechulate Solutions</h1>
            <p>Pioneering digital transformation through innovative software solutions and exceptional service</p>
        </div>
    </div>
</section>

<!-- Who We Are Section -->
<section class="who-we-are-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="section-label">
                    <i class="bi bi-star-fill"></i> Who We Are
                </div>
                <h2 class="content-title">Building Tomorrow's Solutions Today</h2>
                <p class="content-text">
                    Founded in 2017, Artechulate Solutions has been at the forefront of digital innovation, helping businesses transform their operations through cutting-edge technology solutions. We are a team of passionate developers, designers, and strategists dedicated to creating software that makes a difference.
                </p>
                <p class="content-text">
                    Our journey began with a simple belief: technology should empower businesses, not complicate them. Today, we've grown into a trusted partner for organizations across various industries, delivering custom software solutions that drive growth, efficiency, and innovation.
                </p>
                <div class="highlight-box">
                    <p>"We don't just build software; we craft experiences that transform how businesses operate and serve their customers."</p>
                </div>
                <p class="content-text">
                    With over 150 successful projects and a 98% client satisfaction rate, we continue to push the boundaries of what's possible in software development. Our commitment to excellence, innovation, and client success remains unwavering.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="image-container">
                    <div class="illustration-placeholder">
                        <i class="bi bi-rocket-takeoff"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Banner -->
<section class="stats-banner">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="stat-box">
                    <span class="stat-number">7+</span>
                    <div class="stat-label">Years of Excellence</div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="stat-box">
                    <span class="stat-number">150+</span>
                    <div class="stat-label">Projects Delivered</div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="stat-box">
                    <span class="stat-number">50+</span>
                    <div class="stat-label">Team Members</div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="stat-box">
                    <span class="stat-number">98%</span>
                    <div class="stat-label">Client Satisfaction</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission, Vision, Values Section -->
<section class="mvv-section">
    <div class="container">
        <div class="row g-4">
            <!-- Mission -->
            <div class="col-lg-4 col-md-6">
                <div class="mvv-card mission">
                    <div class="mvv-icon">
                        <i class="bi bi-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>
                        To empower businesses through innovative software solutions that drive growth, enhance efficiency, and create lasting value. We are committed to delivering excellence in every project, ensuring our clients stay ahead in the digital landscape.
                    </p>
                </div>
            </div>
            
            <!-- Vision -->
            <div class="col-lg-4 col-md-6">
                <div class="mvv-card vision">
                    <div class="mvv-icon">
                        <i class="bi bi-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>
                        To be the leading software agency recognized globally for transforming businesses through technology. We envision a future where every organization, regardless of size, has access to world-class digital solutions that propel them forward.
                    </p>
                </div>
            </div>
            
            <!-- Values -->
            <div class="col-lg-4 col-md-12">
                <div class="mvv-card values">
                    <div class="mvv-icon">
                        <i class="bi bi-heart"></i>
                    </div>
                    <h3>Our Values</h3>
                    <ul class="values-list">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span><strong>Innovation:</strong> Pushing boundaries with creative solutions</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span><strong>Excellence:</strong> Delivering quality in every aspect</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span><strong>Integrity:</strong> Building trust through transparency</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span><strong>Collaboration:</strong> Working together for success</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="team-section">
    <div class="container">
        <h2 class="section-title">Meet Our Leadership</h2>
        <p class="section-subtitle">
            Experienced professionals passionate about technology and innovation
        </p>
        
        <div class="row g-4 mt-4">
            <div class="col-lg-4 col-md-6">
                <div class="team-member">
                    <div class="team-avatar ceo">AS</div>
                    <h4>Alex Stevens</h4>
                    <div class="role">CEO & Founder</div>
                    <p>Visionary leader with 15+ years in software development and business strategy. Passionate about leveraging technology for business growth.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="team-member">
                    <div class="team-avatar cto">MJ</div>
                    <h4>Maria Johnson</h4>
                    <div class="role">Chief Technology Officer</div>
                    <p>Tech innovator specializing in scalable architectures and cloud solutions. Leading our technical excellence initiatives.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="team-member">
                    <div class="team-avatar lead">DC</div>
                    <h4>David Chen</h4>
                    <div class="role">Lead Developer</div>
                    <p>Full-stack expert with a passion for clean code and user-centric design. Mentoring our talented development team.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-about">
    <div class="container">
        <h2>Ready to Work With Us?</h2>
        <p>Let's collaborate to bring your vision to life with innovative technology solutions</p>
        <a href="{{ url('/contact') }}" class="btn btn-custom-primary">
            Start Your Project <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Animate stats on scroll
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const statNumbers = entry.target.querySelectorAll('.stat-number');
                statNumbers.forEach(stat => {
                    const target = stat.textContent;
                    animateValue(stat, target);
                });
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    const statsSection = document.querySelector('.stats-banner');
    if (statsSection) {
        observer.observe(statsSection);
    }
    
    function animateValue(element, target) {
        const isPercentage = target.includes('%');
        const isPlus = target.includes('+');
        const numericValue = parseInt(target.replace(/[^0-9]/g, ''));
        const duration = 2000;
        const increment = numericValue / (duration / 16);
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= numericValue) {
                current = numericValue;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current) + (isPercentage ? '%' : '') + (isPlus ? '+' : '');
        }, 16);
    }
</script>
@endsection