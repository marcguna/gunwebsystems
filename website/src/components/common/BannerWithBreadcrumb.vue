<script setup>
defineProps({
  title: String,
  breadcrumbs: Array,
  backgroundImage: String
})

import banner from '@/assets/banners/breadcrumbs.png'
</script>

<template>
  <section
    class="banner-wrapper text-white d-flex flex-column justify-content-center"
    :style="{ backgroundImage: `url(${banner})` }"
  >
    <div class="container text-center">
      <h1 class="banner-title mb-3">{{ title }}</h1>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center m-0">
          <li
            v-for="(crumb, index) in breadcrumbs"
            :key="index"
            class="breadcrumb-item"
            :class="{ active: index === breadcrumbs.length - 1 }"
          >
            <template v-if="index !== breadcrumbs.length - 1">
              <a :href="crumb.link" class="text-white-50 text-decoration-none small">
                {{ crumb.label }}
              </a>
            </template>
            <template v-else>
              <span class="text-white small">{{ crumb.label }}</span>
            </template>
          </li>
        </ol>
      </nav>
    </div>
  </section>
</template>



<style scoped>
.banner-wrapper {
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  padding: 2rem 0;
  position: relative;
  text-shadow: 0 1px 3px rgba(0, 0, 0, 0.6);
}

.banner-wrapper::before {
  content: '';
  position: absolute;
  inset: 0;
  /* background: rgb(152, 195, 20); */
  z-index: 1;
}

.container {
  position: relative;
  z-index: 2;
}

.banner-title {
  font-size: 2.5rem;
  font-weight: 700;
}

.breadcrumb {
  background: transparent;
  padding: 0;
  margin: 0;
}

.breadcrumb-item + .breadcrumb-item::before {
  color: #ffffff99;
}

.breadcrumb-item.active {
  color: #fff;
}
</style>
