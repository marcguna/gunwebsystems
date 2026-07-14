<template>
  <section class="hot-products-section bg-gray">
    <div class="text-center mb-5">
      <h6 class="text-dark fw-semibold hot-products-heading">
        Browse our featured new releases
      </h6>
    </div>

    <Swiper
      :modules="[Navigation, Autoplay]"
      :slides-per-view="1.3"
      :space-between="20"
      :autoplay="{ delay: 3000, disableOnInteraction: false }"
      :breakpoints="{
        576: { slidesPerView: 2 },
        768: { slidesPerView: 3 },
        992: { slidesPerView: 4 },
        1200: { slidesPerView: 4 }
      }"
      navigation
      class="hot-products-swiper px-3"
    >
      <SwiperSlide
        v-for="(product, index) in products"
        :key="index"
        class="hot-product-slide"
      >
        <div class="product-wrapper text-center">
          <div class="product-card position-relative">
            <router-link :to="`/product-detail/${product.prod_seo_title}`" class="d-block">
              <img
                :src="resolveProductImage(product.prod_image1, product.prod_supplier_code).fallback"
                :alt="product.product_name"
                class="img-fluid product-img"
                @error="event.target.src = resolveProductImage(product.prod_image1, product.prod_supplier_code).local"
              />
            </router-link>
          </div>

          <div class="product-name-container mt-3">
            <router-link :to="`/product-detail/${product.prod_seo_title}`"
              class="d-block fw-semibold text-white text-decoration-none name-hover"
            >
              {{ product.product_name }}
            </router-link>
          </div>

          <!-- <router-link :to="`/product-detail/${product.prod_seo_title}`"
            class="btn btn-sm btn-success mt-2 px-4 py-2 fw-semibold rounded-pill"
          >
            Enquiry Basket
          </router-link> -->
        </div>
      </SwiperSlide>

      <!-- Swiper navigation with custom icons -->
      <template #navigation-prev>
        <div class="swiper-button-prev custom-nav"></div>
      </template>
      <template #navigation-next>
        <div class="swiper-button-next custom-nav"></div>
      </template>
    </Swiper>
  </section>
</template>

<style scoped>
.hot-products-section {
  padding: 2rem;
}
@media (min-width: 992px) {
  .hot-products-section {
    padding: 4rem;
  }

  .hot-products-heading {
    font-size: 24px; /* 2x increase */
  }
}

.bg-gray{
  background-color: #c8c8cc !important;
}

/* Heading style */
.hot-products-heading {
  font-size: 2rem; /* 2x increase */
  position: relative;
  display: inline-block;
}
.hot-products-heading::after {
  content: '';
  display: block;
  width: 50%;
  height: 3px;
  background-color: var(--site-font-color) !important;;
  margin: 0.5rem auto 0;
  border-radius: 2px;
}

.mb-5 {
  font-size: 18px;
  font-weight: 400;
}

/* Product layout */
.product-wrapper {
  display: flex;
  flex-direction: column;
  align-items: center;
}

/* Product name box */
.product-name-container {
  font-size: 1rem;
  background: var(--site-font-color) !important;
  color: #fff;
  padding: 5px;
  min-height: 35px !important;
  text-align: center;
  display: block;
  text-decoration: none;
  width: 85%;
}

/* Fix button alignment */
.product-name-container a {
  color: #fff; /* ensure link text is white */
  text-decoration: none;
}

.name-hover:hover {
  text-decoration: none;
  color: #000 !important;
}

.product-card {
  aspect-ratio: 1/1;
  background-color: #fff;
  padding: 0.5rem;
  border-radius: 1rem;
  position: relative;
  overflow: hidden;
  transition: transform 0.3s ease;
  width: 100%;
}
.product-card:hover {
  transform: translateY(-4px);
}
.product-img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  border-radius: 0.5rem;
}

/* Custom Swiper navigation with your icons */
.custom-nav {
  background-color: transparent;
  border: none;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
}

.swiper-button-prev.custom-nav {
  left: -16px;
  background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='black' viewBox='0 0 8 8'%3E%3Cpath d='M5.5 0L4.793 0.707 1.5 4l3.293 3.293L5.5 8 0 4z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: center;
}
.swiper-button-next.custom-nav {
  right: -16px;
  background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='black' viewBox='0 0 8 8'%3E%3Cpath d='M2.5 0L3.207 0.707 6.5 4 3.207 7.293 2.5 8 8 4z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: center;
}

.swiper-button-prev.custom-nav, .swiper-button-next.custom-nav{
  top: var(--swiper-navigation-top-offset, 35%) !important
}

/* Hover effect */
.custom-nav:hover {
  transform: scale(1.2);
}
</style>

<script setup>
import { Swiper, SwiperSlide } from 'swiper/vue'
import { Navigation, Autoplay } from 'swiper/modules'
import 'swiper/css'
import 'swiper/css/navigation'

defineProps({
  products: {
    type: Array,
    default: () => []
  }
})

// Helper to get image path
function resolveProductImage(prod_image1, supplier_code) {
  if (!prod_image1) return '/assets/placeholder.jpg'

  const localUrl = `https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/${prod_image1}`
  const fallbackParts = prod_image1.split('/')
  const fallbackImage = `https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/${supplier_code}/${fallbackParts[3] || ''}`

  return {
    local: localUrl,
    fallback: fallbackImage
  }
}
</script>
