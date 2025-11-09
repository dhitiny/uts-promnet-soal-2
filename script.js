// script.js
// Simple cart using localStorage

const addButtons = document.querySelectorAll(".add-btn");
const cartListEl = document.getElementById("cartList");
const cartTotalEl = document.getElementById("cartTotal");
const clearCartBtn = document.getElementById("clearCart");
const checkoutBtn = document.getElementById("checkoutBtn");

let cart = JSON.parse(localStorage.getItem("rbd_cart")) || [];

// helper
function saveCart() {
  localStorage.setItem("rbd_cart", JSON.stringify(cart));
  renderCart();
}
function formatRupiah(num) {
  return "Rp " + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function renderCart() {
  if (!cart.length) {
    cartListEl.innerHTML =
      '<div class="cart-empty">Belum ada produk di keranjang.</div>';
    cartTotalEl.textContent = "Total: Rp 0";
    return;
  }
  cartListEl.innerHTML = "";
  let total = 0;
  cart.forEach((item) => {
    total += item.price * item.qty;
    const div = document.createElement("div");
    div.className = "cart-item";
    div.innerHTML = `
      <img src="${item.img}" alt="${item.name}">
      <div class="flex-fill">
        <div class="fw-bold">${item.name}</div>
        <div class="text-muted small">${item.qty} x ${formatRupiah(
      item.price
    )}</div>
      </div>
      <div>
        <strong>${formatRupiah(item.price * item.qty)}</strong>
        <div class="mt-2">
          <button class="btn btn-sm btn-outline-light me-1 btn-decr" data-id="${
            item.id
          }">-</button>
          <button class="btn btn-sm btn-outline-light btn-incr" data-id="${
            item.id
          }">+</button>
          <button class="btn btn-sm btn-danger btn-remove" data-id="${
            item.id
          }">Hapus</button>
        </div>
      </div>
    `;
    cartListEl.appendChild(div);
  });

  cartTotalEl.textContent = "Total: " + formatRupiah(total);

  // attach handlers for incr/decr/remove
  document.querySelectorAll(".btn-remove").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const id = e.currentTarget.dataset.id;
      Swal.fire({
        title: "Yakin ingin hapus produk ini?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Hapus",
        cancelButtonText: "Batal",
      }).then((result) => {
        if (result.isConfirmed) {
          cart = cart.filter((i) => i.id !== id);
          saveCart();
          Swal.fire("Terhapus", "Produk dihapus dari keranjang", "success");
        }
      });
    });
  });

  document.querySelectorAll(".btn-incr").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const id = e.currentTarget.dataset.id;
      const it = cart.find((i) => i.id === id);
      if (it) {
        it.qty++;
        saveCart();
      }
    });
  });
  document.querySelectorAll(".btn-decr").forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const id = e.currentTarget.dataset.id;
      const it = cart.find((i) => i.id === id);
      if (it) {
        if (it.qty > 1) {
          it.qty--;
          saveCart();
        } else {
          // ask to remove
          Swal.fire({
            title: "Hapus produk?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Hapus",
            cancelButtonText: "Batal",
          }).then((res) => {
            if (res.isConfirmed) {
              cart = cart.filter((i) => i.id !== id);
              saveCart();
            }
          });
        }
      }
    });
  });
}

// add to cart handler
addButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    const id = btn.dataset.id;
    const name = btn.dataset.name;
    const price = parseInt(btn.dataset.price);
    const img = btn.dataset.img;

    const exists = cart.find((i) => i.id === id);
    if (exists) {
      // show sweetalert warn already in cart
      Swal.fire({
        icon: "info",
        title: "Produk sudah ada di keranjang",
        text: `${name} sudah ada. Kamu bisa tambah jumlah di keranjang.`,
        timer: 2000,
        showConfirmButton: false,
      });
      return;
    }
    // add new item
    cart.push({ id, name, price, img, qty: 1 });
    saveCart();
    Swal.fire({
      icon: "success",
      title: "Berhasil ditambahkan",
      text: `${name} ditambahkan ke keranjang`,
      timer: 1500,
      showConfirmButton: false,
    });
  });
});

clearCartBtn.addEventListener("click", () => {
  if (!cart.length) {
    Swal.fire("Keranjang kosong", "Tidak ada yang dihapus", "info");
    return;
  }
  Swal.fire({
    title: "Kosongkan keranjang?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Kosongkan",
    cancelButtonText: "Batal",
  }).then((res) => {
    if (res.isConfirmed) {
      cart = [];
      saveCart();
      Swal.fire("Kosong!", "Keranjang berhasil dikosongkan", "success");
    }
  });
});

checkoutBtn.addEventListener("click", () => {
  if (!cart.length) {
    Swal.fire("Keranjang kosong", "Tambahkan produk dulu", "info");
    return;
  }
  // for UTS: just show a mock checkout success
  Swal.fire({
    title: "Checkout sukses!",
    text: "Thx for ur order!",
    icon: "success",
  }).then(() => {
    cart = [];
    saveCart();
  });
});

// initial render
renderCart();
