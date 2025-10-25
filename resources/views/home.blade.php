{{-- ===== HOME PAGE TEMPLATE ===== --}}
{{-- This template extends the main layout and defines the home page content --}}
@extends('layouts.app')

{{-- ===== CONTENT SECTION ===== --}}
{{-- This section injects content into the main layout's @yield('content') area --}}
@section('content')
{{-- ===== HERO SECTION ===== --}}
{{-- Main banner section with call-to-action buttons --}}
<section class="hero">
    <div class="hero-content">
        {{-- Main heading for the hero section --}}
        <h1>Welcome to Carify</h1>
        {{-- Subtitle describing the platform --}}
        <p class="hero-subtitle">Your trusted platform for buying and selling cars and auto parts</p>
        {{-- Call-to-action buttons container --}}
        <div class="cta-buttons">
            {{-- Primary button to browse cars --}}
            <a href="{{ route('products') }}" class="btn btn-primary">Browse Cars</a>
            {{-- Secondary button to shop parts --}}
            <a href="{{ route('products') }}" class="btn btn-secondary">Shop Parts</a>
        </div>
    </div>
</section>

{{-- ===== FEATURES SECTION ===== --}}
{{-- Section highlighting key features of Carify --}}
<section class="features">
    {{-- Section heading --}}
    <h2 class="section-title">Why Choose Carify?</h2>
    {{-- Grid layout for feature cards --}}
    <div class="features-grid">
        {{-- Feature Card 1: Car Buying --}}
        <div class="feature-card">
            <div class="feature-icon">🏎️</div>
            <h3>Buy Quality Cars</h3>
            <p>Find your dream car from our verified sellers with complete history reports</p>
        </div>
        {{-- Feature Card 2: Parts --}}
        <div class="feature-card">
            <div class="feature-icon">🔧</div>
            <h3>Genuine Parts</h3>
            <p>Original and aftermarket parts for all your vehicle repair and maintenance needs</p>
        </div>
        {{-- Feature Card 3: Selling --}}
        <div class="feature-card">
            <div class="feature-icon">💰</div>
            <h3>Sell Easily</h3>
            <p>List your car or parts quickly with our simple and secure selling process</p>
        </div>
        {{-- Feature Card 4: Verification --}}
        <div class="feature-card">
            <div class="feature-icon">🛡️</div>
            <h3>Verified Sellers</h3>
            <p>All our sellers are verified to ensure safe and reliable transactions</p>
        </div>
    </div>
</section>

{{-- ===== STATISTICS SECTION ===== --}}
{{-- Section displaying company statistics and achievements --}}
<section class="stats">
    <div class="stats-grid">
        {{-- Stat Item 1: Cars Sold --}}
        <div class="stat-item">
            <h3>500+</h3>
            <p>Cars Sold</p>
        </div>
        {{-- Stat Item 2: Parts Available --}}
        <div class="stat-item">
            <h3>1000+</h3>
            <p>Parts Available</p>
        </div>
        {{-- Stat Item 3: Happy Customers --}}
        <div class="stat-item">
            <h3>200+</h3>
            <p>Happy Customers</p>
        </div>
    </div>
</section>

{{-- ===== PAGE-SPECIFIC STYLES ===== --}}
{{-- These styles only apply to the home page content --}}
<style>
    /* ===== HERO SECTION STYLES ===== */
    .hero {
        /* Purple to blue gradient background */
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 4rem 2rem;
        text-align: center;
        border-radius: 15px;
        margin-bottom: 3rem;
    }
    
    /* Main hero heading */
    .hero-content h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
        font-weight: 700;
    }
    
    /* Hero subtitle text */
    .hero-subtitle {
        font-size: 1.3rem;
        margin-bottom: 2rem;
        /* Slightly transparent for subtle effect */
        opacity: 0.9;
    }
    
    /* Call-to-action buttons container */
    .cta-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        /* Allow buttons to wrap on small screens */
        flex-wrap: wrap;
    }
    
    /* Base button styles */
    .btn {
        padding: 1rem 2rem;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        /* Smooth transition for hover effects */
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    /* Primary button (orange background) */
    .btn-primary {
        background: #f39c12;
        color: white;
    }
    
    /* Secondary button (transparent with white border) */
    .btn-secondary {
        background: transparent;
        color: white;
        border: 2px solid white;
    }
    
    /* Button hover effects */
    .btn:hover {
        /* Lift button slightly on hover */
        transform: translateY(-2px);
        /* Add shadow for depth */
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    /* ===== FEATURES SECTION STYLES ===== */
    /* Section heading */
    .section-title {
        text-align: center;
        font-size: 2.5rem;
        margin-bottom: 3rem;
        color: #2c3e50;
    }
    
    /* Grid layout for feature cards */
    .features-grid {
        display: grid;
        /* Responsive grid: auto-fit with minimum 280px columns */
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 4rem;
    }
    
    /* Individual feature card */
    .feature-card {
        background: white;
        padding: 2.5rem 2rem;
        border-radius: 12px;
        text-align: center;
        /* Subtle shadow for card depth */
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        /* Smooth transitions for hover effects */
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    /* Feature card hover effects */
    .feature-card:hover {
        /* Lift card on hover */
        transform: translateY(-10px);
        /* Enhance shadow on hover for more depth */
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }
    
    /* Feature icon (emoji) styling */
    .feature-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }
    
    /* Feature card heading */
    .feature-card h3 {
        color: #2c3e50;
        margin-bottom: 1rem;
        font-size: 1.4rem;
    }
    
    /* Feature card description text */
    .feature-card p {
        color: #7f8c8d;
        line-height: 1.6;
    }
    
    /* ===== STATISTICS SECTION STYLES ===== */
    .stats {
        background: #34495e;
        color: white;
        padding: 3rem 2rem;
        border-radius: 15px;
    }
    
    /* Grid layout for statistics */
    .stats-grid {
        display: grid;
        /* Responsive grid for statistics */
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
        text-align: center;
    }
    
    /* Stat number styling */
    .stat-item h3 {
        font-size: 2.5rem;
        /* Orange color for numbers */
        color: #f39c12;
        margin-bottom: 0.5rem;
    }
    
    /* ===== RESPONSIVE DESIGN - MEDIA QUERIES ===== */
    
    /* === TABLET DEVICES (768px and below) === */
    @media screen and (max-width: 768px) {
        /* Smaller hero heading on tablet */
        .hero-content h1 {
            font-size: 2.2rem;
        }
        
        /* Smaller hero subtitle on tablet */
        .hero-subtitle {
            font-size: 1.1rem;
        }
        
        /* Smaller section titles on tablet */
        .section-title {
            font-size: 2rem;
        }
        
        /* Adjust feature grid for tablet */
        .features-grid {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        /* Reduce padding on feature cards for tablet */
        .feature-card {
            padding: 2rem 1.5rem;
        }
    }
    
    /* === MOBILE DEVICES (480px and below) === */
    @media screen and (max-width: 480px) {
        /* Adjust hero section for mobile */
        .hero {
            padding: 3rem 1rem;
            margin-bottom: 2rem;
        }
        
        /* Smaller hero heading on mobile */
        .hero-content h1 {
            font-size: 1.8rem;
        }
        
        /* Smaller hero subtitle on mobile */
        .hero-subtitle {
            font-size: 1rem;
        }
        
        /* Stack buttons vertically on mobile */
        .cta-buttons {
            flex-direction: column;
            align-items: center;
        }
        
        /* Fixed width buttons on mobile */
        .btn {
            width: 200px;
            text-align: center;
        }
        
        /* Smaller section titles on mobile */
        .section-title {
            font-size: 1.6rem;
            margin-bottom: 2rem;
        }
        
        /* Single column layout for features on mobile */
        .features-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        /* Adjust stats section padding for mobile */
        .stats {
            padding: 2rem 1rem;
        }
        
        /* Single column layout for stats on mobile */
        .stats-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
    }
    
    /* === LARGE DESKTOP (1200px and above) === */
    @media screen and (min-width: 1200px) {
        /* Larger hero heading on big screens */
        .hero-content h1 {
            font-size: 3.5rem;
        }
        
        /* 4-column layout for features on large screens */
        .features-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }
</style>
@endsection