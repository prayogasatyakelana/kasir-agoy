@extends('layouts.pos')

@section('title', 'Kasir')
@section('subtitle', 'Point of Sale')

@section('content')
<div class="flex flex-col lg:flex-row gap-6">
    <!-- Left: Product Selection -->
    <div class="w-full lg:w-2/3 flex flex-col">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="relative w-full mb-6">
                <input type="text" id="search-product" class="block w-full pl-4 pr-3 py-3 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-150 ease-in-out" placeholder="Cari produk...">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4" id="product-list">
                @foreach($products as $product)
                <div class="border border-slate-200 rounded-2xl p-0 cursor-pointer hover:border-indigo-500 hover:shadow-lg transition-all bg-white product-card overflow-hidden flex flex-col group" 
                     data-id="{{ $product->id }}" 
                     data-name="{{ $product->nama_produk }}" 
                     data-price="{{ $product->harga }}" 
                     data-stock="{{ $product->stok }}"
                     onclick="addToCart(this)">
                    
                    <div class="h-36 w-full bg-slate-50 relative overflow-hidden border-b border-slate-100">
                        @if($product->gambar)
                            <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-300 group-hover:scale-110 transition-transform duration-700 ease-in-out">
                                <svg class="w-10 h-10 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span class="text-[10px] uppercase font-bold tracking-wider">No Image</span>
                            </div>
                        @endif
                        <div class="absolute top-2 right-2">
                            <span class="bg-white/90 backdrop-blur-sm text-indigo-700 text-[10px] font-black px-2.5 py-1 rounded-lg shadow-sm border border-white/50">{{ $product->kategori }}</span>
                        </div>
                    </div>
                    
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-slate-800 line-clamp-1 group-hover:text-indigo-600 transition-colors" title="{{ $product->nama_produk }}">{{ $product->nama_produk }}</h4>
                            <p class="font-black text-indigo-600 mt-1 text-lg">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        </div>
                        <div class="mt-4 flex items-center justify-between">
                            <p class="text-xs font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">Stok: <span class="stock-count font-black {{ $product->stok > 0 ? 'text-slate-700' : 'text-rose-500' }}">{{ $product->stok }}</span></p>
                            <div class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-colors shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Right: Cart -->
    <div class="w-full lg:w-1/3">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-6">
            <div class="flex items-center text-xl font-bold text-gray-800 mb-6">
                <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                Keranjang
            </div>

            <div id="cart-empty" class="text-center py-8 text-gray-500 text-sm">
                Keranjang kosong
            </div>

            <form id="checkout-form" method="POST" action="{{ route('kasir.checkout') }}" class="hidden">
                @csrf
                <div id="cart-items" class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2">
                    <!-- Cart items will be injected here via JS -->
                </div>

                <div class="border-t border-gray-200 pt-4 mb-6">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600">Total Item</span>
                        <span class="font-medium text-gray-800" id="cart-total-items">0</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600 font-bold">Total Harga</span>
                        <span class="font-bold text-blue-600 text-xl" id="cart-total-price">Rp 0</span>
                    </div>
                </div>

                <input type="hidden" name="cart_data" id="cart-data-input">
                
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-150 ease-in-out">
                    Proses Transaksi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let cart = [];

    function updateCartUI() {
        const cartEmpty = document.getElementById('cart-empty');
        const checkoutForm = document.getElementById('checkout-form');
        const cartItemsContainer = document.getElementById('cart-items');
        const cartTotalItems = document.getElementById('cart-total-items');
        const cartTotalPrice = document.getElementById('cart-total-price');
        const cartDataInput = document.getElementById('cart-data-input');

        if (cart.length === 0) {
            cartEmpty.classList.remove('hidden');
            checkoutForm.classList.add('hidden');
        } else {
            cartEmpty.classList.add('hidden');
            checkoutForm.classList.remove('hidden');

            let itemsHtml = '';
            let totalItems = 0;
            let totalPrice = 0;

            cart.forEach((item, index) => {
                totalItems += item.qty;
                totalPrice += (item.price * item.qty);

                itemsHtml += `
                    <div class="flex justify-between items-center">
                        <div class="flex-1">
                            <h5 class="font-medium text-sm text-gray-800">${item.name}</h5>
                            <p class="text-xs text-gray-500">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button type="button" class="w-6 h-6 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gray-200" onclick="updateQty(${index}, -1)">-</button>
                            <span class="text-sm w-4 text-center">${item.qty}</span>
                            <button type="button" class="w-6 h-6 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gray-200" onclick="updateQty(${index}, 1)">+</button>
                        </div>
                    </div>
                `;
            });

            cartItemsContainer.innerHTML = itemsHtml;
            cartTotalItems.innerText = totalItems;
            cartTotalPrice.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalPrice);
            
            // Set input hidden for form submit
            cartDataInput.value = JSON.stringify(cart);
        }
    }

    function addToCart(element) {
        const id = element.getAttribute('data-id');
        const name = element.getAttribute('data-name');
        const price = parseInt(element.getAttribute('data-price'));
        const stock = parseInt(element.getAttribute('data-stock'));

        const existingItem = cart.find(item => item.id === id);

        if (existingItem) {
            if (existingItem.qty < stock) {
                existingItem.qty += 1;
            } else {
                alert('Stok tidak mencukupi!');
            }
        } else {
            if (stock > 0) {
                cart.push({ id, name, price, qty: 1, stock });
            } else {
                alert('Stok habis!');
            }
        }

        updateCartUI();
    }

    function updateQty(index, change) {
        const item = cart[index];
        const newQty = item.qty + change;

        if (newQty > 0 && newQty <= item.stock) {
            item.qty = newQty;
        } else if (newQty === 0) {
            cart.splice(index, 1);
        } else if (newQty > item.stock) {
            alert('Stok tidak mencukupi!');
        }

        updateCartUI();
    }

    // Search functionality
    document.getElementById('search-product').addEventListener('input', function(e) {
        const search = e.target.value.toLowerCase();
        const cards = document.querySelectorAll('.product-card');

        cards.forEach(card => {
            const name = card.getAttribute('data-name').toLowerCase();
            if (name.includes(search)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>
@endsection
