<template>
  <!-- Full-page loader -->
  <transition name="fade">
    <div v-if="pageLoading" class="page-loader">
      <div class="loader-card">
        <div class="loader-image">
          <!-- <img src="@/assets/Chunk.svg" alt="Loading..." /> -->
        </div>
        <div class="loader-text">
          Loading products...
          <!-- <div class="loader-sub">Fetching categories, suppliers and items</div> -->
        </div>
      </div>
    </div>
  </transition>

  <!-- Page content (only after load completes) -->
  <template v-if="!pageLoading">
    <div class="container py-5">
      <div class="row g-4">
        <!-- Filter Sidebar -->
        <div class="col-md-3">
          <div class="card p-0 bg-white rounded-3 overflow-hidden" style="border-radius: 10px !important;">
            <!-- Full-width heading -->
            <div class="product-search-heading text-center">
              <h5 class="mb-0 fw-bold text-white">Products Search</h5>
            </div>

            <form @submit.prevent="searchProducts">
            <div class="p-4">

              <!-- Search -->
              <div class="mb-3">
                <input type="text" class="form-control form-control-sm" v-model="filters.search" placeholder="Search product..." />
              </div>

              <!-- Supplier Select -->
              <div class="mb-4" v-if="isAdmin">
                <select class="form-select form-select-sm" v-model="filters.selectedSupplier">
                  <option value="">All Ranges</option>
                  <option v-for="(supp, index) in SupplierOptionsList" :key="index" :value="supp.code">
                    {{ supp.name }} - {{ supp.generic_name }}
                  </option>
                </select>
              </div>

              <!-- Subcategory -->
                <div class="mb-3">
                  <select
                    class="form-select form-select-sm"
                    v-model="filters.selectedSubcategory"
                  >
                    <option value="">Sub Category</option>

                    <option
                      v-for="(subcate, index) in SubcategoryOptionsList"
                      :key="index"
                      :value="subcate.code"
                    >
                      {{ subcate.name }}
                    </option>
                  </select>
                </div>

              <!-- ✅ Price Range -->
                <div class="mb-4">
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

                  <Slider
                    v-model="priceRange"
                    :min="globalMinPrice"
                    :max="globalMaxPrice"
                    :tooltip="'none'"
                    :lazy="true"
                    class="custom-slider"
                  />

                  <div class="small text-muted mt-1">
                    Showing: ${{ priceRange[0] }} - ${{ priceRange[1] }}
                  </div>
                </div>

                <!-- Search Button -->
                <div class="d-flex justify-content-between">
                  <button
                    type="submit"
                    class="btn btn-sm btn-success px-4 fw-semibold"
                  >
                    <i class="bi bi-search me-1"></i> Search
                  </button>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary px-4 fw-semibold"
                    @click="resetFilters"
                  >
                    <i class="bi bi-arrow-clockwise me-1"></i> Reset
                  </button>


                </div>

            </div>
            </form>
          </div>

          <br />

          <!-- Color Filter -->
           <div class="card p-0 bg-white rounded-3 overflow-hidden mb-4" style="border-radius: 10px !important;border: 0;">
            <div class="product-search-heading text-center">
              <h5 class="mb-0 fw-bold text-white">Filter by Color</h5>
            </div>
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

          <!-- Category List with Accordion -->
          <div class="card p-0 bg-white rounded-3 overflow-hidden mt-3 category-sidebar" style="border-radius: 10px !important;border: 0;">
            <div class="product-search-heading text-center">
              <h5 class="mb-0 fw-bold text-white">Categories</h5>
            </div>
            <ul class="list-unstyled category-accordion">
              <li
                v-for="(cat, index) in categoryOptionsList"
                :key="index"
                class="mb-2"
              >
                <!-- Main Category with toggle -->
                <div
                  class="d-flex align-items-center justify-content-between category-toggle"
                  @click="toggleCategory(index)"
                >
                  <div class="d-flex align-items-center gap-2">
                    <img
                      :src="cat.image"
                      alt="Category"
                      @error="(e) => (e.target.src = '/placeholder.jpg')"
                      style="width: 28px; height: 28px; object-fit: cover; border-radius: 5px;"
                    />
                    <router-link :to="cat.url" class="text-dark text-decoration-none fw-semibold">
                      {{ cat.name }}
                    </router-link>
                  </div>
                  <span class="toggle-icon">
                    {{ openCategoryIndex === index ? '-' : '+' }}
                  </span>
                </div>

                <!-- Sub Categories Accordion -->
                <transition name="accordion">
                  <ul
                    v-if="openCategoryIndex === index"
                    class="subcategory-list list-unstyled ps-4 mt-2"
                  >
                    <li v-for="sub in cat.subcategories" :key="sub.name" class="mb-2">
                      <router-link
                        :to="sub.url"
                        class="text-muted small text-decoration-none"
                      >
                        • {{ sub.name }}
                      </router-link>
                    </li>
                  </ul>
                </transition>
              </li>
            </ul>
          </div>

        </div>

        <!-- Product Grid -->
        <div class="col-md-9">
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
          <div v-if="filteredItems.length > 0" class="row g-3">
            <div
              v-for="(item, index) in filteredItems"
              :key="index"
              :class="viewType === 'grid' ? 'col-custom-5' : 'col-12'"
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

          <!-- Empty Search Result -->
            <div v-else class="empty-search-wrapper">
              <div class="empty-search-card">

                <div class="empty-icon">
                  <i class="bi bi-search"></i>
                </div>

                <h3 class="empty-title">
                  No Products Found
                </h3>

                <!-- <p class="empty-text">
                  We couldn’t find any products matching
                  <strong>"{{ route.query.search || searchQuery }}"</strong>
                </p> -->

                <!-- Search Again -->
                <form
                  @submit.prevent="submitSearch"
                  class="position-relative empty-search-form"
                >
                  <div class="input-group">
                    <input
                      v-model="searchQuery"
                      @input="filterResults"
                      type="text"
                      class="form-control empty-search-input"
                      placeholder="Search products again..."
                    />

                    <button
                      type="submit"
                      class="btn empty-search-btn"
                    >
                      <i class="bi bi-search"></i>
                    </button>
                  </div>

                  <!-- Search Dropdown -->
                  <ul
                    v-if="dropdownResults.length && showDropdown"
                    class="search-dropdown-empty list-unstyled"
                  >
                    <li
                      v-for="(result, index) in dropdownResults"
                      :key="index"
                      class="dropdown-item-custom"
                      @click="selectResult(result)"
                    >
                      {{ result.text }}
                    </li>
                  </ul>
                </form>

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
import apiClient from '@/axios'
import fallbackImage from '@/assets/product/1.jpg'
import { useRoute, useRouter } from 'vue-router'
import { useAdminAuth } from '@/composables/useAdminAuth'

