

/* store.js - CART ONLY (orders go to MySQL via PHP API)
   ✅ Supports:
   - addToCart(product, qty, extra {size,color})
   - updateCartQty(__key, qty)
   - removeFromCart(__key)
   - getCart(), saveCart(), clearCart()
   - cartCount(), cartTotal()
*/

(function () {
  "use strict";

  const CART_KEY = "panjjabhi_cart";

  // ---------- helpers ----------
  function safeParse(raw, fallback) {
    try {
      const v = JSON.parse(raw);
      return (v === null || v === undefined) ? fallback : v;
    } catch {
      return fallback;
    }
  }
  function readLS(key, fallback) {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    return safeParse(raw, fallback);
  }
  function writeLS(key, value) {
    localStorage.setItem(key, JSON.stringify(value));
  }

  function normalizeQty(q) {
    const n = Number(q);
    if (!Number.isFinite(n) || n < 1) return 1;
    return Math.floor(n);
  }

  // Create stable unique key per item (same product but different size/color => different line)
  function makeKey(productId, size = "", color = "") {
    return String(productId) + "|" + String(size || "") + "|" + String(color || "");
  }

  function qtyOf(item) {
    return normalizeQty(item.quantity ?? item.qty ?? 1);
  }

  // ---------- core ----------
  function getCart() {
    return readLS(CART_KEY, []);
  }

  function saveCart(cart) {
    // keep cart clean & consistent
    const cleaned = (Array.isArray(cart) ? cart : []).map(it => {
      const id = it.id ?? it.product_id ?? "";
      const size = it.size ?? "";
      const color = it.color ?? "";
      const __key = it.__key || makeKey(id, size, color);

      return {
        __key,
        id,
        name: it.name ?? "",
        price: Number(it.price || 0),
        image: it.image ?? "",
        quantity: qtyOf(it),
        size,
        color
      };
    });

    writeLS(CART_KEY, cleaned);
  }

  function clearCart() {
    saveCart([]);
  }

  function cartCount() {
    return getCart().reduce((sum, it) => sum + qtyOf(it), 0);
  }

  function cartTotal() {
    return getCart().reduce((sum, it) => sum + (Number(it.price || 0) * qtyOf(it)), 0);
  }

  function addToCart(product, qty = 1, extra = {}) {
    const cart = getCart();

    const id = product.id ?? product.product_id ?? "";
    const size = extra.size || "";
    const color = extra.color || "";

    const key = makeKey(id, size, color);
    const idx = cart.findIndex(x => String(x.__key) === String(key));

    if (idx >= 0) {
      cart[idx].quantity = qtyOf(cart[idx]) + normalizeQty(qty);
    } else {
      cart.push({
        __key: key,
        id,
        name: product.name ?? product.title ?? "",
        price: Number(product.price || 0),
        image: product.image ?? product.img ?? "",
        quantity: normalizeQty(qty),
        size,
        color
      });
    }

    saveCart(cart);
    return cart;
  }

  // ✅ Update quantity by __key (best), or by id fallback
  function updateCartQty(keyOrId, qty) {
    const cart = getCart();
    const q = normalizeQty(qty);

    const idx = cart.findIndex(
      x => String(x.__key) === String(keyOrId) || String(x.id) === String(keyOrId)
    );

    if (idx >= 0) {
      cart[idx].quantity = q;
      saveCart(cart);
    }

    return cart;
  }

  function removeFromCart(keyOrId) {
    const cart = getCart().filter(
      x => !(String(x.__key) === String(keyOrId) || String(x.id) === String(keyOrId))
    );

    saveCart(cart);
    return cart;
  }

  function money(n) {
    const v = Number(n || 0);
    return "৳" + v.toFixed(2);
  }

  // ---------- expose ----------
  window.getCart = getCart;
  window.saveCart = saveCart;
  window.clearCart = clearCart;

  window.cartCount = cartCount;
  window.cartTotal = cartTotal;

  window.addToCart = addToCart;
  window.updateCartQty = updateCartQty;
  window.removeFromCart = removeFromCart;

  window.money = money;
})();
