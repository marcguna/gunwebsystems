<template>
  <section>
    <!-- Loading -->
    <div v-if="loading" class="text-center py-5">
      <div class="spinner-border"></div>
    </div>

    <!-- Error -->
    <div v-else-if="error" class="alert alert-danger">
      {{ error }}
    </div>

    <!-- No data -->
    <div v-else-if="!pageData">
      <p>No content found.</p>
    </div>

    <!-- Content -->
    <div v-else class="common-page-content">

      <!-- SEO -->
      <h1 v-if="pageData.webp_h1_tag" class="visually-hidden">
        {{ pageData.webp_h1_tag }}
      </h1>

      <h2 v-if="pageData.webp_h2_tag" class="visually-hidden">
        {{ pageData.webp_h2_tag }}
      </h2>

      <!-- ✅ FINAL RENDER -->
      <div class="cms-content" :class="{ 'about-page': isAboutPage }" v-html="parsedContent"></div>

    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()

const isAboutPage = computed(() => route.path === '/about-us')

const props = defineProps({
  title: String,
  loading: Boolean,
  error: String,
  pageData: Object
})

const parsedContent = computed(() => {
  const html = props.pageData?.webp_content || ''

  // if (!html) return ''

  // if (!isAboutPage.value) {
  //   return html
  // }

  try {
    return html.replace(/<table[\s\S]*?<\/table>/gi, (table) => {

      const rows = [...table.matchAll(/<tr[^>]*>([\s\S]*?)<\/tr>/gi)]

      let output = ''

      rows.forEach(row => {

        const cells = [...row[1].matchAll(/<td[^>]*>([\s\S]*?)<\/td>/gi)]

        if (cells.length < 2) return

        output += `
          <div class="about-section">
            <div class="about-content">
              ${cells[0][1]}
            </div>

            <div class="about-image">
              ${cells[1][1]}
            </div>
          </div>
        `
      })

      return output
    })

  } catch (e) {
    console.error(e)
    return html
  }
})
</script>

<style>
.common-page-content {
  line-height: 1.7;
}

/* SEO hidden */
.visually-hidden {
  position: absolute;
  width: 1px;
  height: 1px;
  overflow: hidden;
}

/* 🔥 GRID */
.catalog-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
  margin: 30px 0;
}

.catalog-card {
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 16px;
}

/* IMAGE */
.catalog-card img {
  width: 100%;
  border-radius: 16px;
}

/* Only for about page */
.about-section {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 60px;
  align-items: center;
  margin: 80px 0;
}

.about-content {
  max-width: 550px;
}

.about-content h1,
.about-content h2,
.about-content h3 {
  font-size: 3rem;
  font-weight: 700;
  margin-bottom: 20px;
}

.about-content p {
  font-size: 1.1rem;
  line-height: 1.8;
  margin-bottom: 20px;
}

.about-image img {
  width: 100%;
  height: auto;
  display: block;
}

/* Mobile */
@media (max-width: 991px) {
  .about-section {
    grid-template-columns: 1fr;
    gap: 30px;
    margin: 50px 0;
  }

  /* .about-image {
    order: -1;
  } */

  .about-content h1,
  .about-content h2,
  .about-content h3 {
    font-size: 2rem;
  }
}

@media (max-width: 576px) {
  .catalog-grid {
    grid-template-columns: 1fr;
  }

  img{
    width: 100% !important;
    height: auto !important;
  }
  
  .my-5 {
    margin-top: 4rem !important;
  }
}

/* CMS styling */
.cms-content h1 {
  font-size: 2.5rem !important;
}

.cms-content h2 {
  position: relative;
  display: inline-block;
  color: #FFF;
  padding: 15px 25px;
  overflow: hidden;
  animation: revealText 0.1s ease forwards;
  animation-delay: 1s;
}

.cms-content h2::before {
  content: '';
  position: absolute;
  inset: 0;
  background: var(--theme-color) !important;;
  z-index: -1;
  transform: scaleX(0);
  transform-origin: left;
  animation: slideBg 1s ease forwards;
}

@keyframes slideBg {
  to {
    transform: scaleX(1);
  }
}

@keyframes revealText {
  to {
    color: #fff;
  }
}

.cms-content h3 {
  font-size: 1.4rem !important;
  font-weight: 700 !important;
}
</style>