<template>
  <div ref="menuContainer" class="sticky-header">
    <!-- ================= DESKTOP HEADER (>=992px) ================= -->
    <header class="d-none d-lg-flex align-items-center justify-content-between px-4 py-3 custom-header text-white">
      <!-- Left: Logo -->
      <div class="d-flex align-items-center">
        <router-link to="/"><img src="@/assets/logo/logo.png" alt="Logo" style="height: 70px;margin-top: -25px;" /></router-link>
      </div>

      <!-- Center: Navigation + Search -->
      <nav class="d-flex align-items-center flex-wrap gap-5 flex-grow-1 justify-content-center">
        <router-link to="/products" class="text-dark text-decoration-none">Product Search</router-link>
        <a href="#" target="_blank" class="text-dark text-decoration-none">Branding</a>
        <a href="#" target="_blank" class="text-dark text-decoration-none">Marketing Library</a>
        <a href="#" target="_blank" class="text-dark text-decoration-none">About Us</a>

        <!-- Our Work Dropdown -->
        <div class="nav-item dropdown" @mouseenter="showOurWork = true" @mouseleave="showOurWork = false">
          <router-link to="#" class="text-dark text-decoration-none dropdown-toggle">Our Work</router-link>
          <ul v-if="showOurWork" class="dropdown-menu show bg-dark border-0 shadow-sm">
            <li><a href="#" class="dropdown-item text-dark" target="_blank">Accreditation & Case Studies</a></li>
            <li><a href="#" class="dropdown-item text-dark" target="_blank">Completed Job Gallery</a></li>
          </ul>
        </div>

        <router-link to="/contact-us" class="text-dark text-decoration-none">Contact Us</router-link>

        <!-- Search Bar -->
        <form @submit.prevent="submitSearch" class="position-relative search-form">
          <div class="input-group bg-white rounded-pill overflow-hidden">
            <input
              name="search"
              v-model="searchQuery"
              @input="filterResults"
              type="text"
              class="form-control border-0"
              placeholder="Search for products"
            />
            <button type="submit" class="btn btn-dark px-3 rounded-end">
              <i class="bi bi-search"></i>
            </button>
          </div>

          <!-- Search Dropdown -->
          <ul
            v-if="filteredResults.length && showDropdown"
            class="position-absolute bg-white text-success shadow-sm mt-2 rounded search-dropdown list-unstyled w-100"
            style="z-index: 9999;"
          >
            <li
              v-for="(result, index) in filteredResults"
              :key="index"
              class="px-3 py-2 hover-bg"
              @click="selectResult(result)"
            >
              <span class="text-dark d-block">{{ result.text }}</span>
            </li>
          </ul>
        </form>
      </nav>

      <!-- Right: Login + Phone -->
      <div class="d-flex flex-column align-items-end gap-2">
        <!-- Cart button: now opens the right-side panel -->
          <button type="button"
                  class="position-relative icon-circle text-dark text-decoration-none btn p-0"
                  @click="toggleCartPanel"
                  aria-label="Open cart">
            <i class="bi bi-cart fs-5"></i>
            <span class="badge bg-dark text-dark position-absolute top-0 start-100 translate-middle rounded-circle">{{ cartCount }}</span>
          </button>
        <a href="tel:00 0000 0000" class="text-dark fw-semibold text-decoration-none text-nowrap">00 0000 0000</a>
      </div>
    </header>

    <!-- ================= MOBILE HEADER (<992px) ================= -->
    <div class="d-lg-none custom-header text-white p-3">
      <div class="d-flex justify-content-between align-items-center w-100">
        <!-- Menu Button -->
        <button class="btn custom-menu-btn rounded-3" @click="toggleMobileMenu">
          <i class="bi bi-list fs-4 text-white"></i>
        </button>
        <!-- Logo -->
        <img src="@/assets/logo/logo.png" alt="Logo" style="height: 40px;" />
        <!-- Login + Phone -->
        <div class="d-flex flex-column align-items-end">
          <button type="button"
                  class="position-relative icon-circle text-white text-decoration-none btn p-0"
                  @click="toggleCartPanel"
                  aria-label="Open cart">
            <i class="bi bi-cart fs-5"></i>
            <span class="badge bg-white text-dark position-absolute top-0 start-100 translate-middle rounded-circle">{{ cartCount }}</span>
          </button>
          <a href="tel:00 0000 0000" class="text-white small fw-semibold text-decoration-none text-nowrap">00 0000 0000</a>
        </div>
      </div>

      <!-- Mobile search -->
      <form @submit.prevent="submitSearch" class="mt-3 position-relative">
        <div class="input-group rounded-pill overflow-hidden bg-dark w-100">
          <input v-model="searchQuery" @input="filterResults" type="text" class="form-control border-0" placeholder="Search for products" />
          <button type="submit" class="btn btn-dark px-3"><i class="bi bi-search"></i></button>
        </div>
        <ul v-if="filteredResults.length && showDropdown" class="position-absolute bg-white text-dark shadow-sm mt-2 rounded search-dropdown list-unstyled w-100" style="z-index: 9999;">
          <li v-for="(result, index) in filteredResults" :key="index" class="px-3 py-2 hover-bg" @click="selectResult(result)">
            <span class="text-dark d-block">{{ result.text }}</span>
          </li>
        </ul>
      </form>
    </div>

    <!-- ================= MOBILE SLIDE-IN MENU ================= -->
    <transition name="slide-fade">
      <div v-if="showMobileMenu" class="mobile-panel position-fixed top-0 start-0 h-100 bg-white shadow z-1050 overflow-auto" style="width: 320px;">
        <!-- Close -->
        <div class="d-flex justify-content-end p-3">
          <button class="btn text-dark fs-4" @click="toggleMobileMenu" style="border: none; background: transparent;">
            <i class="bi bi-x"></i>
          </button>
        </div>

        <!-- Categories -->
        <div class="px-3">
          <div class="bg-dark text-white px-3 py-2 rounded d-flex justify-content-between align-items-center" @click="toggleCategoryDropdown" style="cursor: pointer;">
            <span class="fw-bold">Main Categories</span>
            <i class="bi" :class="showMainCategories ? 'bi-chevron-up' : 'bi-chevron-down'"></i>
          </div>
          <transition name="slide-fade">
            <div v-if="showMainCategories" class="bg-light mt-2 rounded p-2 border">
              <div v-for="(category, index) in categories" :key="category.name" :class="['py-2', index !== categories.length - 1 ? 'border-bottom' : '']">
                <div class="d-flex justify-content-between align-items-center fw-semibold text-dark" @click="toggleMobileCategory(category.name)" style="cursor: pointer;">
                  {{ category.name }}
                  <i class="bi" :class="mobileOpenCategory === category.name ? 'bi-dash' : 'bi-plus'"></i>
                </div>
                <transition name="expand">
                  <ul v-if="mobileOpenCategory === category.name" class="list-unstyled ps-3 pt-1">
                    <li v-for="(sub, idx) in category.subcategories" :key="idx" class="py-1 small">
                      <router-link :to="`/products-list/${sub.tocn}/${sub.slug}`" class="text-dark text-decoration-none">{{ sub.name }}</router-link>
                    </li>
                  </ul>
                </transition>
              </div>
            </div>
          </transition>
        </div>

        <!-- Other Menu Links -->
        <div class="px-3 mt-4">
          <ul class="list-unstyled">
            <li class="py-2 border-bottom"><router-link to="/" class="text-dark text-decoration-none">Product Search</router-link></li>
            <li class="py-2 border-bottom"><a href="#" target="_blank" class="text-dark text-decoration-none">Branding</a></li>
            <li class="py-2 border-bottom"><a href="#" target="_blank" class="text-dark text-decoration-none">Marketing Library</a></li>
            <li class="py-2 border-bottom"><a href="#" target="_blank" class="text-dark text-decoration-none">About Us</a></li>
            <li class="py-2 border-bottom">
              <div class="d-flex justify-content-between align-items-center text-dark" @click="toggleMobileOurWork" style="cursor: pointer;">
                Our Work
                <i class="bi" :class="mobileOpenOurWork ? 'bi-dash' : 'bi-plus'"></i>
              </div>
              <transition name="expand">
                <ul v-if="mobileOpenOurWork" class="list-unstyled ps-3 pt-1">
                  <li class="py-1 small"><a href="#" target="_blank" class="text-dark text-decoration-none">Accreditation & Case Studies</a></li>
                  <li class="py-1 small"><a href="#" target="_blank" class="text-dark text-decoration-none">Completed Job Gallery</a></li>
                </ul>
              </transition>
            </li>
            <li class="py-2"><router-link to="/contact-us" class="text-dark text-decoration-none">Contact Us</router-link></li>
          </ul>
        </div>
      </div>
    </transition>

    <!-- CART - Right side panel (slide-in) -->
    <transition name="slide-right">
      <div v-if="showCartPanel" class="cart-panel-wrapper" aria-hidden="false">
        <div class="cart-overlay" @click="closeCartPanel" aria-hidden="true"></div>

        <aside class="cart-panel bg-white shadow-sm">
          <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
            <div class="d-flex align-items-center gap-3">
              <i class="bi bi-cart-fill fs-4 text-success"></i>
              <div>
                <div class="fw-bold">Shopping Cart</div>
                <div class="small text-muted">{{ cartCount }} item(s)</div>
              </div>
            </div>
            <button class="btn btn-light btn-sm" @click="closeCartPanel" aria-label="Close cart">
              <i class="bi bi-x-lg"></i>
            </button>
          </div>

          <div class="cart-body p-3 flex-grow-1">
            <!-- ⏳ Loading spinner -->
            <div v-if="loadingCart" class="text-center py-5">
              <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
              <div class="mt-2 small text-muted">Loading your cart...</div>
            </div>

            <!-- ✅ Items loaded -->
            <div v-else-if="cartItems && cartItems.length">
              <div v-for="(item, idx) in cartItems" :key="idx" class="d-flex gap-3 align-items-start py-2 border-bottom">
                <img :src="`https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/${item.prod_supplier_code}/${getImageFileName(item.prod_image1)}`"
                     alt=""
                     style="width:72px; height:72px; object-fit:cover; border-radius:6px;">
                <div class="flex-grow-1">
                  <div class="small text-muted">{{ item.product_name || item.prod_supplier_code }}</div>
                  <div class="small text-muted">{{ item.cart_product_code }}</div>
                  <div class="d-flex justify-content-between align-items-center mt-2">
                    <div class="small text-muted">Qty: {{ item.qty ?? item.cart_product_qty ?? 1 }}</div>
                    <div class="fw-semibold" v-if="isAdmin">{{ formatCurrency(Number(item.price ?? item.cart_product_price ?? 0)) }}</div>
                  </div>
                </div>
                <!-- 🗑 Delete button -->
                <button class="btn btn-sm btn-outline-danger" @click="deleteCartItem(item.id)">
                  <i class="bi bi-trash"></i>
                </button>
              </div>
            </div>

            <!-- ❌ Empty cart -->
            <div v-else class="text-center text-muted py-5">
              <i class="bi bi-cart-x fs-1 mb-2"></i>
              <div>No items in cart</div>
            </div>
          </div>

          <div class="p-3 border-top">
            <div class="d-flex justify-content-between align-items-center mb-3" v-if="isAdmin">
              <div class="fw-semibold">Subtotal</div>
              <div class="fw-semibold">{{ formatCurrency(cartSubtotal) }}</div>
            </div>

            <div class="d-grid gap-2">
              <router-link to="/cart" class="btn btn-outline-dark">View Cart</router-link>
              <router-link to="/checkout" class="btn btn-success">Checkout</router-link>
            </div>
          </div>
        </aside>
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
import { ref, onMounted, onBeforeUnmount, computed } from 'vue'
import { useRouter } from "vue-router";
import apiClient from '@/axios'
import { useCartStore } from '@/composables/useCartStore'
import { useAdminAuth } from '@/composables/useAdminAuth'

