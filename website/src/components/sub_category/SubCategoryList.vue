<template>
  <!-- Full-page loader -->
  <transition name="fade">
    <div v-if="pageLoading" class="page-loader">
      <div class="loader-card">
        <div class="loader-image">
          <!-- <img src="@/assets/Chunk.svg" alt="Loading..." /> -->
        </div>
        <div class="loader-text">Loading sub categories...</div>
      </div>
    </div>
  </transition>

  <!-- Page content -->
  <template v-if="!pageLoading">
    <div class="container py-5">
      <div class="row">
        <!-- ✅ Left Sidebar -->
        <div class="col-md-3">
          <!-- ✅ Product Search Form -->
          <div class="card p-0 bg-white rounded-3 overflow-hidden" style="border-radius: 10px !important;">
            <!-- Full-width heading -->
            <div class="product-search-heading text-center">
              <h5 class="mb-0 fw-bold text-white">Products Search</h5>
            </div>

            <div class="p-4">
              <form @submit.prevent="searchProducts">
                <!-- Search -->
                <div class="mb-3">
                  <input
                    type="text"
                    class="form-control form-control-sm"
                    v-model="form.search"
                    placeholder="Search product..."
                  />
                </div>

                <!-- Supplier -->
                <div class="mb-3" v-if="isAdmin">
                  <select
                    class="form-select form-select-sm"
                    v-model="form.supplier"
                  >
                    <option value="">All Ranges</option>
                    <option
                      v-for="(supp, index) in SupplierOptionsList"
                      :key="index"
                      :value="supp.code"
                    >
                      {{ supp.name }} - {{ supp.generic_name }}
                    </option>
                  </select>
                </div>

                <!-- Subcategory -->
                <div class="mb-3">
                  <select
                    class="form-select form-select-sm"
                    v-model="form.subcategory"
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

                <!-- Buttons -->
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
                    @click="resetForm"
                  >
                    <i class="bi bi-arrow-clockwise me-1"></i> Reset
                  </button>
                </div>
              </form>
            </div>
          </div>
          <br>
          <!-- ✅ Categories Accordion -->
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
                <div
                  class="d-flex align-items-center justify-content-between category-toggle"
                  @click="toggleCategory(index)"
                >
                  <div class="d-flex align-items-center gap-2">
                    <img
                      :src="cat.image"
                      alt="Category"
                      @error="(e) => (e.target.src = '/placeholder.jpg')"
                      style="width: 30px; height: 30px; object-fit: cover; border-radius: 5px;"
                    />
                    <router-link
                      :to="cat.url"
                      class="text-dark text-decoration-none fw-semibold"
                    >
                      {{ cat.name }}
                    </router-link>
                  </div>
                  <span class="toggle-icon">
                    {{ openCategoryIndex === index ? '-' : '+' }}
                  </span>
                </div>

                <!-- Sub Categories -->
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

        <!-- ✅ Product Grid -->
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
          </div>

          <!-- ✅ Breadcrumb -->
          <div class="custom-breadcrumb mb-4">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                  <router-link to="/">Home</router-link>
                </li>

                <li class="breadcrumb-item">
                  <router-link to="/products">Products</router-link>
                </li>

                <li
                  class="breadcrumb-item active"
                  aria-current="page"
                >
                  {{ breadcrumb }}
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

          <!-- Category Cards -->
          <div class="row g-3">
            <div
              v-for="(item, index) in allItems"
              :key="index"
              :class="viewType === 'grid' ? 'col-md-3' : 'col-12'"
            >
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
                <router-link
                  :to="item.url"
                  class="text-dark text-decoration-none fw-semibold d-block mb-1"
                >
                  {{ item.name }}
                </router-link>
              </div>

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
                  <router-link
                    :to="item.url"
                    class="text-dark text-decoration-none fw-semibold d-block"
                  >
                    {{ item.name }}
                  </router-link>
                </div>
              </div>
            </div>
          </div>

          <!-- Infinite Scroll Loader -->
          <div ref="loadMoreRef" class="text-center py-4 w-100">
            <div v-if="isLoadingMore" class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading more...</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, nextTick, watch, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import apiClient from '@/axios'
