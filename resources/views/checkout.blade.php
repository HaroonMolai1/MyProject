{{-- ===== CHECKOUT PAGE TEMPLATE ===== --}}
{{-- This template extends the main layout and defines the checkout page content --}}
@extends('layouts.app')

@section('content')
{{-- ===== PAGE HEADER ===== --}}
<h1 class="page-title">Checkout</h1>

{{-- ===== CHECKOUT CONTAINER ===== --}}
<div class="checkout-container">
    {{-- ===== LEFT COLUMN: ORDER SUMMARY ===== --}}
    <div class="order-summary">
        <h2>Order Summary</h2>
        
        {{-- ===== ORDER ITEMS ===== --}}
        <div class="order-items">
            {{-- Item 1: Car Engine Oil --}}
            <div class="order-item">
                <div class="item-image">
                    {{-- Using emoji as image since external URLs might not work --}}
                    <div class="item-emoji">⚙️</div>
                </div>
                <div class="item-details">
                    <h3>Premium Car Engine Oil</h3>
                    <p class="item-category">Engine Parts</p>
                    <p class="item-price">$45.99</p>
                </div>
                <div class="item-quantity">
                    <span>Qty: 1</span>
                </div>
            </div>
            
            {{-- Item 2: Brake Pad Set --}}
            <div class="order-item">
                <div class="item-image">
                    {{-- Using emoji as image since external URLs might not work --}}
                    <div class="item-emoji">🛑</div>
                </div>
                <div class="item-details">
                    <h3>Brake Pad Set</h3>
                    <p class="item-category">Brake Systems</p>
                    <p class="item-price">$89.99</p>
                </div>
                <div class="item-quantity">
                    <span>Qty: 1</span>
                </div>
            </div>
        </div>
        
        {{-- ===== ORDER TOTALS ===== --}}
        <div class="order-totals">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>$135.98</span>
            </div>
            <div class="total-row">
                <span>Shipping:</span>
                <span>$15.00</span>
            </div>
            <div class="total-row">
                <span>Tax:</span>
                <span>$12.00</span>
            </div>
            <div class="total-row grand-total">
                <span>Total:</span>
                <span>$162.98</span>
            </div>
        </div>
    </div>
    
    {{-- ===== RIGHT COLUMN: CHECKOUT FORM ===== --}}
    <div class="checkout-form-container">
        <h2>Shipping & Payment Information</h2>
        
        {{-- ===== SHIPPING INFORMATION FORM ===== --}}
        <form class="checkout-form">
            {{-- Shipping Address Section --}}
            <div class="form-section">
                <h3>Shipping Address</h3>
                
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
                
                <div class="form-group">
                    <label for="address">Street Address</label>
                    <input type="text" id="address" name="address" required placeholder="Enter street address">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" required placeholder="Enter city">
                    </div>
                    <div class="form-group">
                        <label for="state">State</label>
                        <input type="text" id="state" name="state" required placeholder="Enter state">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="zipCode">ZIP Code</label>
                        <input type="text" id="zipCode" name="zipCode" required placeholder="Enter ZIP code">
                    </div>
                    <div class="form-group">
                        <label for="country">Country</label>
                        <select id="country" name="country" required>
                            <option value="">Select Country</option>
                            <option value="US">United States</option>
                            <option value="CA">Canada</option>
                            <option value="UK">United Kingdom</option>
                        </select>
                    </div>
                </div>
            </div>
            
            {{-- Payment Method Section --}}
            <div class="form-section">
                <h3>Payment Method</h3>
                
                <div class="payment-methods">
                    <div class="payment-method">
                        <input type="radio" id="creditCard" name="paymentMethod" value="creditCard" checked>
                        <label for="creditCard">Credit/Debit Card</label>
                    </div>
                    <div class="payment-method">
                        <input type="radio" id="paypal" name="paymentMethod" value="paypal">
                        <label for="paypal">PayPal</label>
                    </div>
                    <div class="payment-method">
                        <input type="radio" id="cashOnDelivery" name="paymentMethod" value="cashOnDelivery">
                        <label for="cashOnDelivery">Cash on Delivery</label>
                    </div>
                </div>
                
                {{-- Credit Card Details (shown by default) --}}
                <div class="card-details">
                    <div class="form-group">
                        <label for="cardNumber">Card Number</label>
                        <input type="text" id="cardNumber" name="cardNumber" placeholder="1234 5678 9012 3456">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="expiryDate">Expiry Date</label>
                            <input type="text" id="expiryDate" name="expiryDate" placeholder="MM/YY">
                        </div>
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="text" id="cvv" name="cvv" placeholder="123">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="cardName">Name on Card</label>
                        <input type="text" id="cardName" name="cardName" placeholder="Enter name as on card">
                    </div>
                </div>
            </div>
            
            {{-- Terms and Conditions --}}
            <div class="form-section">
                <div class="terms-agreement">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">I agree to the <a href="#">Terms and Conditions</a> and <a href="#">Privacy Policy</a></label>
                </div>
            </div>
            
            {{-- Submit Button --}}
            <button type="submit" class="place-order-btn">Place Order</button>
        </form>
    </div>
