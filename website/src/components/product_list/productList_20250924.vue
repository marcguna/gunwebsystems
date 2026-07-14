<template>
  <!-- Full-page loader -->
  <transition name="fade">
    <div v-if="pageLoading" class="page-loader">
      <div class="loader-card">
        <div class="loader-spinner">
          <span></span><span></span><span></span><span></span>
        </div>
        <div class="loader-text">
          Loading products...
          <div class="loader-sub">Fetching categories, suppliers and items</div>
        </div>
      </div>
    </div>
  </transition>

  <!-- Page content (only after load completes) -->
  <template v-if="!pageLoading">
    <div class="container py-5">
      <div class="row g-4">
        <!-- Filter Sidebar -->
        <div class="col-md-2">
          <h5 class="mb-4 fw-bold">Filter Products</h5>

          <!-- Search -->
          <div class="mb-3">
            <input type="text" class="form-control form-control-sm" v-model="filters.search" placeholder="Search product..." />
          </div>

          <!-- Supplier Select -->
          <div class="mb-4">
            <select class="form-select form-select-sm" v-model="filters.selectedSupplier">
              <option value="">All Suppliers</option>
              <option v-for="(supp, index) in SupplierOptionsList" :key="index" :value="supp.code">
                {{ supp.name }} - {{ supp.code }}
              </option>
            </select>
          </div>

          <!-- Price Filter -->
          <div class="mb-4" v-if="isAdmin">
            <label class="fw-semibold mb-2 d-block">
              Price Range
            </label>

            <!-- Inputs for min/max -->
            <div class="d-flex align-items-center gap-2 mb-2">
              <input
                type="number"
                class="form-control form-control-sm"
                v-model.number="minPriceInput"
                :min="globalMinPrice"
                :max="globalMaxPrice"
                placeholder="Min"
                @change="applyPriceInputs"
              />
              <span class="text-muted">-</span>
              <input
                type="number"
                class="form-control form-control-sm"
                v-model.number="maxPriceInput"
                :min="globalMinPrice"
                :max="globalMaxPrice"
                placeholder="Max"
                @change="applyPriceInputs"
              />
            </div>

            <!-- Slider -->
            <Slider
              v-model="priceRange"
              :min="globalMinPrice"
              :max="globalMaxPrice"
              :tooltip="false"
              :lazy="true"
            />
            <div class="small text-muted mt-1">
              Showing: ${{ priceRange[0] }} - ${{ priceRange[1] }}
            </div>
          </div>

          <!-- Color Filter -->
          <div class="mb-4">
            <label class="fw-semibold mb-2">Filter by Color</label>
            <div class="colors-grid">
              <label v-for="color in colors" :key="color.name" class="form-check small d-flex align-items-center gap-2 mb-1">
                <input
                  class="form-check-input"
                  type="checkbox"
                  :id="`color-${color.name}`"
                  :value="color.name"
                  v-model="filters.selectedColors"
                />
                <span
                  class="color-dot"
                  :style="{ backgroundColor: color.hex }"
                ></span>
                <span :for="`color-${color.name}`">{{ color.name }}</span>
              </label>
            </div>
          </div>

          <!-- Category List -->
          <div>
            <label class="fw-semibold mb-2">Categories</label>
            <ul class="list-unstyled">
              <li
                v-for="(cat, index) in categoryOptionsList"
                :key="index"
                class="d-flex align-items-center mb-3 gap-2"
              >
                <img
                  :src="cat.image"
                  alt="Category"
                  @error="(e) => (e.target.src = '/placeholder.jpg')"
                  style="width: 30px; height: 30px; object-fit: cover; border-radius: 5px;"
                />
                <span class="small text-muted">
                  <router-link :to="cat.url" class="text-dark text-decoration-none fw-semibold d-block mb-1">
                    {{ cat.name }}
                  </router-link>
                </span>
              </li>
            </ul>
          </div>

        </div>

        <!-- Product Grid -->
        <div class="col-md-10">
          <!-- Controls -->
          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-2">
              <button
                class="btn btn-outline-secondary btn-sm"
                :class="{ active: viewType === 'grid' }"
                @click="viewType = 'grid'"
              >
                <i class="bi bi-grid"></i>
              </button>
              <button
                class="btn btn-outline-secondary btn-sm"
                :class="{ active: viewType === 'list' }"
                @click="viewType = 'list'"
              >
                <i class="bi bi-list"></i>
              </button>
            </div>

            <div>
              <select v-model="sortOption" class="form-select form-select-sm w-auto">
                <option value="default">Default Sorting</option>
                <option value="name">Sort by Name</option>
                <option value="price">Sort by Price</option>
              </select>
            </div>
          </div>

          <!-- Products -->
          <div class="row g-3">
            <div
              v-for="(item, index) in filteredItems"
              :key="index"
              :class="viewType === 'grid' ? 'col-md-3' : 'col-12'"
            >
              <!-- Grid View -->
              <div
                v-if="viewType === 'grid'"
                class="card border-0 shadow-sm h-100 text-center p-3"
              >
                <router-link :to="item.url">
                  <img
                    :src="item.image"
                    @error="event => event.target.src = item.fallback"
                    alt="Product"
                    class="img-fluid mb-3"
                    style="aspect-ratio: 1 / 1; object-fit: contain;"
                  />
                </router-link>
                <!-- <div class="text-muted small">{{ item.category }}</div> -->
                <router-link :to="item.url" class="text-dark text-decoration-none fw-semibold d-block mb-1">
                  {{ item.name }}
                </router-link>
                <template v-if="isAdmin">From price: <div class="text-success fw-bold">${{ item.price }}</div></template>
              </div>

              <!-- List View -->
              <div
                v-else
                class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3"
              >
                <router-link :to="item.url">
                  <img
                    :src="item.image"
                    @error="event => event.target.src = item.fallback"
                    alt="Product"
                    class="img-fluid"
                    style="width: 200px; height: 200px; object-fit: contain;"
                  />
                </router-link>
                <div>
                  <!-- <div class="text-muted small">{{ item.category }}</div> -->
                  <router-link :to="item.url" class="text-dark text-decoration-none fw-semibold d-block">
                    {{ item.name }}
                  </router-link>
                  <p class="text-muted small mb-2">
                    {{ item.product_description.length > 100 ? item.product_description.substring(0, 100) + '...' : item.product_description }}
                  </p>
                  <button
                    class="btn btn-sm btn-success mt-2 px-4 py-2 fw-semibold rounded-pill" v-if="isAdmin"
                  >
                    From price: ${{ item.price }}
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Sentinel (auto-load only; no button) -->
          <div
            ref="loadMoreRef"
            class="text-center py-4 w-100"
            v-show="canLoadMore"
          >
            <div v-show="isLoading" class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading more...</span>
            </div>
          </div>

        </div>

        <!-- Back to top -->
        <button
          v-if="showBackToTop"
          @click="scrollToTop"
          class="back-to-top-button"
        >
          {{ scrollPercentage }}%
        </button>

      </div>
    </div>
  </template>
