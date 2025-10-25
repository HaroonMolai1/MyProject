{{-- ===== LOGIN PAGE TEMPLATE ===== --}}
@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        {{-- ===== LOGIN HEADER ===== --}}
        <div class="auth-header">
            <h1>Welcome Back</h1>
            <p>Sign in to your Carify account</p>
        </div>

        {{-- ===== LOGIN FORM ===== --}}
        <form class="auth-form">
            {{-- ===== ACCOUNT TYPE SELECTION ===== --}}
            <div class="form-section">
                <h3>I am signing in as:</h3>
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

            {{-- ===== LOGIN CREDENTIALS ===== --}}
            <div class="form-section">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required placeholder="Enter your email">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password">
                </div>

                {{-- ===== REMEMBER ME & FORGOT PASSWORD ===== --}}
                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <div class="forgot-password">
                        <a href="#">Forgot password?</a>
                    </div>
                </div>
            </div>

            {{-- ===== SUBMIT BUTTON ===== --}}
            <button type="submit" class="auth-btn">Sign In</button>

            {{-- ===== REGISTER LINK ===== --}}
            <div class="auth-footer">
                <p>Don't have an account? <a href="{{ route('register') }}">Create Account</a></p>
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
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #2c3e50;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .form-group input {
        width: 100%;
        padding: 0.8rem;
        border: 2px solid #ecf0f1;
        border-radius: 6px;
        font-size: 0.9rem;
        transition: border-color 0.3s ease;
    }

    .form-group input:focus {
        outline: none;
        border-color: #3498db;
    }

    /* ===== FORM OPTIONS STYLES ===== */
    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1rem;
    }

    .remember-me {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .remember-me input[type="checkbox"] {
        margin: 0;
    }

    .remember-me label {
        color: #7f8c8d;
        font-size: 0.9rem;
        margin: 0;
        cursor: pointer;
    }

    .forgot-password a {
        color: #3498db;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .forgot-password a:hover {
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

        .form-options {
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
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