const route = useRoute()
const router = useRouter()
const { isAdmin, adminUser } = useAdminAuth()

// UI
const pageLoading = ref(true)
const viewType = ref('grid')
const sortOption = ref('default')
const priceRange = ref([0, 1000])
const minPriceInput = ref(0)
const maxPriceInput = ref(1000)
const visibleCount = ref(12)
const itemsPerLoad = 12
const isLoading = ref(false)
const loadMoreRef = ref(null)
const observer = ref(null)

// Lists
const SupplierOptionsList = ref([])
const openCategoryIndex = ref(null)
const categoryOptionsList = ref([])
const SubcategoryOptionsList = ref([])
const allItems = ref([])
const colors = ref([])

const toggleCategory = (index) => {
  openCategoryIndex.value = openCategoryIndex.value === index ? null : index
}

const searchQuery = ref('')
const dropdownResults = ref([])
const showDropdown = ref(false)

let searchTimeout = null

function filterResults() {

  let q = searchQuery.value.trim()

  if (q.length < 3) {
    dropdownResults.value = []
    showDropdown.value = false
    return
  }

  // Match header search behaviour
  q = q.toUpperCase()

  clearTimeout(searchTimeout)

  searchTimeout = setTimeout(() => {

    apiClient.get('/main-search', {
      params: {
        proSearch: q
      }
    })
    .then(res => {

      if (
        Array.isArray(res.data) &&
        res.data.length > 0
      ) {

        // Use API response directly
        dropdownResults.value = res.data

      } else {

        dropdownResults.value = [
          {
            text: 'Product not found',
            href: '#'
          }
        ]
      }

      showDropdown.value = true

    })
    .catch(err => {

      console.error(err)

      dropdownResults.value = []
      showDropdown.value = false
    })

  }, 250)
}