const { isAdmin } = useAdminAuth()

defineProps({
  categories: { type: Array, required: true }
})

const cartStore = useCartStore()
const cartCount = cartStore.cartCount ?? ref(0)
const cartItems = ref([])

// 🟢 NEW: Loading state
const loadingCart = ref(false)

const showToast = ref(false)
const toastMessage = ref("")
const toastType = ref("success")

function triggerToast(msg, type = "success") {
  toastMessage.value = msg
  toastType.value = type
  showToast.value = true
  setTimeout(() => (showToast.value = false), 2000)
}

// ✅ Fetch cart items with loading
async function fetchCartDetails() {
  loadingCart.value = true
  try {
    const res = await apiClient.get('/home-data', {
      headers: { 'X-Cart-Session-Id': localStorage.getItem('cart_session_id') }
    })
    cartItems.value = res.data?.cartDetails?.cartDetails || []
    cartCount.value = cartItems.value.length
  } catch (err) {
    console.error('Cart fetch failed:', err)
    cartItems.value = []
    cartCount.value = 0
    triggerToast("Failed to fetch cart ❌", "error")
  } finally {
    loadingCart.value = false
  }
}

async function deleteCartItem(itemId) {
  try {
    await apiClient.delete(`/cart/${itemId}`, {
      headers: { 'X-Cart-Session-Id': localStorage.getItem('cart_session_id') }
    })
    cartItems.value = cartItems.value.filter(it => it.id !== itemId)
    cartCount.value = cartItems.value.length
    triggerToast("Item removed from cart ✅", "success")
    if (cartStore.refreshCartCount) await cartStore.refreshCartCount()
  } catch (err) {
    console.error('Failed to delete item:', err)
    triggerToast("Failed to remove item ❌", "error")
  }
}

