<template>
  <div ref="menuContainer" class="sticky-header">
    <!-- ================= TOP HEADER (desktop) ================= -->
    <header class="d-none d-lg-flex align-items-center justify-content-between px-4 py-2 top-header">
      <!-- LEFT: logo -->
      <div class="d-flex align-items-center left-block">
        <router-link to="/" aria-label="Home" class="logo-link d-flex align-items-start">
          <img :src="logoUrl" :alt="siteSetting.value?.site_name || 'Gun Web Systems'" class="main-logo" />
        </router-link>
      </div>

      <!-- CENTER: large search input (matches screenshot) -->
      <div class="d-flex justify-content-center flex-grow-1 px-3">
        <form @submit.prevent="submitSearch" class="position-relative search-form-desktop-center w-100">
          <div class="input-group search-inner d-flex align-items-center">
            <button type="button" class="btn btn-icon-search" aria-hidden="true">
              <i class="bi bi-search"></i>
            </button>
            <input
              name="search"
              v-model="searchQuery"
              @input="filterResults"
              type="text"
              class="form-control border-0 search-input"
              placeholder="Search products here"
              aria-label="Search store"
            />
            <button type="submit" class="btn btn-submit" aria-label="search">
              <span class="d-none d-md-inline">Search</span>
              <i class="bi bi-search d-md-none"></i>
            </button>
            <button type="button" class="btn btn-advanced ms-2" @click="$router.push({ name: 'search_list', query: { advanced: '1' } })">
              Advanced search
            </button>
          </div>

          <!-- Search Dropdown (reuse existing rendering) -->
          <ul
            v-if="filteredResults.length && showDropdown"
            class="position-absolute bg-white text-dark shadow-sm mt-2 rounded search-dropdown list-unstyled w-100"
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
      </div>

      <!-- RIGHT: icons (phone, email, cart) -->
      <div class="d-flex align-items-center gap-3 right-icons">
        <a :href="siteSetting?.site_instagram || '#'" target="_blank" class="icon-link d-flex align-items-center text-decoration-none" aria-label="Call">
          <i class="bi bi-instagram"></i>
        </a>

        <a :href="siteSetting?.site_facebook || '#'" target="_blank" class="icon-link d-flex align-items-center text-decoration-none" aria-label="Call">
          <i class="bi bi-facebook "></i>
        </a>

        <a :href="siteSetting?.site_linkedIn || '#'" target="_blank" class="icon-link d-flex align-items-center text-decoration-none" aria-label="Call">
          <i class="bi bi-linkedin"></i>
        </a>

        <a :href="`tel:${siteSetting?.site_tel_number || ''}`" class="icon-link d-flex align-items-center text-decoration-none" aria-label="Call">
          <i class="bi bi-telephone-fill"></i>
        </a>

        <a :href="`mailto:${siteSetting?.site_email || ''}`" class="icon-link d-flex align-items-center text-decoration-none" aria-label="Email">
          <i class="bi bi-envelope-fill"></i>
        </a>

        <button
          type="button"
          class="btn cart-btn position-relative icon-link"
          @click="toggleCartPanel"
          aria-label="Open cart"
        >
          <i class="bi bi-cart3"></i>
          <span class="cart-badge" v-if="cartCount !== null">{{ cartCount }}</span>
        </button>
      </div>
    </header>

    <!-- ================= BOTTOM NAV BAR (desktop) ================= -->
    <div class="bottom-bar d-none d-lg-flex align-items-center justify-content-center px-4 py-2">
      <nav class="nav-links d-flex align-items-center gap-4">
        <router-link to="/" class="nav-link text-white text-decoration-none">Home</router-link>
        <router-link to="/products" class="nav-link text-white text-decoration-none">Products</router-link>
        <div class="services-dropdown">
          <a href="#" class="nav-link text-white text-decoration-none">
            Services <i class="bi bi-chevron-down ms-1"></i>
          </a>
          <div class="dropdown-menu-custom">
            <router-link to="/design">Design & Artwork</router-link>
            <router-link to="/print">Print Techniques</router-link>
            <router-link to="/kitting">Product Kitting / Packs</router-link>
            <router-link to="/fulfilment">Fulfilment & Distribution</router-link>
            <router-link to="/storage">Storage</router-link>
          </div>
        </div>
        <router-link to="/about-us" class="nav-link text-white text-decoration-none">About Us</router-link>
        <router-link to="/contact-us" class="nav-link text-white text-decoration-none">Contact Us</router-link>
      </nav>
    </div>

    <!-- ================= MOBILE HEADER (unchanged layout but style adjusted) ================= -->
    <div class="d-lg-none custom-header text-dark p-3 mobile-header">
      <div class="d-flex justify-content-between align-items-center w-100">
        <!-- Menu Button -->
        <button class="btn custom-menu-btn bg-blue rounded-3 icon-link" @click="toggleMobileMenu" aria-label="Open menu">
          <i class="bi bi-list fs-4 text-white"></i>
        </button>
        <!-- Mobile Logo -->
        <router-link to="/" class="d-block"><img :src="logoUrl" :alt="siteSetting.value?.site_name || 'Gun Web Systems'" class="mobile-logo" /></router-link>
        <!-- Cart -->
        <div class="d-flex flex-column align-items-end">
          <button type="button"
                  class="position-relative icon-circle text-dark text-decoration-none btn p-0 icon-link"
                  @click="toggleCartPanel"
                  aria-label="Open cart">
            <i class="bi bi-cart fs-5"></i>
            <span class="badge bg-white text-dark position-absolute top-0 start-100 translate-middle rounded-circle">{{ cartCount }}</span>
          </button>
        </div>
      </div>

      <!-- Mobile search (keeps your existing mobile search) -->
      <form @submit.prevent="submitSearch" class="mt-3 position-relative">
        <div class="input-group rounded-pill overflow-hidden bg-blue w-100 mobile-search-box">
          <input v-model="searchQuery" @input="filterResults" type="text" class="form-control border-0" placeholder="Search store" />
          <button type="submit" class="btn btn-blue px-3"><i class="bi bi-search"></i></button>
        </div>
        <ul v-if="filteredResults.length && showDropdown" class="position-absolute bg-white text-dark shadow-sm mt-2 rounded search-dropdown list-unstyled w-100" style="z-index: 9999;">
          <li v-for="(result, index) in filteredResults" :key="index" class="px-3 py-2 hover-bg" @click="selectResult(result)">
            <span class="text-dark d-block">{{ result.text }}</span>
          </li>
        </ul>
      </form>
    </div>

    <!-- ================= MOBILE SLIDE-IN MENU (unchanged) ================= -->
     <transition name="fade">
        <div
          v-if="showMobileMenu"
          class="mobile-overlay"
          @click="toggleMobileMenu"
        ></div>
    </transition>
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
          <div class="bg-blue text-white px-3 py-2 rounded d-flex justify-content-between align-items-center" @click="toggleCategoryDropdown" style="cursor: pointer;">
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
                      <router-link :to="`/products-list/${sub.tocn}/${sub.slug}`" @click="toggleMobileMenu" class="text-dark text-decoration-none">{{ sub.name }}</router-link>
                    </li>
                  </ul>
                </transition>
              </div>
            </div>
          </transition>
        </div>

        <!-- Other Menu Links -->
        <!-- Other Menu Links -->
