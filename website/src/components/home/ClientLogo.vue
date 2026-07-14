<template>
  <section class="brands-section home-section">
    <div class="home-section__inner text-center">
      <p class="home-section__eyebrow">Partners</p>
      <h2 class="home-section__title">Brands</h2>
      <p class="home-section__lede">
        Co-brand with brands you know and trust
      </p>

      <div v-if="logosToShow.length" class="logo-grid d-none d-md-grid">
        <div
          v-for="(logo, index) in logosToShow"
          :key="`logo-${index}-${getLogoSrc(logo)}`"
          class="logo-cell"
        >
          <a
            v-if="getLogoLink(logo)"
            :href="getLogoLink(logo)"
            target="_blank"
            rel="noopener noreferrer"
          >
            <img
              :src="getLogoSrc(logo)"
              :alt="getAlt(logo, index)"
              class="client-logo"
              loading="lazy"
              @error="handleImgError($event)"
            />
          </a>

          <img
            v-else
            :src="getLogoSrc(logo)"
            :alt="getAlt(logo, index)"
            class="client-logo"
            loading="lazy"
            @error="handleImgError($event)"
          />
        </div>
      </div>

      <div v-if="logosToShow.length" class="d-md-none mt-2">
        <swiper
          :modules="[Autoplay]"
          :slides-per-view="2"
          :space-between="20"
          :loop="true"
          :speed="1000"
          :autoplay="{
            delay: 1800,
            disableOnInteraction: false
          }"
        >
          <swiper-slide
            v-for="(logo, index) in logosToShow"
            :key="`mobile-logo-${index}-${getLogoSrc(logo)}`"
          >
            <div class="logo-cell">
              <a
                v-if="getLogoLink(logo)"
                :href="getLogoLink(logo)"
                target="_blank"
                rel="noopener noreferrer"
              >
                <img
                  :src="getLogoSrc(logo)"
                  :alt="getAlt(logo, index)"
                  class="client-logo"
                  loading="lazy"
                  @error="handleImgError($event)"
                />
              </a>

              <img
                v-else
                :src="getLogoSrc(logo)"
                :alt="getAlt(logo, index)"
                class="client-logo"
                loading="lazy"
                @error="handleImgError($event)"
              />
            </div>
          </swiper-slide>
        </swiper>
      </div>

      <p v-else class="text-muted">No client logos to display.</p>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import { Swiper, SwiperSlide } from 'swiper/vue'
import { Autoplay } from 'swiper/modules'

import 'swiper/css'
import 'swiper/css/autoplay'

const props = defineProps({
  clientLogo: Array,
  thirdData: Object
})

const BASE_URL =
  'https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/banner/'

const logosToShow = computed(() => {
  return (props.clientLogo || []).filter(Boolean)
})

const getLogoSrc = (logo) => {
  if (!logo) return ''

  if (typeof logo === 'string') {
    if (logo.startsWith('http') || logo.startsWith('//')) {
      return logo
    }
    return BASE_URL + logo
  }

  const filename =
    logo?.bann_file_name ||
    logo?.image ||
    logo?.url ||
    logo?.logo ||
    logo?.file ||
    ''

  if (!filename) return ''

  if (filename.startsWith('http') || filename.startsWith('//')) {
    return filename
  }

  return BASE_URL + filename
}

const getAlt = (logo, index) => {
  if (!logo) {
    return `client-logo-${index}`
  }

  if (typeof logo === 'string') {
    return `client-logo-${index}`
  }

  return (
    logo?.alt_text ||
    logo?.title ||
    `client-logo-${index}`
  )
}

const getLogoLink = (logo) => {
  if (!logo || typeof logo === 'string') {
    return ''
  }

  return logo?.bann_link || ''
}

const handleImgError = (event) => {
  event.target.style.display = 'none'
}
</script>

<style scoped>
.brands-section {
  background: #ffffff;
}

.logo-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 1.5rem;
}

.logo-cell {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 110px;
  padding: 1.25rem;
  border-radius: var(--radius-md, 14px);
  background: var(--soft-bg, #f5f7fa);
  transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
}

.logo-cell:hover {
  transform: translateY(-3px);
  background: #fff;
  box-shadow: var(--shadow-soft, 0 18px 40px rgba(0, 21, 55, 0.06));
}

.client-logo {
  width: 100%;
  max-height: 64px;
  object-fit: contain;
  opacity: 0.85;
  transition: opacity 0.25s ease;
}

.logo-cell:hover .client-logo {
  opacity: 1;
}

@media (max-width: 992px) {
  .logo-grid {
    grid-template-columns: repeat(4, 1fr);
  }
}

@media (max-width: 768px) {
  .client-logo {
    max-height: 52px;
  }

  .logo-cell {
    min-height: 96px;
  }
}
</style>
