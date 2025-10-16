@extends('layouts.app')

@section('title', 'Artechulate Solutions - We Build Smart Digital Solutions')

@section('styles')
<style>
    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, var(--dark-navy) 0%, #0f2942 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 50%, rgba(6, 182, 212, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(37, 99, 235, 0.1) 0%, transparent 50%);
        animation: pulse 8s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
        color: white;
    }
    
    .hero-title {
        font-size: 3.5rem;
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 1.5rem;
        animation: fadeInUp 1s ease-out;
    }
    
    .hero-subtitle {
        font-size: 1.3rem;
        color: rgba(255,255,255,0.9);
        margin-bottom: 2rem;
        font-weight: 300;
        animation: fadeInUp 1s ease-out 0.2s backwards;
    }
    
    .hero-tagline {
        font-size: 1.1rem;
        color: var(--accent-cyan);
        margin-bottom: 2.5rem;
        font-weight: 500;
        animation: fadeInUp 1s ease-out 0.4s backwards;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .hero-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        animation: fadeInUp 1s ease-out 0.6s backwards;
    }
    
    .btn-hero-primary {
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
    
    .btn-hero-primary:hover {
        background-color: var(--accent-cyan);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(6, 182, 212, 0.4);
    }
    
    .btn-hero-secondary {
        background-color: transparent;
        color: white;
        padding: 1rem 2.5rem;
        border: 2px solid white;
        border-radius: 10px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
    }
    
    .btn-hero-secondary:hover {
        background-color: white;
        color: var(--dark-navy);
        transform: translateY(-3px);
    }
    
    .hero-image {
        animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }
    
    .scroll-indicator {
        position: absolute;
        bottom: 2rem;
        left: 50%;
        transform: translateX(-50%);
        color: white;
        text-align: center;
        animation: bounce 2s infinite;
        cursor: pointer;
    }
    
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
        40% { transform: translateX(-50%) translateY(-10px); }
        60% { transform: translateX(-50%) translateY(-5px); }
    }
    
    /* Services Section */
    .services-section {
        padding: 5rem 0;
        background-color: var(--bg-off-white);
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
    }
    
    .service-card {
        background: white;
        border-radius: 15px;
        padding: 2.5rem;
        height: 100%;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        position: relative;
        overflow: hidden;
    }
    
    .service-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-blue), var(--accent-cyan));
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }
    
    .service-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(37, 99, 235, 0.15);
        border-color: var(--primary-blue);
    }
    
    .service-card:hover::before {
        transform: scaleX(1);
    }
    
    .service-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--primary-blue), var(--accent-cyan));
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        margin-bottom: 1.5rem;
    }
    
    .service-card h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--dark-navy);
        margin-bottom: 1rem;
    }
    
    .service-card p {
        color: #666;
        line-height: 1.7;
        margin-bottom: 1.5rem;
    }
    
    .service-features {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .service-features li {
        color: #555;
        padding: 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .service-features li i {
        color: var(--accent-cyan);
    }
    
    /* Stats Section */
    .stats-section {
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-navy) 100%);
        padding: 4rem 0;
        color: white;
    }
    
    .stat-item {
        text-align: center;
        padding: 1.5rem;
    }
    
    .stat-number {
        font-size: 3rem;
        font-weight: 700;
        color: var(--accent-cyan);
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        font-size: 1.1rem;
        color: rgba(255,255,255,0.9);
        font-weight: 400;
    }
    
    /* Why Choose Us Section */
    .why-choose-section {
        padding: 5rem 0;
        background-color: white;
    }
    
    .feature-box {
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
    }
    
    .feature-box:hover {
        transform: translateY(-5px);
    }
    
    .feature-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(6, 182, 212, 0.1));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        color: var(--primary-blue);
    }
    
    .feature-box h4 {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--dark-navy);
        margin-bottom: 1rem;
    }
    
    .feature-box p {
        color: #666;
        line-height: 1.7;
    }
    
    /* Testimonials Section */
    .testimonials-section {
        padding: 5rem 0;
        background-color: var(--bg-off-white);
    }
    
    .testimonial-card {
        background: white;
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        height: 100%;
        position: relative;
    }
    
    .quote-icon {
        font-size: 3rem;
        color: var(--accent-cyan);
        opacity: 0.3;
        position: absolute;
        top: 1rem;
        right: 1.5rem;
    }
    
    .testimonial-text {
        color: #555;
        line-height: 1.8;
        margin-bottom: 1.5rem;
        font-style: italic;
    }
    
    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .author-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-blue), var(--accent-cyan));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 1.2rem;
    }
    
    .author-info h5 {
        margin: 0;
        font-size: 1rem;
        font-weight: 600;
        color: var(--dark-navy);
    }
    
    .author-info p {
        margin: 0;
        font-size: 0.9rem;
        color: #666;
    }
    
    /* CTA Section */
    .cta-section {
        background: linear-gradient(135deg, var(--dark-navy) 0%, var(--primary-blue) 100%);
        padding: 5rem 0;
        color: white;
        text-align: center;
    }
    
    .cta-section h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }
    
    .cta-section p {
        font-size: 1.2rem;
        margin-bottom: 2.5rem;
        color: rgba(255,255,255,0.9);
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.2rem;
        }
        
        .hero-subtitle {
            font-size: 1.1rem;
        }
        
        .hero-buttons {
            flex-direction: column;
        }
        
        .btn-hero-primary,
        .btn-hero-secondary {
            width: 100%;
            justify-content: center;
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
<!-- Hero Section -->
<section class="hero-section" id="home">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <div class="hero-tagline">
                    <i class="bi bi-stars"></i> Innovation Meets Excellence
                </div>
                <h1 class="hero-title">We Build Smart Digital Solutions</h1>
                <p class="hero-subtitle">
                    Transforming ideas into powerful software solutions that drive business growth and innovation. Your partner in digital excellence.
                </p>
                <div class="hero-buttons">
                    <a href="#services" class="btn btn-hero-primary smooth-scroll">
                        Let's Talk <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="{{ url('/portfolio') }}" class="btn btn-hero-secondary">
                        View Our Work
                    </a>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="hero-image text-center">
                    <i class="bi bi-laptop" style="font-size: 20rem; color: rgba(255,255,255,0.1);"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="scroll-indicator smooth-scroll" data-target="#services">
        <div>Scroll Down</div>
        <i class="bi bi-chevron-down" style="font-size: 1.5rem;"></i>
    </div>
</section>

<!-- Services Section -->
<section class="services-section" id="services">
    <div class="container">
        <h2 class="section-title">Our Core Services</h2>
        <p class="section-subtitle">
            Comprehensive digital solutions tailored to your business needs
        </p>
        
        <div class="row g-4">
            <!-- Web Development -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-code-slash"></i>
                    </div>
                    <h3>Web Development</h3>
                    <p>
                        Build responsive, high-performance web applications that engage users and drive conversions.
                    </p>
                    <ul class="service-features">
                        <li><i class="bi bi-check-circle-fill"></i> Custom Web Applications</li>
                        <li><i class="bi bi-check-circle-fill"></i> E-commerce Solutions</li>
                        <li><i class="bi bi-check-circle-fill"></i> Progressive Web Apps</li>
                        <li><i class="bi bi-check-circle-fill"></i> API Development</li>
                    </ul>
                </div>
            </div>
            
            <!-- System Solutions -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                    <h3>System Solutions</h3>
                    <p>
                        Enterprise-grade systems designed to streamline operations and boost productivity.
                    </p>
                    <ul class="service-features">
                        <li><i class="bi bi-check-circle-fill"></i> ERP Systems</li>
                        <li><i class="bi bi-check-circle-fill"></i> CRM Solutions</li>
                        <li><i class="bi bi-check-circle-fill"></i> Inventory Management</li>
                        <li><i class="bi bi-check-circle-fill"></i> Business Intelligence</li>
                    </ul>
                </div>
            </div>
            
            <!-- SaaS Platforms -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-cloud-check"></i>
                    </div>
                    <h3>SaaS Platforms</h3>
                    <p>
                        Scalable cloud-based platforms that grow with your business and delight your customers.
                    </p>
                    <ul class="service-features">
                        <li><i class="bi bi-check-circle-fill"></i> Multi-tenant Architecture</li>
                        <li><i class="bi bi-check-circle-fill"></i> Subscription Management</li>
                        <li><i class="bi bi-check-circle-fill"></i> Cloud Infrastructure</li>
                        <li><i class="bi bi-check-circle-fill"></i> Analytics & Reporting</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="stat-item">
                    <div class="stat-number">150+</div>
                    <div class="stat-label">Projects Completed</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Client Satisfaction</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Team Members</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="stat-item">
                    <div class="stat-number">7+</div>
                    <div class="stat-label">Years Experience</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-section">
    <div class="container">
        <h2 class="section-title">Why Choose Artechulate?</h2>
        <p class="section-subtitle">
            We combine technical expertise with creative innovation to deliver exceptional results
        </p>
        
        <div class="row g-4 mt-4">
            <div class="col-lg-3 col-md-6">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <h4>Fast Delivery</h4>
                    <p>Agile methodology ensures rapid development and quick time-to-market</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h4>Quality Assurance</h4>
                    <p>Rigorous testing and quality control for bug-free, reliable solutions</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-headset"></i>
                    </div>
                    <h4>24/7 Support</h4>
                    <p>Round-the-clock technical support and maintenance services</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="feature-box">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <h4>Scalable Solutions</h4>
                    <p>Future-proof architecture that grows with your business needs</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section">
    <div class="container">
        <h2 class="section-title">What Our Clients Say</h2>
        <p class="section-subtitle">
            Don't just take our word for it - hear from our satisfied clients
        </p>
        
        <div class="row g-4 mt-4">
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <i class="bi bi-quote quote-icon"></i>
                    <p class="testimonial-text">
                        "Artechulate transformed our business with their innovative ERP solution. The team's expertise and dedication exceeded our expectations."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">JD</div>
                        <div class="author-info">
                            <h5>John Doe</h5>
                            <p>CEO, TechCorp Ltd</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <i class="bi bi-quote quote-icon"></i>
                    <p class="testimonial-text">
                        "Outstanding work! Their SaaS platform helped us scale from 100 to 10,000 users seamlessly. Highly recommend their services."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">SK</div>
                        <div class="author-info">
                            <h5>Sarah Kim</h5>
                            <p>Founder, StartupHub</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card">
                    <i class="bi bi-quote quote-icon"></i>
                    <p class="testimonial-text">
                        "Professional, responsive, and results-driven. The custom web application they built has significantly improved our customer engagement."
                    </p>
                    <div class="testimonial-author">
                        <div class="author-avatar">MP</div>
                        <div class="author-info">
                            <h5>Michael Peters</h5>
                            <p>CTO, RetailMax</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2>Ready to Start Your Project?</h2>
        <p>Let's discuss how we can help transform your business with cutting-edge technology</p>
        <a href="{{ url('/contact') }}" class="btn btn-hero-primary btn-lg">
            Get In Touch <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Smooth scroll functionality
    document.querySelectorAll('.smooth-scroll').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href') || this.getAttribute('data-target');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                const offsetTop = targetElement.offsetTop - 70;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });
    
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
    
    const statsSection = document.querySelector('.stats-section');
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