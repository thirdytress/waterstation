<?php
require __DIR__ . '/classes/database.php';  
$products = $pdo->query("SELECT * FROM products")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crystal Clear Water Station - Place Order</title>
    <style>
        /* Import modern fonts */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        /* Reset */
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }

        :root {
            --primary: #06b6d4;
            --primary-dark: #0891b2;
            --secondary: #8b5cf6;
            --accent: #f59e0b;
            --dark: #0f172a;
            --gray: #64748b;
            --light: #f8fafc;
            --white: #ffffff;
            --success: #10b981;
            --warning: #f59e0b;
            --error: #ef4444;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, var(--dark) 0%, #1e293b 50%, #334155 100%);
            color: var(--white);
            line-height: 1.6;
            min-height: 100vh;
            padding: 20px;
        }

        /* Floating background elements */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(6, 182, 212, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(139, 92, 246, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(245, 158, 11, 0.1) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.25);
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }

        .header h1 {
            font-size: clamp(2rem, 5vw, 3rem);
            font-weight: 800;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #06b6d4, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header p {
            color: var(--gray);
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .form-section {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }

        .form-section:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(6, 182, 212, 0.2);
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group {
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--white);
            font-size: 0.95rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: var(--white);
            font-size: 1rem;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
        }

        .form-group input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        /* Custom select styling */
        .form-group select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2306b6d4' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 50px;
        }

        .form-group select option {
            background: var(--dark);
            color: var(--white);
        }

        /* Products section */
        .products-section {
            margin-top: 30px;
        }

        .product-grid {
            display: grid;
            gap: 20px;
            margin-top: 20px;
        }

        .product-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 15px;
            transition: all 0.3s ease;
            gap: 20px;
        }

        .product-item:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(6, 182, 212, 0.2);
            transform: translateY(-2px);
        }

        .product-info {
            flex: 1;
        }

        .product-name {
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--white);
            margin-bottom: 5px;
        }

        .product-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .quantity-input {
            width: 120px !important;
            text-align: center;
            font-weight: 600;
        }

        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quantity-btn {
            width: 40px;
            height: 40px;
            border: 1px solid rgba(6, 182, 212, 0.3);
            background: rgba(6, 182, 212, 0.1);
            color: var(--primary);
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .quantity-btn:hover {
            background: rgba(6, 182, 212, 0.2);
            transform: scale(1.05);
        }

        /* Order summary */
        .order-summary {
            background: rgba(6, 182, 212, 0.05);
            border: 1px solid rgba(6, 182, 212, 0.2);
            border-radius: 20px;
            padding: 25px;
            margin: 30px 0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .summary-row:last-child {
            border-bottom: none;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary);
            margin-top: 10px;
            padding-top: 20px;
            border-top: 2px solid rgba(6, 182, 212, 0.3);
        }

        /* Submit button */
        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 10px 25px rgba(6, 182, 212, 0.3);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: all 0.6s ease;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(6, 182, 212, 0.4);
        }

        /* Payment method cards */
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .payment-method {
            display: none;
        }

        .payment-card {
            padding: 20px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.03);
        }

        .payment-card:hover {
            border-color: rgba(6, 182, 212, 0.3);
            background: rgba(255, 255, 255, 0.05);
        }

        .payment-method:checked + .payment-card {
            border-color: var(--primary);
            background: rgba(6, 182, 212, 0.1);
        }

        .payment-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .payment-name {
            font-weight: 600;
            color: var(--white);
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 25px;
                border-radius: 20px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .product-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .quantity-controls {
                align-self: stretch;
                justify-content: center;
            }
            
            .payment-methods {
                grid-template-columns: 1fr;
            }
        }

        /* Loading animation */
        .loading {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: var(--white);
            animation: spin 0.8s ease-in-out infinite;
            margin-left: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .submit-btn.loading .loading {
            display: inline-block;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>💧 Place Your Order</h1>
            <p>Fresh, pure water delivered to your doorstep</p>
        </div>

        <form method="POST" action="place_order.php" id="orderForm">
            <!-- Customer Information -->
            <div class="form-section">
                <div class="section-title">
                    <span>👤</span>
                    <span>Customer Information</span>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" placeholder="+63 912 345 6789" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Complete Address</label>
                    <input type="text" name="address" placeholder="House #, Street, Barangay, City" required>
                </div>
            </div>

            <!-- Order Details -->
            <div class="form-section">
                <div class="section-title">
                    <span>📋</span>
                    <span>Order Details</span>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Order Type</label>
                        <select name="order_type" required>
                            <option value="">Select order type</option>
                            <option value="Purchase">Purchase</option>
                            <option value="Refill">Refill</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Pickup Service</label>
                        <select name="pickup_option" id="pickupOption">
                            <option value="No">No (Self-pickup)</option>
                            <option value="Yes">Yes (+₱10 for refill)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Products Selection -->
            <div class="form-section products-section">
                <div class="section-title">
                    <span>🛍️</span>
                    <span>Select Products</span>
                </div>
                <div class="product-grid">
                    <?php foreach ($products as $p): ?>
                        <div class="product-item">
                            <div class="product-info">
                                <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                                <div class="product-price">₱<?= number_format($p['price'], 2) ?></div>
                            </div>
                            <div class="quantity-controls">
                                <button type="button" class="quantity-btn" onclick="changeQuantity(<?= $p['id'] ?>, -1)">−</button>
                                <input 
                                    type="number" 
                                    name="products[<?= $p['id'] ?>]" 
                                    id="qty_<?= $p['id'] ?>" 
                                    min="0" 
                                    value="0"
                                    class="quantity-input"
                                    data-price="<?= $p['price'] ?>"
                                    onchange="updateSummary()"
                                >
                                <button type="button" class="quantity-btn" onclick="changeQuantity(<?= $p['id'] ?>, 1)">+</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="order-summary" id="orderSummary" style="display: none;">
                <div class="section-title">
                    <span>📊</span>
                    <span>Order Summary</span>
                </div>
                <div id="summaryItems"></div>
                <div class="summary-row">
                    <span>Total Amount:</span>
                    <span id="totalAmount">₱0.00</span>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="form-section">
                <div class="section-title">
                    <span>💳</span>
                    <span>Payment Method</span>
                </div>
                <div class="payment-methods">
                    <label>
                        <input type="radio" name="payment_method" value="Cash" class="payment-method" checked>
                        <div class="payment-card">
                            <div class="payment-icon">💵</div>
                            <div class="payment-name">Cash</div>
                        </div>
                    </label>
                    <label>
                        <input type="radio" name="payment_method" value="GCash" class="payment-method">
                        <div class="payment-card">
                            <div class="payment-icon">📱</div>
                            <div class="payment-name">GCash</div>
                        </div>
                    </label>
                </div>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">
                <span>✅ Place Order</span>
                <div class="loading"></div>
            </button>
        </form>
    </div>

    <script>
        // Quantity controls
        function changeQuantity(productId, change) {
            const input = document.getElementById(`qty_${productId}`);
            const currentValue = parseInt(input.value) || 0;
            const newValue = Math.max(0, currentValue + change);
            input.value = newValue;
            updateSummary();
        }

        // Update order summary
        function updateSummary() {
            const quantityInputs = document.querySelectorAll('.quantity-input');
            const summaryItems = document.getElementById('summaryItems');
            const totalAmountElement = document.getElementById('totalAmount');
            const orderSummary = document.getElementById('orderSummary');
            const pickupOption = document.getElementById('pickupOption').value;
            
            let total = 0;
            let hasItems = false;
            summaryItems.innerHTML = '';

            quantityInputs.forEach(input => {
                const quantity = parseInt(input.value) || 0;
                const price = parseFloat(input.dataset.price);
                
                if (quantity > 0) {
                    hasItems = true;
                    const productName = input.closest('.product-item').querySelector('.product-name').textContent;
                    const itemTotal = quantity * price;
                    total += itemTotal;
                    
                    const summaryRow = document.createElement('div');
                    summaryRow.className = 'summary-row';
                    summaryRow.innerHTML = `
                        <span>${productName} (${quantity}x)</span>
                        <span>₱${itemTotal.toFixed(2)}</span>
                    `;
                    summaryItems.appendChild(summaryRow);
                }
            });

            // Add pickup fee if applicable
            if (pickupOption === 'Yes' && hasItems) {
                total += 10;
                const pickupRow = document.createElement('div');
                pickupRow.className = 'summary-row';
                pickupRow.innerHTML = `
                    <span>Pickup Service</span>
                    <span>₱10.00</span>
                `;
                summaryItems.appendChild(pickupRow);
            }

            totalAmountElement.textContent = `₱${total.toFixed(2)}`;
            orderSummary.style.display = hasItems ? 'block' : 'none';
        }

        // Form submission
        document.getElementById('orderForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
        });

        // Update pickup option listener
        document.getElementById('pickupOption').addEventListener('change', updateSummary);

        // Initialize
        updateSummary();

        // Add input event listeners to quantity inputs
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('input', updateSummary);
        });
    </script>
</body>
</html>