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

  try {
    return html.replace(/<table[\s\S]*?<\/table>/gi, (table) => {

      // Find first row
      const firstRow = table.match(/<tr[^>]*>([\s\S]*?)<\/tr>/i)

      if (!firstRow) {
        return table
      }

      // Count columns
      const firstRowCells =
        firstRow[1].match(/<t[dh][^>]*>[\s\S]*?<\/t[dh]>/gi) || []

      // ✅ Only convert 2-column tables
      if (firstRowCells.length === 2) {

        const rows = [...table.matchAll(/<tr[^>]*>([\s\S]*?)<\/tr>/gi)]

        let output = ''

        rows.forEach(row => {

          const cells = [
            ...row[1].matchAll(/<td[^>]*>([\s\S]*?)<\/td>/gi)
          ]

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
      }

      // ✅ 3,4,5,6 column tables remain unchanged
      return table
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

/* =========================================
   CATALOG GRID
========================================= */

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
  /* border-radius: 16px; */
}

.catalog-card img {
  width: 100%;
  /* border-radius: 16px; */
}

/* =========================================
   ABOUT SECTIONS
========================================= */

.about-section {
  display: grid;
  grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
  gap: 60px;
  align-items: center;
  margin: 80px 0;
}

.about-content {
  min-width: 0;
  max-width: 550px;
}

.about-image {
  min-width: 0;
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
  /* border-radius: 31px; */
}

/* =========================================
   CMS TABLES
========================================= */

.cms-content table {
  width: 100% !important;
  max-width: 100% !important;
  border-collapse: collapse;
  border: none !important;
  margin: 30px 0;
}

.cms-content table td,
.cms-content table th {
  border: none !important;
  padding: 12px;
  vertical-align: top;
}

.cms-content table img {
  width: 100%;
  height: auto;
  display: block;
}

.cms-content table h2 {
  display: block;
  text-align: center;
}

.cms-content table p {
  margin-bottom: 10px;
}

.cms-content table ul {
  padding-left: 20px;
}

/* =========================================
   DESKTOP
========================================= */

@media (min-width: 992px) {

  .cms-content table {
    display: table;
  }

  .cms-content table tr {
    display: table-row;
  }

  .cms-content table td {
    width: auto;
  }

}

/* =========================================
   TABLET
========================================= */

@media (max-width: 991px) {

  .about-section {
    display: flex;
    flex-direction: column;
    gap: 30px;
    margin: 50px 0;
  }

  .about-content,
  .about-image {
    width: 100%;
    max-width: 100%;
  }

  .cms-content table,
  .cms-content tbody {
    display: block;
    width: 100%;
  }

  .cms-content table tr {
    display: block;
    width: 100%;
    margin-bottom: 20px;
  }

  .cms-content table td {
    width: 100%;
    display: block;
    box-sizing: border-box;
  }

}

/* =========================================
   MOBILE
========================================= */

@media (max-width: 768px) {

  .common-page-content {
    padding-left: 15px;
    padding-right: 15px;
  }

  .about-section {
    display: flex;
    flex-direction: column;
    gap: 25px;
    margin: 40px 0;
  }

  .about-content {
    width: 100%;
    max-width: 100%;
  }

  .about-image {
    width: 100%;
  }

  .about-image img {
    width: 100%;
    max-width: 100%;
    height: auto;
    /* border-radius: 20px; */
  }

  .about-content h1,
  .about-content h2,
  .about-content h3 {
    font-size: 1.5rem !important;
    line-height: 1.3;
  }

  .about-content p,
  .about-content li {
    font-size: 16px;
    line-height: 1.8;
  }

  .cms-content h2,
  .cms-content h3 {
    display: inline-block;
    max-width: 100%;
    font-size: 22px !important;
    padding: 12px 18px;
    line-height: 1.4;
  }

  .cms-content table,
  .cms-content tbody,
  .cms-content tr,
  .cms-content td {
    width: 100% !important;
    display: block;
  }

  .cms-content img {
    max-width: 100% !important;
    height: auto !important;
  }

  .cms-content p a {
    width: 100%;
    text-align: center;
    justify-content: center;
  }

}

/* =========================================
   SMALL MOBILE
========================================= */

@media (max-width: 576px) {

  .cms-content h2,
  .cms-content h3 {
    font-size: 20px !important;
  }

  .cms-content p,
  .cms-content li {
    font-size: 15px;
  }

}

/* =========================================
   CMS HEADINGS
========================================= */

.cms-content h1 {
  font-size: 1.4rem !important;
  font-weight: 700 !important;
  color: var(--theme-color) !important;
}

.cms-content h2,
.cms-content h3 {
  position: relative;
  display: inline-block;
  color: #fff;
  padding: 15px 25px;
  overflow: hidden;
  animation: revealText 0.1s ease forwards;
  animation-delay: 1s;
  margin-bottom: 20px;
}

.cms-content h2::before,
.cms-content h3::before {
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

/* =========================================
   CMS BUTTONS
========================================= */

.cms-content p a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  background: var(--theme-color) !important;;
  color: #fff;
  text-decoration: none;
  padding: 14px 28px;
  /* border-radius: 4px; */
  font-size: 16px;
  font-weight: 600;
  transition: 0.3s ease;
  border: 1px solid #ddd;
}

.cms-content p a:hover {
  background: var(--theme-color) !important;;
  color: #fff;
  border-color: var(--theme-color) !important;;
}
</style>