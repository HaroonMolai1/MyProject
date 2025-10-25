{{-- ===== PRODUCTS PAGE TEMPLATE ===== --}}
{{-- This template extends the main layout and defines the products page content --}}
@extends('layouts.app')

{{-- ===== CONTENT SECTION ===== --}}
{{-- This section injects content into the main layout's @yield('content') area --}}
@section('content')
{{-- ===== PAGE HEADER ===== --}}
{{-- Main page title --}}
<h1 class="page-title">Our Products</h1>

{{-- ===== PRODUCTS CONTAINER ===== --}}
<div class="products-container">
    {{-- ===== CARS SECTION ===== --}}
    {{-- Section for complete cars category --}}
    <section class="category-section">
        {{-- Section heading with car emoji --}}
        <h2 class="category-title">🚗 Complete Cars</h2>
        {{-- Grid layout for car products --}}
        <div class="products-grid">
            {{-- Product Card 1: Sedan Cars --}}
            <div class="product-card">
                <div class="product-image">🛻</div>
                <h3>Sedan Cars</h3>
                <p>Family cars with comfort and style</p>
                <span class="price">From $15,000</span>
                {{-- Button to view sedan car details --}}
                <button class="view-btn" onclick="showProductDetails('sedan')">View Details</button>
            </div>
            
            {{-- Product Card 2: SUV Vehicles --}}
            <div class="product-card">
                <div class="product-image">🚙</div>
                <h3>SUV Vehicles</h3>
                <p>Spacious and powerful SUVs</p>
                <span class="price">From $25,000</span>
                {{-- Button to view SUV details --}}
                <button class="view-btn" onclick="showProductDetails('suv')">View Details</button>
            </div>
            
            {{-- Product Card 3: Sports Cars --}}
            <div class="product-card">
                <div class="product-image">🏎️</div>
                <h3>Sports Cars</h3>
                <p>High-performance sports vehicles</p>
                <span class="price">From $40,000</span>
                {{-- Button to view sports car details --}}
                <button class="view-btn" onclick="showProductDetails('sports')">View Details</button>
            </div>
            
            {{-- Product Card 4: Commercial Vehicles --}}
            <div class="product-card">
                <div class="product-image">🚐</div>
                <h3>Commercial Vehicles</h3>
                <p>Vans and trucks for business</p>
                <span class="price">From $20,000</span>
                {{-- Button to view commercial vehicle details --}}
                <button class="view-btn" onclick="showProductDetails('commercial')">View Details</button>
            </div>
        </div>
    </section>
    
    {{-- ===== PARTS SECTION ===== --}}
    {{-- Section for car parts and accessories category --}}
    <section class="category-section">
        {{-- Section heading with tools emoji --}}
        <h2 class="category-title">🔧 Car Parts & Accessories</h2>
        {{-- Grid layout for parts products --}}
        <div class="products-grid">
            {{-- Product Card 1: Engine Parts --}}
            <div class="product-card">
                <div class="product-image">⚙️</div>
                <h3>Engine Parts</h3>
                <p>Complete engine components</p>
                <span class="price">From $50</span>
                {{-- Button to view engine parts details --}}
                <button class="view-btn" onclick="showProductDetails('engine-parts')">View Details</button>
            </div>
            
            {{-- Product Card 2: Brake Systems --}}
            <div class="product-card">
                <div class="product-image">🛑</div>
                <h3>Brake Systems</h3>
                <p>Brake pads, discs, and kits</p>
                <span class="price">From $30</span>
                {{-- Button to view brake systems details --}}
                <button class="view-btn" onclick="showProductDetails('brake-systems')">View Details</button>
            </div>
            
            {{-- Product Card 3: Electrical Parts --}}
            <div class="product-card">
                <div class="product-image">🔋</div>
                <h3>Electrical Parts</h3>
                <p>Batteries, alternators, starters</p>
                <span class="price">From $40</span>
                {{-- Button to view electrical parts details --}}
                <button class="view-btn" onclick="showProductDetails('electrical-parts')">View Details</button>
            </div>
            
            {{-- Product Card 4: Wheels & Tires --}}
            <div class="product-card">
                <div class="product-image">🛞</div>
                <h3>Wheels & Tires</h3>
                <p>Alloy wheels and premium tires</p>
                <span class="price">From $80</span>
                {{-- Button to view wheels & tires details --}}
                <button class="view-btn" onclick="showProductDetails('wheels-tires')">View Details</button>
            </div>
        </div>
    </section>
</div>

{{-- ===== PRODUCT DETAILS MODAL ===== --}}
{{-- Hidden modal that appears when viewing product details --}}
<div id="productModal" class="modal">
    <div class="modal-content">
        {{-- Close button for the modal --}}
        <span class="close-btn" onclick="closeModal()">&times;</span>
        {{-- Dynamic content area - populated by JavaScript --}}
        <div id="modalContent">
            {{-- Product details will be loaded here dynamically --}}
        </div>
    </div>
</div>

{{-- ===== PAGE-SPECIFIC STYLES ===== --}}
{{-- These styles only apply to the products page content --}}
<style>
    /* ===== PAGE TITLE STYLES ===== */
    .page-title {
        text-align: center;
        font-size: 2.5rem;
        margin-bottom: 3rem;
        color: #2c3e50;
    }
    
    /* ===== CATEGORY SECTION STYLES ===== */
    .category-section {
        margin-bottom: 4rem;
    }
    
    .category-title {
        font-size: 2rem;
        color: #34495e;
        margin-bottom: 2rem;
        padding-bottom: 0.5rem;
        /* Blue underline for section titles */
        border-bottom: 3px solid #3498db;
    }
    
    /* ===== PRODUCTS GRID STYLES ===== */
    .products-grid {
        display: grid;
        /* Responsive grid: auto-fit with minimum 280px columns */
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }
    
    /* ===== PRODUCT CARD STYLES ===== */
    .product-card {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        /* Subtle shadow for card depth */
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        /* Smooth transitions for hover effects */
        transition: all 0.3s ease;
        /* Light border for card definition */
        border: 1px solid #ecf0f1;
    }
    
    /* Product card hover effects */
    .product-card:hover {
        /* Lift card on hover */
        transform: translateY(-5px);
        /* Enhance shadow on hover for more depth */
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    /* Product image/icon styling */
    .product-image {
        font-size: 3rem;
        margin-bottom: 1rem;
    }
    
    /* Product card heading */
    .product-card h3 {
        color: #2c3e50;
        margin-bottom: 1rem;
        font-size: 1.3rem;
    }
    
    /* Product card description */
    .product-card p {
        color: #7f8c8d;
        margin-bottom: 1rem;
        line-height: 1.5;
    }
    
    /* Price styling */
    .price {
        display: block;
        font-size: 1.2rem;
        font-weight: bold;
        /* Red color for prices */
        color: #e74c3c;
        margin-bottom: 1.5rem;
    }
    
    /* ===== VIEW BUTTON STYLES ===== */
    .view-btn {
        background: #3498db;
        color: white;
        border: none;
        padding: 0.8rem 2rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: background 0.3s ease;
        width: 100%;
    }
    
    /* View button hover effects */
    .view-btn:hover {
        background: #2980b9;
        transform: translateY(-2px);
    }
    
    /* ===== MODAL STYLES ===== */
    /* Modal overlay - hidden by default */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        /* Semi-transparent black background */
        background-color: rgba(0,0,0,0.5);
        /* Fade in animation */
        animation: fadeIn 0.3s ease;
    }
    
    /* Modal content box */
    .modal-content {
        background-color: white;
        margin: 5% auto;
        padding: 0;
        border-radius: 15px;
        width: 90%;
        max-width: 600px;
        position: relative;
        /* Slide in animation */
        animation: slideIn 0.3s ease;
    }
    
    /* Modal close button */
    .close-btn {
        position: absolute;
        right: 20px;
        top: 15px;
        font-size: 2rem;
        cursor: pointer;
        color: #7f8c8d;
        z-index: 1001;
    }
    
    /* Close button hover effect */
    .close-btn:hover {
        color: #e74c3c;
    }
    
    /* Modal content area */
    #modalContent {
        padding: 3rem 2rem 2rem;
    }
    
    /* ===== PRODUCT DETAIL STYLES (within modal) ===== */
    .product-detail-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .product-detail-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
    }
    
    .product-detail-title {
        font-size: 2rem;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .product-detail-price {
        font-size: 1.5rem;
        color: #e74c3c;
        font-weight: bold;
        margin-bottom: 1rem;
    }
    
    /* Features list styling */
    .product-features {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 10px;
        margin: 1.5rem 0;
    }
    
    .product-features h4 {
        color: #2c3e50;
        margin-bottom: 1rem;
    }
    
    .product-features ul {
        list-style: none;
        padding: 0;
    }
    
    .product-features li {
        padding: 0.5rem 0;
        border-bottom: 1px solid #ecf0f1;
        display: flex;
        align-items: center;
    }
    
    /* Custom checkmark for feature list */
    .product-features li:before {
        content: "✓";
        color: #27ae60;
        font-weight: bold;
        margin-right: 0.5rem;
    }
    
    /* Contact seller button */
    .contact-seller-btn {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        width: 100%;
        transition: all 0.3s ease;
        margin-top: 1rem;
    }
    
    /* Contact button hover effects */
    .contact-seller-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
    }
    
    /* ===== ANIMATIONS ===== */
    /* Fade in animation for modal */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    /* Slide in animation for modal content */
    @keyframes slideIn {
        from { transform: translateY(-50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    
    /* ===== RESPONSIVE DESIGN - MEDIA QUERIES ===== */
    
    /* === TABLET DEVICES (768px and below) === */
    @media screen and (max-width: 768px) {
        /* Smaller page title on tablet */
        .page-title {
            font-size: 2rem;
            margin-bottom: 2rem;
        }
        
        /* Smaller category titles on tablet */
        .category-title {
            font-size: 1.6rem;
        }
        
        /* Adjust product grid for tablet */
        .products-grid {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        /* Reduce padding on product cards for tablet */
        .product-card {
            padding: 1.5rem;
        }
        
        /* Adjust modal positioning for tablet */
        .modal-content {
            margin: 10% auto;
            width: 95%;
        }
        
        /* Reduce modal content padding for tablet */
        #modalContent {
            padding: 2rem 1.5rem 1.5rem;
        }
    }
    
    /* === MOBILE DEVICES (480px and below) === */
    @media screen and (max-width: 480px) {
        /* Smaller page title on mobile */
        .page-title {
            font-size: 1.8rem;
        }
        
        /* Smaller category titles on mobile */
        .category-title {
            font-size: 1.4rem;
        }
        
        /* Single column layout for products on mobile */
        .products-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        /* Reduce section margins on mobile */
        .category-section {
            margin-bottom: 3rem;
        }
        
        /* Smaller product detail title in modal */
        .product-detail-title {
            font-size: 1.6rem;
        }
        
        /* Smaller product icon in modal */
        .product-detail-icon {
            font-size: 3rem;
        }
    }
    
    /* === LARGE DESKTOP (1200px and above) === */
    @media screen and (min-width: 1200px) {
        /* 4-column layout for products on large screens */
        .products-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }
</style>
@endsection