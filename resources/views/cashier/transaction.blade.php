@extends('layouts.cashier')

@section('content')
    @php
        $categories = $menus->pluck('kategori')->unique()->values();
        $menuPayload = $menus->map(function ($menu) {
            return [
                'id' => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'harga' => $menu->harga,
            ];
        })->values();
    @endphp

    <form action="{{ route('cashier.transaction.store') }}" method="POST" id="transaction-form">
        @csrf
        <div id="cart-hidden-inputs"></div>

        <div class="cashier-pos-header card hero-card p-4 mb-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div>
                    <span class="badge text-bg-warning mb-2">POS Kasir</span>
                    <h2 class="fw-bold mb-2">Transaksi Cepat untuk Layanan Ramai</h2>
                    <p class="text-muted mb-0">Cari menu, tekan kartu produk untuk menambah pesanan, lalu selesaikan pembayaran dari panel yang nyaman di desktop maupun Android.</p>
                </div>
                <div class="cashier-top-summary">
                    <div class="cashier-summary-pill">
                        <span class="small text-muted">Item</span>
                        <strong id="header-item-count">0</strong>
                    </div>
                    <div class="cashier-summary-pill">
                        <span class="small text-muted">Total</span>
                        <strong id="header-total">Rp 0</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-lg-none mb-4">
            <div class="card mobile-cart-summary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="small text-muted">Pesanan aktif</div>
                            <div class="fw-bold" id="mobile-order-count">0 item</div>
                        </div>
                        <button class="btn btn-brand" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileCartDrawer">
                            Lihat Pesanan
                        </button>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Total belanja</span>
                        <strong class="text-brand-red" id="mobile-total">Rp 0</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8 col-xl-9">
                <div class="card surface-card p-3 p-lg-4 mb-4">
                    <div class="row g-3 align-items-center">
                        <div class="col-lg-6">
                            <label for="menu-search" class="form-label fw-semibold">Cari Menu</label>
                            <input type="search" id="menu-search" class="form-control form-control-lg cashier-search" placeholder="Cari ayam, nasi, minuman...">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label fw-semibold">Kategori</label>
                            <div class="category-filter-scroller">
                                <button type="button" class="btn category-chip active" data-category="Semua">Semua</button>
                                @foreach ($categories as $category)
                                    <button type="button" class="btn category-chip" data-category="{{ $category }}">{{ $category }}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 g-lg-4" id="menu-grid">
                    @forelse ($menus as $menu)
                        <div class="col-6 col-md-4 col-xl-3 menu-filter-item" data-name="{{ strtolower($menu->nama_menu) }}" data-category="{{ $menu->kategori }}">
                            <button type="button" class="card menu-card menu-card-modern h-100 text-start w-100" onclick="addToCart({{ $menu->id }})">
                                @if ($menu->gambar)
                                    <img src="{{ asset($menu->gambar) }}" class="menu-image" alt="{{ $menu->nama_menu }}">
                                @else
                                    <div class="menu-placeholder bg-brand-red">{{ $menu->kategori }}</div>
                                @endif
                                <div class="card-body d-flex flex-column">
                                    <span class="badge rounded-pill text-bg-warning align-self-start mb-2">{{ $menu->kategori }}</span>
                                    <h6 class="fw-bold menu-title mb-2">{{ $menu->nama_menu }}</h6>
                                    <div class="mt-auto d-flex flex-column gap-2">
                                        <strong class="text-brand-red fs-6">Rp {{ number_format($menu->harga, 0, ',', '.') }}</strong>
                                        <span class="btn btn-accent btn-sm w-100">Tambah ke Pesanan</span>
                                    </div>
                                </div>
                            </button>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-warning">Belum ada menu aktif. Tambahkan dari dashboard owner.</div>
                        </div>
                    @endforelse
                </div>

                <div id="menu-empty-state" class="alert alert-light border rounded-4 mt-4 d-none">
                    Menu tidak ditemukan untuk pencarian atau kategori yang dipilih.
                </div>
            </div>

            <div class="col-lg-4 col-xl-3 d-none d-lg-block">
                <div class="card surface-card cashier-order-panel sticky-top" style="top: 1rem;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h4 class="fw-bold mb-1">Pesanan</h4>
                                <p class="text-muted small mb-0">Panel pembayaran cepat</p>
                            </div>
                            <span class="badge rounded-pill text-bg-warning" id="desktop-badge-count">0 item</span>
                        </div>

                        <div id="cart-items-desktop" class="cart-items-shell mb-3"></div>

                        <div class="alert alert-light border rounded-4" id="empty-cart-state-desktop">
                            Belum ada item yang dipilih.
                        </div>

                        <div class="cashier-totals-card mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Belanja</span>
                                <strong id="display-total-desktop">Rp 0</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Kembalian</span>
                                <strong id="display-change-desktop">Rp 0</strong>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Uang Pembeli</label>
                            <input type="number" min="0" name="cash_paid" id="cash-paid-desktop" class="form-control form-control-lg cashier-money-input" required>
                        </div>

                        <button type="submit" class="btn btn-brand btn-lg w-100" id="submit-order-desktop">Simpan Transaksi</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="offcanvas offcanvas-bottom h-auto rounded-top-4 d-lg-none" tabindex="-1" id="mobileCartDrawer">
        <div class="offcanvas-header">
            <div>
                <h5 class="offcanvas-title fw-bold">Pesanan Aktif</h5>
                <div class="small text-muted">Selesaikan pembayaran dari sini</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body pt-0">
            <div id="cart-items-mobile" class="cart-items-shell mb-3"></div>

            <div class="alert alert-light border rounded-4" id="empty-cart-state-mobile">
                Belum ada item yang dipilih.
            </div>

            <div class="cashier-totals-card mb-3">
                <div class="d-flex justify-content-between mb-2">
                    <span>Total Belanja</span>
                    <strong id="display-total-mobile">Rp 0</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Kembalian</span>
                    <strong id="display-change-mobile">Rp 0</strong>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Uang Pembeli</label>
                <input type="number" min="0" id="cash-paid-mobile" class="form-control form-control-lg cashier-money-input" required>
            </div>

            <button type="submit" class="btn btn-brand btn-lg w-100" form="transaction-form">Simpan Transaksi</button>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const menus = @json($menuPayload);
        const cart = {};
        let activeCategory = 'Semua';

        function formatRupiah(value) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
        }

        function getCashInput() {
            return window.innerWidth >= 992
                ? document.getElementById('cash-paid-desktop')
                : document.getElementById('cash-paid-mobile');
        }

        function syncCashInputs(sourceId) {
            const desktop = document.getElementById('cash-paid-desktop');
            const mobile = document.getElementById('cash-paid-mobile');
            const source = document.getElementById(sourceId);
            const value = source.value;

            if (sourceId !== 'cash-paid-desktop') {
                desktop.value = value;
            }

            if (sourceId !== 'cash-paid-mobile') {
                mobile.value = value;
            }

            renderCart();
        }

        function addToCart(menuId) {
            const menu = menus.find(item => item.id === menuId);
            if (!menu) return;

            if (cart[menuId]) {
                cart[menuId].jumlah += 1;
            } else {
                cart[menuId] = {...menu, jumlah: 1};
            }

            renderCart();
        }

        function updateQty(menuId, value) {
            const jumlah = parseInt(value, 10);
            if (jumlah <= 0 || Number.isNaN(jumlah)) {
                delete cart[menuId];
            } else if (cart[menuId]) {
                cart[menuId].jumlah = jumlah;
            }
            renderCart();
        }

        function removeItem(menuId) {
            delete cart[menuId];
            renderCart();
        }

        function changeQty(menuId, delta) {
            if (!cart[menuId]) return;

            const nextQty = cart[menuId].jumlah + delta;
            if (nextQty <= 0) {
                delete cart[menuId];
            } else {
                cart[menuId].jumlah = nextQty;
            }

            renderCart();
        }

        function createCartItemMarkup(item, index) {
            const subtotal = item.harga * item.jumlah;

            return `
                <div class="cart-item-card">
                    <div class="d-flex justify-content-between gap-3">
                        <div class="flex-grow-1">
                            <div class="fw-semibold">${item.nama_menu}</div>
                            <div class="small text-muted">${formatRupiah(item.harga)} per item</div>
                        </div>
                        <button type="button" class="cart-remove-btn" onclick="removeItem(${item.id})">Hapus</button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="quantity-stepper">
                            <button type="button" onclick="changeQty(${item.id}, -1)">-</button>
                            <input type="number" min="1" value="${item.jumlah}" onchange="updateQty(${item.id}, this.value)">
                            <button type="button" onclick="changeQty(${item.id}, 1)">+</button>
                        </div>
                        <strong class="text-brand-red">${formatRupiah(subtotal)}</strong>
                    </div>
                </div>
            `;
        }

        function renderCart() {
            const items = Object.values(cart);
            const desktopContainer = document.getElementById('cart-items-desktop');
            const mobileContainer = document.getElementById('cart-items-mobile');
            const hiddenContainer = document.getElementById('cart-hidden-inputs');
            const emptyDesktop = document.getElementById('empty-cart-state-desktop');
            const emptyMobile = document.getElementById('empty-cart-state-mobile');

            desktopContainer.innerHTML = '';
            mobileContainer.innerHTML = '';
            hiddenContainer.innerHTML = '';
            let total = 0;
            let itemCount = 0;

            items.forEach((item, index) => {
                const markup = createCartItemMarkup(item, index);
                const subtotal = item.harga * item.jumlah;
                total += subtotal;
                itemCount += item.jumlah;

                desktopContainer.insertAdjacentHTML('beforeend', markup);
                mobileContainer.insertAdjacentHTML('beforeend', markup);
                hiddenContainer.insertAdjacentHTML('beforeend', `
                    <input type="hidden" name="cart[${index}][menu_id]" value="${item.id}">
                    <input type="hidden" name="cart[${index}][jumlah]" value="${item.jumlah}">
                `);
            });

            emptyDesktop.style.display = items.length ? 'none' : 'block';
            emptyMobile.style.display = items.length ? 'none' : 'block';
            document.getElementById('display-total-desktop').textContent = formatRupiah(total);
            document.getElementById('display-total-mobile').textContent = formatRupiah(total);
            document.getElementById('mobile-total').textContent = formatRupiah(total);
            document.getElementById('header-total').textContent = formatRupiah(total);
            document.getElementById('header-item-count').textContent = itemCount;
            document.getElementById('desktop-badge-count').textContent = `${itemCount} item`;
            document.getElementById('mobile-order-count').textContent = `${itemCount} item`;

            const cashPaid = parseInt(getCashInput().value || 0, 10);
            const change = Math.max(cashPaid - total, 0);

            document.getElementById('display-change-desktop').textContent = formatRupiah(change);
            document.getElementById('display-change-mobile').textContent = formatRupiah(change);

            document.getElementById('submit-order-desktop').disabled = items.length === 0;
        }

        function filterMenus() {
            const keyword = document.getElementById('menu-search').value.toLowerCase().trim();
            let visibleCount = 0;

            document.querySelectorAll('.menu-filter-item').forEach(item => {
                const name = item.dataset.name;
                const category = item.dataset.category;
                const matchKeyword = !keyword || name.includes(keyword);
                const matchCategory = activeCategory === 'Semua' || category === activeCategory;
                const isVisible = matchKeyword && matchCategory;

                item.classList.toggle('d-none', !isVisible);
                if (isVisible) visibleCount += 1;
            });

            document.getElementById('menu-empty-state').classList.toggle('d-none', visibleCount > 0);
        }

        document.getElementById('cash-paid-desktop').addEventListener('input', () => syncCashInputs('cash-paid-desktop'));
        document.getElementById('cash-paid-mobile').addEventListener('input', () => syncCashInputs('cash-paid-mobile'));
        document.getElementById('menu-search').addEventListener('input', filterMenus);

        document.querySelectorAll('.category-chip').forEach(button => {
            button.addEventListener('click', () => {
                activeCategory = button.dataset.category;
                document.querySelectorAll('.category-chip').forEach(chip => chip.classList.remove('active'));
                button.classList.add('active');
                filterMenus();
            });
        });

        renderCart();
        filterMenus();
    </script>
@endpush
