<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carify - Buy & Sell Cars & Parts</title>
    <style>
        /* ===== CSS RESET AND BASE STYLES ===== */
        /* Remove default browser margins and padding from all elements */
        * { 
            margin: 0; 
            padding: 0; 
            /* Include padding and border in element's total width and height */
            box-sizing: border-box; 
        }
        
        /* Main body styling - sets font, colors, and background */
        body { 
            font-family: 'Arial', sans-serif; 
            line-height: 1.6; 
            color: #333;
            background-color: #f8f9fa;
        }
        
        /* ===== HEADER STYLES ===== */
        .header { 
            /* Gradient background from dark blue (#2c3e50) to light blue (#3498db) */
            background: linear-gradient(135deg, #2c3e50, #3498db); 
            color: white; 
            padding: 1rem 0;
            /* Subtle shadow effect for depth */
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            /* Sticky header that stays at top when scrolling */
            position: sticky;
            top: 0;
            /* Ensure header stays above other content */
            z-index: 1000;
        }
        
        /* Navigation container - holds logo and menu links */
        .nav { 
            /* Flexbox layout for horizontal alignment */
            display: flex; 
            /* Space between logo (left) and navigation links (right) */
            justify-content: space-between; 
            align-items: center;
            /* Maximum width to prevent stretching on large screens */
            max-width: 1200px;
            /* Center the navigation within the header */
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        /* Logo styling - website brand name */
        .logo { 
            font-size: 1.8rem; 
            font-weight: bold; 
            color: white;
            text-decoration: none;
        }
        
        /* Navigation links container */
        .nav-links { 
            display: flex; 
            /* Space between each navigation item */
            gap: 2rem; 
            /* Remove default bullet points from list */
            list-style: none;
        }
        
        /* Individual navigation link styling */
        .nav-links a { 
            color: white; 
            text-decoration: none; 
            font-weight: 500;
            /* Smooth color transition on hover */
            transition: color 0.3s ease;
            padding: 0.5rem 1rem;
            /* Rounded corners for links */
            border-radius: 5px;
        }
        
        /* Hover effect for navigation links */
        .nav-links a:hover {
            /* Change text color to orange on hover */
            color: #f39c12;
            /* Light background on hover */
            background: rgba(255,255,255,0.1);
        }
        
        /* ===== MOBILE MENU BUTTON ===== */
        .menu-toggle {
            /* Hidden on desktop, shown only on mobile/tablet */
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }
        
        /* ===== MAIN CONTENT AREA ===== */
        .container { 
            /* Maximum content width for large screens */
            max-width: 1200px; 
            margin: 0 auto; 
            padding: 2rem;
            /* Minimum height to ensure content area is visible */
            min-height: 70vh;
        }
        
        /* ===== FOOTER STYLES ===== */
        .footer { 
            background: #2c3e50; 
            color: white; 
            text-align: center; 
            padding: 2rem; 
            /* Space above footer */
            margin-top: 3rem;
        }
        
        .footer p {
            margin: 0.5rem 0;
        }
        
        /* ===== RESPONSIVE DESIGN - MEDIA QUERIES ===== */
        
        /* === TABLET DEVICES (768px and below) === */
        @media screen and (max-width: 768px) {
            .nav {
                padding: 0 1rem;
                /* Allow items to wrap to next line on small screens */
                flex-wrap: wrap;
            }
            
            /* Show hamburger menu button on tablet/mobile */
            .menu-toggle {
                display: block;
            }
            
            /* Hide navigation links by default on mobile */
            .nav-links {
                display: none;
                /* Full width for mobile menu */
                width: 100%;
                /* Stack links vertically on mobile */
                flex-direction: column;
                gap: 0;
                margin-top: 1rem;
            }
            
            /* Show navigation when active class is added via JavaScript */
            .nav-links.active {
                display: flex;
            }
            
            /* Mobile navigation link styling */
            .nav-links a {
                display: block;
                padding: 1rem;
                /* Separator between menu items */
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }
            
            /* Reduce padding on mobile for more screen space */
            .container {
                padding: 1rem;
            }
        }
        
        /* === MOBILE DEVICES (480px and below) === */
        @media screen and (max-width: 480px) {
            /* Smaller logo on very small screens */
            .logo {
                font-size: 1.5rem;
            }
            
            /* Minimal padding on very small screens */
            .container {
                padding: 0.5rem;
            }
            
            /* Compact footer on mobile */
            .footer {
                padding: 1.5rem 1rem;
            }
            
            /* Smaller text on mobile footer */
            .footer p {
                font-size: 0.9rem;
            }
        }
        
        /* === LARGE DESKTOP (1200px and above) === */
        @media screen and (min-width: 1200px) {
            /* More padding on large screens for better spacing */
            .container {
                padding: 3rem 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- ===== HEADER SECTION ===== -->
    <header class="header">
        <nav class="nav">
            <!-- Website Logo - Links to Home Page -->
            <a href="{{ route('home') }}" class="logo">CARIFY</a>
            
            <!-- Mobile Menu Toggle Button (Hamburger Icon) -->
            <!-- Note: Requires JavaScript to function -->
            <button class="menu-toggle" id="menuToggle">☰</button>
            
            <!-- Main Navigation Menu -->
            <ul class="nav-links" id="navLinks">
                <!-- Home Page Link -->
                <li><a href="{{ route('home') }}">Home</a></li>
                <!-- Products Page Link -->
                <li><a href="{{ route('products') }}">Products</a></li>
                <!-- Contact Page Link -->
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- ===== MAIN CONTENT AREA ===== -->
    <!-- This is where page-specific content will be injected using Blade templating -->
    <!-- The @yield('content') directive will be replaced by actual page content -->
    <main class="container">
        @yield('content')
    </main>

    <!-- ===== FOOTER SECTION ===== -->
    <footer class="footer">
        <!-- Copyright Information -->
        <p>&copy; 2024 Carify. All rights reserved.</p>
        <!-- Website Tagline -->
        <p>Buying and Selling Cars & Parts Made Easy</p>
    </footer>

</body>
</html>