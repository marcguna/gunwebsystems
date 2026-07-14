<template>
  <!-- Full-page loader -->
  <transition name="fade">
    <div v-if="pageLoading" class="page-loader">
      <div class="loader-card">
        <div class="loader-image">
          <!-- <img src="@/assets/Chunk.svg" alt="Loading..." /> -->
        </div>
        <div class="loader-text">Loading categories...</div>
      </div>
    </div>
  </transition>

  <!-- Page content -->
  <template v-if="!pageLoading">
    <div class="container py-5 products-page">
      <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
          <div class="card p-0 bg-white rounded-3 overflow-hidden sidebar-card" style="border-radius: 10px !important;">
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

          <!-- Categories -->
          <br />
          <div class="card p-0 bg-white rounded-3 overflow-hidden category-sidebar" style="border-radius: 10px !important;border: 0;">
            <div class="product-search-heading text-center">
              <h5 class="mb-0 fw-bold text-white">Categories</h5>
            </div>
            <ul class="list-unstyled">
              <li
                v-for="(cat, index) in categoryOptions"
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
                      class="category-name text-decoration-none fw-semibold"
                      @click.stop
                    >
                      {{ cat.name }}
                    </router-link>
                  </div>
                  <span class="toggle-icon">
                    {{ openCategoryIndex === index ? '-' : '+' }}
                  </span>
                </div>

                <transition name="slide-fade">
                  <ul
                    v-if="
                      openCategoryIndex === index && cat.subcategories.length
                    "
                    class="subcategory-list list-unstyled ps-4 mt-2"
                  >
                    <li
                      v-for="(sub, subIndex) in cat.subcategories"
                      :key="subIndex"
                      class="mb-2"
                    >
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
          <!-- ✅ Grid/List Toggle (ONLY controls view layout) -->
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

          <!-- SEO Heading Section -->
          <div
            v-if="seoData.webp_h1_tag || seoData.webp_h2_tag || seoData.webp_meta_data"
            class="seo-section mb-5"
          >
            <h1
              v-if="seoData.webp_h1_tag"
              class="seo-h1"
            >
              {{ seoData.webp_h1_tag }}
            </h1>

            <h2
              v-if="seoData.webp_h2_tag"
              class="seo-h2"
            >
              {{ seoData.webp_h2_tag }}
            </h2>

            <p
              v-if="seoData.webp_meta_data"
              class="seo-description"
            >
              {{ seoData.webp_meta_data }}
            </p>
          </div>

          <!-- Category Cards -->
          <div class="row g-3">
            <div
              v-for="(item, index) in items"
              :key="index"
              :class="viewType === 'grid' ? 'col-md-3' : 'col-12'"
            >
              <!-- Grid View -->
              <div
                v-if="viewType === 'grid'"
                class="card border-0 shadow-sm h-100 text-center p-3 product-card"
              >
                <router-link :to="item.url" class="product-thumb-link">
                  <div class="product-thumb">
                    <img
                      :src="item.image"
                      alt="Product"
                      class="product-thumb__img"
                      loading="lazy"
                      decoding="async"
                      @error="(e) => (e.target.src = '/placeholder.jpg')"
                    />
                  </div>
                </router-link>
                <div class="text-muted small mt-3">{{ item.category }}</div>
                <router-link
                  :to="item.url"
                  class="category-name text-decoration-none fw-semibold d-block mb-1"
                >
                  {{ item.name }}
                </router-link>
              </div>

              <!-- List View -->
              <div
                v-else
                class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center gap-3 product-card"
              >
                <router-link :to="item.url" class="product-thumb-link list">
                  <div class="product-thumb list">
                    <img
                      :src="item.image"
                      alt="Product"
                      class="product-thumb__img"
                      loading="lazy"
                      decoding="async"
                      @error="(e) => (e.target.src = '/placeholder.jpg')"
                    />
                  </div>
                </router-link>
                <div>
                  <div class="text-muted small">{{ item.category }}</div>
                  <router-link
                    :to="item.url"
                    class="category-name text-decoration-none fw-semibold d-block"
                  >
                    {{ item.name }}
                  </router-link>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- /col-md-9 -->
      </div>
    </div>
  </template>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import Slider from '@vueform/slider'
import '@vueform/slider/themes/default.css'
import apiClient from '@/axios'
import { useRouter } from 'vue-router'
import { useHead } from '@vueuse/head'

// ✅ Admin Auth
import { useAdminAuth } from '@/composables/useAdminAuth'

const router = useRouter()

// ✅ Admin User
const { isAdmin, adminUser } = useAdminAuth()

// ✅ SEO Data
const seoData = ref({
  webp_page_title: '',
  webp_h1_tag: '',
  webp_h2_tag: '',
  webp_meta_data: '',
  webp_meta_tag: ''
})

// ✅ Form
const form = ref({
  search: '',
  supplier: '',
  subcategory: '',
  minPrice: 0,
  maxPrice: 1000
})

// ✅ Price Setup
const globalMinPrice = ref(0)
const globalMaxPrice = ref(1000)

const priceRange = ref([0, 1000])
const minPriceInput = ref(0)
const maxPriceInput = ref(1000)

// ✅ Keep slider and inputs in sync
const applyPriceInputs = () => {
  if (minPriceInput.value > maxPriceInput.value) {
    const temp = minPriceInput.value
    minPriceInput.value = maxPriceInput.value
    maxPriceInput.value = temp
  }

  priceRange.value = [
    minPriceInput.value,
    maxPriceInput.value
  ]
}

watch(priceRange, (newVal) => {
  minPriceInput.value = newVal[0]
  maxPriceInput.value = newVal[1]
})

