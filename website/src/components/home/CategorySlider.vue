<template>
  <section class="category-section bg-white p-4">
    <div class="text-center mb-4">
      <h6 class="text-success fw-semibold">Shop by Category</h6>
      <h2 class="fw-bold">Popular on the Promo store.</h2>
    </div>

    <Swiper
      :modules="[Autoplay, Scrollbar]"
      :slides-per-view="1.3"
      :breakpoints="{
        576: { slidesPerView: 2.2 },
        768: { slidesPerView: 3 },
        992: { slidesPerView: 4 },
        1200: { slidesPerView: 5 }
      }"
      :space-between="20"
      :autoplay="{ delay: 2500, disableOnInteraction: false }"
      scrollbar
      class="px-3 category-swiper"
    >
      <SwiperSlide
        v-for="(category, index) in coloredCategories"
        :key="index"
        class="category-slide"
      >
        <div
          class="category-box d-flex flex-column justify-content-between text-center rounded-4"
          :style="{ backgroundColor: category.bgColor }"
        >
          <div>
            <router-link
              :to="`/sub-category/${category.tolc_seo_title}`"
              class="text-decoration-none"
              :style="{ color: category.textColor }"
              title="Go to category"
            >
              <h5 class="fw-semibold mb-1">{{ category.tolc_name }}</h5>
            </router-link>
            <p class="small fw-semibold mb-3" :style="{ color: category.textColor }">
              {{ category.subcategory_count ?? 0 }} Items
            </p>
          </div>
          <router-link :to="`/sub-category/${category.tolc_seo_title}`" title="Go to category">
            <img
              :src="category.tolc_image
                ? `https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/TopCategory/${category.tolc_image}`
                : 'https://via.placeholder.com/300x300?text=No+Image'"
              :alt="category.tolc_name"
              class="img-fluid object-fit-contain"
              style="max-height: 200px"
            />
          </router-link>
        </div>
      </SwiperSlide>

      <div class="swiper-scrollbar mt-3"></div>
    </Swiper>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import { Swiper, SwiperSlide } from 'swiper/vue'
import 'swiper/css'
import 'swiper/css/scrollbar'
import { Autoplay, Scrollbar } from 'swiper/modules'

const props = defineProps({
  SpecialCateList: {
    type: Array,
    required: true,
  },
})

const bgColors = ['#e8f3d8', '#fef6d8', '#eef4e6', '#e8f3d8', '#fef6d8', '#eef4e6']
const textColors = ['#5DA213', '#9a7300', '#3f6f0d', '#5DA213', '#9a7300', '#3f6f0d']

const coloredCategories = computed(() =>
  props.SpecialCateList.map((cat, i) => ({
    ...cat,
    bgColor: cat.bgColor || bgColors[i % bgColors.length],
    textColor: cat.textColor || textColors[i % textColors.length],
  }))
)
</script>

<style scoped>
h5 {
  font-size: 1rem !important;
}

.category-swiper {
  height: 320px;
}

.category-slide {
  height: 100%;
  display: flex;
}

.category-box {
  aspect-ratio: 3 / 4;
  width: 100%;
  height: 100%;
  overflow: hidden;
  padding: 1.5rem;
  transition: transform 0.3s ease;
}
.category-box:hover {
  transform: translateY(-4px);
}

.swiper-scrollbar {
  background: #f2f4f6;
  border-radius: 3px;
  height: 3px;
}
.swiper-scrollbar-drag {
  background: #0a0f1c;
  border-radius: 3px;
}

@media (min-width: 992px) {
  .category-section {
    padding: 7rem !important;
  }
}
</style>
