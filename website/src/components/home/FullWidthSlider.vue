<template>
  <section class="hero-section">
    <Swiper
      class="hero-swiper"
      :modules="[Navigation, Pagination, Autoplay, EffectFade]"
      :slides-per-view="1"
      :loop="true"
      effect="fade"
      :fadeEffect="{ crossFade: true }"
      :autoplay="{
        delay: 5000,
        disableOnInteraction: false
      }"
      :navigation="true"
      :pagination="{ clickable: true }"
    >
      <SwiperSlide
        v-for="(slide, index) in Banner"
        :key="'slide-' + index"
      >
        <template v-if="slide.bann_link">
          <a :href="slide.bann_link" target="_blank" class="hero-link">
            <img
              :src="getBannerImage(slide.bann_file_name)"
              class="hero-image"
              :alt="slide.bann_title"
            />
          </a>
        </template>

        <template v-else>
          <img
            :src="getBannerImage(slide.bann_file_name)"
            class="hero-image"
            :alt="slide.bann_title"
          />
        </template>
      </SwiperSlide>
    </Swiper>
  </section>
</template>

<script setup>
import { Swiper, SwiperSlide } from 'swiper/vue'
import {
  Navigation,
  Pagination,
  Autoplay,
  EffectFade
} from 'swiper/modules'

import 'swiper/css'
import 'swiper/css/navigation'
import 'swiper/css/pagination'
import 'swiper/css/effect-fade'

defineProps({
  Banner: {
    type: Array,
    default: () => []
  }
})

function getBannerImage(filename) {
  return `https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/banner/${filename}`
}
</script>

<style scoped>
.hero-section {
  position: relative;
  width: 100%;
  background:
    linear-gradient(180deg, #eef3f8 0%, #ffffff 100%);
}

.hero-swiper {
  position: relative;
  overflow: hidden;
  width: 100%;
  margin: 0;
  max-width: none;
}

.hero-link {
  display: block;
  width: 100%;
}

.hero-image {
  width: 100%;
  display: block;
  min-height: clamp(280px, 48vw, 620px);
  max-height: none;
  height: clamp(280px, 48vw, 620px);
  object-fit: cover;
  animation: heroFadeIn 0.8s ease both;
}

:deep(.swiper-button-prev),
:deep(.swiper-button-next) {
  color: #fff;
  width: 44px;
  height: 44px;
  background: rgba(0, 21, 55, 0.28);
  border-radius: 50%;
  backdrop-filter: blur(4px);
  transition: background 0.25s ease, transform 0.25s ease;
}

:deep(.swiper-button-prev::after),
:deep(.swiper-button-next::after) {
  font-size: 16px;
  font-weight: 700;
}

:deep(.swiper-button-prev:hover),
:deep(.swiper-button-next:hover) {
  background: rgba(0, 21, 55, 0.5);
  transform: scale(1.05);
}

:deep(.swiper-pagination-bullet) {
  width: 10px;
  height: 10px;
  background: rgba(255, 255, 255, 0.7);
  opacity: 1;
  transition: all 0.3s ease;
}

:deep(.swiper-pagination-bullet-active) {
  width: 28px;
  border-radius: 20px;
  background: #fff;
}

@keyframes heroFadeIn {
  from {
    opacity: 0.7;
    transform: scale(1.02);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

@media (max-width: 767.98px) {
  .hero-swiper {
    margin-top: 0;
  }

  .hero-image {
    min-height: 220px;
    height: min(56vw, 320px);
    max-height: none;
  }

  :deep(.swiper-button-prev),
  :deep(.swiper-button-next) {
    transform: scale(0.8);
  }

  :deep(.swiper-button-prev) {
    left: 6px;
  }

  :deep(.swiper-button-next) {
    right: 6px;
  }

  :deep(.swiper-pagination) {
    bottom: 10px !important;
  }
}
</style>