import Slider from '@vueform/slider'
import { useHead } from '@vueuse/head' // ✅ SEO

const route = useRoute()
const router = useRouter()

// ✅ Admin Auth
import { useAdminAuth } from '@/composables/useAdminAuth'
// ✅ Admin User
const { isAdmin, adminUser } = useAdminAuth()

const pageLoading = ref(true)
const viewType = ref('grid')
const categoryOptionsList = ref([])
const allItems = ref([])

const SupplierOptionsList = ref([])
const SubcategoryOptionsList = ref([])
const globalMinPrice = ref(0)
const globalMaxPrice = ref(1000)
const priceRange = ref([0, 1000])
const minPriceInput = ref(0)
const maxPriceInput = ref(1000)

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
const pageH1 = computed(() => seoMeta.value.h1 || seoMeta.value.breadcrumb || route.params.id || 'Products')
const pageH2 = computed(() => seoMeta.value.h2 || '')
const breadcrumb = computed(() => seoMeta.value.breadcrumb || '')
const Pagedescription = computed(() => metaDescription.value || '')

// 🔹 Head
useHead(() => ({
  title: metaTitle.value,
  meta: [
    { name: 'description', content: metaDescription.value },
    { name: 'keywords', content: metaKeywords.value },
    { property: 'og:title', content: metaTitle.value },
    { property: 'og:description', content: metaDescription.value },
    { property: 'og:type', content: 'website' },
    { name: 'twitter:card', content: 'summary' },
    { name: 'twitter:title', content: metaTitle.value },
    { name: 'twitter:description', content: metaDescription.value },
  ],
}))

// 🔹 SEO Builder
const buildSeoMetaFromProducts = () => {
const items = allItems.value || []
const topItems = items.slice(0, 10)
const names = topItems.map(i => i.name).join(', ')
const slug = route.params.id || 'Products'

  metaTitle.value =
    seoMeta.value.title?.trim()
      ? seoMeta.value.title
      : `${slug} | Products`

  metaDescription.value =
    seoMeta.value.description?.trim()
      ? seoMeta.value.description
      : `Explore ${topItems.length}+ products such as ${names}.`

  metaKeywords.value =
    seoMeta.value.keywords?.trim()
      ? seoMeta.value.keywords
      : names
}

// Infinite scroll state
const page = ref(1)
const lastPage = ref(1)
const isLoadingMore = ref(false)
const loadMoreRef = ref(null)
let observer = null

// Fetch data
const fetchSubCategoryData = async (topCatId, append = false) => {
  try {
    const { data } = await apiClient.get(`sub-category/${topCatId}`, {
      params: { page: page.value, per_page: 12 },
    })
    
    // ✅ SEO
    const firstItem =
      data?.subcategories?.data?.[0] ||
      data?.subcategories?.[0] ||
      null

    seoMeta.value = {
      title: firstItem?.tolc_title_tag || firstItem?.tolc_name,
      description: firstItem?.tolc_meta_desci || '',
      keywords: firstItem?.tolc_meta_key || '',
      h1: firstItem?.tolc_h1_tag || '',
      h2: firstItem?.tolc_h2_tag || '',
      breadcrumb: firstItem?.tolc_name,
    }

    // Sidebar category list
    if (!append) {
      categoryOptionsList.value = (data.categories || []).map(item => ({
        name: item.tolc_name || item.name,
        image: item.tolc_image
          ? `https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/TopCategory/${item.tolc_image}`
          : '/placeholder.jpg',
        url: `/sub-category/${item.tolc_seo_title}`,
        sub_categories: item.sub_categories || [],
      }))
    }

    // Category items (paginated)
    const newItems = (data.subcategories?.data || data.subcategories || []).map(item => {
      const imageFile = item.prod_image1 ? String(item.prod_image1).split('/').pop() : null
      return {
        name: item.suco_name || item.prod_name || 'Unnamed',
        image: item.suco_image
          ? item.suco_image.includes('/')
            ? `https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/${item.supp_code}/${imageFile}`
            : `https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/subcategoryone/${item.suco_image}`
          : '/placeholder.jpg',
        url: `/products-list/${item.tolc_seo_title || ''}/${item.suco_seo_title || ''}`,
      }
    })

    // Suppliers & subCate dropdowns - guard for response structure
    SupplierOptionsList.value = (data.suppList || []).map((supp) => ({ code: supp.supp_code ?? supp.code ?? supp.id ?? '', name: supp.supp_name ?? supp.name ?? 'Unnamed Supplier' }))
    SubcategoryOptionsList.value = (data.subCateList || []).map((sub) => ({ code: sub.id ?? sub.suco_id ?? '', name: sub.suco_name ?? sub.name ?? 'Unnamed Subcategory' }))

    allItems.value = append ? [...allItems.value, ...newItems] : newItems
    lastPage.value = data.subcategories?.last_page || 1
  } catch (err) {
    console.error('Error fetching categories:', err)
  }
}

