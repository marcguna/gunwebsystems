<template>
  <section class="reviews">
    <h2 class="reviews-heading">Hear From Our Clients</h2>

    <div
      class="slider-viewport"
      @mouseenter="stopAutoPlay"
      @mouseleave="startAutoPlay"
      @touchstart.passive="onTouchStart"
      @touchmove.passive="onTouchMove"
      @touchend.passive="onTouchEnd"
    >
      <div
        class="slides"
        :style="slidesStyle"
        @transitionend="handleTransitionEnd"
      >
        <article
          v-for="(r, i) in extendedReviews"
          :key="i"
          class="review-card"
          :class="{ active: isActive(i) }"
        >
          <div class="review-inner">
            <div class="avatar-wrapper">
              <img :src="r.avatar" class="avatar" />
            </div>
            <p class="testimonial">{{ r.text }}</p>
            <span class="reviewer">{{ r.name }}</span>
          </div>
        </article>
      </div>
    </div>
  </section>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from "vue";

/* ---------- IMAGE IMPORT (IMPORTANT) ---------- */
import jessica from "@/assets/reviews/jessica.png";
import andrew from "@/assets/reviews/andrew.png";
import jacob from "@/assets/reviews/jacob.png";
import cassandra from "@/assets/reviews/cassandra.png";
import kate from "@/assets/reviews/kate.png";
import michelle from "@/assets/reviews/michelle.png";

/* ---------- DATA ---------- */
const reviews = [
  { id: 1, name: "Jessica", avatar: jessica, text: "I had a great experience working with Promowebsites Demo 2. Their team were incredibly responsive, replying promptly and keeping the process moving smoothly. They brought a lot of creative and helpful ideas to the table, really taking the time to understand my vision and turn it into something even better than I expected." },
  { id: 2, name: "Andrew", avatar: andrew, text: "Most recently we had a custom-made nurse’s pouch made for our customers. Promowebsites Demo 2 provided advice and managed the entire process through to a timely delivery. When your time is valuable, this type of support makes a real difference." },
  { id: 3, name: "Jacob", avatar: jacob, text: "Promowebsites Demo 2 were a dream to work with. Their team brought our brand to life. Our custom travel packs are excellent quality, look amazing and will be great to travel with too." },
  { id: 4, name: "Cassandra", avatar: cassandra, text: "Promowebsites Demo 2 has been a fantastic supplier for our uniforms and promotional merchandise for over 20 years, consistently delivering high-quality products that represent our brand beautifully. Their team is friendly, reliable, and easy to work with, making every order a smooth and positive experience." },
  { id: 5, name: "Kate", avatar: kate, text: "The team at Designers Gifts have been a trusted partner for our school for over ten years, providing excellent quality merchandise and outstanding, dependable service every time." },
  { id: 6, name: "Michelle", avatar: michelle, text: "What we really appreciate is their willingness to go the extra mile to source unique, event-specific items that add something special to our client experience. They just get it when it comes to the demands of the events industry. We highly recommend Promowebsites Demo 2 to anyone looking for a reliable, quality merchandise partner!" }
];

/* ---------- RESPONSIVE ---------- */
const isMobile = ref(false);
function checkScreen() {
  isMobile.value = window.innerWidth < 880;
}

/* ---------- EXTENDED (CLONES) ---------- */
const extendedReviews = computed(() => [
  reviews[reviews.length - 2],
  reviews[reviews.length - 1],
  ...reviews,
  reviews[0],
  reviews[1],
]);

/* ---------- INDEX ---------- */
const currentIndex = ref(2); // 🔥 start in center
const isTransitioning = ref(true);

/* ---------- SLIDE WIDTH ---------- */
const slideWidth = computed(() => (isMobile.value ? 100 : 100 / 3));

/* ---------- STYLE ---------- */
const slidesStyle = computed(() => ({
  transform: `translateX(-${currentIndex.value * slideWidth.value}%)`,
  transition: isTransitioning.value
    ? "transform 700ms cubic-bezier(0.22, 1, 0.36, 1)"
    : "none",
}));

/* ---------- ACTIVE CENTER FIX ---------- */
function isActive(i) {
  return i === currentIndex.value + (isMobile.value ? 0 : 1);
}

