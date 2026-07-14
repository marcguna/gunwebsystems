<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import apiClient from '@/axios' // ensure this exists in your project

import BannerWithBreadcrumb from '@/components/common/BannerWithBreadcrumb.vue'
import SubCategoryList from '@/components/sub_category/SubCategoryList.vue'

const route = useRoute()
const categoryTitle = ref('')
const loading = ref(true)

// Reactive so it updates when route param changes
const topCatId = ref(route.params.id)

// 🟢 Fetch category data function
const fetchCategory = async (id) => {
  loading.value = true
  try {
    const response = await apiClient.get(`sub-category/${id}`)
    categoryTitle.value = response.data.category_name || 'Shop by Category'
  } catch (err) {
    console.error('Error fetching category name:', err)
    categoryTitle.value = 'Shop by Category'
  } finally {
    loading.value = false
  }
}

// Initial load
onMounted(() => {
  fetchCategory(topCatId.value)
})

// 🟢 Watch for route param changes (reactive updates)
watch(
  () => route.params.id,
  (newId) => {
    topCatId.value = newId
    fetchCategory(newId)
  }
)
</script>

<template>
  <!-- <BannerWithBreadcrumb
    v-if="!loading"
    :title="categoryTitle"
    :breadcrumbs="[
      { label: 'Home', link: '/' },
      { label: categoryTitle }
    ]"
  /> -->

  <!-- Always load subcategories -->
  <SubCategoryList :id="topCatId" :categoryTitle="categoryTitle"/>
</template>