// 🔹 SEO Watch (FIXED)
watch([allItems, seoMeta, categoryOptionsList], buildSeoMetaFromProducts, { immediate: true })

// Observer for infinite scroll
const createObserver = async () => {
  if (observer && loadMoreRef.value) observer.unobserve(loadMoreRef.value)
  observer = new IntersectionObserver(async entries => {
    if (entries[0]?.isIntersecting && page.value < lastPage.value && !isLoadingMore.value) {
      isLoadingMore.value = true
      page.value++
      await fetchSubCategoryData(route.params.id, true)
      isLoadingMore.value = false
    }
  }, { rootMargin: '200px' })
  await nextTick()
  if (loadMoreRef.value) observer.observe(loadMoreRef.value)
}

onBeforeUnmount(() => {
  if (observer && loadMoreRef.value) observer.unobserve(loadMoreRef.value)
})

// Filter + reset logic
const form = ref({ search: '', supplier: '', subcategory: '' })
const searchProducts = async () => {
  router.push({
    name: 'search_list',
    query: {
      search: form.value.search,
      supplier: form.value.supplier,
      subcategory: form.value.subcategory,
      min_price: priceRange.value[0],
      max_price: priceRange.value[1],
    },
  })
}

// ✅ Reset form
const resetForm = () => {
  form.value = {
    search: '',
    supplier: '',
    subcategory: '',
    minPrice: 0,
    maxPrice: 1000
  }
  priceRange.value = [0, 1000]
  minPriceInput.value = 0
  maxPriceInput.value = 1000
}

// ✅ Keep slider and inputs in sync
const applyPriceInputs = () => {
  if (minPriceInput.value > maxPriceInput.value) {
    const temp = minPriceInput.value
    minPriceInput.value = maxPriceInput.value
    maxPriceInput.value = temp
  }
  priceRange.value = [minPriceInput.value, maxPriceInput.value]
}

watch(priceRange, (newVal) => {
  minPriceInput.value = newVal[0]
  maxPriceInput.value = newVal[1]
})

// Mount
onMounted(async () => {
  const topCatId = route.params.id
  if (!topCatId) return
  await fetchSubCategoryData(topCatId)
  await createObserver()
  pageLoading.value = false
})

watch(() => route.params.id, async (newId, oldId) => {
  if (newId !== oldId) {
    page.value = 1
    allItems.value = []
    pageLoading.value = true
    await fetchSubCategoryData(newId)
    pageLoading.value = false
  }
})
</script>

<style scoped>
/* Full-page loader */
/* keep your same CSS */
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

.active {
  background-color: var(--theme-color) !important;
  color: #fff !important;
  border-color: var(--theme-color) !important;
}
.card { transition: all 0.2s ease; }
.card:hover { transform: translateY(-2px); }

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
  color: var(--theme-color) !important;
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
  color: #000;
  line-height: 1.8;
  font-size: 1rem;
  text-align: justify;
}

@media (max-width: 768px) {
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

/* Mobile */
@media (max-width: 576px) {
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
</style>
