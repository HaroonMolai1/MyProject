{{-- ===== CONTACT PAGE TEMPLATE ===== --}}
{{-- This template extends the main layout and defines the contact page content --}}
@extends('layouts.app')

{{-- ===== CONTENT SECTION ===== --}}
{{-- This section injects content into the main layout's @yield('content') area --}}
@section('content')
{{-- ===== PAGE HEADER ===== --}}
{{-- Main page title --}}
<h1 class="page-title">Contact Us</h1>

{{-- ===== CONTACT CONTAINER ===== --}}
{{-- Two-column layout for contact information and contact form --}}
<div class="contact-container">
    {{-- ===== LEFT COLUMN: CONTACT INFORMATION ===== --}}
    <div class="contact-info">
        {{-- Section heading --}}
        <h2>Get In Touch</h2>
        {{-- Introductory text --}}
        <p>We'd love to hear from you. Choose the most convenient way to reach us.</p>
        
        {{-- ===== CONTACT METHODS ===== --}}
        {{-- Container for different contact methods --}}
        <div class="contact-methods">
            {{-- Contact Method 1: Visit Us --}}
            <div class="contact-method">
                <div class="method-icon">📍</div>
                <div class="method-details">
                    <h3>Visit Us</h3>
                    <p>123 Auto Street<br>Car City, CC 12345</p>
                </div>
            </div>
            
            {{-- Contact Method 2: Call Us --}}
            <div class="contact-method">
                <div class="method-icon">📞</div>
                <div class="method-details">
                    <h3>Call Us</h3>
                    <p>+1 (234) 567-8900<br>Mon-Fri: 9AM-6PM</p>
                </div>
            </div>
            
            {{-- Contact Method 3: Email Us --}}
            <div class="contact-method">
                <div class="method-icon">✉️</div>
                <div class="method-details">
                    <h3>Email Us</h3>
                    <p>haroon@carify.com<br>support@carify.com</p>
                </div>
            </div>
        </div>
    </div>
    
    {{-- ===== RIGHT COLUMN: CONTACT FORM ===== --}}
    <div class="contact-form-container">
        {{-- Form section heading --}}
        <h2>Send Us a Message</h2>
        {{-- Contact form --}}
        <form class="contact-form">
            {{-- Form Group 1: Full Name --}}
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" required placeholder="Enter your full name">
            </div>
            
            {{-- Form Group 2: Email Address --}}
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="Enter your email">
            </div>
            
            {{-- Form Group 3: Phone Number --}}
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number">
            </div>
            
            {{-- Form Group 4: Subject --}}
            <div class="form-group">
                <label for="subject">Subject</label>
                <select id="subject" name="subject" required>
                    <option value="">Select a subject</option>
                    <option value="car-inquiry">Car Inquiry</option>
                    <option value="parts-inquiry">Parts Inquiry</option>
                    <option value="selling">Selling My Car</option>
                    <option value="support">Technical Support</option>
                    <option value="other">Other</option>
                </select>
            </div>
            
            {{-- Form Group 5: Message --}}
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required placeholder="Enter your message..."></textarea>
            </div>
            
            {{-- Submit Button --}}
            <button type="submit" class="submit-btn">Send Message</button>
        </form>
    </div>
</div>

{{-- ===== PAGE-SPECIFIC STYLES ===== --}}
{{-- These styles only apply to the contact page content --}}
<style>
    /* ===== PAGE TITLE STYLES ===== */
    .page-title {
        text-align: center;
        font-size: 2.5rem;
        margin-bottom: 3rem;
        color: #2c3e50;
    }
    
    /* ===== CONTACT CONTAINER STYLES ===== */
    .contact-container {
        display: grid;
        /* Two equal columns for contact info and form */
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        max-width: 1000px;
        margin: 0 auto;
    }
    
    /* ===== CONTACT INFORMATION STYLES ===== */
    .contact-info h2, .contact-form-container h2 {
        color: #2c3e50;
        margin-bottom: 1rem;
        font-size: 1.8rem;
    }
    
    .contact-info p {
        color: #7f8c8d;
        margin-bottom: 2rem;
        line-height: 1.6;
    }
    
    /* Contact methods container */
    .contact-methods {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    /* Individual contact method card */
    .contact-method {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.5rem;
        background: white;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    
    /* Hover effect for contact method cards */
    .contact-method:hover {
        transform: translateX(5px);
    }
    
    /* Contact method icon styling */
    .method-icon {
        font-size: 1.5rem;
        background: #3498db;
        color: white;
        padding: 0.8rem;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Contact method details */
    .method-details h3 {
        color: #2c3e50;
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }
    
    .method-details p {
        color: #7f8c8d;
        margin: 0;
        line-height: 1.5;
    }
    
    /* ===== CONTACT FORM STYLES ===== */
    .contact-form-container {
        background: white;
        padding: 2.5rem;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    /* Form group spacing */
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    /* Form label styling */
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #2c3e50;
        font-weight: 600;
    }
    
    /* Form input, select, and textarea styling */
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 1rem;
        border: 2px solid #ecf0f1;
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }
    
    /* Focus states for form elements */
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #3498db;
    }
    
    /* Submit button styling */
    .submit-btn {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        border: none;
        padding: 1.2rem 2.5rem;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    /* Submit button hover effects */
    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
    }
    
    /* ===== RESPONSIVE DESIGN - MEDIA QUERIES ===== */
    
    /* === TABLET DEVICES (768px and below) === */
    @media screen and (max-width: 768px) {
        /* Stack columns vertically on tablet */
        .contact-container {
            grid-template-columns: 1fr;
            gap: 3rem;
        }
        
        /* Reduce form container padding on tablet */
        .contact-form-container {
            padding: 2rem;
        }
        
        /* Smaller page title on tablet */
        .page-title {
            font-size: 2rem;
        }
    }
    
    /* === MOBILE DEVICES (480px and below) === */
    @media screen and (max-width: 480px) {
        /* Smaller page title on mobile */
        .page-title {
            font-size: 1.8rem;
            margin-bottom: 2rem;
        }
        
        /* Reduce gap between sections on mobile */
        .contact-container {
            gap: 2rem;
        }
        
        /* Further reduce form container padding on mobile */
        .contact-form-container {
            padding: 1.5rem;
        }
        
        /* Stack contact method content vertically on mobile */
        .contact-method {
            flex-direction: column;
            text-align: center;
            padding: 1rem;
        }
        
        /* Center method icon on mobile */
        .method-icon {
            align-self: center;
        }
        
        /* Smaller form element padding on mobile */
        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 0.8rem;
        }
        
        /* Smaller submit button on mobile */
        .submit-btn {
            padding: 1rem 2rem;
        }
    }
    
    /* === LARGE DESKTOP (1200px and above) === */
    @media screen and (min-width: 1200px) {
        /* Increase gap between columns on large screens */
        .contact-container {
            gap: 5rem;
        }
    }
</style>
@endsection