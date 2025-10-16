@extends('layouts.app')

@section('title', 'Our Services - Artechulate Solutions')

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
        max-width: 700px;
        margin: 0 auto;
    }
    
    /* Services Grid Section */
    .services-grid-section {
        padding: 5rem 0;
        background: linear-gradient(180deg, white 0%, var(--bg-off-white) 100%);
    }
    
    .section-intro {
        text-align: center;
        max-width: 800px;
        margin: 0 auto 4rem;
    }
    
    .section-label {
        color: var(--accent-cyan);
        font-weight: 600;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1rem;
        display: inline-block;
    }
    
    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dark-navy);
        margin-bottom: 1rem;
    }
    
    .section-description {
        font-size: 1.1rem;
        color: #666;
        line-height: 1.8;
    }
    
    /* Service Card */
    .service-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        height: 100%;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid #f0f0f0;
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }
    
    .service-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, var(--primary-blue), var(--accent-cyan));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .service-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.03), rgba(37, 99, 235, 0.03));
        opacity: 0;
        transition: opacity 0.4s ease;
    }
    
    .service-card:hover {
        transform: translateY(-15px);
        border-color: var(--accent-cyan);
        box-shadow: 0 20px 60px rgba(6, 182, 212, 0.25);
    }
    
    .service-card:hover::before {
        transform: scaleX(1);
    }
    
    .service-card:hover::after {
        opacity: 1;
    }
    
    .service-card-content {
        position: relative;
        z-index: 2;
    }
    
    .service-icon-wrapper {
        width: 90px;
        height: 90px;
        background: linear-gradient(135deg, var(--primary-blue), var(--accent-cyan));
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        position: relative;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .service-icon-wrapper::before {
        content: '';
        position: absolute;
        inset: -3px;
        background: linear-gradient(135deg, var(--accent-cyan), var(--primary-blue));
        border-radius: 22px;
        z-index: -1;
        opacity: 0;
        transition: opacity 0.4s ease;
    }
    
    .service-card:hover .service-icon-wrapper {
        transform: rotate(5deg) scale(1.1);
        box-shadow: 0 10px 30px rgba(6, 182, 212, 0.4);
    }
    
    .service-card:hover .service-icon-wrapper::before {
        opacity: 1;
    }
    
    .service-icon {
        font-size: 2.5rem;
        color: white;
    }
    
    .service-title {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--dark-navy);
        margin-bottom: 1rem;
        transition: color 0.3s ease;
    }
    
    .service-card:hover .service-title {
        color: var(--primary-blue);
    }
    
    .service-description {
        color: #666;
        font-size: 1.05rem;
        line-height: 1.8;
        margin-bottom: 1.5rem;
    }
    
    .service-features {
        list-style: none;
        padding: 0;
        margin: 1.5rem 0;
    }
    
    .service-features li {
        padding: 0.6rem 0;
        color: #555;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }
    
    .service-card:hover .service-features li {
        padding-left: 0.5rem;
    }
    
    .service-features li i {
        color: var(--accent-cyan);
        font-size: 1.1rem;
        transition: transform 0.3s ease;
    }
    
    .service-card:hover .service-features li i {
        transform: scale(1.2);
    }
    
    .service-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--primary-blue);
        font-weight: 600;
        text-decoration: none;
        margin-top: 1rem;
        transition: all 0.3s ease;
    }
    
    .service-link i {
        transition: transform 0.3s ease;
    }
    
    .service-card:hover .service-link {
        color: var(--accent-cyan);
        gap: 0.8rem;
    }
    
    .service-card:hover .service-link i {
        transform: translateX(5px);
    }
    
    /* Process Section */
    .process-section {
        padding: 5rem 0;
        background: white;
    }
    
    .process-step {
        text-align: center;
        padding: 2rem 1.5rem;
        position: relative;
    }
    
    .step-number {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--primary-blue), var(--accent-cyan));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 1.8rem;
        font-weight: 700;
        color: white;
        position: relative;
        z-index: 2;
    }
    
    .process-step::after {
        content: '';
        position: absolute;
        top: 35px;
        left: 50%;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, var(--accent-cyan), transparent);
        z-index: 1;
    }
    
    .process-step:last-child::after {
        display: none;
    }
    
    .process-step h4 {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--dark-navy);
        margin-bottom: 0.8rem;
    }
    
    .process-step p {
        color: #666;
        line-height: 1.6;
        font-size: 0.95rem;
    }
    
    /* CTA Section */
    .cta-section {
        padding: 5rem 0;
        background: linear-gradient(135deg, var(--dark-navy) 0%, var(--primary-blue) 100%);
        color: white;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .cta-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(6, 182, 212, 0.1) 0%, transparent 70%);
        animation: pulse 8s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }
    
    .cta-content {
        position: relative;
        z-index: 2;
    }
    
    .cta-section h2 {
        font-size: 2.8rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
    }
    
    .cta-section p {
        font-size: 1.2rem;
        color: rgba(255,255,255,0.9);
        margin-bottom: 2.5rem;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .btn-cta {
        background-color: var(--accent-cyan);
        color: white;
        padding: 1.2rem 3rem;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.8rem;
        box-shadow: 0 10px 30px rgba(6, 182, 212, 0.3);
    }
    
    .btn-cta:hover {
        background-color: white;
        color: var(--primary-blue);
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(255, 255, 255, 0.3);
    }
    
    /* Responsive Design */
    @media (max-width: 992px) {
        .process-step::after {
            display: none;
        }
    }
    
    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 2.2rem;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .service-card {
            margin-bottom: 2rem;
        }
        
        .cta-section h2 {
            font-size: 2rem;
        }
    }
