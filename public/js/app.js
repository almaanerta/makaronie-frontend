
let cart = [];

// Menyimpan data pembayaran sementara
let pendingSnapToken = null;
let pendingPaymentButton = null;


async function addToCart(name, price, variantId, daunJeruk = false) {
    const isAuthenticated =
        document.body.dataset.authenticated === "true";

    
if (!isAuthenticated) {
    showToast(
        "Yuk, login dulu!",
        "Login ke akun Makaronié untuk menambahkan produk ke keranjang."
    );
    return;
}

    try {
        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;

        const response = await fetch("/cart", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            body: JSON.stringify({
                variant_id: variantId,
                quantity: 1,
                daun_jeruk: daunJeruk
            })
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(
                result.message || "Produk gagal ditambahkan."
            );
        }

        cart = result.items.map(item => ({
            name: item.product_name + " - " + item.flavor +
                (item.daun_jeruk ? " + Daun Jeruk" : ""),
            price: Number(item.price),
            qty: Number(item.quantity),
            variant_id: Number(item.variant_id),
            daun_jeruk: item.daun_jeruk,
            cart_id: item.id
        }));

        renderCart();
        showCartNotification(name);

    } catch (error) {
        alert(error.message);
    }
}

let notificationTimer;

function showCartNotification(name) {
    const notification = document.getElementById("cart-notification");
    const message = document.getElementById("notification-message");

    message.innerText = name + " berhasil ditambahkan ke keranjang.";

    notification.classList.add("show");

    clearTimeout(notificationTimer);

    notificationTimer = setTimeout(() => {
        notification.classList.remove("show");
    }, 3000);
}


function updateCheckoutSummary() {
    const subtotal = cart.reduce(
        (sum, item) => sum + item.price * item.qty,
        0
    );

    const selectKurir = document.getElementById("kurir-pelanggan");
    const selectedCourier = shippingOptions.find(
        item => String(item.id) === selectKurir?.value
    );

    const ongkir = selectedCourier
        ? Number(selectedCourier.cost)
        : 0;

    const total = subtotal + ongkir;

    document.getElementById("checkout-subtotal").innerText =
        "Rp" + subtotal.toLocaleString("id-ID");

    document.getElementById("checkout-ongkir").innerText =
        "Rp" + ongkir.toLocaleString("id-ID");

    document.getElementById("checkout-total").innerText =
        "Rp" + total.toLocaleString("id-ID");
}