<div class="px-3 mt-4">
  <ul class="list-unstyled">

    <li class="py-2 border-bottom">
      <router-link
        to="/"
        @click="toggleMobileMenu"
        class="text-dark text-decoration-none"
      >
        Home
      </router-link>
    </li>

    <li class="py-2 border-bottom">
      <router-link
        to="/products"
        @click="toggleMobileMenu"
        class="text-dark text-decoration-none"
      >
        Products
      </router-link>
    </li>

    <!-- Services Dropdown -->
    <li class="border-bottom">
      <div
        class="d-flex justify-content-between align-items-center py-2 services-toggle"
        @click="toggleServices"
      >
        <span>Services</span>

        <i
          class="bi bi-chevron-down transition-icon"
          :class="{ 'rotate-icon': servicesOpen }"
        ></i>
      </div>

      <transition name="slide-menu">
        <ul
          v-show="servicesOpen"
          class="list-unstyled ps-3 pb-2 mb-0"
        >
          <li class="py-2">
            <router-link
              to="/design"
              @click="toggleMobileMenu"
              class="text-dark text-decoration-none"
            >
              Design & Artwork
            </router-link>
          </li>

          <li class="py-2">
            <router-link
              to="/print"
              @click="toggleMobileMenu"
              class="text-dark text-decoration-none"
            >
              Print Techniques
            </router-link>
          </li>

          <li class="py-2">
            <router-link
              to="/kitting"
              @click="toggleMobileMenu"
              class="text-dark text-decoration-none"
            >
              Product Kitting / Packs
            </router-link>
          </li>

          <li class="py-2">
            <router-link
              to="/fulfilment"
              @click="toggleMobileMenu"
              class="text-dark text-decoration-none"
            >
              Fulfilment & Distribution
            </router-link>
          </li>

          <li class="py-2">
            <router-link
              to="/storage"
              @click="toggleMobileMenu"
              class="text-dark text-decoration-none"
            >
              Storage
            </router-link>
          </li>
        </ul>
      </transition>
    </li>

    <li class="py-2 border-bottom">
      <router-link
        to="/about-us"
        @click="toggleMobileMenu"
        class="text-dark text-decoration-none"
      >
        About Us
      </router-link>
    </li>

    <li class="py-2 border-bottom">
      <router-link
        to="/contact-us"
        @click="toggleMobileMenu"
        class="text-dark text-decoration-none"
      >
        Contact Us
      </router-link>
    </li>

  </ul>