const showCartPanel = ref(false)
async function toggleCartPanel() {
  showCartPanel.value = !showCartPanel.value
  if (showCartPanel.value) await fetchCartDetails()
}
function closeCartPanel() { showCartPanel.value = false }

const cartSubtotal = computed(() =>
  cartItems.value.reduce((sum, it) => {
    const price = Number(it.price ?? it.unit_price ?? it.cart_product_price ?? 0) || 0
    const qty = Number(it.qty ?? it.cart_product_qty ?? 1) || 1
    return sum + price
  }, 0)
)

function formatCurrency(value) {
  try {
    return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'AUD' }).format(value || 0)
  } catch (e) {
    return (value || 0).toFixed(2)
  }
}

function getImageFileName(path) {
  if (!path) return 'no-image.png'
  return path.split('/').pop()
}

/* --------------------------------------------------
   🟢 Rest of your menu/search/auth code unchanged
--------------------------------------------------*/
const showMenu = ref(false)
const hoveredCategory = ref(null)
const menuContainer = ref(null)
const hoveredSubcategory = ref(null)
const preventClose = ref(false)
const showMobileMenu = ref(false)
const mobileOpenCategory = ref(null)
const showMainCategories = ref(false)
const subCategoryTop = ref(0)

const showOurWork = ref(false)
const mobileOpenOurWork = ref(false)
function toggleMobileOurWork() {
  mobileOpenOurWork.value = !mobileOpenOurWork.value
}

