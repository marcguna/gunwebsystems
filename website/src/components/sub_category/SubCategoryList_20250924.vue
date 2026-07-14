<template>
  <!-- Full-page loader -->
  <transition name="fade">
    <div v-if="pageLoading" class="page-loader">
      <div class="loader-card">
        <div class="loader-spinner">
          <span></span><span></span><span></span><span></span>
        </div>
        <div class="loader-text">
          Loading sub categories...
          <!-- <div class="loader-sub">Fetching categories and items</div> -->
        </div>
      </div>
    </div>
  </transition>

  <!-- Page content (only after load completes) -->
  <template v-if="!pageLoading">
    <div class="container py-5">
      <div class="row">
        <!-- Filter Sidebar -->
        <div class="col-md-3">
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

          <!-- Category Cards -->
          <div class="row g-3">
            <div
              v-for="(item, index) in filteredItems"
              :key="index"
              :class="viewType === 'grid' ? 'col-md-4' : 'col-12'"
            >
              <!-- Grid View -->
              <div
                v-if="viewType === 'grid'"
                class="card border-0 shadow-sm h-100 text-center p-3"
              >
                <router-link :to="item.url">
                  <img
                    :src="item.image"
                    alt="Product"
                    class="img-fluid mb-3"
                    style="aspect-ratio: 1/1; object-fit: contain;"
                  />
                </router-link>
                <!-- <div class="text-muted small">{{ item.category }}</div> -->
                <router-link :to="item.url" class="text-dark text-decoration-none fw-semibold d-block mb-1">
                  {{ item.name }}
                </router-link>
              </div>

              <!-- List View -->
              <div
                v-else
                class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3"
              >
                <router-link :to="item.url">
                  <img
                    :src="item.image"
                    alt="Product"
                    class="img-fluid"
                    style="width: 300px; height: 300px; object-fit: contain;"
                  />
                </router-link>
                <div>
                  <!-- <div class="text-muted small">{{ item.category }}</div> -->
                  <router-link :to="item.url" class="text-dark text-decoration-none fw-semibold d-block">
                    {{ item.name }}
                  </router-link>
                  <p class="text-muted small mb-2">
                    Discover top category collections handpicked for your daily needs.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Sentinel -->
          <div ref="loadMoreRef" class="text-center py-4 w-100" v-if="getFilteredItems().length > visibleCount">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading more...</span>
            </div>
          </div>

        </div>
      </div>
    </div>
  </template>
</template>

<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue'
import Slider from '@vueform/slider'
import { useRoute } from 'vue-router'
import apiClient from '@/axios' // ensure this exists in your project

// Route
const route = useRoute()

// UI + Banner
const pageTitle = ref('')
const breadcrumbs = ref([])
const bannerImage = ref('/banner-default.jpg')

// Product + Category Lists
const categoryOptionsList = ref([])
const allItems = ref([])
const visibleItems = ref([])
const visibleCount = ref(12)
const itemsPerLoad = 12
const isLoading = ref(false)
const loadMoreRef = ref(null)
const observer = ref(null)

// Page loading
const pageLoading = ref(true)

// View & Filter Controls
const viewType = ref('grid')
const sortOption = ref('default')
const priceRange = ref([0, 1000])
const filters = ref({
  search: '',
  selectedCategory: '',
  minPrice: 0,
  maxPrice: 1000,
  selectedColors: []
})

const colors = [
  { name: 'Red', hex: '#dc3545' },
  { name: 'Blue', hex: '#0d6efd' },
  { name: 'Green', hex: '#198754' },
  { name: 'Yellow', hex: '#ffc107' },
  { name: 'Black', hex: '#212529' }
]

// Get image file name from full path
function getImageFileName(path) {
  if (!path) return ''
  const parts = path.split('/')
  return parts[parts.length - 1] || ''
}

// Load more items (infinite scroll)
const loadMoreItems = () => {
  if (isLoading.value) return
  isLoading.value = true

  const filtered = getFilteredItems()
  if (visibleCount.value < filtered.length) {
    visibleCount.value += itemsPerLoad
  }

  isLoading.value = false
}

// IntersectionObserver setup
const createObserver = () => {
  observer.value = new IntersectionObserver(entries => {
    if (entries[0].isIntersecting) {
      loadMoreItems()
    }
  }, {
    rootMargin: '200px'
  })

  if (loadMoreRef.value) {
    observer.value.observe(loadMoreRef.value)
  }
}

// Unmount cleanup
onBeforeUnmount(() => {
  if (observer.value && loadMoreRef.value) {
    observer.value.unobserve(loadMoreRef.value)
  }
})

// ✅ Update title, banner image, breadcrumbs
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

// ✅ API logic
const fetchSubCategoryData = async (topCatId) => {
  try {
    const response = await apiClient.get(`sub-category/${topCatId}`)

    const topCategories = response.data?.TopCate || []
    categoryOptionsList.value = topCategories.map(item => ({
      name: item.tolc_name,
      image: `https://promowebsites.com.au/public/TopCategory/${item.tolc_image}`,
      url: item.tolc_seo_title ? `/sub-category/${item.tolc_seo_title}` : '#'
    }))

    const rawItems = response.data?.subcategories || []
    allItems.value = rawItems.map(item => ({
      name: item.suco_name,
      image: `https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/${item.supp_code}/${getImageFileName(item.prod_image1)}`,
      fallback: 'src/assets/product/1.jpg',
      url: `/products-list/${item.tolc_seo_title}/${item.suco_seo_title}`,
      category: item.tolc_name,
      price: 0
    }))

    visibleCount.value = itemsPerLoad
    loadMoreItems()
    createObserver()

    // ✅ Update banner data
    updateBannerData(topCatId)
  } catch (err) {
    console.error('Error fetching data:', err)
  }
}

// ✅ Initial load with loader
onMounted(async () => {
  const topCatId = route.params.id
  if (!topCatId) {
    pageLoading.value = false
    return
  }
  pageLoading.value = true
  try {
    await fetchSubCategoryData(topCatId)
  } finally {
    pageLoading.value = false
  }
})

// ✅ Route change listener with loader
watch(() => route.params.id, async (newId, oldId) => {
  if (newId && newId !== oldId) {
    pageLoading.value = true
    try {
      await fetchSubCategoryData(newId)
    } finally {
      pageLoading.value = false
    }
  }
})

// Filter logic
const getFilteredItems = () => {
  let result = [...allItems.value]

  if (filters.value.search) {
    const search = filters.value.search.toLowerCase()
    result = result.filter(item => item.name.toLowerCase().includes(search))
  }

  if (filters.value.selectedCategory) {
    result = result.filter(item => item.category === filters.value.selectedCategory)
  }

  result = result.filter(item =>
    item.price >= filters.value.minPrice &&
    item.price <= filters.value.maxPrice
  )

  if (sortOption.value === 'name') {
    result.sort((a, b) => a.name.localeCompare(b.name))
  } else if (sortOption.value === 'price') {
    result.sort((a, b) => a.price - b.price)
  }

  return result
}

// Computed list for rendering
const filteredItems = computed(() => {
  return getFilteredItems().slice(0, visibleCount.value)
})

// Computed category dropdown
const categoryOptions = computed(() => {
  const categories = new Set(allItems.value.map(item => item.category))
  return Array.from(categories).map(name => ({ name }))
})

// Watch price range
watch(priceRange, newVal => {
  filters.value.minPrice = newVal[0]
  filters.value.maxPrice = newVal[1]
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
.slider-tooltip {
  display: none !important;
}
</style>