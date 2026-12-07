  <!-- CART DRAWER -->
  <dialog id="cart-drawer" aria-labelledby="cart-drawer-title"
    data-index-url="{{ route('mitra.cart.index') }}"
    data-store-url="{{ route('mitra.cart.items.store') }}"
    data-update-url="{{ route('mitra.cart.items.update', ['stokSampah' => '__STOCK_ID__']) }}"
    data-destroy-url="{{ route('mitra.cart.items.destroy', ['stokSampah' => '__STOCK_ID__']) }}"
    class="fixed inset-0 z-50 m-0 h-[100dvh] w-full max-h-none max-w-none overflow-hidden border-0 bg-transparent p-0 text-on-surface backdrop:bg-primary-deep/50">
    <button type="button" onclick="closeCartDrawer()" aria-label="Tutup keranjang"
      class="absolute inset-0 h-full w-full bg-transparent"></button>
    <aside class="relative ml-auto flex h-full w-full max-w-md flex-col border-l border-outline-variant bg-surface-container shadow-marketplace">
      <div class="flex items-center justify-between border-b border-outline-variant px-xl py-lg">
        <div>
          <h2 id="cart-drawer-title" class="font-headline text-title-lg text-on-surface">Keranjang Belanja</h2>
          <p class="font-body text-body-sm text-on-surface-variant">Periksa pilihan material dan jumlahnya.</p>
        </div>
        <button id="cart-close-button" type="button" autofocus onclick="closeCartDrawer()" aria-label="Tutup keranjang"
          class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant hover:bg-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
          <i data-lucide="x" aria-hidden="true" class="h-4 w-4"></i>
        </button>
      </div>

      <p id="cart-error" role="alert" class="hidden mx-lg mt-lg rounded-lg border border-error bg-error-container px-md py-sm font-body text-body-sm text-on-error-container"></p>
      <p id="cart-loading" role="status" class="hidden px-xl py-lg font-body text-body-sm text-on-surface-variant">Memuat keranjang...</p>
      <div id="cart-items-list" aria-live="polite" class="no-scrollbar flex-1 overflow-y-auto p-lg sm:p-xl"></div>

      <div class="flex flex-col gap-md border-t border-outline-variant bg-surface p-xl">
        <div class="flex items-center justify-between gap-md">
          <span class="font-body text-body-md text-on-surface-variant">Estimasi Total</span>
          <span id="cart-total-price" class="font-headline text-headline-md text-primary tabular-nums">Rp0</span>
        </div>
        <p class="font-body text-body-sm text-on-surface-variant">Produk dari bank berbeda akan dibuat sebagai pengajuan terpisah. Pembayaran belum termasuk tahap ini.</p>
        <a id="cart-checkout-link" href="{{ route('mitra.checkout.index') }}"
          class="hidden inline-flex min-h-[44px] w-full items-center justify-center rounded-lg bg-primary px-xl py-md font-title text-label-md text-on-primary transition-colors hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
          Lanjut ke Checkout
        </a>
        <button type="button" onclick="closeCartDrawer()"
          class="inline-flex min-h-[44px] w-full items-center justify-center rounded-lg border border-primary px-xl py-md font-title text-label-md text-primary transition-colors hover:bg-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
          Lanjut memilih material
        </button>
      </div>
    </aside>
  </dialog>

  <!-- TOAST NOTIFICATION -->
  <div id="toast" class="fixed bottom-6 right-6 z-50 pointer-events-none opacity-0 translate-y-2 transition-all duration-200">
    <div class="rounded-full bg-primary-deep text-on-primary px-lg py-md flex items-center gap-sm">
      <i data-lucide="check-circle-2" class="w-4 h-4 text-on-primary shrink-0"></i>
      <span id="toast-message" class="font-title text-label-md">Ditambahkan ke pengajuan</span>
    </div>
  </div>

  <script>
    lucide.createIcons();

    function toggleMobileSidebar() {
      document.getElementById('sidebar').classList.toggle('-translate-x-full');
      document.getElementById('sidebar-backdrop').classList.toggle('hidden');
    }

    function showToast(msg) {
      const toast = document.getElementById('toast');
      document.getElementById('toast-message').textContent = msg;
      toast.classList.remove('opacity-0', 'translate-y-2');
      clearTimeout(window._toastTimer);
      window._toastTimer = setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-2');
      }, 2600);
    }

    function formatRupiah(num) {
      return 'Rp' + Number(num || 0).toLocaleString('id-ID', { maximumFractionDigits: 0 });
    }

    function formatQuantity(num) {
      return Number(num || 0).toLocaleString('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2,
      });
    }

    const cartDialog = document.getElementById('cart-drawer');
    const cartApi = {
      index: cartDialog.dataset.indexUrl,
      store: cartDialog.dataset.storeUrl,
      update: cartDialog.dataset.updateUrl,
      destroy: cartDialog.dataset.destroyUrl,
    };
    const cartBadge = document.getElementById('cart-badge');
    let cartState = { items: [], item_count: 0, total: 0 };

    function setCartError(message = '') {
      const error = document.getElementById('cart-error');
      error.textContent = message;
      error.classList.toggle('hidden', !message);
    }

    function setCartLoading(isLoading) {
      document.getElementById('cart-loading').classList.toggle('hidden', !isLoading);
    }

    function getCartErrorMessage(payload) {
      const validationMessage = payload?.errors
        ? Object.values(payload.errors).flat()[0]
        : null;

      return validationMessage || payload?.message || 'Keranjang tidak dapat diperbarui.';
    }

    async function requestCart(url, method = 'GET', payload = null) {
      const headers = {
        Accept: 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
      };
      const options = {
        method,
        credentials: 'same-origin',
        headers,
      };

      if (payload !== null) {
        headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(payload);
      }

      const response = await fetch(url, options);
      let data;

      try {
        data = await response.json();
      } catch {
        throw new Error('Server mengirim respons yang tidak dapat dibaca.');
      }

      if (!response.ok) {
        throw new Error(getCartErrorMessage(data));
      }

      if (!Array.isArray(data.items) || typeof data.item_count !== 'number') {
        throw new Error('Data keranjang dari server tidak valid.');
      }

      cartState = data;
      if (cartBadge) {
        cartBadge.textContent = data.item_count;
      }
      renderCartDrawer();

      return data;
    }

    function makeCartText(tagName, className, value) {
      const element = document.createElement(tagName);
      element.className = className;
      element.textContent = value;

      return element;
    }

    function makeCartIcon(name, className) {
      const icon = document.createElement('i');
      icon.setAttribute('data-lucide', name);
      icon.className = className;
      icon.setAttribute('aria-hidden', 'true');

      return icon;
    }

    function makeCartButton(label, iconName, className, onClick) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = className;
      button.setAttribute('aria-label', label);
      button.append(makeCartIcon(iconName, 'h-4 w-4'));
      button.addEventListener('click', onClick);

      return button;
    }

    function renderCartEmptyState() {
      const emptyState = document.createElement('div');
      emptyState.className = 'flex flex-col items-center gap-sm py-12 text-center';
      emptyState.setAttribute('role', 'status');
      const icon = document.createElement('div');
      icon.className = 'flex h-12 w-12 items-center justify-center rounded-full border border-outline-variant bg-surface text-on-surface-variant';
      icon.append(makeCartIcon('shopping-cart', 'h-5 w-5'));
      emptyState.append(
        icon,
        makeCartText('p', 'font-title text-title-md text-on-surface', 'Keranjang masih kosong'),
        makeCartText('p', 'font-body text-body-sm text-on-surface-variant', 'Pilih material dari katalog untuk mengisi keranjang.')
      );

      return emptyState;
    }

    function previewCartTotal() {
      let total = 0;

      document.querySelectorAll('.cart-item-card').forEach(card => {
        const quantityInput = card.querySelector('.cart-quantity-input');
        if (!quantityInput) {
          total += Number(card.dataset.subtotal) || 0;
          return;
        }

        const quantity = Number(quantityInput.value);
        const price = Number(quantityInput.dataset.price);
        const subtotal = Number.isFinite(quantity) && quantity > 0
          ? Math.round(quantity * price)
          : 0;

        card.querySelector('[data-cart-subtotal]').textContent = formatRupiah(subtotal);
        total += subtotal;
      });

      document.getElementById('cart-total-price').textContent = formatRupiah(total);
    }

    function renderCartItem(item) {
      const card = document.createElement('article');
      card.className = 'cart-item-card flex flex-col gap-md rounded-xl border border-outline-variant bg-surface p-lg';
      card.dataset.stockId = item.stock_id;
      card.dataset.subtotal = item.subtotal;

      const productRow = document.createElement('div');
      productRow.className = 'flex items-start gap-md';

      const imageWrapper = document.createElement('div');
      imageWrapper.className = 'flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-outline-variant bg-primary-container';
      if (item.image_url) {
        const image = document.createElement('img');
        image.src = item.image_url;
        image.alt = item.category_name;
        image.width = 64;
        image.height = 64;
        image.loading = 'lazy';
        image.className = 'h-full w-full object-cover';
        image.addEventListener('error', () => {
          image.remove();
          imageWrapper.append(makeCartIcon('recycle', 'h-7 w-7 text-primary'));
          lucide.createIcons();
        }, { once: true });
        imageWrapper.append(image);
      } else {
        imageWrapper.append(makeCartIcon('recycle', 'h-7 w-7 text-primary'));
      }

      const productInfo = document.createElement('div');
      productInfo.className = 'min-w-0 flex-1';
      productInfo.append(
        makeCartText('h3', 'font-headline text-title-md text-on-surface', item.category_name),
        makeCartText('p', 'mt-xs truncate font-body text-body-sm text-on-surface-variant', item.bank_name),
        makeCartText('p', 'mt-xs font-title text-label-md text-primary tabular-nums', `${formatRupiah(item.price_per_kg)} / kg`)
      );

      const removeButton = makeCartButton(
        `Hapus ${item.category_name} dari keranjang`,
        'trash-2',
        'inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-outline-variant text-on-surface-variant transition-colors hover:bg-error-container hover:text-on-error-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary',
        () => removeCartItem(item.stock_id)
      );

      productRow.append(imageWrapper, productInfo, removeButton);
      card.append(productRow);

      if (item.can_adjust) {
        const quantityGroup = document.createElement('div');
        quantityGroup.className = 'flex items-center justify-between gap-md';
        const label = document.createElement('label');
        label.htmlFor = `cart-quantity-${item.stock_id}`;
        label.className = 'font-title text-label-md text-on-surface';
        label.textContent = `Jumlah (${item.unit})`;

        const controls = document.createElement('div');
        controls.className = 'flex items-center gap-xs';
        const input = document.createElement('input');
        input.id = `cart-quantity-${item.stock_id}`;
        input.type = 'number';
        input.min = '0.01';
        input.max = Number(item.available_stock).toFixed(2);
        input.step = '0.01';
        input.value = item.quantity;
        input.dataset.price = item.price_per_kg;
        input.className = 'cart-quantity-input h-11 w-24 rounded-lg border border-outline-variant bg-surface-container px-sm text-center font-body text-body-sm text-on-surface focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary';
        input.setAttribute('aria-label', `Jumlah ${item.category_name} dalam ${item.unit}`);
        input.addEventListener('input', previewCartTotal);
        input.addEventListener('change', () => updateCartQuantity(item.stock_id, input.value));

        const decrease = makeCartButton(
          `Kurangi ${item.category_name}`,
          'minus',
          'inline-flex h-11 w-11 items-center justify-center rounded-lg border border-outline-variant bg-surface-container text-on-surface hover:bg-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary',
          () => adjustCartQuantity(item, input, -1)
        );
        const increase = makeCartButton(
          `Tambah ${item.category_name}`,
          'plus',
          'inline-flex h-11 w-11 items-center justify-center rounded-lg border border-outline-variant bg-surface-container text-on-surface hover:bg-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary',
          () => adjustCartQuantity(item, input, 1)
        );

        controls.append(decrease, input, increase);
        quantityGroup.append(label, controls);
        card.append(quantityGroup);
      } else {
        card.append(
          makeCartText('p', 'font-body text-body-sm text-on-surface-variant', `Jumlah: ${formatQuantity(item.quantity)} ${item.unit}`)
        );
      }

      if (item.availability_message) {
        card.append(
          makeCartText('p', 'font-body text-body-sm text-on-error-container', item.availability_message)
        );
      }

      const subtotalRow = document.createElement('div');
      subtotalRow.className = 'flex items-center justify-between gap-md border-t border-outline-variant pt-md';
      subtotalRow.append(
        makeCartText('span', 'font-body text-body-sm text-on-surface-variant', 'Subtotal'),
        makeCartText('span', 'font-headline text-title-md text-on-surface tabular-nums', formatRupiah(item.subtotal))
      );
      subtotalRow.lastElementChild.setAttribute('data-cart-subtotal', '');
      card.append(subtotalRow);

      return card;
    }

    function renderCartDrawer() {
      const list = document.getElementById('cart-items-list');
      const checkoutLink = document.getElementById('cart-checkout-link');
      list.replaceChildren();

      if (cartState.items.length === 0) {
        list.append(renderCartEmptyState());
        document.getElementById('cart-total-price').textContent = 'Rp0';
        checkoutLink.classList.add('hidden');
        lucide.createIcons();

        return;
      }

      cartState.items.forEach(item => list.append(renderCartItem(item)));
      document.getElementById('cart-total-price').textContent = formatRupiah(cartState.total);
      checkoutLink.classList.toggle(
        'hidden',
        cartState.items.some(item => !item.available)
      );
      lucide.createIcons();
    }

    function cartItemUrl(template, stockId) {
      return template.replace('__STOCK_ID__', encodeURIComponent(String(stockId)));
    }

    async function openCartDrawer() {
      setCartError();
      setCartLoading(true);
      cartDialog.showModal();

      try {
        await requestCart(cartApi.index);
      } catch (error) {
        setCartError(error.message);
      } finally {
        setCartLoading(false);
      }
    }

    function closeCartDrawer() {
      if (cartDialog.open) {
        cartDialog.close();
      }
    }

    async function addCartItem(stockId, quantity) {
      return requestCart(cartApi.store, 'POST', {
        stock_id: stockId,
        quantity,
      });
    }

    async function updateCartQuantity(stockId, quantity) {
      const amount = Number(quantity);
      if (!Number.isFinite(amount) || amount <= 0) {
        setCartError('Jumlah harus lebih besar dari 0 kg.');
        renderCartDrawer();

        return;
      }

      setCartError();

      try {
        await requestCart(cartItemUrl(cartApi.update, stockId), 'PATCH', {
          quantity: amount.toFixed(2),
        });
      } catch (error) {
        setCartError(error.message);
        renderCartDrawer();
      }
    }

    function adjustCartQuantity(item, input, direction) {
      const current = Number(input.value) || 0;
      const next = Math.min(
        Number(item.available_stock),
        Math.max(0.01, current + direction)
      );
      input.value = next.toFixed(2);
      previewCartTotal();
      updateCartQuantity(item.stock_id, input.value);
    }

    async function removeCartItem(stockId) {
      setCartError();

      try {
        await requestCart(cartItemUrl(cartApi.destroy, stockId), 'DELETE');
        showToast('Produk dihapus dari keranjang.');
      } catch (error) {
        setCartError(error.message);
      }
    }

    cartDialog.addEventListener('close', () => {
      setCartError();
      setCartLoading(false);
    });

    if (cartBadge) {
      requestCart(cartApi.index).catch(error => {
        setCartError(error.message);
      });
    }
  </script>
