<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import apiClient from '@/axios'
import CommonPage from '@/components/common_page/CommonPage.vue'

const route = useRoute()

const loading = ref(false)
const error = ref(null)
const allPages = ref(null)
const pageData = ref(null)

// from router meta
const pageKey = computed(() => route.meta.pageKey)
const fallbackTitle = computed(() => route.meta.title || '')

const fetchPages = async () => {
  loading.value = true
  error.value = null
  try {
    const { data } = await apiClient.get('/common-pages')
    console.log('common-pages response:', data)
    allPages.value = data
    pageData.value = data[pageKey.value] || null
  } catch (err) {
    console.error('Error loading common pages:', err)
    error.value = 'Failed to load page content.'
  } finally {
    loading.value = false
  }
}

onMounted(fetchPages)

watch(pageKey, () => {
  if (allPages.value) {
    pageData.value = allPages.value[pageKey.value] || null
  } else {
    fetchPages()
  }
})

/* -------------------------------
   META TAGS (title, description, keywords)
-------------------------------- */

function updateMeta(name, content) {
  if (!content) content = ''
  let tag = document.querySelector(`meta[name="${name}"]`)
  if (!tag) {
    tag = document.createElement('meta')
    tag.setAttribute('name', name)
    document.head.appendChild(tag)
  }
  tag.setAttribute('content', content)
}

watch(
  pageData,
  (data) => {
    if (!data) return

    // <title>
    const title =
      data.webp_page_title ||
      data.webp_h1_tag ||
      fallbackTitle.value ||
      document.title

    document.title = title

    // <meta name="description">
    if (data.webp_meta_data) {
      updateMeta('description', data.webp_meta_data)
    }

    // <meta name="keywords">
    if (data.webp_meta_tag) {
      updateMeta('keywords', data.webp_meta_tag)
    }
  },
  { immediate: true }
)
</script>

<template>
  <div class="container my-5">
    <CommonPage
      :title="fallbackTitle"
      :loading="loading"
      :error="error"
      :page-data="pageData"
    />
  </div>
</template>
