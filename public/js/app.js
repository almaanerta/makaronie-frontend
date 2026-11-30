
let cart = [];

function addToCart(name, price) {
    let product = cart.find(item => item.name === name);

    if (product) {
        product.qty++;
    } else {
        cart.push({
            name: name,
            price: price,
            qty: 1
        });
    }

    renderCart();
    showCartNotification(name);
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



function renderCart() {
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


function changeQty(index, amount) {
    cart[index].qty += amount;

    if (cart[index].qty <= 0) {
        cart.splice(index, 1);
    }

    renderCart();
}


function removeItem(index) {
    cart.splice(index, 1);
    renderCart();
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



function checkout() {
    if (cart.length === 0) {
        alert("Keranjang masih kosong!");
        return;
    }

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

    let valid = true;

    // Hapus pesan kesalahan sebelumnya
    document.getElementById("error-nama").innerText = "";
    document.getElementById("error-hp").innerText = "";
    document.getElementById("error-alamat").innerText = "";
    document.getElementById("error-pembayaran").innerText = "";

    // Hapus warna sebelumnya
    [nama, hp, alamat, pembayaran].forEach(input => {
        input.classList.remove("input-error", "input-success");
    });

    // Validasi nama
    if (nama.value.trim().length < 3) {
        document.getElementById("error-nama").innerText =
            "Nama wajib diisi minimal 3 karakter.";

        nama.classList.add("input-error");
        valid = false;
    } else {
        nama.classList.add("input-success");
    }

    // Validasi nomor HP
    const phoneRegex = /^(08[0-9]{8,11}|628[0-9]{8,11}|\+628[0-9]{8,11})$/;

    if (!phoneRegex.test(hp.value.trim())) {
        document.getElementById("error-hp").innerText =
            "Masukkan nomor HP yang valid.";

        hp.classList.add("input-error");
        valid = false;
    } else {
        hp.classList.add("input-success");
    }

    // Validasi alamat
    if (alamat.value.trim().length < 10) {
        document.getElementById("error-alamat").innerText =
            "Alamat wajib diisi minimal 10 karakter.";

        alamat.classList.add("input-error");
        valid = false;
    } else {
        alamat.classList.add("input-success");
    }

// Validasi pembayaran online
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

    if (!validateCheckout()) {
        return;
    }

    const isAuthenticated =
        document.body.dataset.authenticated === "true";

        if (!isAuthenticated) {

    sessionStorage.setItem("makaronie_cart", JSON.stringify(cart));

    sessionStorage.setItem("makaronie_checkout", JSON.stringify({
        nama: document.getElementById("nama-pelanggan").value,
        hp: document.getElementById("nomor-hp").value,
        alamat: document.getElementById("alamat-pelanggan").value
    }));

    window.location.href = "/login";
    return;
}

    const form = document.getElementById("form-pesanan");
    const successMessage = document.getElementById("pesan-sukses");

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    const total = cart.reduce(
        (sum, item) => sum + item.price * item.qty,
        0
    );

    const orderData = {
        customer_name: document.getElementById("nama-pelanggan").value.trim(),
        phone: document.getElementById("nomor-hp").value.trim(),
        address: document.getElementById("alamat-pelanggan").value.trim(),
        items: cart.map(item => ({
            name: item.name,
            price: item.price,
            quantity: item.qty
        })),
        total_price: total
    };

    try {
        const response = await fetch("/orders", {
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

        successMessage.innerText =
            "Pesanan berhasil disimpan! Nomor pesanan: " + result.order_id;

        successMessage.style.display = "block";

        setTimeout(function () {
            successMessage.style.display = "none";
        }, 5000);

        cart = [];
        renderCart();
        form.reset();

        form.querySelectorAll(".input-error, .input-success")
            .forEach(el => {
                el.classList.remove("input-error", "input-success");
            });

    } catch (error) {
        alert(error.message);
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

    if (canAddDaunJeruk) {
        const checkbox = document.getElementById(
            "daun-jeruk-" + productId
        );

        if (checkbox && checkbox.checked) {
            finalPrice += 1000;
            finalName += " + Daun Jeruk";
        }
    }
addToCart(finalName, finalPrice);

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