</template>

<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount, nextTick } from 'vue'
import Slider from '@vueform/slider'
import { useRoute } from 'vue-router'
import apiClient from '@/axios'
import fallbackImage from '@/assets/product/1.jpg'

const route = useRoute()

// ✅ use admin auth store
import { useAdminAuth } from '@/composables/useAdminAuth'

// Reactive reference to track admin status
const { isAdmin, adminUser } = useAdminAuth()


// UI + Banner
const pageTitle = ref('')
const breadcrumbs = ref([])
const bannerImage = ref('/banner-default.jpg')

// Lists
const categoryOptionsList = ref([])
const SupplierOptionsList = ref([])
const allItems = ref([])

// Paging
const visibleCount = ref(12)
const itemsPerLoad = 12
const isLoading = ref(false)
const loadMoreRef = ref(null)
const observer = ref(null)

// Page loading
const pageLoading = ref(true)

// View & Filters
const viewType = ref('grid')
const sortOption = ref('default')
const priceRange = ref([0, 1000])         // slider model
const minPriceInput = ref(0)              // inputs model
const maxPriceInput = ref(1000)
const filters = ref({
  search: '',
  selectedSupplier: '',
  minPrice: 0,
  maxPrice: 1000,
  selectedColors: []
})

const colors = ref([])

