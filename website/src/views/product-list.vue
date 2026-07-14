<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import apiClient from '@/axios' // ensure this exists in your project

import BannerWithBreadcrumb from '@/components/common/BannerWithBreadcrumb.vue'
import ProductList from '@/components/product_list/ProductList.vue'

const route = useRoute()
const categoryTitle = ref('Shop by Category')
const subcategoryTitle = ref('')
const loading = ref(true)
const breadcrumbData = ref([])

// Reactive route params
const topCatId = ref(route.params.id)
const subCatId = ref(route.params.mId)

// Fetch category + product data
const fetchCategory = async (id, mId) => {
  loading.value = true
  try {
    const response = await apiClient.get(`products-list/${id}/${mId}`)
    const data = response.data

    if (data?.breadcrumb) {
      categoryTitle.value = data.breadcrumb.tolc_name || 'Shop by Category'
      subcategoryTitle.value = data.breadcrumb.suco_name || ''
      breadcrumbData.value = data.breadcrumb
    } else {
      categoryTitle.value = 'Shop by Category'
      subcategoryTitle.value = ''
    }

  } catch (err) {
    console.error('Error fetching category:', err)
    categoryTitle.value = 'Shop by Category'
    subcategoryTitle.value = ''
  } finally {
    loading.value = false
  }
}

// Initial load
onMounted(() => {
  fetchCategory(topCatId.value, subCatId.value)
})

// Watch for route param changes
watch(
  () => [route.params.id, route.params.mId],
  ([newId, newMid]) => {
    topCatId.value = newId
    subCatId.value = newMid
    fetchCategory(newId, newMid)
  }
)
</script>


<template>
  <!-- <BannerWithBreadcrumb
    v-if="!loading"
    :title="subcategoryTitle"
    :breadcrumbs="[
      { label: 'Home', link: '/' },
      { label: categoryTitle, link: `/sub-category/${topCatId}` },
      { label: subcategoryTitle }
    ]"
  /> -->

  <!-- Always load subcategories -->
  <ProductList :id="topCatId" />
</template>
