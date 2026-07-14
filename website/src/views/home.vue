<template>
  <!-- Full-page loader -->
  <transition name="fade">
    <div v-if="pageLoading" class="page-loader">
      <div class="loader-card">
        <div class="loader-image">
        </div>
        <div class="loader-text">Loading ...</div>
      </div>
    </div>
  </transition>

  <!-- Page content (only after load completes) -->
  <div v-if="!pageLoading" class="home-page">
      <FullWidthSlider :Banner="homeData.Banner" />
      <NewArrival :topCateList="homeData.topCateList" />
      <BlurbContent :Content="homeData.Content"/>
      <ClientLogo :clientLogo="homeData.clientLogo" />
  </div>
</template>

<script setup>
import FullWidthSlider from '@/components/home/FullWidthSlider.vue'
import NewArrival from '@/components/home/NewArrival.vue'
import ClientLogo from '../components/home/ClientLogo.vue'
import BlurbContent from '@/components/home/BlurbContent.vue'

import { ref, onMounted, computed } from 'vue'
import { fetchHomeData, useHomeData } from '@/composables/useHomeData'

const { homeData: sharedHomeData } = useHomeData()

const emptyHome = {
  topCateList: [],
  Banner: [],
  footer: [],
  Content: {},
  Product: [],
  SpecialCateList: [],
  cookiePopup: {},
  clientLogo: []
}

const homeData = computed(() => sharedHomeData.value || emptyHome)
const pageLoading = ref(!sharedHomeData.value)

onMounted(async () => {
  if (sharedHomeData.value) {
    pageLoading.value = false
    return
  }

  pageLoading.value = true
  try {
    await fetchHomeData()
  } catch (err) {
    console.error('Error fetching home data:', err)
  } finally {
    pageLoading.value = false
  }
})
</script>

<style scoped>
.home-page {
  background: #fff;
}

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
    linear-gradient(180deg, rgba(26, 201, 119, 0.03), rgba(206, 5, 32, 0.06));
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
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
}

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
</style>
