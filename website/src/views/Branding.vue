<script setup>
import { ref, onMounted } from 'vue'
import apiClient from '@/axios'

const blogs = ref([])
const selectedBlog = ref(null)
const loading = ref(false)
const loadingDetail = ref(false)
const error = ref(null)
const pageLoading = ref(true)

/* ✅ IMAGE PATH */
const IMAGE_BASE =
  'https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/Blog/blog_thum_image/'

/* ---------------------------
   FETCH BLOGS
--------------------------- */
const fetchBlogs = async () => {
  loading.value = true
  pageLoading.value = true

  try {
    const { data } = await apiClient.get('/branding')
    blogs.value = data || []
  } catch (err) {
    console.error(err)
    error.value = 'Failed to load blogs'
  } finally {
    loading.value = false

    // small delay for smooth UX
    setTimeout(() => {
      pageLoading.value = false
    }, 500)
  }
}

onMounted(fetchBlogs)

/* ---------------------------
   OPEN BLOG
--------------------------- */
const openBlog = async (blog) => {
  if (!blog?.id) return

  loadingDetail.value = true

  try {
    const { data } = await apiClient.get(`/branding/${blog.id}`)
    selectedBlog.value = data
    window.scrollTo({ top: 0, behavior: 'smooth' })
  } catch (err) {
    console.error(err)
    alert('Failed to load blog')
  } finally {
    loadingDetail.value = false
  }
}

/* ---------------------------
   BACK
--------------------------- */
const backToList = () => {
  selectedBlog.value = null
}
</script>

<template>
  <div class="container my-4">

    <!-- 🔥 FULL PAGE LOADER -->
    <transition name="fade">
      <div v-if="pageLoading" class="page-loader">
        <div class="loader-card">
          <div class="loader-image">
            <!-- <img src="@/assets/Chunk.svg" alt="Loading..." /> -->
          </div>
          <div class="loader-text">Branding Solutions...</div>
        </div>
      </div>
    </transition>

    <!-- 🏷️ PAGE TITLE -->
    <h1 class="page-title">Branding Solutions</h1>

    <!-- ERROR -->
    <div v-if="error" class="alert alert-danger">
      {{ error }}
    </div>

    <!-- 🟦 GRID -->
    <div v-if="!selectedBlog && !pageLoading" class="blog-grid">

      <div
        v-for="blog in blogs"
        :key="blog.id"
        class="blog-card"
        @click="openBlog(blog)"
      >
        <img :src="IMAGE_BASE + blog.blog_thum_image" alt="" />

        <p class="blog-title">
          {{ blog.blog_heading }}
        </p>
      </div>

    </div>

    <!-- 🟩 DETAIL -->
    <div v-if="selectedBlog" class="blog-detail">

    <button class="back-btn" @click="backToList">
        <span class="arrow">←</span>
        <span>Back to Branding</span>
    </button>

      <div v-if="loadingDetail" class="text-center py-4">
        <div class="spinner-border"></div>
      </div>

      <div v-else>
        <!-- <h1>{{ selectedBlog.blog_heading }}</h1> -->

        <div
          class="blog-html"
          v-html="selectedBlog.blog_content"
        ></div>
      </div>

    </div>

  </div>
</template>

<style scoped>

/* 🔷 PAGE TITLE */
.page-title {
  text-align: left;
  font-weight: 700;
  margin-bottom: 30px;
  color: var(--theme-color) !important;;
}

/* 🔷 GRID */
.blog-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 24px;
}

/* 🔷 CARD */
.blog-card {
  background: #fff;
  border-radius: 16px;
  padding: 20px;
  text-align: center;
  cursor: pointer;
  transition: 0.3s;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.blog-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* IMAGE */
.blog-card img {
  width: 100%;
  height: 120px;
  object-fit: contain;
  margin-bottom: 12px;
}

/* TITLE */
.blog-title {
  font-weight: 500;
  font-size: 15px;
  color: #222;
}

/* 🟩 DETAIL */
.blog-detail {
  max-width: 900px;
  margin: auto;
}

/* HTML */
.blog-html {
  margin-top: 20px;
  line-height: 1.8;
}

/* BACK BUTTON */
/* 🔥 MODERN BACK BUTTON */
.back-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;

  /* padding: 10px 18px; */
  border: none;
  border-radius: 999px;

  background: transparent;
  color: #000;

  font-weight: 600;
  font-size: 14px;

  cursor: pointer;
  transition: all 0.3s ease;

  /* box-shadow: 0 6px 18px rgba(98, 197, 198, 0.35); */
}

/* ICON */
.back-btn .arrow {
  transition: transform 0.3s ease;
}

/* HOVER */
.back-btn:hover {
  transform: translateY(-2px);
  color: var(--theme-color) !important;;
  /* box-shadow: 0 10px 24px rgba(98, 197, 198, 0.45); */
}

/* ARROW ANIMATION */
.back-btn:hover .arrow {
  transform: translateX(-4px);
}

/* CLICK EFFECT */
.back-btn:active {
  transform: scale(0.96);
}

/* 🔥 FULL PAGE LOADER */
.page-loader {
  position: fixed;
  inset: 0;
  z-index: 2100;
  display: flex;
  align-items: center;
  justify-content: center;
  background:
    radial-gradient(120% 120% at 50% -10%, #e7f5ee 0%, #f7fbf9 40%, #ffffff 70%),
    linear-gradient(180deg, rgba(25,135,84,.03), rgba(25,135,84,.06));
}

.loader-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

    background: rgba(255, 255, 255, 0.92);
    border: 1px solid rgba(25,135,84,.18);
    border-radius: 1.25rem;
    padding: 2rem 2.25rem;
    text-align: center;
}

/* Loader image */
.loader-image {
    width: 80px;
    height: 80px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 1rem;
    animation: pulse 1.5s ease-in-out infinite;
    background-color: var(--theme-color);

    -webkit-mask: url('@/assets/Chunk.svg') center / contain no-repeat;
    mask: url('@/assets/Chunk.svg') center / contain no-repeat;
}

.loader-image img {
    display: block;       /* Removes inline spacing */
    width: 100%;
    height: 100%;
    object-fit: contain;
}

@keyframes pulse {
  0%, 100% { transform: scale(1); opacity: 1; }
  50% { transform: scale(1.1); opacity: 0.8; }
}

.loader-text {
  font-weight: 700;
  color: var(--theme-color) !important;;
  letter-spacing: .3px;
}

/* FADE */
.fade-enter-active, .fade-leave-active {
  transition: opacity .2s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

/* 📱 RESPONSIVE */
@media (max-width: 1200px) {
  .blog-grid {
    grid-template-columns: repeat(3, 1fr);
  }
}

@media (max-width: 768px) {
  .blog-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 480px) {
  .blog-grid {
    grid-template-columns: 1fr;
  }
}

div {
  border: 0 !important;
}
</style>