const toggleMenu = () => { showMenu.value = !showMenu.value; hoveredCategory.value = null }
const toggleMobileMenu = () => { showMobileMenu.value = !showMobileMenu.value; mobileOpenCategory.value = null }
function toggleCategoryDropdown() { showMainCategories.value = !showMainCategories.value; if (!showMainCategories.value) mobileOpenCategory.value = null }
function toggleMobileCategory(name) { mobileOpenCategory.value = mobileOpenCategory.value === name ? null : name }
function setHoveredCategory(category, event) { if (hoveredCategory.value?.name !== category.name) { hoveredCategory.value = null; setTimeout(() => { hoveredCategory.value = category; subCategoryTop.value = event.target.offsetTop }, 10) } }
const handleClickOutside = (e) => { if (menuContainer.value && !menuContainer.value.contains(e.target)) { showMenu.value = false; hoveredCategory.value = null } }
function handleMouseEnter(category, event) { setHoveredCategory(category, event) }

const router = useRouter();
const isAuthenticated = ref(false);
function checkAuth() { isAuthenticated.value = localStorage.getItem("client_logged_in") === "true"; }
onMounted(() => { document.addEventListener("click", handleClickOutside); checkAuth(); window.addEventListener("storage", checkAuth); })
onBeforeUnmount(() => { document.removeEventListener("click", handleClickOutside); window.removeEventListener("storage", checkAuth); })

function handleLogout() {
  apiClient.post("/client-logout").catch(() => {});
  localStorage.removeItem("client_logged_in");
  isAuthenticated.value = false;
  triggerToast("Logged out successfully ✅", "success");
  setTimeout(() => { router.push({ path: "/ClientLogin" }) }, 1500);
}

const searchQuery = ref('')
const filteredResults = ref([])
const showDropdown = ref(false)

function filterResults() {
  if (!searchQuery.value.trim()) { filteredResults.value = []; showDropdown.value = false; return }
  apiClient.get('/main-search', { params: { proSearch: searchQuery.value } })
    .then(res => {
      if (Array.isArray(res.data) && res.data.length > 0) {
        filteredResults.value = res.data.map(item => ({
          text: `${item.product_name} - ${item.prod_supplier_code}`,
          href: `/product-detail/${item.prod_seo_title}`
        }))
      } else {
        filteredResults.value = [{ text: 'Product not found', href: '#' }]
      }
      showDropdown.value = true
    })
    .catch(err => { console.error('Search failed:', err); filteredResults.value = []; showDropdown.value = false })
}
function selectResult(result) {
  if (result.href && result.href !== '#') {
    window.location.href = result.href
  } else {
    searchQuery.value = result.text
  }
  showDropdown.value = false
}