function selectResult(result) {

  showDropdown.value = false
  dropdownResults.value = []

  if (result.text) {
    searchQuery.value = result.text
  }

  if (
    result.href &&
    result.href !== '#'
  ) {
    window.location.href = result.href
  }
}

function submitSearch() {

  const q = searchQuery.value.trim()

  showDropdown.value = false
  dropdownResults.value = []

  if (!q) return

  router.push({
    name: 'search_list',
    query: {
      search: q
    }
  })
}

// Filters
const filters = ref({
  search: '',
  selectedSupplier: '',
  selectedSubcategory: '',
  minPrice: 0,
  maxPrice: 1000,
  selectedColors: []
})

// Helpers
const toNum = v => Number.isFinite(Number(v)) ? Number(v) : 0
const getImageFileName = path => path ? path.split('/').pop() : ''
const allPrices = computed(() => allItems.value.map(i => Number(i.price) || 0))
const globalMinPrice = computed(() => allPrices.value.length ? Math.floor(Math.min(...allPrices.value)) : 0)
const globalMaxPrice = computed(() => allPrices.value.length ? Math.ceil(Math.max(...allPrices.value)) : 1000)

watch(priceRange, (val) => {
  const [min, max] = val
  filters.value.minPrice = toNum(min)
  filters.value.maxPrice = toNum(max)
  minPriceInput.value = toNum(min)
  maxPriceInput.value = toNum(max)
})

function applyPriceInputs() {
  let min = toNum(minPriceInput.value)
  let max = toNum(maxPriceInput.value)
  const gmin = globalMinPrice.value
  const gmax = globalMaxPrice.value
  min = Math.max(gmin, Math.min(min, gmax))
  max = Math.max(gmin, Math.min(max, gmax))
  if (min > max) [min, max] = [max, min]
  priceRange.value = [min, max]
}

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

// Map query param names so the API gets the expected key
// Map query param names so the API gets the expected key
function normalizeParams(q) {
  const p = { ...q }

  if (p.search && !p.proSearch) {
    p.proSearch = p.search
  }

  if (p.supplier) {
    p.supplier = p.supplier
  }

  if (p.min_price) {
    p.min_price = p.min_price
  }

  if (p.max_price) {
    p.max_price = p.max_price
  }

  return p
}

