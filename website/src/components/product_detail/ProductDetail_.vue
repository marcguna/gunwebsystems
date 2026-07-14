<template>
  <div class="container py-4">
    <div class="row gx-5 align-items-start"> <!-- keep columns aligned at top -->
      <!-- LEFT COLUMN: Images -->
      <div class="col-lg-6 mb-4">
        <div class="border p-2">
          <!-- Main Image -->
          <div class="main-image mb-3">
            <img :src="selectedImage" class="img-fluid" />
          </div>

          <!-- Thumbnail Strip -->
          <div
            class="thumb-strip d-flex gap-2"
            ref="thumbContainer"
            @mousedown="startDrag"
            @mousemove="onDrag"
            @mouseup="stopDrag"
            @mouseleave="stopDrag"
            @touchstart="startDrag"
            @touchmove="onDrag"
            @touchend="stopDrag"
          >
            <div
              v-for="(img, i) in images"
              :key="i"
              class="thumb-wrapper"
              :class="{ selected: selectedThumbIndex === i }"
              @click="selectImage(i)"
            >
              <img :src="img" class="thumb-img" />
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT COLUMN: Product Info -->
      <div class="col-lg-6 mb-4">
        <h3 class="mb-2">Kids Action Short Sleeve Polo</h3>
        <p class="mb-2">SKU: 6-P206KS</p>
        <p class="mb-3">From $14.57</p>

        <!-- 1. Color Selection -->
        <!-- <div class="mb-3">
          <label class="form-label">1. Choose Colour:</label>
          <div class="d-flex flex-wrap gap-2 mt-2">
            <button
              v-for="(c, i) in colors"
              :key="i"
              class="color-btn"
              :style="{ backgroundColor: c }"
              :class="{ selected: selectedColor === c }"
              @click="selectedColor = c"
            ></button>
          </div>
        </div> -->

        <!-- 1. Quantity / Price Table -->
        <div class="mb-3 table-responsive">
          <label class="form-label">1. Choose Quantity:</label>
          <table class="table table-bordered text-center">
            <thead>
              <tr>
                <th v-for="(qty, i) in quantities" :key="'chk-' + i">
                  <input 
                    type="checkbox" 
                    :value="qty" 
                    v-model="selectedQty" 
                  />
                </th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td v-for="(qty, i) in quantities" :key="'head-' + i">{{ qty }}</td>
              </tr>
              <tr>
                <td v-for="(price, i) in prices" :key="'price-' + i">${{ price }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- 2. Decoration Options -->
        <div class="mb-3">
          <label class="form-label">2. Choose Decoration:</label>
          <div class="form-check" v-for="(d, i) in decoration" :key="i">
            <input class="form-check-input" type="checkbox" v-model="selectedDecoration" :value="d" />
            <label class="form-check-label">{{ d }}</label>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="mb-4 d-flex gap-3">
          <button class="btn order-btn-sub" @click="showStock = true">Display Stock Count</button>
          <button class="btn order-btn-sub">Spec Sheet</button>
          <button class="btn order-btn-sub">Cat Walk Video</button>
        </div>

        <!-- Stock Count Modal -->
        <div v-if="showStock" class="stock-modal">
          <div class="stock-modal-content">
            <button class="btn-close pull-right" @click="showStock = false"></button>
            <!-- <h5 class="mb-3">Stock Count</h5> -->
            <table class="table table-bordered table-striped text-center">
              <tbody>
                <tr v-for="i in 5" :key="i">
                  <td>Size {{ i }}</td>
                  <td>{{ Math.floor(Math.random() * 100) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Additional Information -->
        <div class="mb-3">
          <label>Additional Information:</label>
          <textarea class="form-control" rows="3" v-model="additionalInfo"></textarea>
        </div>

        <!-- Pricing Summary -->
        <div class="p-3 mb-3 border bg-light">
          <table class="table table-bordered text-center mb-0">
            <thead>
              <tr>
                <th>Unit Price</th>
                <th>Sub Total</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(qty, index) in selectedQty" :key="'summary-' + index">
                <td>${{ prices[quantities.indexOf(qty)] }}</td>
                <td>${{ (qty * prices[quantities.indexOf(qty)]).toFixed(2) }}</td>
              </tr>
              <tr v-if="selectedQty.length > 0" class="fw-bold">
                <td>Grand Total:</td>
                <td>${{ grandTotal.toFixed(2) }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex flex-wrap gap-2">
          <button class="btn order-btn">Calculator</button>
          <button class="btn order-btn">Order Now</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const images = [
  new URL('../../assets/product/1.jpg', import.meta.url).href,
  new URL('../../assets/product/2.jpg', import.meta.url).href,
  new URL('../../assets/product/3.jpg', import.meta.url).href,
  new URL('../../assets/product/4.jpg', import.meta.url).href,
  new URL('../../assets/product/5.jpg', import.meta.url).href,
  new URL('../../assets/product/6.jpg', import.meta.url).href,
  new URL('../../assets/product/7.jpg', import.meta.url).href,
  new URL('../../assets/product/8.jpg', import.meta.url).href,
]

const colors = ['#ff0000', '#00ff00', '#0000ff', '#ffff00', '#000000']
const selectedColor = ref(colors[0])
const selectedImage = ref(images[0])
const selectedThumbIndex = ref(0)

const quantities = [25, 50, 75, 100, 200, 250, 300, 500]
const prices = [10, 20, 30, 40, 60, 70, 85, 100]
// const selectedQty = ref(quantities[0])

const decoration = ['Screen Print - 1 Colour 1 Position', 'Full Colour Print - 1 Position', 'Embroidery up to 5,000 Stitches']
const selectedDecoration = ref([])
const additionalInfo = ref('')

const selectedQty = ref([]) // store multiple quantities now

const grandTotal = computed(() => {
  return selectedQty.value.reduce((sum, qty) => {
    const price = prices[quantities.indexOf(qty)]
    return sum + (qty * price)
  }, 0)
})

const thumbContainer = ref(null)
let isDragging = false
let startX, scrollLeft

const selectImage = (i) => {
  selectedImage.value = images[i]
  selectedThumbIndex.value = i
}

const startDrag = (e) => {
  isDragging = true
  startX = e.type.includes('mouse') ? e.pageX : e.touches[0].pageX
  scrollLeft = thumbContainer.value.scrollLeft
}

const onDrag = (e) => {
  if (!isDragging) return
  e.preventDefault()
  const x = e.type.includes('mouse') ? e.pageX : e.touches[0].pageX
  const walk = (startX - x) * 1.5 // faster scroll
  thumbContainer.value.scrollLeft = scrollLeft + walk
}

const stopDrag = () => {
  isDragging = false
}

const showStock = ref(false)

function setThumbsSwiper(swiper) {
  thumbsSwiper.value = swiper
}
</script>

<style scoped>

.main-image {
  height: 450px; /* slightly bigger main image */
  overflow: hidden;
  background-color: #f8f8f8;
  display: flex;
  justify-content: center;
  align-items: center;
}
.main-image img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  transition: transform 0.3s ease;
}
.thumb-strip {
  cursor: grab;
  user-select: none;
  overflow-x: auto;
  padding-bottom: 5px;
}
.thumb-strip::-webkit-scrollbar {
  display: none; /* hide scrollbar */
}
.thumb-wrapper {
  width: 120px;
  height: 120px;
  flex-shrink: 0;
  overflow: hidden;
  border: 2px solid transparent;
  border-radius: 4px;
}
.thumb-wrapper.selected {
  border-color: #0d6efd;
}
.thumb-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.color-btn {
  width: 40px;
  height: 40px;
  border: 2px solid #ddd;
  border-radius: 50%;
  cursor: pointer;
}
.color-btn.selected {
  border-color: #0d6efd;
  border-width: 3px;
}
.order-btn {
  background-color: #198754;
  color: white;
  font-size: 1.2rem;
  padding: 0.7rem 1.8rem;
  border-radius: 50px;
}
.order-btn-sub {
  background-color: #198754;
  color: white;
  font-size: 1rem;
  padding: 0.7rem 1.8rem;
  border-radius: 50px;
}
</style>