// Extract colors from descriptions
function extractColorsFromDescriptions(items) {
  const colorSet = new Set()
  const colorWords = ['Red', 'Blue', 'Green', 'Yellow', 'Black', 'White', 'Purple', 'Orange', 'Grey', 'Pink']
  const colorHexes = {
    Red: '#dc3545', Blue: '#0d6efd', Green: '#198754', Yellow: '#ffc107',
    Black: '#212529', White: '#ffffff', Purple: '#6f42c1', Orange: '#fd7e14',
    Grey: '#6c757d', Pink: '#d63384',
  }
  items.forEach(item => {
    const desc = item.product_description?.toLowerCase() || ''
    colorWords.forEach(color => { if (desc.includes(color.toLowerCase())) colorSet.add(color) })
  })
  return Array.from(colorSet).map(name => ({ name, hex: colorHexes[name] || '#000000' }))
}

// Helpers
function getImageFileName(path) {
  if (!path) return ''
  const parts = path.split('/')
  return parts[parts.length - 1] || ''
}
const toNum = v => Number.isFinite(Number(v)) ? Number(v) : 0

// Global price bounds (dynamic from data)
const allPrices = computed(() => allItems.value.map(i => Number(i.price) || 0))
const globalMinPrice = computed(() => allPrices.value.length ? Math.floor(Math.min(...allPrices.value)) : 0)
const globalMaxPrice = computed(() => allPrices.value.length ? Math.ceil(Math.max(...allPrices.value)) : 1000)

// Keep slider and inputs in sync, and update filters
watch(priceRange, (val) => {
  const [min, max] = val
  filters.value.minPrice = toNum(min)
  filters.value.maxPrice = toNum(max)
  minPriceInput.value = toNum(min)
  maxPriceInput.value = toNum(max)
})

// Apply typed inputs to slider/filters
function applyPriceInputs() {
  let min = toNum(minPriceInput.value)
  let max = toNum(maxPriceInput.value)
  const gmin = globalMinPrice.value
  const gmax = globalMaxPrice.value
  if (!Number.isFinite(min)) min = gmin
  if (!Number.isFinite(max)) max = gmax
  // clamp and normalize
  min = Math.max(gmin, Math.min(min, gmax))
  max = Math.max(gmin, Math.min(max, gmax))
  if (min > max) [min, max] = [max, min]
  priceRange.value = [min, max] // triggers watcher to update filters + inputs
}

// Filtered results
const filteredResults = computed(() => {
  let result = [...allItems.value]

  // search
  if (filters.value.search) {
    const search = filters.value.search.toLowerCase()
    result = result.filter(item => item.name.toLowerCase().includes(search))
  }

  // supplier
  if (filters.value.selectedSupplier) {
    result = result.filter(item => item.category === filters.value.selectedSupplier)
  }

  // colors (prod_long_description contains any selected color)
  if (filters.value.selectedColors && filters.value.selectedColors.length) {
    const wanted = new Set(filters.value.selectedColors.map(c => String(c).toLowerCase()))
    result = result.filter(item => {
      const desc = (item.product_description || '').toLowerCase()
      for (const c of wanted) if (desc.includes(c)) return true
      return false
    })
  }

  // price range
  result = result.filter(item =>
    item.price >= filters.value.minPrice &&
    item.price <= filters.value.maxPrice
  )

  // sorting
  if (sortOption.value === 'name') {
    result.sort((a, b) => a.name.localeCompare(b.name))
  } else if (sortOption.value === 'price') {
    result.sort((a, b) => a.price - b.price)
  }

  return result
})

const canLoadMore = computed(() => filteredResults.value.length > visibleCount.value)

const filteredItems = computed(() => {
  return filteredResults.value.slice(0, visibleCount.value)
})

// Load more chunk (auto)
const loadMoreItems = async () => {
  if (isLoading.value || !canLoadMore.value) return
  isLoading.value = true
  try {
    const nextCount = Math.min(
      visibleCount.value + itemsPerLoad,
      filteredResults.value.length
    )
    visibleCount.value = nextCount
    await nextTick()
  } finally {
    isLoading.value = false
  }
}

// IO observer
const createObserver = () => {
  if (observer.value) observer.value.disconnect()

  observer.value = new IntersectionObserver(entries => {
    if (entries[0].isIntersecting) {
      loadMoreItems()
    }
  }, {
    root: null,
    rootMargin: '250px',
    threshold: 0.01
  })

  nextTick(() => {
    if (loadMoreRef.value) observer.value.observe(loadMoreRef.value)
  })
}

