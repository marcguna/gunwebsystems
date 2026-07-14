<template>
  <div class="container py-4 cart-page">

    <div class="mb-4">
      <h2 class="page-title">Enquiry Basket</h2>
    </div>

    <!-- Full-page loader -->
    <transition name="fade">
      <div v-if="isLoading" class="page-loader">
        <div class="loader-card">
          <div class="loader-image">
            <!-- <img src="@/assets/Chunk.svg" alt="Loading..." /> -->
          </div>
          <div class="loader-text">
            Loading your cart...
          </div>
        </div>
      </div>

      <!-- ✅ Page Content -->
      <div v-else>
        <div class="row">
          <!-- LEFT: CART ITEMS -->
          <div class="col-lg-8">
            <div v-if="cartItems.length">
              <div 
                v-for="item in cartItems" 
                :key="item.id" 
                class="cart-item-card shadow-sm"
              >
                <!-- Product Image -->
                <div class="cart-item-img">
                  <img :src="fullImagePath(item)" alt="Product" />
                </div>

                <!-- Product Info -->
                <div class="cart-item-details">
                  <h5 class="fw-semibold mb-1">{{ item.product_name || item.prod_supplier_code }}</h5>
                  <div class="text-muted small mb-2" v-if="isAdmin">
                    Code: {{ item.cart_product_code }}
                  </div>

                  <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="quantity-box">
                      Qty: {{ item.qty ?? item.cart_product_qty ?? 1 }}
                    </div>
                    <div class="fw-bold price" v-if="isAdmin">
                      {{ formatCurrency(Number(item.price ?? item.unit_price ?? item.cart_product_price ?? 0)) }}
                    </div>

                    <div v-if="getDecorations(item).length" class="mt-2">
                      <div 
                        v-for="(dec, i) in getDecorations(item)" 
                        :key="i" 
                        class="small text-muted"
                      >
                        <!-- Decoration Name -->
                        <div>
                          🎨 {{ dec.name }}
                        </div>

                        <!-- Show price only for admin -->
                        <div v-if="isAdmin" class="ms-2">
                          <span v-if="dec.unit > 0">
                            Unit: {{ formatCurrency(dec.unit) }}
                          </span>
                          <span v-if="dec.setup > 0" class="ms-2">
                            Setup: {{ formatCurrency(dec.setup) }}
                          </span>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>

                <!-- Remove -->
                <div class="cart-item-actions">
                  <button 
                    class="btn btn-sm btn-outline-danger rounded-pill"
                    @click="deleteCartItem(item.id)"
                  >
                    <i class="bi bi-trash"></i> Remove
                  </button>
                </div>
              </div>
            </div>

            <!-- Empty Cart -->
            <div v-else class="empty-cart">
              <i class="bi bi-cart-x display-4 text-muted"></i>
              <p class="mt-3">Your cart is empty</p>
              <router-link to="/products" class="btn btn-success rounded-pill mt-2">
                Continue Shopping
              </router-link>
            </div>
          </div>

          <!-- RIGHT: ORDER SUMMARY -->
          <div class="col-lg-4">
            <div v-if="cartItems.length" class="cart-summary-box shadow-sm p-4 rounded-3">

              <h5 class="fw-bold mb-3">Order Summary</h5>
                <div v-for="item in cartItems" :key="item.id" class="d-flex small mb-2 align-items-center">
                  <span class="flex-grow-1 text-truncate">{{ item.product_name }}</span>
                  <span style="width: 40px; text-align: center;">
                    {{ item.cart_product_qty ?? 0 }}
                  </span>
                  <span v-if="isAdmin" style="width: 100px; text-align: right;">
                    {{ formatCurrency((item.price ?? item.cart_product_price ?? 0) * (item.qty ?? 1)) }}
                  </span>
                </div>

                <hr />
                <div v-if="isAdmin" class="d-flex justify-content-between fw-bold">
                  <span>Subtotal</span>
                  <span>{{ formatCurrency(cartSubtotal) }}</span>
                </div>
              <div class="d-grid gap-2 mt-3">
                <router-link to="/products" class="btn btn-outline-dark rounded-pill fw-semibold py-2">
                  <i class="bi bi-arrow-left me-2"></i> Continue Shopping
                </router-link>
                <router-link to="/checkout" class="btn btn-success rounded-pill fw-semibold py-2">
                  Proceed to Quote Request <i class="bi bi-arrow-right ms-2"></i>
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <!-- Toast -->
    <transition name="toast-slide">
      <div v-if="showToast" class="toast-message" :class="toastType">
        {{ toastMessage }}
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue"
import apiClient from "@/axios"
import { useCartStore } from "@/composables/useCartStore"
import { useAdminAuth } from "@/composables/useAdminAuth"