</div>
      </div>
    </transition>

    <!-- ================= CART PANEL (unchanged) ================= -->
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
            <div v-if="loadingCart" class="text-center py-5">
              <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
              <div class="mt-2 small text-muted">Loading your cart...</div>
            </div>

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
                <button class="btn btn-sm btn-outline-danger" @click="deleteCartItem(item.id)">
                  <i class="bi bi-trash"></i>
                </button>
              </div>
            </div>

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
              <router-link to="/cart" class="btn btn-outline-dark" @click="closeCartPanel">View Cart</router-link>
              <router-link to="/checkout" class="btn btn-success" @click="closeCartPanel">Checkout</router-link>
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

  <div class="header-spacer"></div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, inject, computed, watch } from 'vue'
import { useRouter } from "vue-router";
import apiClient from '@/axios'
import { useCartStore } from '@/composables/useCartStore'
import { useAdminAuth } from '@/composables/useAdminAuth'
import { fetchHomeData, setCartCount } from '@/composables/useHomeData'
import gwsLogo from '@/assets/logo/gws2.png'

const { isAdmin } = useAdminAuth()

const props = defineProps({
  categories: {
    type: Array,
    required: true
  }
})

const siteSetting = inject('siteSetting')

const logoUrl = computed(() => gwsLogo)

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
    // Force refresh so cart lines are current after add/remove
    const data = await fetchHomeData({ force: true })

    console.log("🔥 HEADER CART:", data.debug_session)

    cartItems.value = data?.cartDetails?.cartDetails || []
    cartCount.value = cartItems.value.length
    setCartCount(cartCount.value)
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
    await apiClient.delete(`/cart/${itemId}`) // ✅ no headers

    cartItems.value = cartItems.value.filter(it => it.id !== itemId)
    cartCount.value = cartItems.value.length

    triggerToast("Item removed from cart ✅", "success")

    if (cartStore.refreshCartCount) {
      await cartStore.refreshCartCount()
    }

  } catch (err) {
    console.error('Failed to delete item:', err)
    triggerToast("Failed to remove item1 ❌", "error")
  }
}

const servicesOpen = ref(false)
function toggleServices() {
  servicesOpen.value = !servicesOpen.value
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
const handleClickOutside = (e) => {
  // ✅ MENU CLOSE
  if (menuContainer.value && !menuContainer.value.contains(e.target)) {
    showMenu.value = false
    hoveredCategory.value = null
  }

  // ✅ SEARCH DROPDOWN CLOSE
  const searchBox = document.querySelector('.search-form-desktop')
  const mobileSearchBox = document.querySelector('.mobile-search-box')

  if (
    (searchBox && searchBox.contains(e.target)) ||
    (mobileSearchBox && mobileSearchBox.contains(e.target))
  ) {
    return
  }

  showDropdown.value = false
}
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

  let q = searchQuery.value.trim()

  if (q.length < 3) {
    filteredResults.value = []
    showDropdown.value = false
    return
  }

  // 🔥 Force uppercase before sending
  q = q.toUpperCase()

  apiClient.get('/main-search', {
    params: { proSearch: q }
  })
  .then(res => {

    if (Array.isArray(res.data) && res.data.length > 0) {
      filteredResults.value = res.data
    } else {
      filteredResults.value = [{ text: 'Product not found', href: '#' }]
    }

    showDropdown.value = true
  })
  .catch(err => {
    console.error(err)
    filteredResults.value = []
    showDropdown.value = false
  })
}

function selectResult(result) {
  showDropdown.value = false
  filteredResults.value = []

  // ✅ keep selected value
  if (result.text) {
    searchQuery.value = result.text
  }

  if (result.href && result.href !== '#') {
    window.location.href = result.href
  }
}

function submitSearch() {
  const q = searchQuery.value.trim()

  if (!q) return

  showDropdown.value = false
  filteredResults.value = []

  router.push({
    name: 'search_list',
    query: { search: q }
  }).then(() => {
    searchQuery.value = ''
  })
}