</style>
@endsection

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="page-header-content">
        <div class="container">
            <h1>Our Services</h1>
            <p>Comprehensive software solutions designed to transform your business and drive digital success</p>
        </div>
    </div>
</section>

<!-- Services Grid Section -->
<section class="services-grid-section">
    <div class="container">
        <div class="section-intro">
            <span class="section-label">
                <i class="bi bi-grid-3x3-gap"></i> What We Offer
            </span>
            <h2 class="section-title">Tailored Solutions for Every Need</h2>
            <p class="section-description">
                From concept to deployment, we deliver end-to-end software solutions that empower your business to thrive in the digital age.
            </p>
        </div>
        
        <div class="row g-4">
            <!-- School Systems -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-card-content">
                        <div class="service-icon-wrapper">
                            <i class="bi bi-mortarboard service-icon"></i>
                        </div>
                        <h3 class="service-title">School Systems</h3>
                        <p class="service-description">
                            Comprehensive school management solutions that streamline administration, enhance learning experiences, and connect students, teachers, and parents.
                        </p>
                        <ul class="service-features">
                            <li><i class="bi bi-check-circle-fill"></i> Student Information Systems</li>
                            <li><i class="bi bi-check-circle-fill"></i> Learning Management Platforms</li>
                            <li><i class="bi bi-check-circle-fill"></i> Grade & Attendance Tracking</li>
                            <li><i class="bi bi-check-circle-fill"></i> Parent-Teacher Communication</li>
                        </ul>
                        <a href="#" class="service-link">
                            Learn More <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Web Applications -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-card-content">
                        <div class="service-icon-wrapper">
                            <i class="bi bi-browser-chrome service-icon"></i>
                        </div>
                        <h3 class="service-title">Web Applications</h3>
                        <p class="service-description">
                            Custom web applications built with modern frameworks that deliver exceptional performance, scalability, and user experiences across all devices.
                        </p>
                        <ul class="service-features">
                            <li><i class="bi bi-check-circle-fill"></i> Custom Web Development</li>
                            <li><i class="bi bi-check-circle-fill"></i> E-commerce Platforms</li>
                            <li><i class="bi bi-check-circle-fill"></i> Progressive Web Apps</li>
                            <li><i class="bi bi-check-circle-fill"></i> API Integration & Development</li>
                        </ul>
                        <a href="#" class="service-link">
                            Learn More <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Apps -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-card-content">
                        <div class="service-icon-wrapper">
                            <i class="bi bi-phone service-icon"></i>
                        </div>
                        <h3 class="service-title">Mobile Apps</h3>
                        <p class="service-description">
                            Native and cross-platform mobile applications that engage users with intuitive interfaces and seamless functionality on iOS and Android.
                        </p>
                        <ul class="service-features">
                            <li><i class="bi bi-check-circle-fill"></i> iOS & Android Development</li>
                            <li><i class="bi bi-check-circle-fill"></i> Cross-Platform Solutions</li>
                            <li><i class="bi bi-check-circle-fill"></i> Mobile UI/UX Design</li>
                            <li><i class="bi bi-check-circle-fill"></i> App Store Optimization</li>
                        </ul>
                        <a href="#" class="service-link">
                            Learn More <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- SaaS Development -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-card-content">
                        <div class="service-icon-wrapper">
                            <i class="bi bi-cloud-check service-icon"></i>
                        </div>
                        <h3 class="service-title">SaaS Development</h3>
                        <p class="service-description">
                            Scalable cloud-based Software-as-a-Service platforms with multi-tenant architecture, subscription management, and robust security features.
                        </p>
                        <ul class="service-features">
                            <li><i class="bi bi-check-circle-fill"></i> Multi-Tenant Architecture</li>
                            <li><i class="bi bi-check-circle-fill"></i> Subscription & Billing Systems</li>
                            <li><i class="bi bi-check-circle-fill"></i> Cloud Infrastructure Setup</li>
                            <li><i class="bi bi-check-circle-fill"></i> Analytics & Reporting Dashboards</li>
                        </ul>
                        <a href="#" class="service-link">
                            Learn More <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- IT Consultancy -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-card-content">
                        <div class="service-icon-wrapper">
                            <i class="bi bi-people service-icon"></i>
                        </div>
                        <h3 class="service-title">IT Consultancy</h3>
                        <p class="service-description">
                            Expert technology consulting to help you make informed decisions, optimize infrastructure, and develop strategies for digital transformation.
                        </p>
                        <ul class="service-features">
                            <li><i class="bi bi-check-circle-fill"></i> Technology Strategy Planning</li>
                            <li><i class="bi bi-check-circle-fill"></i> System Architecture Design</li>
                            <li><i class="bi bi-check-circle-fill"></i> Security & Compliance Audits</li>
                            <li><i class="bi bi-check-circle-fill"></i> Digital Transformation Roadmaps</li>
                        </ul>
                        <a href="#" class="service-link">
                            Learn More <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Custom Solutions -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card">
                    <div class="service-card-content">
                        <div class="service-icon-wrapper">
                            <i class="bi bi-gear service-icon"></i>
                        </div>
                        <h3 class="service-title">Custom Solutions</h3>
                        <p class="service-description">
                            Bespoke software solutions tailored to your unique business requirements, processes, and goals with complete flexibility and control.
                        </p>
                        <ul class="service-features">
                            <li><i class="bi bi-check-circle-fill"></i> Business Process Automation</li>
                            <li><i class="bi bi-check-circle-fill"></i> Enterprise Resource Planning</li>
                            <li><i class="bi bi-check-circle-fill"></i> CRM & Customer Portals</li>
                            <li><i class="bi bi-check-circle-fill"></i> Data Analytics & BI Tools</li>
                        </ul>
                        <a href="#" class="service-link">
                            Learn More <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="process-section">
    <div class="container">
        <div class="section-intro">
            <span class="section-label">
                <i class="bi bi-arrow-repeat"></i> Our Process
            </span>
            <h2 class="section-title">How We Work</h2>
            <p class="section-description">
                A streamlined, transparent process that ensures quality delivery and client satisfaction at every stage
            </p>
        </div>
        
        <div class="row g-4 mt-4">
            <div class="col-lg-3 col-md-6">
                <div class="process-step">
                    <div class="step-number">1</div>
                    <h4>Discovery</h4>
                    <p>We understand your vision, goals, and requirements through detailed consultation and analysis.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="process-step">
                    <div class="step-number">2</div>
                    <h4>Design</h4>
                    <p>Our team creates intuitive designs and architecture that align with your business objectives.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="process-step">
                    <div class="step-number">3</div>
                    <h4>Development</h4>
                    <p>Expert developers build your solution using cutting-edge technologies and best practices.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="process-step">
                    <div class="step-number">4</div>
                    <h4>Delivery</h4>
                    <p>We deploy, test, and provide ongoing support to ensure your success and satisfaction.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-content">
        <div class="container">
            <h2>Let's Build Something Amazing Together</h2>
            <p>Ready to transform your ideas into powerful software solutions? Get in touch with our team today.</p>
            <a href="{{ url('/contact') }}" class="btn btn-cta">
                Start Your Project <i class="bi bi-arrow-right-circle"></i>
            </a>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Add scroll reveal animation for service cards
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, index * 100);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('.service-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
</script>
@endsection