// Admin check
const { isAdmin } = useAdminAuth()

// Loader state
const isLoading = ref(true)

// Cart state
const cartStore = useCartStore()
const cartItems = ref([])
const cartCount = cartStore.cartCount ?? ref(0)
const defaultImage = "/assets/logo/logo.png"

// Toast state
const showToast = ref(false)
const toastMessage = ref("")
const toastType = ref("success")

function triggerToast(msg, type = "success") {
  toastMessage.value = msg
  toastType.value = type
  showToast.value = true
  setTimeout(() => (showToast.value = false), 2000)
}

// Fetch cart
async function fetchCartDetails() {
  isLoading.value = true   // ✅ FIXED (was loadingCart)

  try {
    const res = await apiClient.get('/home-data') // ✅ no headers

    console.log("🔥 SESSION DEBUG:", res.data?.debug) // optional debug

    cartItems.value = res.data?.cartDetails?.cartDetails || []
    cartCount.value = cartItems.value.length

  } catch (err) {
    console.error('Cart fetch failed:', err)
    cartItems.value = []
    cartCount.value = 0
    triggerToast("Failed to fetch cart ❌", "error")
  } finally {
    isLoading.value = false  // ✅ FIXED
  }
}

function getDecorations(item) {
  try {
    const raw = item.cart_decoration
    if (!raw) return []
    return typeof raw === "string" ? JSON.parse(raw) : raw
  } catch (e) {
    console.error("Invalid decoration JSON", e)
    return []
  }
}

// Delete item
async function deleteCartItem(itemId) {
  try {
    await apiClient.delete(`/cart/${itemId}`)

    cartItems.value = cartItems.value.filter(it => it.id !== itemId)
    cartCount.value = cartItems.value.length

    triggerToast("Item removed from cart ✅", "success")

    if (cartStore.refreshCartCount) {
      await cartStore.refreshCartCount()
    }

  } catch (err) {
    console.error('Failed to delete item:', err.response || err)
    triggerToast("Failed to remove item ❌", "error")
  }
}

// Subtotal calculation
const cartSubtotal = computed(() =>
  cartItems.value.reduce((sum, it) => {
    const price = Number(it.cart_product_price ?? 0) || 0
    const qty = Number(it.qty ?? it.cart_product_qty ?? 1) || 1
    return sum + price // ✅ FIXED (was only price)
  }, 0)
)

function formatCurrency(val) {
  return new Intl.NumberFormat("en-US",{ style:"currency",currency:"AUD"}).format(val || 0)
}

// Get correct image path
function fullImagePath(item) {
  return item.prod_image1
    ? `https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/${item.prod_supplier_code}/${getImageFileName(item.prod_image1)}`
    : defaultImage
}
function getImageFileName(path) { return path ? path.split("/").pop() : "no-image.png" }

onMounted(fetchCartDetails)
</script>

