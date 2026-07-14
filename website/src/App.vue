<script setup>
import { ref, watch, nextTick, provide } from 'vue'
import { useRoute } from 'vue-router'
import apiClient from '@/axios'

import MainHeader from '@/components/common/MainHeader.vue'
import MainFooter from '@/components/common/MainFooter.vue'
import BottomFooter from '@/components/common/BottomFooter.vue'

import { provideCartStore } from './composables/useCartStore'

const route = useRoute()

const categories = ref([])
const siteSetting = ref({})
const seoData = ref({})

// Make available to all child components
provide('siteSetting', siteSetting)

provideCartStore()

// =========================
// Apply Theme
// =========================
const applySiteTheme = () => {

  const root = document.documentElement

  root.style.setProperty(
    '--theme-color',
    siteSetting.value.site_common_color || '#3A83C5'
  )

  root.style.setProperty(
    '--button-color',
    siteSetting.value.site_btn_color || 'var(--theme-color) !important;'
  )

  root.style.setProperty(
    '--header-footer-color',
    siteSetting.value.site_hf_color || 'var(--theme-color) !important;'
  )

  root.style.setProperty(
    '--api-color',
    siteSetting.value.site_api_color || 'var(--theme-color) !important;'
  )

  root.style.setProperty(
    '--table-header-color',
    siteSetting.value.site_th_color || 'var(--theme-color) !important;'
  )

  root.style.setProperty(
    '--table-body-color',
    siteSetting.value.site_tb_color || '#cbe1d2'
  )

  root.style.setProperty(
    '--heading-font-family',
    '"Almarai", sans-serif'
  )

  // Prefer modern COG-inspired stack; keep CMS override only if explicitly set to something other than Open Sans
  const cmsFont = (siteSetting.value.site_font_family || '').trim()
  const useModernBody =
    !cmsFont ||
    /open\s*sans/i.test(cmsFont)

  root.style.setProperty(
    '--site-font-family',
    useModernBody ? '"Manrope", sans-serif' : `"${cmsFont}", sans-serif`
  )

  root.style.setProperty(
    '--site-font-size',
    siteSetting.value.site_font_size || '16px'
  )

  root.style.setProperty(
    '--site-font-weight',
    siteSetting.value.site_font_weight || '400'
  )

  root.style.setProperty(
    '--site-font-color',
    siteSetting.value.site_font_color || '#001537'
  )

}

// =========================
// Update Favicon
// =========================
const updateFavicon = () => {

  if (!siteSetting.value.site_fav_logo) return

  const faviconUrl =
    `https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/${siteSetting.value.site_fav_logo}`

  let favicon = document.querySelector("link[rel='icon']")

  if (!favicon) {

    favicon = document.createElement("link")
    favicon.rel = "icon"
    document.head.appendChild(favicon)

  }

  favicon.href = faviconUrl

}

// =========================
// Fetch Initial Data
// =========================
const fetchData = async () => {

  try {

    const res = await apiClient.get('/home-data')

    categories.value = res.data.categories || []

    siteSetting.value = res.data.SiteSetting || {}

    seoData.value = {
      home: res.data.HomeSeo || null,
      contact: res.data.contact_us || null,
    }

    applySiteTheme()

    updateFavicon()

    updateMetaTags()

  } catch (err) {

    console.error('Failed to load data:', err)

  }

}

await fetchData()

// =========================
// SEO
// =========================
const updateMetaTags = async () => {

  await nextTick()

  let seo = null

  if (route.name === 'Home') {

    seo = seoData.value.home

  } else if (route.name === 'ContactUs') {

    seo = seoData.value.contact

  }

  document.title =
    seo?.webp_page_title ||
    siteSetting.value.site_name ||
    'Website'

  let desc = document.querySelector('meta[name="description"]')

  if (!desc) {

    desc = document.createElement('meta')
    desc.name = 'description'
    document.head.appendChild(desc)

  }

  desc.content = seo?.webp_meta_data || ''

  let keywords = document.querySelector('meta[name="keywords"]')

  if (!keywords) {

    keywords = document.createElement('meta')
    keywords.name = 'keywords'
    document.head.appendChild(keywords)

  }

  keywords.content = seo?.webp_meta_tag || ''

}

// =========================
// Watch Route
// =========================
watch(

  () => route.fullPath,

  async () => {

    await updateMetaTags()

  },

  {

    immediate: true

  }

)
</script>

<template>
  <div class="layout-wrapper">
    <!-- Header -->
    <MainHeader :categories="categories" />

    <!-- Main content area -->
    <main class="content-area">
      <router-view />
    </main>
    <MainFooter />
    <!-- Footer -->
    <BottomFooter />
  </div>
</template>

<style>
.layout-wrapper {
  display: flex;
  flex-direction: column;
  min-height: 100vh; /* full viewport height */
}

.content-area {
  flex: 1; /* this pushes the footer to the bottom */
}
</style>

