{{-- ===== REGISTER PAGE TEMPLATE ===== --}}
@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        {{-- ===== REGISTER HEADER ===== --}}
        <div class="auth-header">
            <h1>Create Your Account</h1>
            <p>Join Carify as a buyer or seller</p>
        </div>

        {{-- ===== REGISTER FORM ===== --}}
        <form class="auth-form">
            {{-- ===== ACCOUNT TYPE SELECTION ===== --}}
            <div class="form-section">
                <h3>I want to join as:</h3>
                <div class="account-type-selection">
                    {{-- Buyer Option --}}
                    <div class="account-type-option">
                        <input type="radio" id="buyer" name="accountType" value="buyer" checked>
                        <label for="buyer" class="account-type-label">
                            <div class="account-icon">🛒</div>
                            <div class="account-details">
                                <h4>Buyer</h4>
                                <p>I want to buy cars and parts</p>
                            </div>
                        </label>
                    </div>

                    {{-- Seller Option --}}
                    <div class="account-type-option">
                        <input type="radio" id="seller" name="accountType" value="seller">
                        <label for="seller" class="account-type-label">
                            <div class="account-icon">🏪</div>
                            <div class="account-details">
                                <h4>Seller</h4>
                                <p>I want to sell cars and parts</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            {{-- ===== PERSONAL INFORMATION ===== --}}
            <div class="form-section">
                <h3>Personal Information</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="firstName">First Name</label>
                        <input type="text" id="firstName" name="firstName" required placeholder="Enter first name">
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name</label>
                        <input type="text" id="lastName" name="lastName" required placeholder="Enter last name">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required placeholder="Enter your phone number">
                </div>
            </div>

            {{-- ===== SELLER-SPECIFIC FIELDS (Hidden by default) ===== --}}
            <div class="form-section seller-fields" style="display: none;">
                <h3>Seller Information</h3>
                <div class="form-group">
                    <label for="businessName">Business Name</label>
                    <input type="text" id="businessName" name="businessName" placeholder="Enter business name (optional)">
                </div>

                <div class="form-group">
                    <label for="businessType">Business Type</label>
                    <select id="businessType" name="businessType">
                        <option value="">Select business type</option>
                        <option value="dealership">Car Dealership</option>
                        <option value="individual">Individual Seller</option>
                        <option value="mechanic">Auto Mechanic</option>
                        <option value="parts-store">Parts Store</option>
                    </select>
                </div>
            </div>

            {{-- ===== PASSWORD ===== --}}
            <div class="form-section">
                <h3>Security</h3>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Create a password">
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" required placeholder="Confirm your password">
                </div>
            </div>

            {{-- ===== TERMS AND CONDITIONS ===== --}}
            <div class="form-section">
                <div class="terms-agreement">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">I agree to the <a href="#">Terms and Conditions</a> and <a href="#">Privacy Policy</a></label>
                </div>
            </div>

            {{-- ===== SUBMIT BUTTON ===== --}}
            <button type="submit" class="auth-btn">Create Account</button>

            {{-- ===== LOGIN LINK ===== --}}
            <div class="auth-footer">
                <p>Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
            </div>
        </form>
    </div>
</div>

<style>
    /* ===== AUTH CONTAINER STYLES ===== */
    .auth-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        padding: 2rem;
    }

    .auth-card {
        background: white;
        padding: 3rem;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 500px;
    }

    /* ===== AUTH HEADER STYLES ===== */
    .auth-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .auth-header h1 {
        color: #2c3e50;
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .auth-header p {
        color: #7f8c8d;
        font-size: 1rem;
    }

    /* ===== FORM SECTION STYLES ===== */
    .form-section {
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid #ecf0f1;
    }

    .form-section:last-child {
        border-bottom: none;
        margin-bottom: 1rem;
    }

    .form-section h3 {
        color: #2c3e50;
        margin-bottom: 1.5rem;
        font-size: 1.2rem;
    }

    /* ===== ACCOUNT TYPE SELECTION STYLES ===== */
    .account-type-selection {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .account-type-option input[type="radio"] {
        display: none;
    }

    .account-type-label {
        display: block;
        padding: 1.5rem;
        border: 2px solid #ecf0f1;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
    }

    .account-type-option input[type="radio"]:checked + .account-type-label {
        border-color: #3498db;
        background: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.2);
    }

    .account-icon {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }

    .account-details h4 {
        color: #2c3e50;
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }

    .account-details p {
        color: #7f8c8d;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    /* ===== FORM STYLES ===== */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .form-group {
        margin-bottom: 1.2rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #2c3e50;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 0.8rem;
        border: 2px solid #ecf0f1;
        border-radius: 6px;
        font-size: 0.9rem;
        transition: border-color 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #3498db;
    }

    /* ===== TERMS AND CONDITIONS STYLES ===== */
    .terms-agreement {
        display: flex;
        align-items: flex-start;
        gap: 0.8rem;
    }

    .terms-agreement input[type="checkbox"] {
        margin-top: 0.2rem;
    }

    .terms-agreement label {
        font-size: 0.9rem;
        color: #7f8c8d;
        line-height: 1.4;
    }

    .terms-agreement a {
        color: #3498db;
        text-decoration: none;
    }

    .terms-agreement a:hover {
        text-decoration: underline;
    }

    /* ===== AUTH BUTTON STYLES ===== */
    .auth-btn {
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        margin-bottom: 1.5rem;
    }

    .auth-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
    }

    /* ===== AUTH FOOTER STYLES ===== */
    .auth-footer {
        text-align: center;
    }

    .auth-footer p {
        color: #7f8c8d;
        font-size: 0.9rem;
    }

    .auth-footer a {
        color: #3498db;
        text-decoration: none;
        font-weight: 600;
    }

    .auth-footer a:hover {
        text-decoration: underline;
    }

    /* ===== RESPONSIVE DESIGN ===== */
    @media screen and (max-width: 768px) {
        .auth-container {
            padding: 1rem;
        }

        .auth-card {
            padding: 2rem;
        }

        .account-type-selection {
            grid-template-columns: 1fr;
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }

    @media screen and (max-width: 480px) {
        .auth-card {
            padding: 1.5rem;
        }

        .auth-header h1 {
            font-size: 1.6rem;
        }
    }
</style>

@endsection