function renderCart() {
    updateCheckoutSummary();
    let container = document.getElementById("cart-items");
    let totalElement = document.getElementById("total-harga");
    let countElement = document.getElementById("cart-count");

    countElement.innerText = cart.reduce(
        (sum, item) => sum + item.qty, 0
    );

    if (cart.length === 0) {
        container.innerHTML = "<p>Keranjang masih kosong.</p>";
        totalElement.innerText = "Total: Rp0";
        return;
    }

    let total = 0;
    let html = "";

    cart.forEach((item, index) => {
        let subtotal = item.price * item.qty;
        total += subtotal;

        html += `
            <div class="cart-card">
                <div class="cart-product-info">
                    <h3>${item.name}</h3>
                    <p>Harga: Rp${item.price.toLocaleString("id-ID")}</p>
                    <p class="cart-subtotal">
                        Subtotal: Rp${subtotal.toLocaleString("id-ID")}
                    </p>
                </div>

                <div class="cart-controls">
                    <div class="quantity-control">
                        <button class="cart-action"
                            onclick="changeQty(${index}, -1)">−</button>

                        <strong>${item.qty}</strong>

                        <button class="cart-action"
                            onclick="changeQty(${index}, 1)">+</button>
                    </div>

                    <button class="delete-btn"
                        onclick="removeItem(${index})">
                        Hapus Produk
                    </button>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;

    totalElement.innerText =
        "Total: Rp" + total.toLocaleString("id-ID");
}



async function changeQty(index, amount) {
    const item = cart[index];
    if (!item) return;

    const newQuantity = item.qty + amount;

    try {
        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;

        const response = await fetch(
            "/cart/" + item.cart_id,
            {
                method: newQuantity <= 0 ? "DELETE" : "PUT",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                ...(newQuantity > 0 && {
                    body: JSON.stringify({
                        quantity: newQuantity
                    })
                })
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(
                result.message || "Gagal mengubah jumlah produk."
            );
        }

        cart = result.items.map(item => ({
            name: item.product_name + " - " + item.flavor +
                (item.daun_jeruk ? " + Daun Jeruk" : ""),
            price: Number(item.price),
            qty: Number(item.quantity),
            variant_id: Number(item.variant_id),
            daun_jeruk: item.daun_jeruk,
            cart_id: item.id
        }));

        renderCart();

    } catch (error) {
        alert(error.message);
    }
}


async function removeItem(index) {
    const item = cart[index];
    if (!item) return;

    try {
        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;

        const response = await fetch(
            "/cart/" + item.cart_id,
            {
                method: "DELETE",
                headers: {
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                }
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(
                result.message || "Gagal menghapus produk."
            );
        }

        cart = result.items.map(item => ({
            name: item.product_name + " - " + item.flavor +
                (item.daun_jeruk ? " + Daun Jeruk" : ""),
            price: Number(item.price),
            qty: Number(item.quantity),
            variant_id: Number(item.variant_id),
            daun_jeruk: item.daun_jeruk,
            cart_id: item.id
        }));

        renderCart();

    } catch (error) {
        alert(error.message);
    }
}

function showDetail(name, price, description) {
    document.getElementById("detail-name").innerText = name;

    document.getElementById("detail-price").innerText =
        "Rp" + price.toLocaleString("id-ID");

    document.getElementById("detail-description").innerText = description;

    document.getElementById("detail-popup").style.display = "flex";
}


function closeDetail() {
    document.getElementById("detail-popup").style.display = "none";
}


async function checkout() {

    // 1. Periksa status login
    const isAuthenticated =
        document.body.dataset.authenticated === "true";

    if (!isAuthenticated) {
        showToast(
            "Yuk, login dulu!",
            "Login ke akun Makaronié untuk melanjutkan checkout."
        );
        return;
    }

    // 2. Muat keranjang dari database
    if (!cartLoaded) {
        await loadCart();
    }

  if (!shippingOptionsLoaded) {
    await loadShippingOptions();
}

// 3. Periksa apakah keranjang berhasil dimuat
if (!cartLoaded) {
    showToast(
        "Keranjang belum tersedia",
        "Keranjang gagal dimuat. Silakan coba lagi."
    );
    return;
}

// 4. Periksa apakah keranjang kosong
if (cart.length === 0) {
    showToast(
        "Keranjang masih kosong!",
        "Yuk, pilih camilan Makaronié terlebih dahulu."
    );
    return;
}

// 5. Periksa pilihan kurir
if (!shippingOptionsLoaded) {
    showToast(
        "Kurir belum tersedia",
        "Pilihan kurir gagal dimuat. Silakan coba lagi."
    );
    return;
}

    // 5. Tampilkan formulir checkout
    const form = document.getElementById("checkout-form");

    form.style.display = "block";

    requestAnimationFrame(() => {
        form.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });

        document.getElementById("nama-pelanggan").focus({
            preventScroll: true
        });
    });
}

// ==================================
// VALIDASI CHECKOUT TANPA POPUP
// ==================================


function validateCheckout() {
    const nama = document.getElementById("nama-pelanggan");
    const hp = document.getElementById("nomor-hp");
    const alamat = document.getElementById("alamat-pelanggan");
    const pembayaran = document.getElementById("metode-pembayaran");
    const provinsi = document.getElementById("provinsi-pelanggan");
    const kota = document.getElementById("kota-pelanggan");
    const kurir = document.getElementById("kurir-pelanggan");
    const kodePos = document.getElementById("kode-pos-pelanggan");

    let valid = true;

    const errorIds = [
        "error-nama",
        "error-hp",
        "error-alamat",
        "error-pembayaran",
        "error-provinsi",
        "error-kota",
        "error-kurir",
        "error-kode-pos"
    ];

    errorIds.forEach(id => {
        document.getElementById(id).innerText = "";
    });

    [nama, hp, alamat, pembayaran, provinsi, kota, kurir, kodePos]
        .forEach(input => {
            input.classList.remove("input-error", "input-success");
        });

    if (nama.value.trim().length < 3) {
        document.getElementById("error-nama").innerText =
            "Nama wajib diisi minimal 3 karakter.";
        nama.classList.add("input-error");
        valid = false;
    } else {
        nama.classList.add("input-success");
    }

    const phoneRegex = /^(08[0-9]{8,11}|628[0-9]{8,11}|\+628[0-9]{8,11})$/;

    if (!phoneRegex.test(hp.value.trim())) {
        document.getElementById("error-hp").innerText =
            "Masukkan nomor HP yang valid.";
        hp.classList.add("input-error");
        valid = false;
    } else {
        hp.classList.add("input-success");
    }

    if (!provinsi.value) {
        document.getElementById("error-provinsi").innerText =
            "Silakan pilih provinsi.";
        provinsi.classList.add("input-error");
        valid = false;
    } else {
        provinsi.classList.add("input-success");
    }

    if (!kota.value) {
        document.getElementById("error-kota").innerText =
            "Silakan pilih kota atau kabupaten.";
        kota.classList.add("input-error");
        valid = false;
    } else {
        kota.classList.add("input-success");
    }

    if (!kurir.value) {
        document.getElementById("error-kurir").innerText =
            "Silakan pilih kurir pengiriman.";
        kurir.classList.add("input-error");
        valid = false;
    } else {
        kurir.classList.add("input-success");
    }

    if (alamat.value.trim().length < 10) {
        document.getElementById("error-alamat").innerText =
            "Alamat wajib diisi minimal 10 karakter.";
        alamat.classList.add("input-error");
        valid = false;
    } else {
        alamat.classList.add("input-success");
    }

    if (kodePos.value.trim().length > 10) {
        document.getElementById("error-kode-pos").innerText =
            "Kode pos maksimal 10 karakter.";
        kodePos.classList.add("input-error");
        valid = false;
    }

    if (pembayaran.value !== "Midtrans") {
        document.getElementById("error-pembayaran").innerText =
            "Metode pembayaran online tidak tersedia.";
        valid = false;
    } else {
        pembayaran.classList.add("input-success");
    }

    return valid;
}

// ==================================
// PROSES PEMESANAN
// ==================================

async function placeOrder() {

    if (pendingSnapToken) {
        const paymentModal = document.getElementById(
            "payment-method-modal"
        );

        if (paymentModal) {
            paymentModal.style.display = "flex";
            document.body.style.overflow = "hidden";
        }

        return;
    }

    if (!validateCheckout()) {
        return;
    }

    const isAuthenticated =
        document.body.dataset.authenticated === "true";

    if (!isAuthenticated) {
        alert("Silakan login terlebih dahulu.");
        window.location.href = "/login";
        return;
    }

    const form = document.getElementById("form-pesanan");
    const successMessage = document.getElementById("pesan-sukses");

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    const provinceSelect = document.getElementById("provinsi-pelanggan");
    const citySelect = document.getElementById("kota-pelanggan");

    const orderData = {
        recipient_name: document.getElementById("nama-pelanggan").value.trim(),
        phone: document.getElementById("nomor-hp").value.trim(),
        address: document.getElementById("alamat-pelanggan").value.trim(),
        province: provinceSelect.options[provinceSelect.selectedIndex].text,
        city: citySelect.options[citySelect.selectedIndex].text,
        postal_code: document.getElementById("kode-pos-pelanggan").value.trim() || null,
        courier_id: Number(document.getElementById("kurir-pelanggan").value)
    };

    try {
        // 1. Buat pesanan
        const response = await fetch("/checkout", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            body: JSON.stringify(orderData)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(
                result.message || "Pesanan gagal disimpan."
            );
        }

        // 2. Minta Backend membuat pembayaran Midtrans
        const paymentResponse = await fetch(
            "/orders/" + result.id + "/pay",
            {
                method: "POST",
                headers: {
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                }
            }
        );

        const paymentResult = await paymentResponse.json();

        if (!paymentResponse.ok) {
            throw new Error(
                paymentResult.message ||
                "Pesanan berhasil dibuat, tetapi pembayaran gagal disiapkan."
            );
        }

                // 3. Pastikan token pembayaran Midtrans tersedia
        if (!paymentResult.snap_token) {
            throw new Error("Token pembayaran Midtrans tidak tersedia.");
        }

        if (typeof window.snap === "undefined") {
            throw new Error("Midtrans Snap belum berhasil dimuat.");
        }

        // 4. Tampilkan notifikasi hijau pesanan berhasil
        successMessage.innerHTML =
            "✓ Pesanan berhasil dibuat!<br>" +
            "Silakan lanjutkan pembayaran.";

        successMessage.style.display = "block";

    const tombolPesanan = document.getElementById("buat-pesanan-btn");

if (!tombolPesanan) {
    throw new Error("Tombol Buat Pesanan tidak ditemukan.");
}

tombolPesanan.disabled = true;
tombolPesanan.innerText = "Menunggu pembayaran...";

// 5. Tampilkan popup pilihan pembayaran Makaronié
pendingSnapToken = paymentResult.snap_token;
pendingPaymentButton = tombolPesanan;

const paymentModal = document.getElementById(
    "payment-method-modal"
);

if (!paymentModal) {
    throw new Error("Popup pilihan pembayaran tidak ditemukan.");
}

paymentModal.style.display = "flex";
document.body.style.overflow = "hidden";

    } catch (error) {
        showToast("Pesanan gagal", error.message);
    }
}
            
// ==================================
// FILTER KATEGORI PRODUK
// ==================================

function showCategory(category, button) {
    const products = document.querySelectorAll(".product-card");

    products.forEach(product => {
        if (product.dataset.category === category) {
            product.style.display = "block";
        } else {
            product.style.display = "none";
        }
    });

    // Mengatur tombol kategori yang aktif
    document.querySelectorAll(".category-tab").forEach(tab => {
        tab.classList.remove("active");
    });

    button.classList.add("active");
}

// Tampilkan kategori Bantet saat halaman pertama dibuka
document.addEventListener("DOMContentLoaded", function () {
    const firstTab = document.querySelector(".category-tab");

    if (firstTab) {
        showCategory("Bantet", firstTab);
    }
});

// ==================================
// TAMBAHAN DAUN JERUK
// ==================================


function addProductToCart(name, price, productId, canAddDaunJeruk) {
    let finalPrice = price;
    let finalName = name;
    let daunJeruk = false;

    if (canAddDaunJeruk) {
        const checkbox = document.getElementById(
            "daun-jeruk-" + productId
        );

        if (checkbox && checkbox.checked) {
            finalPrice += 1000;
            finalName += " + Daun Jeruk";
            daunJeruk = true;
        }
    }

    addToCart(finalName, finalPrice, productId, daunJeruk);

    if (canAddDaunJeruk) {
        const checkbox = document.getElementById(
            "daun-jeruk-" + productId
        );

        if (checkbox) {
            checkbox.checked = false;
        }
    }
}


// ==================================
// PULIHKAN CHECKOUT SETELAH LOGIN
// ==================================

document.addEventListener("DOMContentLoaded", function () {

    const savedCart = sessionStorage.getItem("makaronie_cart");
    const savedCheckout = sessionStorage.getItem("makaronie_checkout");

    if (savedCart) {
        try {
            cart = JSON.parse(savedCart);
            renderCart();

            sessionStorage.removeItem("makaronie_cart");
        } catch (error) {
            console.error("Gagal memulihkan keranjang:", error);
        }
    }

    if (savedCheckout) {
        try {
            const data = JSON.parse(savedCheckout);

            document.getElementById("nama-pelanggan").value = data.nama || "";
            document.getElementById("nomor-hp").value = data.hp || "";
            document.getElementById("alamat-pelanggan").value = data.alamat || "";
            document.getElementById("checkout-form").style.display = "block";

document.getElementById("checkout-form").scrollIntoView({
    behavior: "smooth",
    block: "start"
});

sessionStorage.removeItem("makaronie_checkout");


        } catch (error) {
            console.error("Gagal memulihkan formulir:", error);
        }
    }
});

// ==================================
// MEMUAT KERANJANG DARI DATABASE
// ==================================

let cartLoaded = false;

async function loadCart() {
    if (document.body.dataset.authenticated !== "true") {
        return;
    }

    try {
        const response = await fetch("/cart", {
            method: "GET",
            headers: {
                "Accept": "application/json"
            }
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(
                result.message || "Gagal memuat keranjang."
            );
        }

        cart = (result.items || []).map(item => ({
            name: item.product_name + " - " + item.flavor +
                (item.daun_jeruk ? " + Daun Jeruk" : ""),
            price: Number(item.price),
            qty: Number(item.quantity),
            variant_id: Number(item.variant_id),
            daun_jeruk: item.daun_jeruk,
            cart_id: item.id
        }));

        cartLoaded = true;

        renderCart();

    } catch (error) {
        console.error("Gagal memuat keranjang:", error);
    }
}

// ==================================
// PILIHAN KURIR DAN ONGKIR
// ==================================

let shippingOptions = [];
let shippingOptionsLoaded = false;

async function loadShippingOptions() {
    const selectKurir = document.getElementById("kurir-pelanggan");
    const infoOngkir = document.getElementById("info-ongkir");

    if (!selectKurir) return;

    try {
        const response = await fetch("/shipping/options", {
            headers: {
                "Accept": "application/json"
            }
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || "Gagal mengambil daftar kurir.");
        }

        shippingOptions = result.options;
        shippingOptionsLoaded = true;

        selectKurir.innerHTML = '<option value="">Pilih kurir</option>';

        shippingOptions.forEach(kurir => {
            const option = document.createElement("option");
            option.value = kurir.id;
            option.textContent =
                kurir.name + " - Rp" +
                Number(kurir.cost).toLocaleString("id-ID");

            selectKurir.appendChild(option);
        });

        infoOngkir.innerText = "Silakan pilih kurir pengiriman.";

    } catch (error) {
        infoOngkir.innerText = error.message;
    }
}

document.addEventListener("DOMContentLoaded", async function () {
    const selectKurir = document.getElementById("kurir-pelanggan");

   if (document.body.dataset.authenticated === "true") {
    await Promise.all([
        loadCart(),
        loadShippingOptions()
    ]);
}

    if (selectKurir) {
        selectKurir.addEventListener("change", function () {
            const kurir = shippingOptions.find(
                item => String(item.id) === this.value
            );

            const infoOngkir = document.getElementById("info-ongkir");

            if (kurir) {
                infoOngkir.innerText =
                    "Ongkos kirim: Rp" +
                    Number(kurir.cost).toLocaleString("id-ID");
            } else {
                infoOngkir.innerText = "Silakan pilih kurir pengiriman.";
            }
            updateCheckoutSummary();
        });
    }
});

// ==================================
// DROPDOWN PROVINSI DAN KOTA INDONESIA
// ==================================

document.addEventListener("DOMContentLoaded", async function () {
    const provinsiSelect = document.getElementById("provinsi-pelanggan");
    const kotaSelect = document.getElementById("kota-pelanggan");

    if (!provinsiSelect || !kotaSelect) return;

    const urlWilayah = "/wilayah";

    // Ambil daftar provinsi
    try {
        provinsiSelect.innerHTML =
            '<option value="">Memuat provinsi...</option>';

        const response = await fetch(urlWilayah + "/provinces");

        if (!response.ok) {
            throw new Error("Gagal mengambil data provinsi.");
        }

        const result = await response.json();

        provinsiSelect.innerHTML =
            '<option value="">Pilih Provinsi</option>';

        result.data.forEach(provinsi => {
            const option = document.createElement("option");
            option.value = provinsi.code;
            option.textContent = provinsi.name;
            provinsiSelect.appendChild(option);
        });

    } catch (error) {
        provinsiSelect.innerHTML =
            '<option value="">Gagal memuat provinsi</option>';

        alert(error.message);
        return;
    }

    // Ketika provinsi dipilih, ambil kota/kabupaten
    provinsiSelect.addEventListener("change", async function () {
        const kodeProvinsi = this.value;
        console.log("Kode provinsi dipilih:", kodeProvinsi);

        kotaSelect.disabled = true;
        kotaSelect.innerHTML =
            '<option value="">Memuat kota/kabupaten...</option>';

        if (!kodeProvinsi) {
            kotaSelect.innerHTML =
                '<option value="">Pilih Kota / Kabupaten</option>';
            return;
        }

        try {
            const response = await fetch(
                urlWilayah + "/regencies/" + kodeProvinsi
            );

            if (!response.ok) {
                throw new Error("Gagal mengambil data kota/kabupaten.");
            }

            const result = await response.json();

            kotaSelect.innerHTML =
                '<option value="">Pilih Kota / Kabupaten</option>';

            result.data.forEach(kota => {
                const option = document.createElement("option");
                option.value = kota.code;
                option.textContent = kota.name;
                kotaSelect.appendChild(option);
            });

            kotaSelect.disabled = false;

        } catch (error) {
            kotaSelect.innerHTML =
                '<option value="">Gagal memuat kota/kabupaten</option>';

            alert(error.message);
        }
    });
});

/* ==================================
   CUSTOM TOAST NOTIFICATION
================================== */

let toastTimer;

function showToast(title, message) {
    const toast = document.getElementById("app-toast");

    if (!toast) return;

    document.getElementById("toast-title").innerText = title;
    document.getElementById("toast-message").innerText = message;

    toast.classList.add("show");

    clearTimeout(toastTimer);

    toastTimer = setTimeout(() => {
        hideToast();
    }, 3500);
}

function hideToast() {
    const toast = document.getElementById("app-toast");

    if (toast) {
        toast.classList.remove("show");
    }
}

/* ==================================
   MODAL LOGIN DAN REGISTER MAKARONIÉ
================================== */

function openAuthModal() {
    const modal = document.getElementById("auth-modal");

    if (!modal) return;

    modal.style.display = "flex";
    document.body.style.overflow = "hidden";

    showLogin();
}

function closeAuthModal() {
    const modal = document.getElementById("auth-modal");

    if (!modal) return;

    modal.style.display = "none";
    document.body.style.overflow = "";
}

function showLogin() {
    const loginPanel = document.getElementById("login-panel");
    const registerPanel = document.getElementById("register-panel");

    if (loginPanel) loginPanel.style.display = "block";
    if (registerPanel) registerPanel.style.display = "none";
}

function showRegister() {
    const loginPanel = document.getElementById("login-panel");
    const registerPanel = document.getElementById("register-panel");

    if (loginPanel) loginPanel.style.display = "none";
    if (registerPanel) registerPanel.style.display = "block";
}

function toggleAuthPassword(inputId) {
    const passwordInput = document.getElementById(inputId);

    if (!passwordInput) return;

    passwordInput.type =
        passwordInput.type === "password" ? "text" : "password";
}

// Tutup modal jika area luar kotak diklik
document.addEventListener("click", function (event) {
    const modal = document.getElementById("auth-modal");

    if (modal && event.target === modal) {
        closeAuthModal();
    }
});

// Tutup modal dengan tombol Escape
document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
        closeAuthModal();
    }
});

// Buka modal saat tombol Login navbar diklik
document.addEventListener("DOMContentLoaded", function () {
    const loginLinks = document.querySelectorAll(".nav-login");

    loginLinks.forEach(function (link) {
        link.addEventListener("click", function (event) {
            event.preventDefault();
            openAuthModal();
        });
    });
});

/* ==================================
   PROSES REGISTER MAKARONIÉ
================================== */

document.addEventListener("DOMContentLoaded", function () {
    const registerPanel = document.getElementById("register-panel");

    if (!registerPanel) return;

    const registerButton = registerPanel.querySelector(".auth-submit");

    if (!registerButton) return;

    registerButton.addEventListener("click", async function () {
        const name = document.getElementById("register-name").value.trim();
        const phone = document.getElementById("register-phone").value.trim();
        const email = document.getElementById("register-email").value.trim();
        const password = document.getElementById("register-password").value;
        const confirmation = document.getElementById(
            "register-password-confirmation"
        ).value;

        if (!name || !phone || !email || !password || !confirmation) {
            showToast("Data belum lengkap", "Silakan isi semua kolom pendaftaran.");
            return;
        }

        if (password !== confirmation) {
            showToast("Password tidak cocok", "Konfirmasi password harus sama.");
            return;
        }

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;

        registerButton.disabled = true;
        registerButton.innerText = "Memproses...";

        try {
            const response = await fetch("/register", {
                method: "POST",
                headers: {
                    "Accept": "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({
                    name: name,
                    phone: phone,
                    email: email,
                    password: password,
                    password_confirmation: confirmation
                })
            });

            if (response.redirected) {
                window.location.href = response.url;
                return;
            }

            const result = await response.json();

            if (!response.ok) {
                const errors = result.errors
                    ? Object.values(result.errors).flat().join(" ")
                    : result.message || "Registrasi gagal.";

                throw new Error(errors);
            }

            showToast("Berhasil!", "Akun berhasil dibuat.");

            window.location.reload();

        } catch (error) {
            showToast("Registrasi gagal", error.message);

            registerButton.disabled = false;
            registerButton.innerText = "Daftar";
        }
    });
});

// PROSES LOGIN MAKARONIÉ
const loginPanel = document.getElementById('login-panel');

if (loginPanel) {
    const loginButton = loginPanel.querySelector('.auth-submit');

    if (loginButton) {
        loginButton.addEventListener('click', async function (event) {
            event.preventDefault();

            const email = document.getElementById('login-email').value.trim();
            const password = document.getElementById('login-password').value;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            if (!email || !password) {
                showToast('Perhatian', 'Email dan password wajib diisi.');
                return;
            }

            loginButton.disabled = true;
            loginButton.textContent = 'Memproses...';

            try {
                const response = await fetch('/login', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        email: email,
                        password: password
                    })
                });

                if (response.redirected) {
                    window.location.href = response.url;
                    return;
                }

                const data = await response.json();

                if (!response.ok) {
                    const message = data.errors
                        ? Object.values(data.errors).flat()[0]
                        : data.message || 'Login gagal. Periksa email dan password.';
                    showToast('Login gagal', message);
                    return;
                }

                window.location.href = '/';

            } catch (error) {
                showToast('Terjadi kesalahan', 'Tidak dapat menghubungi server.');
            } finally {
                loginButton.disabled = false;
                loginButton.textContent = 'Masuk';
            }
        });
    }
}
// ==================================
// TOGGLE SIDEBAR
// ==================================

document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("sidebar");
    const toggleButton = document.getElementById("sidebarToggle");

    if (!sidebar || !toggleButton) return;

    toggleButton.addEventListener("click", function () {
        sidebar.classList.toggle("collapsed");

        const isCollapsed = sidebar.classList.contains("collapsed");

        toggleButton.setAttribute("aria-expanded", !isCollapsed);
        toggleButton.setAttribute(
            "aria-label",
            isCollapsed ? "Buka sidebar" : "Tutup sidebar"
        );
    });
});
// Notifikasi Pembayaran
function showPaymentNotification(type, title, message) {
    let notification = document.querySelector('.payment-notification');

    if (!notification) {
        notification = document.createElement('div');
        notification.className = 'payment-notification';

        notification.innerHTML = `
            <div class="notification-icon"></div>
            <div class="notification-content">
                <h4></h4>
                <p></p>
            </div>
        `;

        document.body.appendChild(notification);
    }

    notification.className = `payment-notification ${type}`;

    notification.querySelector('.notification-icon').textContent =
        type === 'success' ? '✓' : 'ⓘ';

    notification.querySelector('h4').textContent = title;
    notification.querySelector('p').textContent = message;

    requestAnimationFrame(() => {
        notification.classList.add('show');
    });

    setTimeout(() => {
        notification.classList.remove('show');
    }, 4000);
}

// ==================================
// PILIHAN METODE PEMBAYARAN MAKARONIÉ
// ==================================

function closePaymentModal() {
    const modal = document.getElementById("payment-method-modal");

    if (modal) {
        modal.style.display = "none";
    }

    document.body.style.overflow = "";

    if (pendingPaymentButton && pendingSnapToken) {
        pendingPaymentButton.disabled = false;
        pendingPaymentButton.innerText = "Lanjutkan pembayaran";
    }
}


function selectPaymentMethod(method) {
    if (!pendingSnapToken) {
        showToast(
            "Pembayaran tidak tersedia",
            "Silakan buat pesanan kembali."
        );
        return;
    }

    const paymentMethods = {
        gopay: ["gopay"],
        dana: ["dana"],
        ovo: ["ovo"],
        qris: ["other_qris"],
        bank: [
            "credit_card",
            "permata_va",
            "bca_va",
            "bni_va",
            "bri_va",
            "cimb_va",
            "echannel",
            "other_va"
        ]
    };

    const options = {};

    if (method !== "all") {
        options.enabledPayments = paymentMethods[method];
    }

    const modal = document.getElementById("payment-method-modal");

    if (modal) {
        modal.style.display = "none";
    }

    document.body.style.overflow = "";

    window.snap.pay(pendingSnapToken, {
        ...options,
onSuccess: function (result) {
    // Tampilkan notifikasi pembayaran berhasil
    showPaymentNotification(
        "success",
        "Pembayaran berhasil!",
        "Terima kasih! Pesanan Makaronié kamu berhasil dibayar."
    );

    // Bersihkan data pembayaran sementara
    pendingSnapToken = null;
    pendingPaymentButton = null;

    // Hapus data checkout sementara
    sessionStorage.removeItem("makaronie_cart");
    sessionStorage.removeItem("makaronie_checkout");

    // Kembali ke halaman utama setelah notifikasi tampil
    setTimeout(() => {
        window.location.href = "/";
    }, 2500);
},

        onPending: function (result) {
            showPaymentNotification(
                "pending",
                "Menunggu pembayaran",
                "Silakan selesaikan pembayaran kamu."
            );

            if (pendingPaymentButton) {
                pendingPaymentButton.disabled = false;
                pendingPaymentButton.innerText = "Lanjutkan pembayaran";
            }
        },

        onError: function (result) {
            showPaymentNotification(
                "error",
                "Pembayaran gagal",
                "Terjadi kesalahan saat pembayaran."
            );

            if (pendingPaymentButton) {
                pendingPaymentButton.disabled = false;
                pendingPaymentButton.innerText = "Lanjutkan pembayaran";
            }
        },

        onClose: function () {
            showPaymentNotification(
                "pending",
                "Pembayaran belum selesai",
                "Kamu menutup popup pembayaran."
            );

            if (pendingPaymentButton) {
                pendingPaymentButton.disabled = false;
                pendingPaymentButton.innerText = "Lanjutkan pembayaran";
            }
        }
    });
}
