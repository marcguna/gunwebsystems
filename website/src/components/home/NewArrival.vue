<template>
  <section class="explore-section home-section">
    <div class="home-section__inner text-center">
      <p class="home-section__eyebrow">Catalogue</p>
      <h2 class="home-section__title">Explore Products</h2>
      <p class="home-section__lede">
        Showcase your brand with tailored promotional products for work, events, and everyday use.
      </p>

      <!-- Desktop Grid -->
      <div class="product-grid d-none d-md-grid">
        <ProductCard
          v-for="(product, index) in topCateList"
          :key="'desktop-' + index"
          :product="prepareProduct(product)"
          :style="{ '--reveal-delay': `${index * 40}ms` }"
        />
      </div>

      <!-- Mobile List -->
      <div class="mobile-grid d-md-none">
        <ProductCard
          v-for="(product, index) in topCateList"
          :key="'mobile-' + index"
          :product="prepareProduct(product)"
          mobile
        />
      </div>

      <div class="cta-wrap">
        <router-link to="/products" class="view-all-link">
          View all products
        </router-link>
      </div>
    </div>
  </section>
</template>

<script setup>
import ProductCard from './ProductCard.vue'

defineProps({
  topCateList: {
    type: Array,
    default: () => []
  }
})

function prepareProduct(item) {
  return {
    name: item.tolc_name,
    slug: item.tolc_seo_title,
    image: item.tolc_image
      ? `https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/TopCategory/${item.tolc_image}`
      : `https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/${item.suco_image}`,
    price: item.price || ''
  }
}
</script>

<style scoped>
.explore-section {
  background:
    radial-gradient(ellipse 80% 50% at 50% 0%, rgba(93, 162, 19, 0.08), transparent 60%),
    #ffffff;
}

.product-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 2rem 1.5rem;
  text-align: left;
}

.mobile-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1.5rem 1rem;
}

.cta-wrap {
  margin-top: 3rem;
}

.view-all-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 48px;
  padding: 0.75rem 1.85rem;
  border-radius: 999px;
  background: var(--button-color);
  color: #fff;
  font-family: var(--site-font-family);
  font-size: 0.95rem;
  font-weight: 600;
  letter-spacing: -0.01em;
  text-decoration: none;
  transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
  box-shadow: 0 10px 24px rgba(93, 162, 19, 0.22);
}

.view-all-link:hover {
  color: #2E2E2E;
  transform: translateY(-2px);
  background: var(--accent-color, #FEBF01);
  box-shadow: 0 14px 28px rgba(254, 191, 1, 0.28);
}

@media (max-width: 1100px) {
  .product-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }
}

@media (max-width: 900px) {
  .product-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}

@media (max-width: 576px) {
  .mobile-grid {
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem 0.85rem;
  }
}
</style>