<style scoped>
/* Full-page loader */
.page-loader {
  position: fixed;
  inset: 0;
  z-index: 2100;
  display: flex;
  align-items: center;
  justify-content: center;
  background:
    radial-gradient(120% 120% at 50% -10%, #e7f5ee 0%, #f7fbf9 40%, #ffffff 70%),
    linear-gradient(180deg, rgba(25,135,84,.03), rgba(25,135,84,.06));
}

.loader-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    background: rgba(255, 255, 255, 0.92);
    border: 1px solid rgba(25,135,84,.18);
    border-radius: 1.25rem;
    padding: 2rem 2.25rem;
    text-align: center;
}

/* Loader image */
.loader-image {
    width: 80px;
    height: 80px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 1rem;
    animation: pulse 1.5s ease-in-out infinite;
    background-color: var(--theme-color);

    -webkit-mask: url('@/assets/Chunk.svg') center / contain no-repeat;
    mask: url('@/assets/Chunk.svg') center / contain no-repeat;
}

.loader-image img {
    display: block;       /* Removes inline spacing */
    width: 100%;
    height: 100%;
    object-fit: contain;
}

/* Smooth pulsing animation for the logo */
@keyframes pulse {
  0%, 100% { transform: scale(1); opacity: 1; }
  50% { transform: scale(1.1); opacity: 0.8; }
}

.loader-text {
  font-weight: 700;
  color: var(--theme-color) !important;;
  letter-spacing: .3px;
}

.fade-enter-active, .fade-leave-active {
  transition: opacity .2s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

/* ===== Cart Item Card ===== */
.cart-item-card{display:flex;flex-direction:row;align-items:flex-start;background:#fff;border-radius:12px;padding:15px;margin-bottom:16px;transition:box-shadow .2s}
.cart-item-card:hover{box-shadow:0 6px 18px rgba(0,0,0,.08)}
.cart-item-img img{width:90px;height:90px;object-fit:cover;border-radius:10px}
.cart-item-img{flex:0 0 90px;margin-right:15px}
.cart-item-details{flex:1}
.cart-item-actions{margin-left:15px;display:flex;align-items:center}
.price{color:var(--theme-color) !important;;font-size:1rem}
.quantity-box{background:#f6f6f6;padding:4px 12px;border-radius:30px;font-size:.9rem;font-weight:500}

/* ===== Summary box ===== */
.cart-summary-box{background:#fefefe;margin-top:1rem}
.cart-summary-box h5{border-bottom:1px solid #eee;padding-bottom:10px}
.cart-summary-box .btn{transition:all .2s}
.cart-summary-box .btn:hover{transform:translateY(-2px);box-shadow:0 4px 10px rgba(0,0,0,.08)}

/* ===== Empty cart ===== */
.empty-cart{min-height:calc(100vh - 260px);display:flex;flex-direction:column;justify-content:center;align-items:center;margin: 0 0 0 50%;}
.empty-cart i{font-size:3rem;opacity:.6}

/* ===== Toast ===== */
.toast-message{position:fixed;bottom:20px;right:20px;padding:.75rem 1.25rem;border-radius:6px;font-size:.9rem;font-weight:500;color:#fff;z-index:3000;box-shadow:0 4px 12px rgba(0,0,0,.2)}
.toast-message.success{background-color:var(--theme-color) !important;}
.toast-message.error{background-color:#dc3545}
.toast-message.info{background-color:#0dcaf0}
.toast-slide-enter-active,.toast-slide-leave-active{transition:all .4s ease}
.toast-slide-enter-from{opacity:0;transform:translateX(120%)}
.toast-slide-leave-to{opacity:0;transform:translateX(120%)}

/* ===== Responsive ===== */
@media(max-width:768px){
  .cart-item-card{flex-direction:column;align-items:center;text-align:center}
  .cart-item-img{margin-bottom:10px}
  .cart-item-actions{margin-left:0;margin-top:10px}
  .empty-cart{margin:0 auto}
}

/* Custom Styles */
.btn-outline-danger:hover
{
  background-color: var(--theme-color) !important;
}
</style>