document.addEventListener('click', (e) => {
  if (!e.target.closest('.search-form-desktop-center')) {
    showDropdown.value = false
  }
})
</script>

<style scoped>
/* -------------------------
   Top header (light)
   ------------------------- */
.bg-blue { background-color:var(--theme-color) !important; }

/* was sticky -> make it fixed for smooth behavior */
.sticky-header {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 3000;

  /* helps prevent small jitter on some browsers */
  will-change: transform;
  transform: translateZ(0);
}

/* spacer height = desktop top header (120) + bottom bar (56) = 176px */
.header-spacer {
  height: 176px;
}

/* Mobile: spacer should match your mobile header height */
@media (max-width: 991.98px) {
  .header-spacer {
    height: 130px; /* adjust if your mobile header is taller/shorter */
  }
}

/* TOP HEADER layout */
.top-header {
  background: #fff;
  min-height: 120px;
  align-items: center;
  gap: 16px;
  border-bottom: 1px solid rgba(0,0,0,0.04);
  padding-top: 12px;
  padding-bottom: 12px;
}

/* left logo */
.left-block { display:flex; align-items:center; gap:12px; flex: 0 0 auto; }
/* Increased logo size per request */
.main-logo {
  height: 110px; /* increased */
  object-fit: contain;
  display: block;
  margin-top: 0px;
}

/* CENTER search (desktop) - reduced width */
.search-form-desktop-center { max-width: 640px; width: 100%; } /* reduced from 920 to 640 */
.search-inner {
  background: #fff;
  border-radius: 6px;
  padding: 8px;
  height: 52px;
  align-items: center;
  box-shadow: 0 6px 14px rgba(0,0,0,0.06);
  display: flex;
}

/* icon button inside search */
.btn-icon-search {
  background: transparent;
  border: none;
  color: rgba(0,0,0,0.6);
  padding: 8px 10px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size: 18px;
}

/* big input */
.search-input {
  flex: 1 1 auto;
  padding: 0.5rem 0.75rem;
  font-size: 16px;
  border: none;
  outline: none;
}

/* submit/search short button */
.btn-submit {
  background: transparent;
  border: none;
  padding: 8px 12px;
  font-weight: 600;
  color: rgba(0,0,0,0.7);
}

/* advanced search button matching screenshot */
.btn-advanced {
  background: var(--button-color) !important;;
  color: #fff;
  border: none;
  padding: 8px 12px;
  border-radius: 5px !important; /* 🔥 force override */
  font-weight: 600;
  white-space: nowrap;
}

/* RIGHT icons group */
.right-icons { flex: 0 0 auto; display:flex; align-items:center; gap:12px; }

/* Icon border color and increased size */
.icon-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border: 0 solid var(--button-color) !important;; /* requested border color */
  border-radius: 8px;
  padding: 8px;
  min-width: 44px;
  min-height: 44px;
  background: #fff;
  color: var(--theme-color);
  text-decoration: none;
}

/* larger icon sizes */
.right-icons i,
.icon-link i,
.cart-btn i {
  font-size: 22px; /* increased icon size */
  color: var(--theme-color);
  margin: 0 0 5px 0;
}

/* cart button */
.cart-btn {
  background: transparent;
  border: none;
  color: var(--theme-color);
  position: relative;
  padding: 6px 8px;
}
.cart-btn i { font-size: 22px; }
.cart-badge {
  position: absolute;
  top: -6px;
  left: 16px;
  background: var(--theme-color);
  color: #fff;
  width: 22px;
  height: 22px;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 12px;
  font-weight: 700;
}

/* -------------------------
   Bottom teal nav bar (desktop)
   ------------------------- */
