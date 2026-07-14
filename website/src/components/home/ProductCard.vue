<template>
  <div class="product-card">
    <router-link :to="'/sub-category/' + product.slug" class="product-link">
      <div class="product-img-wrapper">
        <div class="product-img">
          <img
            :src="getProductImage(product.image)"
            :alt="product.name"
            class="product-image"
            loading="lazy"
            decoding="async"
            @error="handleImageError"
          />
        </div>
      </div>

      <div class="product-name-wrapper">
        <h6 class="product-title">{{ product.name }}</h6>
      </div>
    </router-link>
  </div>
</template>

<script setup>
const fallbackImage = '/images/noimage.jpg'

defineProps({
  product: {
    type: Object,
    required: true
  },
  mobile: Boolean
})

function getProductImage(path) {
  return path && path !== '' ? path : fallbackImage
}

function handleImageError(event) {
  event.target.src = fallbackImage
}
</script>

<style scoped>
.product-card {
  text-align: center;
  animation: cardReveal 0.55s ease both;
  animation-delay: var(--reveal-delay, 0ms);
}

.product-link {
  text-decoration: none;
  display: block;
  color: inherit;
}

.product-img-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
}

.product-img {
  width: 100%;
  aspect-ratio: 1 / 1;
  overflow: hidden;
  border-radius: var(--radius-md, 14px);
  background: linear-gradient(160deg, #f0f6e8 0%, #e4eed8 100%);
  transition: transform 0.35s ease, box-shadow 0.35s ease;
}

.product-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.45s ease;
}

.product-link:hover .product-img {
  transform: translateY(-4px);
  box-shadow: var(--shadow-soft, 0 18px 40px rgba(0, 21, 55, 0.06));
}

.product-link:hover .product-image {
  transform: scale(1.04);
}

.product-name-wrapper {
  margin-top: 1rem;
}

.product-title {
  font-family: var(--heading-font-family, "Montserrat", sans-serif);
  color: var(--site-font-color) !important;
  font-weight: 700;
  font-size: 0.98rem;
  margin: 0;
  line-height: 1.35;
  letter-spacing: -0.02em;
}

@media (max-width: 768px) {
  .product-title {
    font-size: 0.95rem;
  }
}

@keyframes cardReveal {
  from {
    opacity: 0;
    transform: translateY(12px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