</div>

{{-- ===== PAGE-SPECIFIC STYLES ===== --}}
<style>
    /* ===== PAGE TITLE STYLES ===== */
    .page-title {
        text-align: center;
        font-size: 2.5rem;
        margin-bottom: 3rem;
        color: #2c3e50;
    }
    
    /* ===== CHECKOUT CONTAINER STYLES ===== */
    .checkout-container {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 4rem;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    /* ===== ORDER SUMMARY STYLES ===== */
    .order-summary {
        background: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        height: fit-content;
    }
    
    .order-summary h2 {
        color: #2c3e50;
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
    }
    
    /* ===== ORDER ITEMS STYLES ===== */
    .order-items {
        margin-bottom: 2rem;
    }
    
    .order-item {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #ecf0f1;
        gap: 1rem;
    }
    
    .order-item:last-child {
        border-bottom: none;
    }
    
    .item-image {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
    }
    
    .item-emoji {
        font-size: 2rem;
    }
    
    .item-details {
        flex: 1;
    }
    
    .item-details h3 {
        color: #2c3e50;
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }
    
    .item-category {
        color: #7f8c8d;
        font-size: 0.8rem;
        margin-bottom: 0.25rem;
    }
    
    .item-price {
        color: #e74c3c;
        font-weight: bold;
        font-size: 0.9rem;
    }
    
    .item-quantity {
        color: #7f8c8d;
        font-size: 0.9rem;
    }
    
    /* ===== ORDER TOTALS STYLES ===== */
    .order-totals {
        border-top: 2px solid #ecf0f1;
        padding-top: 1.5rem;
    }
    
    .total-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.8rem;
        color: #7f8c8d;
    }
    
    .grand-total {
        font-size: 1.2rem;
        font-weight: bold;
        color: #2c3e50;
        border-top: 1px solid #ecf0f1;
        padding-top: 0.8rem;
        margin-top: 0.8rem;
    }
    
    /* ===== CHECKOUT FORM STYLES ===== */
    .checkout-form-container {
        background: white;
        padding: 2.5rem;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    
    .checkout-form-container h2 {
        color: #2c3e50;
        margin-bottom: 2rem;
        font-size: 1.5rem;
    }
    
    .form-section {
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid #ecf0f1;
    }
    
    .form-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .form-section h3 {
        color: #2c3e50;
        margin-bottom: 1.5rem;
        font-size: 1.2rem;
    }
    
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
    
    /* ===== PAYMENT METHODS STYLES ===== */
    .payment-methods {
        margin-bottom: 1.5rem;
    }
    
    .payment-method {
        display: flex;
        align-items: center;
        margin-bottom: 0.8rem;
        padding: 0.8rem;
        border: 2px solid #ecf0f1;
        border-radius: 6px;
        transition: border-color 0.3s ease;
    }
    
    .payment-method:hover {
        border-color: #3498db;
    }
    
    .payment-method input[type="radio"] {
        margin-right: 0.8rem;
    }
    
    .payment-method label {
        margin: 0;
        cursor: pointer;
    }
    
    .card-details {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
        margin-top: 1rem;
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
    
    /* ===== PLACE ORDER BUTTON STYLES ===== */
    .place-order-btn {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
        border: none;
        padding: 1.2rem 2.5rem;
        border-radius: 8px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 1rem;
    }
    
    .place-order-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(39, 174, 96, 0.4);
    }
    
    /* ===== RESPONSIVE DESIGN ===== */
    
    /* Tablet */
    @media screen and (max-width: 768px) {
        .checkout-container {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        
        .page-title {
            font-size: 2rem;
        }
        
        .checkout-form-container {
            padding: 2rem;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
    }
    
    /* Mobile */
    @media screen and (max-width: 480px) {
        .page-title {
            font-size: 1.8rem;
            margin-bottom: 2rem;
        }
        
        .checkout-container {
            gap: 1.5rem;
        }
        
        .order-summary,
        .checkout-form-container {
            padding: 1.5rem;
        }
        
        .order-item {
            flex-direction: column;
            text-align: center;
            gap: 0.8rem;
        }
        
        .item-details {
            text-align: center;
        }
    }
</style>
@endsection