// -------------------------------
// 🔍 FETCH SEARCH RESULTS
// -------------------------------
async function fetchSearchResults() {
  try {
    const params = normalizeParams(route.query)
    const response = await apiClient.get('search-products', { params })
    const data = response.data

    // Supplier list
    SupplierOptionsList.value = (data.suppList || []).map(item => ({
      name: item.supp_name,
      code: item.supp_code,
      generic_name: item.supp_generic_catalogue || ''
    }))

    const SubcategoryList = response.data?.subCate || []

    SubcategoryOptionsList.value = SubcategoryList.map(sub => ({
      code: sub.id,
      name: sub.suco_name
    }))

    console.log('Dropdown Subcategories:', SubcategoryList)
    console.log('Mapped:', SubcategoryOptionsList.value)

    // Categories
    categoryOptionsList.value = (data.categories || []).map((item) => ({
      name: item.tolc_name,
      image: `https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/TopCategory/${item.tolc_image}`,
      url: item.tolc_seo_title ? `/sub-category/${item.tolc_seo_title}` : '#',
      subcategories: (item.sub_categories || []).map((sub) => ({
        name: sub.name,
        url: sub.suco_seo_title
          ? `/products-list/${item.tolc_seo_title}/${sub.suco_seo_title}`
          : '#'
      }))
    }))

    // Products
    const rawItems = data.pro || []
    allItems.value = rawItems.map(item => {
        console.log('Product', {
          product: item.product_name,
          suco_id: item.suco_id,
          id: item.id
        }) 

      let price = 0
      const fromPrice = parseFloat(item.prod_from_price || 0)
      const prodSuppMargin = parseFloat(item.prod_supp_margin || 0)
      const suppMargin = parseFloat(item.supp_margin || 0)
      if (prodSuppMargin !== 0) price = prodSuppMargin * fromPrice
      else if (prodSuppMargin === 0 && suppMargin !== 0) price = suppMargin * fromPrice
      else price = fromPrice

      const LOCAL_BASE_URL = 'https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/'

      // Extract filename
      function getImageFileName(path) {
        if (!path) return ''
        const clean = String(path).split('?')[0]
        return clean.split('/').pop() || ''
      }

      // Local image
      function getLocalImageUrl(supplierCode, imageName) {
        const fn = getImageFileName(imageName)
        if (!supplierCode || !fn) return ''
        return `${LOCAL_BASE_URL}product_images/thum_images/${supplierCode}/${fn}`
      }

      // Server image
      function getServerImageUrl(supplierCode, imageName) {
        const fn = getImageFileName(imageName)
        if (!supplierCode || !fn) return ''
        return `https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/${supplierCode}/${fn}`
      }

      // MAIN resolver
      function resolveProductImage(item) {
        const supplierCode = item?.prod_supplier_code
        const imageName = item?.prod_image1
        const pathType = item?.supp_product_image_path

        if (pathType === 'image_local_path') {
          return getLocalImageUrl(supplierCode, imageName)
        }

        if (pathType === 'image_server_path') {
          return getServerImageUrl(supplierCode, imageName)
        }

        // fallback strategy
        return (
          getLocalImageUrl(supplierCode, imageName) ||
          getServerImageUrl(supplierCode, imageName) ||
          ''
        )
      }

      return {
        name: item.product_name,
        image: resolveProductImage(item),
        fallback: fallbackImage,
        url: `/product-detail/${item.prod_seo_title}`,
        // keep existing fields
        category: item.prod_supplier_code,      // supplier code
        productId: item.prod_product_code,      // product code
        subcategory: item.suco_id,
        // add explicit fields to search by code as well
        supplierCode: item.prod_supplier_code,
        productCode: item.prod_product_code,
        price: price.toFixed(2),
        product_description: item.prod_long_description || ''
      }
    })

    watch(
      () => filters.value.selectedSubcategory,
      (val) => {
          console.log('Selected Subcategory:', val)
      }
    )

    colors.value = extractColorsFromDescriptions(allItems.value)

    const gmin = globalMinPrice.value
    const gmax = globalMaxPrice.value
    priceRange.value = [gmin, gmax]
    minPriceInput.value = gmin
    maxPriceInput.value = gmax
    filters.value.minPrice = gmin
    filters.value.maxPrice = gmax

    visibleCount.value = Math.min(itemsPerLoad, allItems.value.length)
    createObserver()
  } catch (err) {
    console.error('❌ Error fetching search results:', err)
  } finally {
    pageLoading.value = false
  }
}

// ✅ Reset form
const resetFilters = () => {

  filters.value.search = ''
  filters.value.selectedSupplier = ''
  filters.value.selectedSubcategory = ''
  filters.value.selectedColors = []

  const gmin = globalMinPrice.value
  const gmax = globalMaxPrice.value

  priceRange.value = [gmin, gmax]

  minPriceInput.value = gmin
  maxPriceInput.value = gmax

  filters.value.minPrice = gmin
  filters.value.maxPrice = gmax
}

