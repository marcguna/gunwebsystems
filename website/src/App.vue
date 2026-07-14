<script setup>
import { ref, watch, nextTick, provide } from 'vue'
import { useRoute } from 'vue-router'

import MainHeader from '@/components/common/MainHeader.vue'
import MainFooter from '@/components/common/MainFooter.vue'
import BottomFooter from '@/components/common/BottomFooter.vue'

import { provideCartStore } from './composables/useCartStore'
import { fetchHomeData } from './composables/useHomeData'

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

  // Force Gun Web Systems branding (gunwebsystems.com.au)
  const brandGreen = '#5DA213'

  root.style.setProperty('--theme-color', brandGreen)
  root.style.setProperty('--button-color', brandGreen)
  root.style.setProperty('--header-footer-color', brandGreen)
  root.style.setProperty('--api-color', brandGreen)
  root.style.setProperty('--accent-color', '#FEBF01')
  root.style.setProperty('--table-header-color', brandGreen)
  root.style.setProperty('--table-body-color', '#e8f3d8')
  root.style.setProperty('--heading-font-family', '"Montserrat", sans-serif')
  root.style.setProperty('--site-font-family', '"Open Sans", sans-serif')
  root.style.setProperty('--site-font-size', '16px')
  root.style.setProperty('--site-font-weight', '400')
  root.style.setProperty('--site-font-color', '#2E2E2E')
  root.style.setProperty('--muted-font-color', '#565656')
  root.style.setProperty('--soft-bg', '#F1F1F1')
  root.style.setProperty('--nav-bg', brandGreen)

}

// =========================
// Update Favicon
// =========================
const updateFavicon = () => {

  let favicon = document.querySelector("link[rel='icon']")

  if (!favicon) {
    favicon = document.createElement("link")
    favicon.rel = "icon"
    document.head.appendChild(favicon)
  }

  favicon.type = 'image/png'
  favicon.href = new URL('./assets/logo/gws2.png', import.meta.url).href

}

// =========================
// Fetch Initial Data
// =========================
const fetchData = async () => {

  try {

    const data = await fetchHomeData()

    categories.value = data.categories || []

    siteSetting.value = data.SiteSetting || {}

    seoData.value = {
      home: data.HomeSeo || null,
      contact: data.contact_us || null,
    }

    applySiteTheme()

    updateFavicon()

    updateMetaTags()

  } catch (err) {

    console.error('Failed to load data:', err)
    // Theme still applies with CSS defaults so shell can render
    applySiteTheme()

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
    'Gun Web Systems'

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