// ⬇️ Modified: on submit, go to search_list with ?search=<keyword>
function submitSearch() {
  const q = searchQuery.value.trim()
  showDropdown.value = false
  if (!q) return
  router.push({ name: 'search_list', query: { search: q } })
  // If you don't use a named route, use the path version:
  // router.push({ path: '/search_list', query: { search: q } })
}
</script>


<style scoped>
.sticky-header {
  position: sticky;
  top: 0;
  z-index: 3000;
}

/* Custom header style */
.custom-header {
  background: rgba(250,250,250) !important;
  padding-top: 2rem !important;
}

/* Nav hover */
nav a {
  transition: color 0.2s ease;
  font-size: 16px !important;
}
nav a:hover {
  color: var(--theme-color) !important;
}

/* Search form */
.search-form {
  min-width: 220px;
}
@media (min-width: 992px) {
  .search-form {
    min-width: 280px;
  }
}

/* Dropdown */
.search-dropdown {
  font-size: 0.85rem;
  top: 100%;
  left: 0;
}

/* Hover */
.hover-bg:hover {
  background-color: #f1f1f1;
  cursor: pointer;
}

/* Mobile menu button */
.custom-menu-btn {
  background-color: rgba(255,255,255,0.1);
  border: none;
}

/* Animations */
.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: all 0.3s ease;
}
.slide-fade-enter-from,
.slide-fade-leave-to {
  opacity: 0;
  transform: translateX(-20px);
}
.expand-enter-active,
.expand-leave-active {
  transition: all 0.3s ease;
  overflow: hidden;
}
.expand-enter-from,
.expand-leave-to {
  max-height: 0;
  opacity: 0;
}
.expand-enter-to,
.expand-leave-from {
  max-height: 500px;
  opacity: 1;
}

/* Mobile panel */
.mobile-panel {
  z-index: 1050;
}
.mobile-panel a:hover {
  text-decoration: underline;
}

.badge {
  width: 20px;
  height: 20px;
  font-size: 0.7rem;
  display: flex;
  justify-content: center;
  align-items: center;
  background-color: orange !important;
}
.custom-menu-btn {
  background-color: hsla(0, 0%, 100%, 0.14) !important;
  border: 1px solid hsla(0, 0%, 100%, 0.14) !important;
}
.custom-menu-btn:hover {
  background-color: var(--theme-color) !important;
  border-color: var(--theme-color) !important;
}
.icon-circle {
  background-color: rgba(255, 255, 255, 0.1);
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
}
.search-dropdown {
  width: 100%;
  font-size: 0.8rem;
  z-index: 9999;
  top: 100%;
  left: 0;
}
.hover-bg:hover {
  background-color: #f1f1f1;
  cursor: pointer;
}
.list-unstyled {
  list-style-type: none;
  padding-left: 0;
  margin-bottom: 0;
}
.slide-enter-active,
.slide-leave-active {
  transition: all 0.3s ease;
}
.slide-enter-from {
  opacity: 0;
  transform: translateX(-20px);
}
.slide-leave-to {
  opacity: 0;
  transform: translateX(-20px);
}
.fade-slide-enter-active,
.fade-slide-leave-active {
  transition: all 0.6s ease;
}
.fade-slide-enter-from {
  opacity: 0;
  transform: translateX(50px);
}
.fade-slide-leave-to {
  opacity: 0;
  transform: translateX(80px);
}
.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: all 0.4s ease;
}
.slide-fade-enter-from,
.slide-fade-leave-to {
  opacity: 0;
  transform: translateX(-50px);
}
.subcategory-panel {
  box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
  height: auto;
}
.mobile-panel {
  z-index: 1050;
}
.mobile-panel a:hover {
  text-decoration: underline;
}
.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: all 0.3s ease;
}
.slide-fade-enter-from,
.slide-fade-leave-to {
  opacity: 0;
  transform: translateX(-10px);
}

.expand-enter-active,
.expand-leave-active {
  transition: all 0.3s ease;
  overflow: hidden;
}
.expand-enter-from,
.expand-leave-to {
  opacity: 0;
  max-height: 0;
  transform: translateY(-5px);
}
.expand-enter-to,
.expand-leave-from {
  opacity: 1;
  max-height: 500px;
}