const searchProducts = () => {

  const params = {
    search: filters.value.search || '',
    supplier: filters.value.selectedSupplier || '',
    subcategory: filters.value.selectedSubcategory || '',
    min_price: priceRange.value[0],
    max_price: priceRange.value[1]
  }

  router.push({
    name: 'search_list',
    query: params
  })
}

// -------------------------------
// 🔍 FILTERS + DISPLAY
// -------------------------------
const filteredResults = computed(() => {
  let result = [...allItems.value]
  const f = filters.value

  // Match by name OR supplier code OR product code (so 'p3200' works)
  if (f.search) {
    const kw = f.search.trim().toLowerCase()
    result = result.filter(i => {
      const name = (i.name || '').toLowerCase()
      const supp = String(i.supplierCode || i.category || '').toLowerCase()
      const code = String(i.productCode || i.productId || '').toLowerCase()
      return name.includes(kw) || supp.includes(kw) || code.includes(kw)
    })
  }

  // subcategory
  if (filters.value.selectedSubcategory) {
    result = result.filter(
      item => String(item.subcategory) === String(filters.value.selectedSubcategory)
    )
  }

  if (f.selectedSupplier) result = result.filter(i => i.category === f.selectedSupplier)
  if (f.selectedColors.length) {
    const wanted = new Set(f.selectedColors.map(c => c.toLowerCase()))
    result = result.filter(i => {
      const desc = i.product_description.toLowerCase()
      for (const c of wanted) if (desc.includes(c)) return true
      return false
    })
  }
  result = result.filter(i => i.price >= f.minPrice && i.price <= f.maxPrice)

  if (sortOption.value === 'name') result.sort((a, b) => a.name.localeCompare(b.name))
  if (sortOption.value === 'price') result.sort((a, b) => a.price - b.price)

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

// -------------------------------
// 🧭 INIT + WATCHERS + SUBMIT
// -------------------------------
onMounted(async () => {
  pageLoading.value = true

  filters.value.search = route.query.search || route.query.proSearch || ''
  filters.value.selectedSupplier = route.query.supplier || ''
  filters.value.selectedSubcategory = route.query.subcategory || ''

  await fetchSearchResults()
})

// Re-fetch when query changes (works for both ?search= and ?proSearch=)
watch(
  () => route.query,
  async () => {

    pageLoading.value = true

    filters.value.search = route.query.search || route.query.proSearch || ''
    filters.value.selectedSupplier = route.query.supplier || ''
    filters.value.selectedSubcategory = route.query.subcategory || ''

    await fetchSearchResults()
  },
  { deep: true }
)

onBeforeUnmount(() => {
  if (observer.value && loadMoreRef.value) observer.value.unobserve(loadMoreRef.value)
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

/* Existing styles */
.active {
  background-color: var(--theme-color) !important;
  color: #fff !important;
  border-color: var(--theme-color) !important;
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
  background-color: var(--theme-color) !important;; /* Bootstrap green */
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

/* Sidebar Categories */
.category-toggle {
  cursor: pointer;
  padding: 6px 0;
}
.toggle-icon {
  font-weight: 700;
  font-size: 1.2rem;
  color: var(--theme-color) !important;;
  min-width: 20px;
  text-align: center;
}

/* Sub-category styling */
.subcategory-list {
  background-color: #f8fdfa; /* light greenish background */
  border-left: 2px solid var(--theme-color) !important;;
  border-radius: 4px;
  padding: 8px 12px;
}
.subcategory-list li a:hover {
  color: var(--theme-color) !important;;
}

/* Transition for slide down */
.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: all 0.3s ease;
}
.slide-fade-enter-from,
.slide-fade-leave-to {
  opacity: 0;
  transform: translateY(-6px);
}

.text-success{
  color: var(--theme-color) !important;
}

/* === Custom Slider Styles (updated syntax) === */
.custom-slider :deep(.slider-connect),
.custom-slider :deep(.slider-tooltip) {
  background: var(--theme-color) !important;
  border-color: var(--theme-color) !important;
}

/* Hide tooltip */
.custom-slider :deep(.slider-tooltip) {
  display: none !important;
}

/* Custom 5-column grid */
.col-custom-5 {
  flex: 0 0 25%;
  max-width: 40%;
}

@media (max-width: 1200px) {
  .col-custom-5 {
    flex: 0 0 25%;   /* 4 per row on lg screens */
    max-width: 25%;
  }
}

@media (max-width: 992px) {
  .col-custom-5 {
    flex: 0 0 33.3333%;   /* 3 per row on md screens */
    max-width: 33.3333%;
  }
}

@media (max-width: 768px) {
  .col-custom-5 {
    flex: 0 0 50%;   /* 2 per row on small screens */
    max-width: 50%;
  }
}

@media (max-width: 576px) {
  .col-custom-5 {
    flex: 0 0 100%;  /* 1 per row on extra small */
    max-width: 100%;
  }

  .align-items-center img {
    width: 30px !important;
    height: 30px !important;
  }
}

/* Custom styles for the main category */
.card {
  border-radius: 30px !important;
}

/* .shadow-sm{
  box-shadow: 7px 8px 29px -6px #5f5b5b !important;
} */

.product-search-heading {
  background-color: var(--theme-color) !important;;
  color: #fff;
  padding: 10px 0;
  width: 100%;
  text-align: center;
  font-weight: 600;
  letter-spacing: 0.5px;
}

/* =========================
   Empty Search Result
========================= */

.empty-search-wrapper {
  width: 100%;
  padding: 40px 15px;
}

.empty-search-card {
  background: #fff;
  border-radius: 18px;
  padding: 50px 25px;
  text-align: center;
  box-shadow: 0 10px 35px rgba(0,0,0,0.08);
  border: 1px solid #f1f1f1;
}

.empty-icon {
  width: 90px;
  height: 90px;
  margin: 0 auto 20px;
  border-radius: 50%;
  background: rgba(242, 109, 52, 0.1);
  display: flex;
  align-items: center;
  justify-content: center;
}

.empty-icon i {
  font-size: 38px;
  color: var(--theme-color) !important;;
}

.empty-title {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 12px;
  color: #222;
}

.empty-text {
  color: #666;
  font-size: 15px;
  margin-bottom: 25px;
}

.empty-search-form {
  max-width: 550px;
  margin: auto;
}

.empty-search-input {
  height: 50px;
  border-radius: 12px 0 0 12px !important;
  border: 1px solid #ddd;
  box-shadow: none !important;
}

.empty-search-btn {
  background: var(--theme-color) !important;;
  color: #fff;
  border: none;
  padding: 0 24px;
  border-radius: 0 12px 12px 0 !important;
}

.empty-search-btn:hover {
  background: #df5f2b;
  color: #fff;
}

/* Dropdown */

.search-dropdown-empty {
  position: absolute;
  width: 100%;
  background: #fff;
  margin-top: 8px;
  border-radius: 12px;
  overflow: hidden;
  /* z-index: 9999; */
  box-shadow: 0 10px 30px rgba(0,0,0,0.12);
  text-align: left;
}

.dropdown-item-custom {
  padding: 12px 16px;
  cursor: pointer;
  border-bottom: 1px solid #f5f5f5;
  transition: 0.2s ease;
}

.dropdown-item-custom:hover {
  background: rgba(242,109,52,0.08);
  color: var(--theme-color) !important;;
}

@media (max-width: 768px) {
  .empty-search-card {
    padding: 35px 20px;
  }

  .empty-title {
    font-size: 24px;
  }

  .empty-search-input {
    height: 46px;
  }

  .empty-search-btn {
    padding: 0 18px;
  }

  .category-sidebar {
    display: none !important;
  }
}
</style>