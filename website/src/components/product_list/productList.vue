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
        </div><br />

          <!-- COLORS -->
          <div
            class="card p-0 bg-white rounded-3 overflow-hidden mb-4"
            style="border-radius: 10px !important;border: 0;"
            >
            <div class="product-search-heading text-center">
              <h5 class="mb-0 fw-bold text-white">
                Filter by Color
              </h5>
            </div>

            <div class="colors-grid">

              <label
                v-for="color in colors"
                :key="color.name"
                class="form-check small d-flex align-items-center gap-2 mb-1"
              >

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

                <span>
                  {{ color.name }}
                </span>

              </label>

            </div>
          </div>
          <br>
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
                      loading="lazy"
                      decoding="async"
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
                    <li
                      v-for="sub in cat.sub_categories"
                      :key="sub.id"
                      class="mb-2"
                    >
                      <router-link
                        :to="`/products-list/${cat.url.split('/').pop()}/${sub.suco_seo_title}`"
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

          <!-- ✅ Breadcrumb -->
          <div class="custom-breadcrumb mb-4">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                  <router-link to="/">Home</router-link>
                </li>

                <li class="breadcrumb-item">
                  <router-link to="/products">Product</router-link>
                </li>

                <li class="breadcrumb-item">
                  <router-link :to="`/sub-category/${route.params.id}`">
                    {{ TopCategoryName }}
                  </router-link>
                </li>

                <li
                  class="breadcrumb-item active"
                  aria-current="page"
                >
                  {{ subCategoryName }}
                </li>
              </ol>
            </nav>
          </div>

          <section class="category-header text-center mb-4">
            <h1
              v-if="pageH1"
              class="seo-h1"
            >{{ pageH1 }}</h1>
            <h2
              v-if="pageH2"
              class="seo-h2"
            >{{ pageH2 }}</h2>
            <p
              v-if="Pagedescription"
              class="seo-description"
            >
              {{ Pagedescription }}
            </p>
          </section>

          <!-- Products -->
          <div class="row g-3">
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
                    loading="lazy"
                    decoding="async"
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
                    loading="lazy"
                    decoding="async"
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
import { useRoute, useRouter } from 'vue-router'
import apiClient from '@/axios'
import fallbackImage from '@/assets/product/1.jpg'
import { useSeoMeta } from '@unhead/vue'

const route = useRoute()
const router = useRouter()

// ✅ use admin auth store
import { useAdminAuth } from '@/composables/useAdminAuth'

// Reactive reference to track admin status
const { isAdmin, adminUser } = useAdminAuth()


// UI + Banner
const pageTitle = ref('')
const breadcrumbs = ref([])
const bannerImage = ref('/banner-default.jpg')

// ✅ Add this
const TopCategoryName = ref('')
const subCategoryName = ref('')

// Lists
const categoryOptionsList = ref([])
const SupplierOptionsList = ref([])
const SubcategoryOptionsList = ref([])
const allItems = ref([])

// Paging
const visibleCount = ref(12)
const itemsPerLoad = 12
const isLoading = ref(false)
const loadMoreRef = ref(null)
const observer = ref(null)


// Accordion state
const openCategoryIndex = ref(null)
const toggleCategory = (index) => {
  openCategoryIndex.value = openCategoryIndex.value === index ? null : index
}

// 🔹 SEO
const metaTitle = ref('Products')
const metaDescription = ref('Browse products on our site.')
const metaKeywords = ref('products')

const seoMeta = ref({
  title: '',
  description: '',
  keywords: '',
  h1: '',
  h2: ''
})

// 🔹 H1 / H2
const pageH1 = computed(() =>
  seoMeta.value.h1 || subCategoryName.value || pageTitle.value || 'Products'
)

const pageH2 = computed(() =>
  seoMeta.value.h2 || ''
)

const Pagedescription = computed(() => metaDescription.value || '')

