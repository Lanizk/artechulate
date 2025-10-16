@extends('layouts.app')

@section('title', 'Portfolio - Artechulate Solutions')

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
    
    /* Portfolio Section */
    .portfolio-section {
        padding: 5rem 0;
        background-color: var(--bg-off-white);
    }
    
    .section-intro {
        text-align: center;
        max-width: 800px;
        margin: 0 auto 3rem;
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
    
    /* Filter Buttons */
    .filter-container {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 3rem;
        padding: 0 1rem;
    }
    
    .filter-btn {
        background-color: white;
        color: var(--dark-navy);
        border: 2px solid #e0e0e0;
        padding: 0.8rem 2rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .filter-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, var(--primary-blue), var(--accent-cyan));
        transition: left 0.3s ease;
        z-index: -1;
    }
    
    .filter-btn:hover {
        border-color: var(--primary-blue);
        color: var(--primary-blue);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(37, 99, 235, 0.2);
    }
    
    .filter-btn.active {
        background: linear-gradient(135deg, var(--primary-blue), var(--accent-cyan));
        border-color: var(--primary-blue);
        color: white;
        box-shadow: 0 5px 20px rgba(37, 99, 235, 0.3);
    }
    
    .filter-btn.active::before {
        left: 0;
    }
    
    /* Portfolio Grid */
    .portfolio-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }
    
    /* Portfolio Card */
    .portfolio-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        display: none;
        animation: fadeIn 0.5s ease forwards;
    }
    
    .portfolio-card.show {
        display: block;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .portfolio-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(37, 99, 235, 0.2);
    }
    
    .portfolio-image-container {
        position: relative;
        width: 100%;
        height: 280px;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(6, 182, 212, 0.1));
    }
    
    .portfolio-thumbnail {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 5rem;
        color: var(--primary-blue);
        transition: all 0.4s ease;
    }
    
    .portfolio-card:hover .portfolio-thumbnail {
        transform: scale(1.1);
    }
    
    /* Hover Overlay */
    .portfolio-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.95), rgba(28, 63, 96, 0.95));
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: all 0.4s ease;
        padding: 2rem;
        color: white;
    }
    
    .portfolio-card:hover .portfolio-overlay {
        opacity: 1;
    }
    
    .overlay-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        transform: scale(0.5);
        transition: all 0.4s ease 0.1s;
    }
    
    .portfolio-card:hover .overlay-icon {
        transform: scale(1);
    }
    
    .overlay-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.8rem;
        transform: translateY(20px);
        transition: all 0.4s ease 0.2s;
        text-align: center;
    }
    
    .portfolio-card:hover .overlay-title {
        transform: translateY(0);
    }
    
    .overlay-description {
        font-size: 0.95rem;
        color: rgba(255,255,255,0.9);
        text-align: center;
        line-height: 1.6;
        transform: translateY(20px);
        transition: all 0.4s ease 0.3s;
    }
    
    .portfolio-card:hover .overlay-description {
        transform: translateY(0);
    }
    
    .overlay-link {
        margin-top: 1.5rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--accent-cyan);
        font-weight: 600;
        text-decoration: none;
        transform: translateY(20px);
        opacity: 0;
        transition: all 0.4s ease 0.4s;
    }
    
    .portfolio-card:hover .overlay-link {
        transform: translateY(0);
        opacity: 1;
    }
    
    .overlay-link:hover {
        gap: 0.8rem;
        color: white;
    }
    
    /* Portfolio Content */
    .portfolio-content {
        padding: 1.5rem;
    }
    
    .portfolio-category {
        display: inline-block;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(6, 182, 212, 0.1));
        color: var(--primary-blue);
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    
    .portfolio-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--dark-navy);
        margin-bottom: 0.8rem;
        transition: color 0.3s ease;
    }
    
    .portfolio-card:hover .portfolio-title {
        color: var(--primary-blue);
    }
    
    .portfolio-description {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.7;
        margin-bottom: 1rem;
    }
    
    .portfolio-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 1rem;
    }
    
    .portfolio-tag {
        background-color: var(--bg-off-white);
        color: #555;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 500;
    }
    
    /* Stats Section */
    .stats-section {
        padding: 4rem 0;
        background: white;
        margin-top: 3rem;
    }
    
    .stat-box {
        text-align: center;
        padding: 2rem 1rem;
    }
    
    .stat-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, var(--primary-blue), var(--accent-cyan));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: white;
        font-size: 2rem;
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--primary-blue);
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        color: #666;
        font-size: 1rem;
        font-weight: 500;
    }
    
    /* CTA Section */
    .cta-section {
        padding: 5rem 0;
        background: linear-gradient(135deg, var(--dark-navy) 0%, var(--primary-blue) 100%);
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
        color: rgba(255,255,255,0.9);
        margin-bottom: 2rem;
    }
    
    .btn-cta {
        background-color: var(--accent-cyan);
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
    
    .btn-cta:hover {
        background-color: white;
        color: var(--primary-blue);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(255, 255, 255, 0.3);
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .page-header h1 {
            font-size: 2.2rem;
        }
        
        .section-title {
            font-size: 2rem;
        }
        
        .portfolio-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .filter-btn {
            padding: 0.6rem 1.5rem;
            font-size: 0.9rem;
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
            <h1>Our Portfolio</h1>
            <p>Showcasing our best work and successful projects that have transformed businesses</p>
        </div>
    </div>
</section>

<!-- Portfolio Section -->
<section class="portfolio-section">
    <div class="container">
        <div class="section-intro">
            <span class="section-label">
                <i class="bi bi-briefcase"></i> Our Work
            </span>
            <h2 class="section-title">Projects We're Proud Of</h2>
            <p class="section-description">
                Explore our diverse portfolio of successful projects spanning web applications, mobile apps, SaaS platforms, and custom systems.
            </p>
        </div>
        
        <!-- Filter Buttons -->
        <div class="filter-container">
            <button class="filter-btn active" data-filter="all">
                All Projects
            </button>
            <button class="filter-btn" data-filter="web">
                Web Applications
            </button>
            <button class="filter-btn" data-filter="systems">
                Systems
            </button>
            <button class="filter-btn" data-filter="saas">
                SaaS Platforms
            </button>
            <button class="filter-btn" data-filter="mobile">
                Mobile Apps
            </button>
        </div>
        
        <!-- Portfolio Grid -->
        <div class="portfolio-grid">
            <!-- Project 1 - School Management System -->
            <div class="portfolio-card show" data-category="systems">
                <div class="portfolio-image-container">
                    <div class="portfolio-thumbnail">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <div class="portfolio-overlay">
                        <i class="bi bi-mortarboard-fill overlay-icon"></i>
                        <h3 class="overlay-title">EduConnect School System</h3>
                        <p class="overlay-description">
                            Comprehensive school management platform serving 5,000+ students with attendance tracking, grade management, and parent communication.
                        </p>
                        <a href="#" class="overlay-link">
                            View Case Study <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="portfolio-content">
                    <span class="portfolio-category">School System</span>
                    <h3 class="portfolio-title">EduConnect School System</h3>
                    <p class="portfolio-description">
                        Complete school management solution with student information system and learning management features.
                    </p>
                    <div class="portfolio-tags">
                        <span class="portfolio-tag">Laravel</span>
                        <span class="portfolio-tag">Vue.js</span>
                        <span class="portfolio-tag">MySQL</span>
                    </div>
                </div>
            </div>
            
            <!-- Project 2 - E-commerce Platform -->
            <div class="portfolio-card show" data-category="web">
                <div class="portfolio-image-container">
                    <div class="portfolio-thumbnail">
                        <i class="bi bi-cart-fill"></i>
                    </div>
                    <div class="portfolio-overlay">
                        <i class="bi bi-cart-fill overlay-icon"></i>
                        <h3 class="overlay-title">ShopHub E-commerce</h3>
                        <p class="overlay-description">
                            Modern e-commerce platform with AI-powered recommendations, processing 10,000+ orders monthly with 99.9% uptime.
                        </p>
                        <a href="#" class="overlay-link">
                            View Case Study <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="portfolio-content">
                    <span class="portfolio-category">Web Application</span>
                    <h3 class="portfolio-title">ShopHub E-commerce</h3>
                    <p class="portfolio-description">
                        Feature-rich online marketplace with advanced search, payment integration, and inventory management.
                    </p>
                    <div class="portfolio-tags">
                        <span class="portfolio-tag">React</span>
                        <span class="portfolio-tag">Node.js</span>
                        <span class="portfolio-tag">MongoDB</span>
                    </div>
                </div>
            </div>
            
            <!-- Project 3 - SaaS CRM -->
            <div class="portfolio-card show" data-category="saas">
                <div class="portfolio-image-container">
                    <div class="portfolio-thumbnail">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="portfolio-overlay">
                        <i class="bi bi-people-fill overlay-icon"></i>
                        <h3 class="overlay-title">ClientFlow CRM</h3>
                        <p class="overlay-description">
                            Cloud-based CRM helping 500+ businesses manage customer relationships, sales pipelines, and team collaboration.
                        </p>
                        <a href="#" class="overlay-link">
                            View Case Study <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="portfolio-content">
                    <span class="portfolio-category">SaaS Platform</span>
                    <h3 class="portfolio-title">ClientFlow CRM</h3>
                    <p class="portfolio-description">
                        Multi-tenant CRM solution with subscription management, analytics, and third-party integrations.
                    </p>
                    <div class="portfolio-tags">
                        <span class="portfolio-tag">Laravel</span>
                        <span class="portfolio-tag">AWS</span>
                        <span class="portfolio-tag">Redis</span>
                    </div>
                </div>
            </div>
            
            <!-- Project 4 - Mobile Fitness App -->
            <div class="portfolio-card show" data-category="mobile">
                <div class="portfolio-image-container">
                    <div class="portfolio-thumbnail">
                        <i class="bi bi-phone-fill"></i>
                    </div>
                    <div class="portfolio-overlay">
                        <i class="bi bi-phone-fill overlay-icon"></i>
                        <h3 class="overlay-title">FitTrack Mobile App</h3>
                        <p class="overlay-description">
                            Cross-platform fitness app with workout tracking, nutrition plans, and social features used by 50,000+ users.
                        </p>
                        <a href="#" class="overlay-link">
                            View Case Study <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="portfolio-content">
                    <span class="portfolio-category">Mobile App</span>
                    <h3 class="portfolio-title">FitTrack Mobile App</h3>
                    <p class="portfolio-description">
                        iOS and Android app for fitness enthusiasts with real-time tracking and personalized recommendations.
                    </p>
                    <div class="portfolio-tags">
                        <span class="portfolio-tag">React Native</span>
                        <span class="portfolio-tag">Firebase</span>
                        <span class="portfolio-tag">GraphQL</span>
                    </div>
                </div>
            </div>
            
            <!-- Project 5 - Hospital Management -->
            <div class="portfolio-card show" data-category="systems">
                <div class="portfolio-image-container">
                    <div class="portfolio-thumbnail">
                        <i class="bi bi-hospital-fill"></i>
                    </div>
                    <div class="portfolio-overlay">
                        <i class="bi bi-hospital-fill overlay-icon"></i>
                        <h3 class="overlay-title">MediCare HMS</h3>
                        <p class="overlay-description">
                            Enterprise hospital management system streamlining patient records, appointments, and billing for 3 hospitals.
                        </p>
                        <a href="#" class="overlay-link">
                            View Case Study <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="portfolio-content">
                    <span class="portfolio-category">Healthcare System</span>
                    <h3 class="portfolio-title">MediCare HMS</h3>
                    <p class="portfolio-description">
                        HIPAA-compliant healthcare management system with electronic medical records and telemedicine.
                    </p>
                    <div class="portfolio-tags">
                        <span class="portfolio-tag">Django</span>
                        <span class="portfolio-tag">PostgreSQL</span>
                        <span class="portfolio-tag">Docker</span>
                    </div>
                </div>
            </div>
            
            <!-- Project 6 - Project Management SaaS -->
            <div class="portfolio-card show" data-category="saas">
                <div class="portfolio-image-container">
                    <div class="portfolio-thumbnail">
                        <i class="bi bi-kanban-fill"></i>
                    </div>
                    <div class="portfolio-overlay">
                        <i class="bi bi-kanban-fill overlay-icon"></i>
                        <h3 class="overlay-title">TaskMaster Pro</h3>
                        <p class="overlay-description">
                            Powerful project management tool with Kanban boards, time tracking, and team collaboration for agile teams.
                        </p>
                        <a href="#" class="overlay-link">
                            View Case Study <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="portfolio-content">
                    <span class="portfolio-category">SaaS Platform</span>
                    <h3 class="portfolio-title">TaskMaster Pro</h3>
                    <p class="portfolio-description">
                        Cloud-based project management platform with real-time collaboration and advanced reporting.
                    </p>
                    <div class="portfolio-tags">
                        <span class="portfolio-tag">Vue.js</span>
                        <span class="portfolio-tag">Node.js</span>
                        <span class="portfolio-tag">WebSocket</span>
                    </div>
                </div>
            </div>
            
            <!-- Project 7 - Restaurant Ordering Web App -->
            <div class="portfolio-card show" data-category="web">
                <div class="portfolio-image-container">
                    <div class="portfolio-thumbnail">
                        <i class="bi bi-shop-window"></i>
                    </div>
                    <div class="portfolio-overlay">
                        <i class="bi bi-shop-window overlay-icon"></i>
                        <h3 class="overlay-title">QuickBite Ordering</h3>
                        <p class="overlay-description">
                            Online food ordering platform connecting 200+ restaurants with customers, featuring real-time order tracking.
                        </p>
                        <a href="#" class="overlay-link">
                            View Case Study <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="portfolio-content">
                    <span class="portfolio-category">Web Application</span>
                    <h3 class="portfolio-title">QuickBite Ordering</h3>
                    <p class="portfolio-description">
                        Restaurant ordering system with payment integration, driver management, and customer reviews.
                    </p>
                    <div class="portfolio-tags">
                        <span class="portfolio-tag">Angular</span>
                        <span class="portfolio-tag">Express</span>
                        <span class="portfolio-tag">Stripe</span>
                    </div>
                </div>
            </div>
            
            <!-- Project 8 - Banking Mobile App -->
            <div class="portfolio-card show" data-category="mobile">
                <div class="portfolio-image-container">
                    <div class="portfolio-thumbnail">
                        <i class="bi bi-bank"></i>
                    </div>
                    <div class="portfolio-overlay">
                        <i class="bi bi-bank overlay-icon"></i>
                        <h3 class="overlay-title">SecureBank Mobile</h3>
                        <p class="overlay-description">
                            Secure banking app with biometric authentication, bill payments, and instant transfers for 100,000+ users.
                        </p>
                        <a href="#" class="overlay-link">
                            View Case Study <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="portfolio-content">
                    <span class="portfolio-category">Mobile App</span>
                    <h3 class="portfolio-title">SecureBank Mobile</h3>
                    <p class="portfolio-description">
                        Native banking application with end-to-end encryption and comprehensive financial management.
                    </p>
                    <div class="portfolio-tags">
                        <span class="portfolio-tag">Swift</span>
                        <span class="portfolio-tag">Kotlin</span>
                        <span class="portfolio-tag">Security</span>
                    </div>
                </div>
            </div>
            
            <!-- Project 9 - Inventory Management -->
            <div class="portfolio-card show" data-category="systems">
                <div class="portfolio-image-container">
                    <div class="portfolio-thumbnail">
                        <i class="bi bi-boxes"></i>
                    </div>
                    <div class="portfolio-overlay">
                        <i class="bi bi-boxes overlay-icon"></i>
                        <h3 class="overlay-title">StockPro Inventory</h3>
                        <p class="overlay-description">
                            Advanced inventory management system with barcode scanning, low-stock alerts, and supplier integration.
                        </p>
                        <a href="#" class="overlay-link">
                            View Case Study <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="portfolio-content">
                    <span class="portfolio-category">Business System</span>
                    <h3 class="portfolio-title">StockPro Inventory</h3>
                    <p class="portfolio-description">
                        Complete inventory solution with warehouse management, purchase orders, and analytics.
                    </p>
                    <div class="portfolio-tags">
                        <span class="portfolio-tag">PHP</span>
                        <span class="portfolio-tag">MySQL</span>
                        <span class="portfolio-tag">QR Codes</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-box">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-number">150+</div>
                    <div class="stat-label">Projects Completed</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-box">
                    <div class="stat-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="stat-number">120+</div>
                    <div class="stat-label">Happy Clients</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-box">
                    <div class="stat-icon">
                        <i class="bi bi-award"></i>
                    </div>
                    <div class="stat-number">15+</div>
                    <div class="stat-label">Awards Won</div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="stat-box">
                    <div class="stat-icon">
                        <i class="bi bi-globe"></i>
                    </div>
                    <div class="stat-number">25+</div>
                    <div class="stat-label">Countries Served</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2>Have a Project in Mind?</h2>
        <p>Let's collaborate to create something extraordinary together</p>
        <a href="{{ url('/contact') }}" class="btn btn-cta">
            Start a Conversation <i class="bi bi-chat-dots"></i>
        </a>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Filter functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const portfolioCards = document.querySelectorAll('.portfolio-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            const filterValue = button.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            
            // Filter cards
            portfolioCards.forEach(card => {
                card.style.display = 'none';
                card.classList.remove('show');
                
                setTimeout(() => {
                    if (filterValue === 'all') {
                        card.style.display = 'block';
                        setTimeout(() => card.classList.add('show'), 10);
                    } else if (card.getAttribute('data-category') === filterValue) {
                        card.style.display = 'block';
                        setTimeout(() => card.classList.add('show'), 10);
                    }
                }, 300);
            });
        });
    });
    
    // Scroll reveal animation
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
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
    
    // Initially hide cards for animation
    portfolioCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
</script>
@endsection