/* ---------- NAV ---------- */
function next() {
  currentIndex.value++;
}
function prev() {
  currentIndex.value--;
}

/* ---------- PERFECT INFINITE LOOP ---------- */
function handleTransitionEnd() {
  const total = reviews.length;

  if (currentIndex.value >= total + 3) {
    isTransitioning.value = false;
    currentIndex.value = 3;
  }

  if (currentIndex.value <= 1) {
    isTransitioning.value = false;
    currentIndex.value = total + 1;
  }

  requestAnimationFrame(() => {
    isTransitioning.value = true;
  });
}

/* ---------- AUTOPLAY ---------- */
let timer;
function startAutoPlay() {
  stopAutoPlay();
  timer = setInterval(next, 2500);
}
function stopAutoPlay() {
  clearInterval(timer);
}

/* ---------- TOUCH ---------- */
const startX = ref(0);
const moveX = ref(0);

function onTouchStart(e) {
  stopAutoPlay();
  startX.value = e.touches[0].clientX;
}
function onTouchMove(e) {
  moveX.value = e.touches[0].clientX;
}
function onTouchEnd() {
  const diff = moveX.value - startX.value;
  if (diff > 50) prev();
  if (diff < -50) next();
  startAutoPlay();
}

/* ---------- LIFECYCLE ---------- */
onMounted(() => {
  checkScreen();
  window.addEventListener("resize", checkScreen);
  startAutoPlay();
});

onBeforeUnmount(() => {
  stopAutoPlay();
  window.removeEventListener("resize", checkScreen);
});
</script>

<style scoped>
/* ===== SECTION ===== */
.reviews {
  padding: 60px 20px;
  background: #fff;
}

.reviews-heading {
  text-align: center;
  color: var(--site-font-color) !important;;
  font-size: 2rem;
  margin-bottom: 50px;
}

/* ===== SLIDER ===== */
.slider-viewport {
  overflow: hidden;
  width: 100%;
}

.slides {
  display: flex;
  align-items: stretch; /* 🔥 equal height cards */
}

/* ===== CARD ===== */
.review-card {
  display: flex;
  justify-content: center;
  align-items: stretch;
  transition: transform 0.4s ease, opacity 0.4s ease;
}

/* ===== INNER LAYOUT (FIXES EVERYTHING) ===== */
.review-inner {
  width: 100%;
  max-width: 300px;

  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: space-between; /* 🔥 balanced layout */

  text-align: center;

  min-height: 260px; /* 🔥 prevents cut-off */
  padding: 10px;
}

/* ===== AVATAR WRAPPER (CENTERED) ===== */
.avatar-wrapper {
  width: 80px;
  height: 80px;

  border-radius: 50%;
  background: #fff;
  border: 1px solid #eee;

  display: flex;
  align-items: center;
  justify-content: center;

  margin-bottom: 18px;
  overflow: hidden;
}

/* ===== IMAGE ===== */
.avatar {
  max-width: 65%;
  max-height: 65%;
  object-fit: contain;
}

/* ===== TEXT ===== */
.testimonial {
  flex-grow: 1; /* 🔥 pushes name down */
  display: flex;
  align-items: center;
  justify-content: center;

  font-size: 14px;
  line-height: 1.6;
  color: #333;

  margin-bottom: 12px;
}

/* ===== NAME ===== */
.reviewer {
  margin-top: auto;
  color: var(--site-font-color) !important;;
  font-weight: 600;
  font-size: 16px;
}

/* ===== DESKTOP (3 CARDS) ===== */
@media (min-width: 880px) {
  .review-card {
    flex: 0 0 calc(100% / 3);
    opacity: 0.4;
    transform: scale(0.85);
  }

  .review-card.active {
    opacity: 1;
    transform: scale(1.08);
  }
}

/* ===== MOBILE (1 CARD) ===== */
@media (max-width: 879px) {
  .review-card {
    flex: 0 0 100%;
  }

  .review-card.active {
    transform: scale(1);
    opacity: 1;
  }
}

/* ===== POLISH ===== */
.review-card.active .avatar-wrapper {
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
}

.review-card:not(.active) {
  pointer-events: none; /* optional UX improvement */
}
</style>