// ✅ Lists and UI
const SupplierOptionsList = ref([])
const SubcategoryOptionsList = ref([])
const categoryOptions = ref([])
const items = ref([])
const pageLoading = ref(true)
const openCategoryIndex = ref(null)
const viewType = ref('grid')

// ✅ Category Accordion
const toggleCategory = (index) => {
  openCategoryIndex.value =
    openCategoryIndex.value === index
      ? null
      : index
}

// ✅ Fetch Data
onMounted(async () => {
  pageLoading.value = true

  try {
    const response = await apiClient.get('main-category')

    const data = response.data || {}

    // ==========================================
    // SEO
    // ==========================================
    if (data.MainCateSeo) {
      seoData.value = data.MainCateSeo

      useHead({
        title:
          data.MainCateSeo.webp_page_title ||
          'Main Category',

        meta: [
          {
            name: 'description',
            content:
              data.MainCateSeo.webp_meta_data || ''
          },

          {
            name: 'keywords',
            content:
              data.MainCateSeo.webp_meta_tag || ''
          },

          {
            property: 'og:title',
            content:
              data.MainCateSeo.webp_page_title || ''
          },

          {
            property: 'og:description',
            content:
              data.MainCateSeo.webp_meta_data || ''
          }
        ],
        link: [
          {
            rel: 'canonical',
            href: window.location.href
          }
        ]
      })
    }

    // ==========================================
    // Suppliers
    // ==========================================
    SupplierOptionsList.value = (
      data.suppList || []
    ).map((supp) => ({
      code: supp.supp_code,
      name: supp.supp_name,
      generic_name: supp.supp_generic_catalogue
    }))

    // ==========================================
    // Sub Categories
    // ==========================================
    SubcategoryOptionsList.value = (
      data.subCate || []
    ).map((sub) => ({
      code: sub.id,
      name: sub.suco_name
    }))

    // ==========================================
    // Categories
    // ==========================================
    categoryOptions.value = (
      data.categories || []
    ).map((item) => ({
      name: item.tolc_name,

      image:
        `https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/TopCategory/${item.tolc_image}`,

      url: item.tolc_seo_title
        ? `/sub-category/${item.tolc_seo_title}`
        : '#',

      subcategories: (
        item.sub_categories || []
      ).map((sub) => ({
        name: sub.name,

        url: sub.suco_seo_title
          ? `/products-list/${item.tolc_seo_title}/${sub.suco_seo_title}`
          : '#'
      }))
    }))

    items.value = categoryOptions.value

  } catch (err) {
    console.error(
      'Error fetching data:',
      err
    )
  } finally {
    pageLoading.value = false
  }
})

// ✅ Reset Form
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

// ✅ Search
const searchProducts = async () => {
  try {
    const params = {
      search: form.value.search || '',
      supplier: form.value.supplier || '',
      subcategory: form.value.subcategory || '',
      min_price: priceRange.value[0],
      max_price: priceRange.value[1]
    }

    router.push({
      name: 'search_list',
      query: params
    })

  } catch (error) {
    console.error(
      'Error preparing search:',
      error
    )
  }
}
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

/* Category accordion */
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

/* Keep your existing active styles */
.active {
  background-color: var(--theme-color) !important;
  color: #fff !important;
  border-color: var(--theme-color) !important;
}

/* Custom styles for the main category */
.card {
  border-radius: 30px !important;
}

.sidebar-card,
.category-sidebar {
  border-radius: 10px !important;
}

.product-card {
  border-radius: var(--radius-md, 14px) !important;
  overflow: visible;
}

/* Page width: 85% */
.products-page {
  width: 85% !important;
  max-width: 85% !important;
  margin-left: auto !important;
  margin-right: auto !important;
}

/* Product images: +15%, same radius as home (14px) */
.product-thumb-link {
  display: block;
  text-decoration: none;
}

.product-thumb {
  width: 115%;
  margin-left: -7.5%;
  aspect-ratio: 1 / 1;
  overflow: hidden;
  border-radius: var(--radius-md, 14px);
  background: linear-gradient(160deg, #f3f6fa 0%, #e8eef5 100%);
}

.product-thumb.list {
  width: 345px;
  height: 345px;
  margin-left: 0;
  flex-shrink: 0;
}

.product-thumb-link.list {
  flex-shrink: 0;
}

.product-thumb__img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  border-radius: var(--radius-md, 14px);
}

/* Category names (e.g. Eco) — logo blue, +10% size */
.category-name {
  color: var(--theme-color) !important;
  font-size: 1.1em;
  transition: opacity 0.2s ease;
}

.category-name:hover {
  color: var(--theme-color) !important;
  opacity: 0.85;
}

.product-search-heading {
  background-color: var(--theme-color) !important;;
  color: #fff;
  padding: 10px 0;
  width: 100%;
  text-align: center;
  font-weight: 600;
  letter-spacing: 0.5px;
}

@media (max-width: 768px) {
  .products-page {
    width: 92% !important;
    max-width: 92% !important;
  }

  .product-thumb.list {
    width: 172.5px;
    height: 172.5px;
  }
}

@media (max-width: 576px) {
  .align-items-center img {
    width: 30px !important;
    height: 30px !important;
  }
}

/* SEO Section */
.seo-section {
  text-align: center;
  margin-bottom: 40px;
}

.seo-h1 {
  font-size: 2rem;
  font-weight: 700;
  color: var(--site-font-color) !important;;
  margin-bottom: 10px;
}

.seo-h2 {
  font-size: 1.3rem;
  font-weight: 600;
  color: var(--site-font-color) !important;;
  margin-bottom: 15px;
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
</style>
