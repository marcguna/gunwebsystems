<template>
  <section class="contact-section home-section">
    <div class="home-section__inner contact-wrapper">
      <div class="details">
        <p class="home-section__eyebrow">About</p>
        <h2 class="home-section__title">{{ Content.cont_block_name }}</h2>
        <div class="line cms-content" v-html="Content.cont_content_area"></div>
      </div>
    </div>
  </section>
</template>

<script setup>
defineProps({
  Content: {
    type: Object,
    default: () => ({
      cont_block_name: '',
      cont_content_area: ''
    })
  }
})
</script>

<style scoped>
.contact-section {
  background: var(--soft-bg, #f5f7fa);
  text-align: center;
}

.contact-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
}

.details {
  max-width: 46rem;
  margin: 0 auto;
}

.home-section__title {
  margin-bottom: 1.25rem;
}

.line {
  font-size: 1.05rem;
  line-height: 1.75;
  color: var(--muted-font-color, #5c6778);
  font-weight: 400;
  text-align: center;
}

.line :deep(p) {
  margin-bottom: 1rem;
}

.line :deep(a) {
  color: var(--theme-color);
  text-decoration: none;
  font-weight: 600;
}

.line :deep(a:hover) {
  text-decoration: underline;
}

@media (max-width: 768px) {
  .details {
    max-width: 100%;
  }
}
</style>
