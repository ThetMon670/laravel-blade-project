<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel - Shopping Cart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .cart-slide-in {
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }
        .cart-slide-in.open {
            transform: translateX(0);
        }
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #ef4444;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }
        .cart-item {
            transition: all 0.2s ease;
        }
        .cart-item:hover {
            background-color: #f9fafb;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-md py-4 px-6 flex justify-between items-center">
        <!-- Left side with hotel icon, title, and cart -->
        <div class="flex items-center space-x-6">
            <!-- Hotel icon and title -->
            <div class="flex items-center space-x-2">
                <i class="fas fa-hotel text-blue-600 text-xl"></i>
                <span class="text-xl font-bold text-gray-800">LuxuryStay</span>
            </div>
            
            <!-- Cart button -->
            <button id="cart-toggle" class="relative flex items-center space-x-2 bg-blue-50 hover:bg-blue-100 text-blue-600 px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-shopping-cart"></i>
                <span>Cart</span>
                <span id="cart-count" class="cart-badge">3</span>
            </button>
        </div>
        
        <!-- Right side with tabs -->
        <div class="flex space-x-8">
            <a href="#" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Rooms</a>
            <a href="#" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Dining</a>
            <a href="#" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Amenities</a>
            <a href="#" class="text-gray-600 hover:text-blue-600 font-medium transition-colors">Contact</a>
        </div>
    </nav>

    <!-- Shopping Cart Sidebar -->
    <div id="cart-sidebar" class="cart-slide-in fixed top-0 left-0 h-full w-96 bg-white shadow-xl z-50 overflow-y-auto">
        <!-- Cart Header -->
        <div class="bg-blue-600 text-white p-6 flex justify-between items-center">
            <h2 class="text-xl font-bold">Your Cart</h2>
            <button id="close-cart" class="text-white hover:text-blue-200">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <!-- Cart Items -->
        <div class="p-6">
            <div class="space-y-4">
                <!-- Cart Item 1 -->
                <div class="cart-item flex items-center space-x-4 p-4 border border-gray-200 rounded-lg">
                    <img src="https://images.unsplash.com/photo-1611892440504-42a792e24d32?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8aG90ZWwlMjByb29tfGVufDB8fDB8fHww&auto=format&fit=crop&w=500&q=60" 
                         alt="Deluxe Room" class="w-20 h-20 object-cover rounded-md">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800">Deluxe Room</h3>
                        <p class="text-gray-600 text-sm">2 nights • 2 guests</p>
                        <div class="flex justify-between items-center mt-2">
                            <span class="font-bold text-blue-600">$299.00</span>
                            <div class="flex items-center space-x-2">
                                <button class="text-gray-500 hover:text-blue-600">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="px-2">1</span>
                                <button class="text-gray-500 hover:text-blue-600">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button class="text-gray-400 hover:text-red-500">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                
                <!-- Cart Item 2 -->
                <div class="cart-item flex items-center space-x-4 p-4 border border-gray-200 rounded-lg">
                    <img src="https://images.unsplash.com/photo-1549294413-26f195200c16?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NXx8c3BhJTIwc2VydmljZXxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&w=500&q=60" 
                         alt="Spa Package" class="w-20 h-20 object-cover rounded-md">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800">Spa Package</h3>
                        <p class="text-gray-600 text-sm">Couple massage • 60 min</p>
                        <div class="flex justify-between items-center mt-2">
                            <span class="font-bold text-blue-600">$159.00</span>
                            <div class="flex items-center space-x-2">
                                <button class="text-gray-500 hover:text-blue-600">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="px-2">1</span>
                                <button class="text-gray-500 hover:text-blue-600">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button class="text-gray-400 hover:text-red-500">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                
                <!-- Cart Item 3 -->
                <div class="cart-item flex items-center space-x-4 p-4 border border-gray-200 rounded-lg">
                    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8cmVzdGF1cmFudCUyMGZvb2R8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&w=500&q=60" 
                         alt="Breakfast Buffet" class="w-20 h-20 object-cover rounded-md">
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800">Breakfast Buffet</h3>
                        <p class="text-gray-600 text-sm">For 2 persons</p>
                        <div class="flex justify-between items-center mt-2">
                            <span class="font-bold text-blue-600">$49.00</span>
                            <div class="flex items-center space-x-2">
                                <button class="text-gray-500 hover:text-blue-600">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="px-2">2</span>
                                <button class="text-gray-500 hover:text-blue-600">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button class="text-gray-400 hover:text-red-500">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            
            <!-- Cart Summary -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-semibold">$507.00</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Tax (10%)</span>
                    <span class="font-semibold">$50.70</span>
                </div>
                <div class="flex justify-between mb-4">
                    <span class="text-gray-600">Service Fee</span>
                    <span class="font-semibold">$25.00</span>
                </div>
                <div class="flex justify-between text-lg font-bold pt-4 border-t border-gray-200">
                    <span>Total</span>
                    <span class="text-blue-600">$582.70</span>
                </div>
                
                <!-- Checkout Button -->
                <button class="w-full mt-6 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold transition-colors">
                    Proceed to Checkout
                </button>
                
                <!-- Continue Shopping -->
                <button id="continue-shopping" class="w-full mt-4 text-blue-600 hover:text-blue-800 py-2 font-medium">
                    Continue Shopping
                </button>
            </div>
        </div>
    </div>
    
    <!-- Overlay -->
    <div id="overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>

    <!-- Main Content -->
    <div class="container mx-auto px-6 py-12">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">LuxuryStay Hotel</h1>
        <p class="text-gray-600 mb-6">Click the cart button in the navbar to view your shopping cart.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Sample Hotel Items -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8aG90ZWwlMjByb29tfGVufDB8fDB8fHww&auto=format&fit=crop&w=500&q=60" 
                     alt="Standard Room" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Standard Room</h3>
                    <p class="text-gray-600 mb-4">Comfortable room with all essential amenities for a pleasant stay.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-600 font-bold">$199/night</span>
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8aG90ZWwlMjByb29tfGVufDB8fDB8fHww&auto=format&fit=crop&w=500&q=60" 
                     alt="Suite Room" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Suite Room</h3>
                    <p class="text-gray-600 mb-4">Spacious suite with separate living area and premium amenities.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-600 font-bold">$399/night</span>
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fGhvdGVsJTIwcm9vbXxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&w=500&q=60" 
                     alt="Presidential Suite" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Presidential Suite</h3>
                    <p class="text-gray-600 mb-4">Luxurious suite with premium furnishings and exclusive services.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-600 font-bold">$699/night</span>
                        <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Cart functionality
        const cartToggle = document.getElementById('cart-toggle');
        const cartSidebar = document.getElementById('cart-sidebar');
        const closeCart = document.getElementById('close-cart');
        const continueShopping = document.getElementById('continue-shopping');
        const overlay = document.getElementById('overlay');
        
        function openCart() {
            cartSidebar.classList.add('open');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
        
        function closeCartSidebar() {
            cartSidebar.classList.remove('open');
            overlay.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
        
        cartToggle.addEventListener('click', openCart);
        closeCart.addEventListener('click', closeCartSidebar);
        continueShopping.addEventListener('click', closeCartSidebar);
        overlay.addEventListener('click', closeCartSidebar);
        
        // Quantity adjustment functionality
        document.querySelectorAll('.fa-plus').forEach(button => {
            button.addEventListener('click', function() {
                const quantityElement = this.parentElement.querySelector('span');
                let quantity = parseInt(quantityElement.textContent);
                quantityElement.textContent = quantity + 1;
                updateCartTotal();
            });
        });
        
        document.querySelectorAll('.fa-minus').forEach(button => {
            button.addEventListener('click', function() {
                const quantityElement = this.parentElement.querySelector('span');
                let quantity = parseInt(quantityElement.textContent);
                if (quantity > 1) {
                    quantityElement.textContent = quantity - 1;
                    updateCartTotal();
                }
            });
        });
        
        // Remove item functionality
        document.querySelectorAll('.fa-trash').forEach(button => {
            button.addEventListener('click', function() {
                const cartItem = this.closest('.cart-item');
                cartItem.style.opacity = '0';
                setTimeout(() => {
                    cartItem.remove();
                    updateCartCount();
                    updateCartTotal();
                }, 300);
            });
        });
        
        // Update cart count
        function updateCartCount() {
            const cartCount = document.querySelectorAll('.cart-item').length;
            document.getElementById('cart-count').textContent = cartCount;
        }
        
        // Update cart total (simplified)
        function updateCartTotal() {
            // In a real implementation, you would calculate the total based on item prices and quantities
            console.log('Cart total updated');
        }
    </script>
</body>
</html>