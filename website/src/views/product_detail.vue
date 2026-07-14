<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import apiClient from '@/axios'

import ProductDetail from '@/components/product_detail/ProductDetail.vue'

const route = useRoute()
const categoryTitle = ref('')
const productTitle = ref('')
const loading = ref(true) // category loading

// Reactive so it updates when route param changes
const productIds = ref(route.params.id)

// Fetch category/breadcrumb data
const fetchCategory = async (id) => {
  loading.value = true
  try {
    const response = await apiClient.get(`product-detail/${id}`)
    categoryTitle.value = response.data?.breadcrumb?.suco_name || 'Shop by Category'
    productTitle.value = response.data?.breadcrumb?.product_name || ''
  } catch (err) {
    console.error('Error fetching category name:', err)
    categoryTitle.value = 'Shop by Category'
    productTitle.value = ''
  } finally {
    loading.value = false
  }
}

// Initial load
onMounted(() => {
  fetchCategory(productIds.value)
})

// Watch for route param changes (reactive updates)
watch(
  () => route.params.id,
  (newId) => {
    productIds.value = newId
    fetchCategory(newId)
  }
)
</script>

<template>
  <ProductDetail :id="productIds" />
</template>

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
  background: rgba(255, 255, 255, 0.9);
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
  border-top-color: var(--theme-color) !important;;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}
.loader-spinner span:nth-child(2) { inset: 8px;  border-top-color: #d97246; animation-duration: 1.3s; }
.loader-spinner span:nth-child(3) { inset: 16px; border-top-color: #a2512e; animation-duration: 1.6s; }
.loader-spinner span:nth-child(4) { inset: 24px; border-top-color: #8c4627; animation-duration: 2s; }

@keyframes spin { to { transform: rotate(360deg); } }

.loader-text { font-weight: 700; color: var(--theme-color) !important;; letter-spacing: .3px; }
.loader-sub  { font-weight: 500; color: #6c757d; font-size: .875rem; margin-top: .25rem; }

/* Fade transition for loader */
.fade-enter-active, .fade-leave-active { transition: opacity .2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>