.bottom-bar {
  background: var(--theme-color) !important;
  color: #fff;
  align-items: center;
  min-height: 56px;
  border-top: 1px solid rgba(255,255,255,0.06);
}
.nav-links .nav-link {
  font-weight: 700;
  letter-spacing: 0.8px;
  color: #fff;
  padding: 8px 10px;
  font-size: 1.15em;
  text-transform: uppercase;
}
.nav-link.text-white.text-decoration-none:hover {
  color: var(--accent-color, #FEBF01);
  text-decoration: none;
  transition: color 0.2s ease;
}

/* Mobile adjustments */
@media (max-width: 991.98px) {
  .top-header, .bottom-bar { display: none !important; }
  .mobile-logo { height: 50px; object-fit: contain; } /* slightly larger mobile logo */
  .search-area { min-width: auto !important; padding: 12px !important; }
  .btn-advanced { display: none; } /* hide advanced on small screens */
}

/* search dropdown reused style */
.search-dropdown { width: 100%; font-size: 0.9rem; z-index: 9999; top: 100%; left: 0; }

/* mobile header */
.mobile-header { background-color: #fff; border-bottom: 1px solid rgba(0,0,0,0.04); }

/* =========================
   MOBILE DRAWER (FINAL)
========================= */
.mobile-panel {
  position: fixed;
  top: 0;
  left: 0;
  bottom: 0;                 /* 🔥 full height fix */
  width: 320px;
  max-width: 85%;
  height: 100vh !important; /* 🔥 ensure full viewport height on mobile */
  z-index: 4000 !important;
  overflow-y: auto;
  background: #fff;
  /* Native feel */
  box-shadow: 4px 0 20px rgba(0,0,0,0.15);
  border-top-right-radius: 12px;
  border-bottom-right-radius: 12px;
  -webkit-overflow-scrolling: touch;
}

/* =========================
   OVERLAY
========================= */
.mobile-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.45);
  backdrop-filter: blur(2px);
  z-index: 3999;
}

/* =========================
   SLIDE ANIMATION
========================= */
.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: transform 0.3s ease;
}

.slide-fade-enter-from {
  transform: translateX(-100%);
}

.slide-fade-enter-to {
  transform: translateX(0);
}

.slide-fade-leave-from {
  transform: translateX(0);
}

.slide-fade-leave-to {
  transform: translateX(-100%);
}

/* =========================
   OVERLAY FADE
========================= */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.25s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.fade-enter-to,
.fade-leave-from {
  opacity: 1;
}

.mobile-search-box {
  border: 2px solid rgba(255,255,255,0.7);
  box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

/* =========================
   MOBILE FIX
========================= */

@media (max-width: 576px) {
  img{
    width: 100% !important;
    margin: 0 25% !important;
  }
}

/* cart panel */
.cart-panel-wrapper { position: fixed; inset: 0; z-index: 2000; display: flex; justify-content: flex-end; align-items: stretch; }
.cart-overlay { position: absolute; inset: 0; transition: opacity 0.3s ease; background: rgba(0,0,0,0.4); }
.cart-panel { position: relative; width: 380px; max-width: 100%; height: 100vh; display:flex; flex-direction:column; background:#fff; z-index:2010; box-shadow:-12px 0 24px rgba(0,0,0,0.08); }

/* small helper */
.hover-bg:hover { background-color: #f1f1f1; cursor: pointer; }

/* badges & minor adjustments */
.badge { width: 20px; height: 20px; font-size: 0.7rem; display:flex; justify-content:center; align-items:center; background-color: var(--theme-color) !important; }

/* toast */
.toast-message { position: fixed; bottom: 20px; right: 20px; padding: .75rem 1.25rem; border-radius: 6px; font-size: 0.9rem; font-weight: 500; color: #fff; z-index: 3000; box-shadow: 0 4px 12px rgba(0,0,0,.2); }
.toast-message.success { background-color: var(--theme-color) !important;; }
.toast-message.error   { background-color: #dc3545; }
.toast-message.info    { background-color: var(--theme-color) !important;; }

.services-dropdown {
  position: relative;
}

.dropdown-menu-custom {
  position: absolute;
  top: 100%;
  left: 0;
  min-width: 250px;
  background: #fff;
  border-radius: 8px;
  padding: 10px 0;
  box-shadow: 0 10px 30px rgba(0,0,0,.12);
  opacity: 0;
  visibility: hidden;
  transform: translateY(10px);
  transition: all .3s ease;
  z-index: 1000;
}

.services-dropdown:hover .dropdown-menu-custom {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

.dropdown-menu-custom a {
  display: block;
  padding: 10px 18px;
  color: #333;
  text-decoration: none;
  transition: background .2s ease;
  font-size: 0.875rem;
  font-weight: 400;
}

.dropdown-menu-custom a:hover {
  background: var(--theme-color) !important;;
  color: #FFF;
}

/* Dropdown animation */
.slide-menu-enter-active,
.slide-menu-leave-active {
  transition: all 0.3s ease;
  overflow: hidden;
}

.slide-menu-enter-from,
.slide-menu-leave-to {
  max-height: 0;
  opacity: 0;
}

.slide-menu-enter-to,
.slide-menu-leave-from {
  max-height: 300px;
  opacity: 1;
}

/* Arrow animation */
.transition-icon {
  transition: transform 0.3s ease;
}

.rotate-icon {
  transform: rotate(180deg);
}

/* Hover effect */
.services-toggle {
  cursor: pointer;
  user-select: none;
}

.services-toggle:hover {
  color: var(--bs-primary);
}
</style>