// Fallback: also autoload when near bottom (no button)
const handleScrollLoadMore = () => {
  if (!canLoadMore.value || isLoading.value) return
  const bottomOffset = 200
  const nearBottom = window.innerHeight + window.scrollY >= document.body.offsetHeight - bottomOffset
  if (nearBottom) loadMoreItems()
}

// Cleanup
onBeforeUnmount(() => {
  if (observer.value && loadMoreRef.value) observer.value.unobserve(loadMoreRef.value)
  window.removeEventListener('scroll', handleScrollLoadMore)
  window.removeEventListener('scroll', handleScroll)
})

// Banner updater
const updateBannerData = (topCatId) => {
  const matchedCategory = categoryOptionsList.value.find(cat =>
    cat.url.endsWith(`/${topCatId}`)
  )
  pageTitle.value = matchedCategory?.name || 'Sub Categories'
  bannerImage.value = matchedCategory?.image || '/banner-default.jpg'
  breadcrumbs.value = [
    { label: 'Home', link: '/' },
    { label: matchedCategory?.name || 'Sub Categories', link: route.fullPath }
  ]
}

// Fetch data
const fetchSubCategoryData = async (topCatId, subCatId) => {
  try {
    const response = await apiClient.get(`products-list/${topCatId}/${subCatId}`)

    const topCategories = response.data?.TopCate || []
    categoryOptionsList.value = topCategories.map(item => ({
      name: item.tolc_name,
      image: `https://promowebsites.com.au/public/TopCategory/${item.tolc_image}`,
      url: item.tolc_seo_title ? `/sub-category/${item.tolc_seo_title}` : '#'
    }))

    const supplierList = response.data?.suppList || []
    SupplierOptionsList.value = supplierList.map(item => ({
      name: item.supp_name,
      code: item.supp_code,
    }))

    const rawItems = response.data?.pro || []
    allItems.value = rawItems.map(item => {
      let price = 0
      const fromPrice = parseFloat(item.prod_from_price || 0)
      const prodSuppMargin = parseFloat(item.prod_supp_margin || 0)
      const suppMargin = parseFloat(item.supp_margin || 0)

      if (prodSuppMargin !== 0) {
        price = prodSuppMargin * fromPrice
      } else if (prodSuppMargin === 0 && suppMargin !== 0) {
        price = suppMargin * fromPrice
      } else {
        price = fromPrice
      }

      return {
        name: item.product_name,
        image: `https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/${item.prod_supplier_code}/${getImageFileName(item.prod_image1)}`,
        fallback: fallbackImage,
        url: `/product-detail/${item.prod_seo_title}`,
        category: item.prod_supplier_code,
        price: Number(price.toFixed(2)), // numeric for sorting and filtering
        productId: item.prod_product_code,
        product_description: item.prod_long_description || '',
      }
    })

    // Colors
    colors.value = extractColorsFromDescriptions(allItems.value)

    // Reset paging and observer
    visibleCount.value = Math.min(itemsPerLoad, filteredResults.value.length)

    // Initialize price slider + inputs based on data range
    const gmin = globalMinPrice.value
    const gmax = globalMaxPrice.value
    priceRange.value = [gmin, gmax]
    minPriceInput.value = gmin
    maxPriceInput.value = gmax
    filters.value.minPrice = gmin
    filters.value.maxPrice = gmax

    createObserver()
    updateBannerData(topCatId)
  } catch (err) {
    console.error('Error fetching data:', err)
  }
}

// Initial load
onMounted(async () => {
  const topCatId = route.params.id
  const subCatId = route.params.mId
  if (!topCatId || !subCatId) {
    pageLoading.value = false
    return
  }

  pageLoading.value = true
  try {
    await fetchSubCategoryData(topCatId, subCatId)
  } finally {
    pageLoading.value = false
  }

  // Start autoload fallback
  window.addEventListener('scroll', handleScrollLoadMore, { passive: true })
})