.bi.bi-chevron-down, .bi .bi-chevron-up {
  margin-left: 90px;
}
.bi.bi-chevron-up {
  margin-left: 90px;
}

/* Optional: hover background */
.hover-bg:hover {
  background-color: #f8f9fa;
  cursor: pointer;
}
/* Add this if not present */
.subcategory-panel .border-start {
  border-top: none !important;
  border-bottom: none !important;
}

/* -------------------------
   Cart panel styles + animation
   ------------------------- */
.cart-panel-wrapper {
  position: fixed;
  inset: 0;
  z-index: 2000;
  display: flex;
  justify-content: flex-end;
  align-items: stretch;
}

.cart-overlay {
  position: absolute;
  inset: 0;
  /* background: rgba(0,0,0,0.35); */
  transition: opacity 0.3s ease;
}

.cart-panel {
  position: relative;
  width: 380px;
  max-width: 100%;
  height: 100vh;
  display: flex;
  flex-direction: column;
  background: #fff;
  z-index: 2010;
  box-shadow: -12px 0 24px rgba(0,0,0,0.08);
}

/* Slide from right animation (for the panel wrapper) */
.slide-right-enter-active,
.slide-right-leave-active {
  transition: transform 0.35s cubic-bezier(.2,.8,.2,1), opacity 0.2s ease;
}
.slide-right-enter-from,
.slide-right-leave-to {
  transform: translateX(100%);
  opacity: 0;
}
.slide-right-enter-to,
.slide-right-leave-from {
  transform: translateX(0%);
  opacity: 1;
}

/* Cart body */
.cart-body {
  overflow-y: auto;
  min-height: 200px;
}

/* Responsive: full width on very small screens */
@media (max-width: 576px) {
  .cart-panel {
    width: 100%;
  }
}

/* keep visual spacing */
.cart-panel img {
  object-fit: cover;
}

/* slight button tweak to remove default btn look on cart icon */
button.btn.p-0 {
  background: transparent;
  border: none;
}

/* Optional small tweaks */
.btn-close {
  border: none;
  background: transparent;
}

/* ===== Toast Styles ===== */
.toast-message {
  position: fixed;
  bottom: 20px;
  right: 20px;
  padding: .75rem 1.25rem;
  border-radius: 6px;
  font-size: 0.9rem;
  font-weight: 500;
  color: #fff;
  z-index: 3000;
  box-shadow: 0 4px 12px rgba(0,0,0,.2);
}
.toast-message.success { background-color: var(--theme-color) !important;; } /* green */
.toast-message.error   { background-color: #dc3545; } /* red */
.toast-message.info    { background-color: #0dcaf0; } /* cyan */

/* 🎬 Slide-in/out Animation */
.toast-slide-enter-active,
.toast-slide-leave-active {
  transition: all 0.4s ease;
}
.toast-slide-enter-from {
  opacity: 0;
  transform: translateX(120%);
}
.toast-slide-enter-to {
  opacity: 1;
  transform: translateX(0);
}
.toast-slide-leave-from {
  opacity: 1;
  transform: translateX(0);
}
.toast-slide-leave-to {
  opacity: 0;
  transform: translateX(120%);
}

.dropdown-menu {
  position: absolute;
  top: 100%;
  left: 0;
  min-width: 220px;
  border-radius: 0.5rem;
}
.dropdown-item:hover {
  background: rgba(255,255,255,0.1);
}

/* 🎯 iPad Pro (12.9-inch) portrait + landscape */
@media (min-width: 1024px) and (max-width: 1366px) {
  /* Center the nav + search form */
  nav {
    justify-content: center !important;
    flex: 1;
  }

  .search-form {
    margin: 0 auto !important;
    max-width: 300px !important;
  }

  /* Reduce nav link font size */
  nav a, nav .dropdown-toggle {
    font-size: 0.9rem !important;
    text-align: center;
  }

  /* Logo bigger */
  header img {
    height: 60px !important;
  }

  /* Phone number fixes */
  .d-flex.flex-column.align-items-end.gap-2 {
    flex-direction: column !important;
    align-items: center !important;
  }
  .d-flex.flex-column.align-items-end.gap-2 a[href^="tel"] {
    white-space: nowrap !important;
    font-size: 0.95rem !important;
    margin-top: 4px;
  }
}

@media (max-width: 1400px) {
  header nav { gap: 1rem !important; }
  .search-form { min-width: 240px; }
}

.d-flex.align-items-center.flex-wrap.gap-5.flex-grow-1.justify-content-center {
  row-gap: 1rem !important;
}

</style>