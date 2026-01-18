<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Welcome</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-green: #2e7d32;
            --secondary-green: #4caf50;
            --light-green: #a5d6a7;
            --dark-green: #1b5e20;
            --earth-brown: #8d6e63;
            --light-brown: #d7ccc8;
            --cream: #f5f5f5;
            --white: #ffffff;
            --dark-text: #333333;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Roboto', sans-serif;
            line-height: 1.6;
            color: var(--dark-text);
            background-color: var(--cream);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            line-height: 1.3;
            margin-bottom: 1rem;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header & Navigation */
        header {
            background-color: var(--white);
            box-shadow: var(--shadow);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: var(--transition);
        }

        header.scrolled {
            padding: 5px 0;
            background-color: rgba(255, 255, 255, 0.95);
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-green);
            text-decoration: none;
        }

        .logo-icon {
            font-size: 1.8rem;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark-text);
            font-weight: 500;
            transition: var(--transition);
            position: relative;
        }

        .nav-links a:hover {
            color: var(--primary-green);
        }

        .nav-links a:after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--primary-green);
            transition: var(--transition);
        }

        .nav-links a:hover:after {
            width: 100%;
        }

        .cta-button {
            background-color: var(--primary-green);
            color: white;
            padding: 12px 28px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            display: inline-block;
            border: none;
            cursor: pointer;
        }

        .cta-button:hover {
            background-color: var(--dark-green);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.3);
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary-green);
            cursor: pointer;
        }

        /* Hero Section */
        .hero {
            padding: 180px 0 100px;
            background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.8)), 
                        url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero:before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 120' preserveAspectRatio='none'%3E%3Cpath d='M1200 120L0 16.48 0 0 1200 0 1200 120z' fill='%23ffffff'/%3E%3C/svg%3E");
            background-size: cover;
        }

        .hero h1 {
            font-size: 3.5rem;
            color: var(--primary-green);
            margin-bottom: 20px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s forwards 0.3s;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            color: var(--earth-brown);
            max-width: 800px;
            margin: 0 auto 40px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s forwards 0.5s;
        }

        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 1s forwards 0.7s;
        }

        .hero-buttons .cta-button {
            font-size: 1.1rem;
            padding: 15px 35px;
        }

        .secondary-button {
            background-color: transparent;
            color: var(--primary-green);
            border: 2px solid var(--primary-green);
        }

        .secondary-button:hover {
            background-color: rgba(46, 125, 50, 0.1);
        }

        /* Section Styling */
        .section {
            padding: 100px 0;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: var(--primary-green);
            margin-bottom: 60px;
            position: relative;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--secondary-green);
            border-radius: 2px;
        }

        /* Why Section */
        .why-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }

        .why-card {
            background-color: var(--white);
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-align: center;
            border-top: 5px solid var(--primary-green);
        }

        .why-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .why-icon {
            font-size: 3rem;
            color: var(--primary-green);
            margin-bottom: 20px;
        }

        .why-card h3 {
            font-size: 1.5rem;
            color: var(--dark-green);
            margin-bottom: 15px;
        }

        /* Features Section */
        .features {
            background-color: #f9f9f9;
        }

        .features-tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 50px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .tab-btn {
            background-color: var(--white);
            border: 2px solid var(--light-brown);
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .tab-btn:hover, .tab-btn.active {
            background-color: var(--primary-green);
            color: white;
            border-color: var(--primary-green);
        }

        .tab-content {
            display: none;
            animation: fadeIn 0.8s ease;
        }

        .tab-content.active {
            display: block;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .feature-item {
            background-color: var(--white);
            border-radius: 10px;
            padding: 25px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: flex-start;
            gap: 15px;
            transition: var(--transition);
        }

        .feature-item:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            color: var(--secondary-green);
            font-size: 1.5rem;
            background-color: rgba(76, 175, 80, 0.1);
            padding: 12px;
            border-radius: 10px;
            min-width: 50px;
            text-align: center;
        }

        /* Commitment Section */
        .commitment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }

        .commitment-column h3 {
            color: var(--dark-green);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light-green);
        }

        .commitment-list {
            list-style: none;
        }

        .commitment-list li {
            margin-bottom: 15px;
            padding-left: 30px;
            position: relative;
        }

        .commitment-list li:before {
            content: '';
            position: absolute;
            left: 0;
            top: 8px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
        }

        .provides li:before {
            background-color: var(--secondary-green);
        }

        .not-handled li:before {
            background-color: #ff6b6b;
        }

        /* Timeline */
        .timeline {
            position: relative;
            max-width: 900px;
            margin: 60px auto 0;
        }

        .timeline:before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            transform: translateX(-50%);
            width: 4px;
            height: 100%;
            background-color: var(--light-green);
        }

        .timeline-item {
            margin-bottom: 50px;
            width: 45%;
            position: relative;
        }

        .timeline-item:nth-child(odd) {
            left: 0;
            text-align: right;
            padding-right: 70px;
        }

        .timeline-item:nth-child(even) {
            left: 55%;
            padding-left: 70px;
        }

        .timeline-dot {
            position: absolute;
            width: 20px;
            height: 20px;
            background-color: var(--primary-green);
            border-radius: 50%;
            top: 10px;
        }

        .timeline-item:nth-child(odd) .timeline-dot {
            right: -48px;
        }

        .timeline-item:nth-child(even) .timeline-dot {
            left: -48px;
        }

        .timeline-content {
            background-color: var(--white);
            padding: 25px;
            border-radius: 10px;
            box-shadow: var(--shadow);
        }

        .timeline-content h4 {
            color: var(--primary-green);
            margin-bottom: 10px;
        }

        /* Footer */
        footer {
            background-color: var(--dark-green);
            color: white;
            padding: 70px 0 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 50px;
        }

        .footer-column h3 {
            color: var(--light-green);
            margin-bottom: 25px;
            font-size: 1.3rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #e0e0e0;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #bdbdbd;
            font-size: 0.9rem;
        }

        /* Animations */
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.8rem;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .timeline:before {
                left: 30px;
            }
            
            .timeline-item {
                width: 100%;
                left: 0 !important;
                padding-left: 80px !important;
                padding-right: 20px !important;
                text-align: left !important;
            }
            
            .timeline-dot {
                left: 21px !important;
                right: auto !important;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background-color: white;
                flex-direction: column;
                padding: 20px;
                box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .hero h1 {
                font-size: 2.3rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 576px) {
            .section {
                padding: 70px 0;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .hero {
                padding: 150px 0 70px;
            }
            
            .why-grid, .features-grid, .commitment-grid, .footer-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header id="header">
        <div class="container">
            <nav class="navbar">
                <a href="#" class="logo">
                    
                    Pudoc East
                </a>
                
                <button class="mobile-menu-btn" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                
                <ul class="nav-links" id="navLinks">
                 
                    <li><a href="/login" class="" style="">Login</a></li>
                     <li><a href="/register" class="" style="">Register</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="hero">
        <div class="container">
            <h1>Seasonal Agricultural Labor Coordination Management</h1>
            <p class="hero-subtitle">Where Farming Meets Opportunity - Revolutionizing Agricultural Employment in Our Community</p>
            <div class="hero-buttons">
                <a href="#contact" class="cta-button">Join Pilot Program <i class="fas fa-arrow-right"></i></a>
                <a href="#features" class="cta-button secondary-button">Explore Features</a>
            </div>
        </div>
    </section>

    <!-- Why AgriLink Section -->
    <section class="section" id="why">
        <div class="container">
            <h2 class="section-title">Why this Exists</h2>
            <p style="text-align: center; max-width: 800px; margin: 0 auto 40px; font-size: 1.1rem;">
                For generations, our farming community has thrived on hard work and mutual support. Yet, connecting labor with land has remained trapped in the past. AgriLink Baryo is here to change that.
            </p>
            
            <div class="why-grid">
                <div class="why-card">
                    <div class="why-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Reduce Hiring Delays</h3>
                    <p>Cut down hiring time from days to hours with our instant matching system, ensuring labor is available exactly when needed.</p>
                </div>
                
                <div class="why-card">
                    <div class="why-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Increase Income Security</h3>
                    <p>Provide laborers with predictable work opportunities and farmers with reliable help during critical seasons.</p>
                </div>
                
                <div class="why-card">
                    <div class="why-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Boost Farm Productivity</h3>
                    <p>Timely labor means timely harvests. Reduce crop loss and increase yields through efficient labor allocation.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section features" id="features">
        <div class="container">
            <h2 class="section-title">Core Features</h2>
            
            <div class="features-tabs">
                <button class="tab-btn active" data-tab="farmers">For Farmers & Laborers</button>
                <button class="tab-btn" data-tab="admin">For Barangay Admin</button>
            </div>
            
            <div class="tab-content active" id="farmers-tab">
                <div class="features-grid">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <div>
                            <h4>Smart Profile Management</h4>
                            <p>Showcase skills, experience, and availability with a unified profile.</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <div>
                            <h4>Seasonal Job Posting</h4>
                            <p>Create detailed job listings for planting, harvesting, weeding and more.</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <div>
                            <h4>Intelligent Job Matching</h4>
                            <p>Find opportunities that match your skills, location, and availability.</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <div>
                            <h4>Application Tracking</h4>
                            <p>Monitor application status from submission to completion.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="tab-content" id="admin-tab">
                <div class="features-grid">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <div>
                            <h4>User Management Dashboard</h4>
                            <p>Oversee community participation and verify user accounts.</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div>
                            <h4>Content Moderation</h4>
                            <p>Ensure platform integrity and safety by monitoring job postings.</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div>
                            <h4>Analytics & Reporting</h4>
                            <p>Visualize labor trends, platform usage, and community needs.</p>
                        </div>
                    </div>
                    
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <div>
                            <h4>System Maintenance</h4>
                            <p>Keep the platform running smoothly with admin tools.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Commitment Section -->
    <section class="section" id="commitment">
        <div class="container">
            <h2 class="section-title">Our Commitment to the Community</h2>
            
            <div class="commitment-grid">
                <div class="commitment-column">
                    <h3><i class="fas fa-check-circle"></i> What We Provide</h3>
                    <ul class="commitment-list provides">
                        <li>Transparent job matching system</li>
                        <li>Real-time communication platform</li>
                        <li>Community-focused design</li>
                        <li>Data privacy and security</li>
                        <li>Continuous platform improvement</li>
                        <li>Responsive customer support</li>
                    </ul>
                </div>
                
                <div class="commitment-column">
                    <h3><i class="fas fa-exclamation-circle"></i> What We Don't Handle (Currently)</h3>
                    <ul class="commitment-list not-handled">
                        <li>Financial transactions or payments</li>
                        <li>Legal contract enforcement</li>
                        <li>Identity verification systems</li>
                        <li>Regional/national job markets</li>
                        <li>Transportation arrangements</li>
                        <li>Equipment provision</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="section" id="timeline">
        <div class="container">
            <h2 class="section-title">The Journey Ahead</h2>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>Pilot Launch</h4>
                        <p><strong>Q1 2026</strong></p>
                        <p>Initial rollout with 50 pioneering users, focusing on core matching features and gathering feedback.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>Community Expansion</h4>
                        <p><strong>Q2 2026</strong></p>
                        <p>Scale to 200+ users, implement enhanced matching algorithms, and add notification systems.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>Full Implementation</h4>
                        <p><strong>Q3 2026</strong></p>
                        <p>Barangay-wide adoption with all features operational, including admin dashboard and reporting.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <h4>Future Roadmap</h4>
                        <p><strong>2027+</strong></p>
                        <p>Skill certification, user rating systems, expanded services, and potential multi-barangay integration.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact/Join Section -->
    <section class="section" id="contact" style="background-color: #f0f7f0; text-align: center;">
        <div class="container">
            <h2 class="section-title">Join Our Pilot Program</h2>
            <p style="max-width: 700px; margin: 0 auto 40px; font-size: 1.1rem;">
                Be among the first to experience AgriLink Baryo and help shape its future. As a pilot participant, you'll receive personalized support and influence feature development.
            </p>
            
            <div style="max-width: 600px; margin: 0 auto; background-color: white; padding: 40px; border-radius: 15px; box-shadow: var(--shadow);">
                <h3 style="color: var(--primary-green); margin-bottom: 30px;">Register Your Interest</h3>
                
                <form id="pilotForm" style="text-align: left;">
                    <div style="margin-bottom: 20px;">
                        <label for="name" style="display: block; margin-bottom: 8px; font-weight: 500;">Full Name</label>
                        <input type="text" id="name" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem;" required>
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label for="email" style="display: block; margin-bottom: 8px; font-weight: 500;">Email Address</label>
                        <input type="email" id="email" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem;" required>
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label for="role" style="display: block; margin-bottom: 8px; font-weight: 500;">Primary Role</label>
                        <select id="role" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem;" required>
                            <option value="" disabled selected>Select your role</option>
                            <option value="farmer">Farmer/Landowner</option>
                            <option value="laborer">Agricultural Laborer</option>
                            <option value="both">Both Farmer and Laborer</option>
                            <option value="barangay">Barangay Official</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div style="margin-bottom: 30px;">
                        <label for="message" style="display: block; margin-bottom: 8px; font-weight: 500;">Why are you interested in AgriLink Baryo?</label>
                        <textarea id="message" rows="4" style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; resize: vertical;"></textarea>
                    </div>
                    
                    <button type="submit" class="cta-button" style="width: 100%; font-size: 1.1rem; padding: 15px;">
                        Submit Application <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
                
                <p id="formMessage" style="margin-top: 20px; display: none; padding: 15px; border-radius: 8px;"></p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h3>AgriLink Baryo</h3>
                    <p style="color: #e0e0e0; margin-bottom: 20px;">Connecting farms, empowering hands. A community-driven initiative for sustainable agricultural employment.</p>
                    <p style="color: #a5d6a7;"><i class="fas fa-quote-left"></i> Sama-samang pag-unlad, teknolohiya ang gabay. <i class="fas fa-quote-right"></i></p>
                </div>
                
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#hero">Home</a></li>
                        <li><a href="#why">Why AgriLink</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#commitment">Our Commitment</a></li>
                        <li><a href="#timeline">Roadmap</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Contact</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-user"></i> Racman N. Montes</li>
                        <li><i class="fas fa-graduation-cap"></i> BSIT 3B Researcher</li>
                        <li><i class="fas fa-calendar"></i> Project Launch: 2026</li>
                        <li><i class="fas fa-map-marker-alt"></i> Barangay-Level Implementation</li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Supported By</h3>
                    <ul class="footer-links">
                        <li>Department of Agriculture Digital Roadmap</li>
                        <li>UN Sustainable Development Goals</li>
                        <li>Philippine Development Plan 2023-2028</li>
                        <li>Community-Driven Innovation</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>© 2025 Pudoc East. A thesis project dedicated to Philippine agricultural communities. All rights reserved.</p>
                <p style="margin-top: 10px;">Design & Development: Racman N. Montes | BSIT 3B</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const navLinks = document.getElementById('navLinks');
        
        mobileMenuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            mobileMenuBtn.innerHTML = navLinks.classList.contains('active') 
                ? '<i class="fas fa-times"></i>' 
                : '<i class="fas fa-bars"></i>';
        });
        
        // Close mobile menu when clicking a link
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            });
        });
        
        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
        
        // Tab functionality
        const tabBtns = document.querySelectorAll('.tab-btn');
        const tabContents = document.querySelectorAll('.tab-content');
        
        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons and contents
                tabBtns.forEach(b => b.classList.remove('active'));
                tabContents.forEach(c => c.classList.remove('active'));
                
                // Add active class to clicked button
                btn.classList.add('active');
                
                // Show corresponding content
                const tabId = btn.getAttribute('data-tab');
                document.getElementById(`${tabId}-tab`).classList.add('active');
            });
        });
        
        // Form submission
        const pilotForm = document.getElementById('pilotForm');
        const formMessage = document.getElementById('formMessage');
        
        pilotForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            // Get form values
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const role = document.getElementById('role').value;
            const message = document.getElementById('message').value;
            
            // In a real implementation, you would send this data to a server
            // For now, we'll just show a success message
            formMessage.textContent = `Thank you, ${name}! Your interest in the AgriLink Baryo pilot program has been registered. We will contact you at ${email} with further details.`;
            formMessage.style.display = 'block';
            formMessage.style.backgroundColor = 'rgba(76, 175, 80, 0.1)';
            formMessage.style.color = 'var(--primary-green)';
            formMessage.style.border = '1px solid var(--secondary-green)';
            
            // Reset form
            pilotForm.reset();
            
            // Scroll to message
            formMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Hide message after 8 seconds
            setTimeout(() => {
                formMessage.style.display = 'none';
            }, 8000);
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Add animation to elements when they come into view
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);
        
        // Observe elements for animation
        document.querySelectorAll('.why-card, .feature-item, .timeline-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
            observer.observe(el);
        });
    </script>
</body>
</html>