// Route changes
watch(() => [route.params.id, route.params.mId], async ([newTopId, newSubId], [oldTopId, oldSubId]) => {
  if ((newTopId !== oldTopId) || (newSubId !== oldSubId)) {
    pageLoading.value = true
    try {
      await fetchSubCategoryData(newTopId, newSubId)
    } finally {
      pageLoading.value = false
    }
  }
})

// Clamp visibleCount if results shrink and re-observe
watch(filteredResults, (list) => {
  if (visibleCount.value > list.length) {
    visibleCount.value = list.length
  }
  nextTick(() => {
    if (observer.value && loadMoreRef.value) {
      observer.value.observe(loadMoreRef.value)
    }
  })
})

// Sync price inputs if global bounds change (e.g., dataset changes)
watch([globalMinPrice, globalMaxPrice], ([gmin, gmax]) => {
  // keep selected range within new bounds
  const [min, max] = priceRange.value
  const nmin = Math.max(gmin, Math.min(min, gmax))
  const nmax = Math.max(gmin, Math.min(max, gmax))
  priceRange.value = [nmin, nmax]
})

// Back to top
const showBackToTop = ref(false)
const scrollPercentage = ref(0)

const handleScroll = () => {
  const scrollTop = window.scrollY || document.documentElement.scrollTop
  const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight
  scrollPercentage.value = docHeight > 0 ? Math.round((scrollTop / docHeight) * 100) : 0
  showBackToTop.value = scrollTop > 200
}

const scrollToTop = () => {
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

onMounted(() => {
  window.addEventListener('scroll', handleScroll)
})

onBeforeUnmount(() => {
  window.removeEventListener('scroll', handleScroll)
})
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
  background: rgba(255, 255, 255, 0.92);
  border: 1px solid rgba(25,135,84, .18);
  border-radius: 1.25rem;
  padding: 2rem 2.25rem;
  text-align: center;
  backdrop-filter: blur(6px);
  box-shadow:
    0 12px 40px rgba(25,135,84,.18),
    0 6px 18px rgba(16,24,40,.08);
}
.loader-spinner {
  width: 66px;
  height: 66px;
  position: relative;
  margin: 0 auto .75rem auto;
  filter: drop-shadow(0 6px 14px rgba(25,135,84,.35));
}
.loader-spinner span {
  box-sizing: border-box;
  position: absolute;
  inset: 0;
  border: 6px solid transparent;
  border-top-color: #198754; /* brand green */
  border-radius: 50%;
  animation: spin 1s linear infinite;
}
.loader-spinner span:nth-child(2) { inset: 8px;  border-top-color: #34c38f; animation-duration: 1.3s; }
.loader-spinner span:nth-child(3) { inset: 16px; border-top-color: #7ae1b7; animation-duration: 1.6s; }
.loader-spinner span:nth-child(4) { inset: 24px; border-top-color: #c0f2dd; animation-duration: 2s; }

@keyframes spin { to { transform: rotate(360deg); } }

.loader-text { font-weight: 700; color: #198754; letter-spacing: .3px; }
.loader-sub  { font-weight: 500; color: #6c757d; font-size: .875rem; margin-top: .25rem; }

/* Fade transition for loader */
.fade-enter-active, .fade-leave-active { transition: opacity .2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }

/* Existing styles */
.active {
  background-color: #198754 !important;
  color: #fff !important;
  border-color: #198754 !important;
}
.card {
  transition: all 0.2s ease;
}
.card:hover {
  transform: translateY(-2px);
}
.back-to-top-button {
  position: fixed;
  bottom: 20px;
  right: 20px;
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background-color: #198754; /* Bootstrap green */
  color: #fff;
  font-size: 12px;
  font-weight: bold;
  display: flex;
  align-items: center;
  justify-content: center;
  border: none;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
  z-index: 1000;
  cursor: pointer;
  transition: opacity 0.3s ease;
}

/* Slider tooltip off */
.vue-slider-dot-tooltip,
.vue-slider-tooltip,
.vue-slider-dot-tooltip-top {
  opacity: 0 !important;
  visibility: hidden !important;
  pointer-events: none !important;
}

/* Colors grid: two columns */
.colors-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 6px 12px;
}
.color-dot {
  display: inline-block;
  width: 14px;
  height: 14px;
  border-radius: 50%;
  border: 1px solid rgba(0,0,0,.15);
}
</style>