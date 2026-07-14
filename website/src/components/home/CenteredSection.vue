<template>
  <section
    class="centered-section d-flex flex-column align-items-center justify-content-center text-center text-white"
    :style="{ backgroundImage: `url(${bannerImage})` }"
  >
    <div class="overlay"></div>
    <div class="content position-relative">
      <h2 class="fw-bold display-5 mb-3">{{ Content.cont_block_name }}</h2>
      <p class="mb-4 fs-5">
        {{ plainTextContent }}
      </p>
      <!-- <button class="btn btn-light px-4 py-2 fw-semibold rounded-pill">Shop Now</button> -->
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import BannerImage from '@/assets/banners/center-banner.jpg'

const props = defineProps({
  Content: {
    type: Object,
    default: () => ({
      cont_block_name: '',
      cont_content_area: ''
    })
  }
})

const bannerImage = BannerImage

function stripHtmlTags(html) {
  const div = document.createElement('div')
  div.innerHTML = html
  return div.textContent || div.innerText || ''
}

const plainTextContent = computed(() => stripHtmlTags(props.Content.cont_content_area))
</script>

<style scoped>
.centered-section {
  position: relative;
  width: 100%;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  color: white;
  min-height: 400px;
  padding: 4rem 1rem;
}

@media (min-width: 992px) {
  .centered-section {
    padding: 7rem;
  }
}

.overlay {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.5); /* Dark overlay for text readability */
  z-index: 1;
}

.content {
  z-index: 2;
}

.btn-light:hover {
  background-color: #198754; /* Light background on hover */
  border:1px solid #fff; /* Green border on hover */
  color: #fff; /* Dark text on hover */
}
</style>