// ✅ SEO META
useSeoMeta({
  title: () => metaTitle.value,

  description: () => metaDescription.value,

  keywords: () => metaKeywords.value,

  ogTitle: () => metaTitle.value,

  ogDescription: () => metaDescription.value,

  ogType: 'website',

  twitterCard: 'summary',

  twitterTitle: () => metaTitle.value,

  twitterDescription: () => metaDescription.value,
})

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
  selectedSubcategory: '',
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
    Red: '#dc3545', Blue: '#0d6efd', Green: '#191919', Yellow: '#ffc107',
    Black: '#212529', White: '#ffffff', Purple: '#6f42c1', Orange: '#fd7e14',
    Grey: '#6c757d', Pink: '#d63384',
  }
  items.forEach(item => {
    const desc = item.product_description?.toLowerCase() || ''
    colorWords.forEach(color => { if (desc.includes(color.toLowerCase())) colorSet.add(color) })
  })
  return Array.from(colorSet).map(name => ({ name, hex: colorHexes[name] || '#000000' }))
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

  // subcategory
  if (filters.value.selectedSubcategory) {
    result = result.filter(
      item => String(item.subcategory) === String(filters.value.selectedSubcategory)
    )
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

// 🔹 SEO Builder
const buildSeoMeta = () => {

  metaTitle.value =
    seoMeta.value.title && seoMeta.value.title.trim() !== ''
      ? seoMeta.value.title
      : pageTitle.value || 'Products'

  metaDescription.value =
    seoMeta.value.description && seoMeta.value.description.trim() !== ''
      ? seoMeta.value.description
      : 'Browse products on our site.'

  metaKeywords.value =
    seoMeta.value.keywords && seoMeta.value.keywords.trim() !== ''
      ? seoMeta.value.keywords
      : 'products'
}

// Fetch data
const fetchSubCategoryData = async (topCatId, subCatId) => {
  try {
    const response = await apiClient.get(`products-list/${topCatId}/${subCatId}`)
    
    // ✅ Breadcrumb Top Category Name
    TopCategoryName.value =
      response.data?.breadcrumb?.tolc_name || ''
    
    // ✅ Breadcrumb Sub Category Name
    subCategoryName.value =
      response.data?.breadcrumb?.suco_name || ''

    const topCategories = response.data?.TopCate || []
    
    // ✅ SEO DATA
    const firstItem =
      response.data?.pro?.[0] ||
      response.data?.subcategories?.[0] ||
      null

    seoMeta.value = {
      title: firstItem?.suco_title_tag || TopCategoryName.value,
      description: firstItem?.suco_meta_desci || '',
      keywords: firstItem?.suco_meta_key || '',
      h1: firstItem?.suco_h1_tag || '',
      h2: firstItem?.suco_h2_tag || ''
    }

    buildSeoMeta()

    categoryOptionsList.value = response.data.categories.map(item => ({
      name: item.tolc_name,
      image: `https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/TopCategory/${item.tolc_image}`,
      url: item.tolc_seo_title ? `/sub-category/${item.tolc_seo_title}` : '#',
      sub_categories: item.sub_categories || []
    }))

    const rawItemsSub = response.data?.subcategories || []
    allItems.value = rawItemsSub.map(item => ({
      name: item.suco_name,
      image: `https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/${item.supp_code}/${getImageFileName(item.prod_image1)}`,
      fallback: 'src/assets/product/1.jpg',
      url: `/products-list/${item.tolc_seo_title}/${item.suco_seo_title}`,
      category: item.tolc_name,
      price: 0
    }))

    const supplierList = response.data?.suppList || []
    SupplierOptionsList.value = supplierList.map(item => ({
      name: item.supp_name,
      code: item.supp_code,
      generic_name: item.supp_generic_catalogue,
    }))

    const SubcategoryList = response.data?.subCate || []

    SubcategoryOptionsList.value = SubcategoryList.map(sub => ({
      code: sub.id,
      name: sub.suco_name
    }))

    console.log('SubcategoryList:', SubcategoryList)
    console.log('Mapped:', SubcategoryOptionsList.value)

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
        category: item.prod_supplier_code,
        subcategory: item.suco_id,
        price: price.toFixed(2), // numeric for sorting and filtering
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
/* === keep your previous CSS exactly the same === */
.active {
  background-color: var(--theme-color) !important;
  color: #fff !important;
  border-color: var(--theme-color) !important;
}

/* Custom 5-column grid */
.col-custom-5 {
  flex: 0 0 25%;
  max-width: 40%;
}

/* =========================
   Breadcrumb Styles
========================= */
.custom-breadcrumb {
  background: #fff;
  padding: 14px 20px;
  border-radius: 18px;
  box-shadow: 7px 8px 29px -6px #5f5b5b20;
  border-left: 4px solid var(--theme-color) !important;;
}

.custom-breadcrumb .breadcrumb {
  margin: 0;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
}

.custom-breadcrumb .breadcrumb-item {
  font-size: 14px;
  font-weight: 500;
}

.custom-breadcrumb .breadcrumb-item a {
  text-decoration: none;
  color: #191919;
  transition: all 0.2s ease;
}

.custom-breadcrumb .breadcrumb-item a:hover {
  color: var(--theme-color) !important;;
}

.custom-breadcrumb .breadcrumb-item.active {
  color: var(--theme-color) !important;
  font-weight: 700;
  background: transparent !important;
}

/* Divider */
.custom-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
  color: #999;
  padding: 0 10px;
}

.seo-description {
  max-width: 900px;
  margin: 0 auto;
  color: #666;
  line-height: 1.8;
  font-size: 1rem;
  text-align: justify;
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

  .seo-h1 {
    font-size: 1.6rem;
  }

  .seo-h2 {
    font-size: 1.1rem;
  }

  .seo-description {
    font-size: 0.95rem;
    padding: 0 10px;
  }

  .category-sidebar {
    display: none !important;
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

  .custom-breadcrumb {
    padding: 12px 15px;
    border-radius: 14px;
  }

  .custom-breadcrumb .breadcrumb-item {
    font-size: 12px;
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
</style>