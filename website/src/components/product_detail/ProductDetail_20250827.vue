<template>
  <div class="container py-4 product-detail">
    <div class="row gx-lg-5 align-items-start">
      <!-- LEFT: Gallery -->
      <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm product-gallery">
          <div class="main-image">
            <img :src="selectedImage" class="img-fluid hover-zoom" alt="Product image" />
          </div>

          <!-- Thumbnails -->
          <div
            class="thumb-strip d-flex gap-2 px-3 py-2 border-top bg-body-tertiary"
            ref="thumbContainer"
            @mousedown="startDrag"
            @mousemove="onDrag"
            @mouseup="stopDrag"
            @mouseleave="stopDrag"
            @touchstart="startDrag"
            @touchmove="onDrag"
            @touchend="stopDrag"
          >
            <button
              v-for="(img, i) in images"
              :key="i"
              type="button"
              class="thumb-wrapper btn p-0 rounded-3 border"
              :class="{ selected: selectedThumbIndex === i }"
              @click="selectImage(i)"
              :aria-label="`Thumbnail ${i + 1}`"
            >
              <img :src="img" class="thumb-img" />
            </button>
          </div>
        </div>
      </div>

      <!-- RIGHT: Summary + Options -->
      <div class="col-lg-6 mb-4">
        <div class="position-lg-sticky" style="top: 1.25rem;">
          <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge bg-success-subtle text-success border border-success-subtle">In Stock</span>
            <span class="small text-muted">{{ product.sku }}</span>
          </div>

          <h3 class="fw-semibold mb-1">{{ product.title }}</h3>
          <div class="text-success fs-5 fw-bold mb-3">From {{ currency(product.price) }}</div>

          <!-- 1. Quantity tiers -->
          <div class="mb-4">
            <label class="form-label fw-semibold">1. Choose Quantity</label>
            <div class="row g-2 row-cols-2 row-cols-sm-3 row-cols-md-4">
              <div class="col" v-for="(qty, i) in quantities" :key="'tier-' + i">
                <input class="btn-check" type="checkbox" :id="'qty-' + i" :value="qty" v-model="selectedQty" />
                <label class="btn btn-outline-success w-100 tier-card" :for="'qty-' + i">
                  <div class="small text-muted lh-1">Qty</div>
                  <div class="h5 mb-1">{{ qty }}</div>
                  <div class="small fw-semibold">{{ currency(prices[i]) }} ea</div>
                </label>
              </div>
            </div>

            <!-- Other QTY -->
            <div class="mt-3 d-flex flex-wrap align-items-center gap-2">
              <button class="btn btn-outline-success btn-sm btn-pill" type="button" @click="showCustomQty = !showCustomQty">
                <i class="bi bi-plus-circle me-1"></i> Other QTY
              </button>
              <span class="text-muted small">Minimum {{ minQty }}</span>
            </div>

            <transition name="fade-collapse">
              <div v-if="showCustomQty" class="card border-success-subtle mt-2 custom-qty-card">
                <div class="card-body d-flex flex-wrap align-items-center gap-3">
                  <div class="input-group input-group-sm custom-qty-input" style="width: 240px;">
                    <button class="btn btn-outline-secondary" type="button" @click="decCustom" :disabled="customQty <= minQty">
                      <i class="bi bi-dash"></i>
                    </button>
                    <input
                      type="number"
                      class="form-control text-center"
                      v-model.number="customQty"
                      :min="minQty"
                      step="1"
                      @keydown="blockInvalidKeys"
                      @blur="normalizeCustom"
                    />
                    <button class="btn btn-outline-secondary" type="button" @click="incCustom">
                      <i class="bi bi-plus"></i>
                    </button>
                  </div>

                  <div class="small">
                    Unit price:
                    <span class="fw-semibold">{{ currency(unitPriceFor(customQty)) }}</span>
                    <span class="text-muted">based on tier {{ floorTier(customQty) }}</span>
                  </div>

                  <button class="btn btn-success btn-sm btn-pill" type="button" @click="addCustomLine" :disabled="customQty < minQty">
                    <i class="bi bi-plus-lg me-1"></i> Add to summary
                  </button>
                </div>
                <div v-if="customQty < minQty" class="px-3 pb-2 text-danger small">Minimum quantity is {{ minQty }}.</div>
              </div>
            </transition>
          </div>

          <!-- 2. Decoration -->
          <div class="mb-4">
            <label class="form-label fw-semibold">2. Choose Decoration</label>
            <div class="list-group list-group-flush border rounded-3 shadow-sm">
              <label v-for="(d, i) in decoration" :key="i" class="list-group-item d-flex align-items-center">
                <input class="form-check-input me-2" type="checkbox" v-model="selectedDecoration" :value="d" />
                {{ d }}
              </label>
            </div>
          </div>

          <!-- Additional Info -->
          <div class="mb-4">
            <label class="form-label fw-semibold">Additional Information</label>
            <textarea class="form-control" rows="3" v-model="additionalInfo" placeholder="Tell us about sizes, delivery, or special notes"></textarea>
          </div>

          <!-- Quick actions -->
          <div class="mb-4 d-flex flex-wrap gap-2">
            <button class="btn btn-outline-success btn-pill" @click="showStock = true">
              <i class="bi bi-box-seam me-1"></i> Display Stock Count
            </button>
            <button class="btn btn-outline-secondary btn-pill">
              <i class="bi bi-file-earmark-text me-1"></i> Spec Sheet
            </button>
            <button class="btn btn-outline-secondary btn-pill">
              <i class="bi bi-camera-video me-1"></i> Cat Walk Video
            </button>
          </div>

          <!-- Pricing Summary -->
          <div class="p-3 mb-3 border bg-body-tertiary rounded-4 shadow-sm">
            <h6 class="mb-3">Pricing Summary</h6>
            <table class="table table-sm align-middle mb-0">
              <thead>
                <tr class="small text-muted">
                  <th class="text-start">Qty</th>
                  <th>Unit Price</th>
                  <th>Decoration</th>
                  <th>Sub Total</th>
                  <th class="text-end"> </th>
                </tr>
              </thead>
              <tbody>
                <!-- Selected tier rows -->
                <tr v-for="(qty, index) in selectedQty" :key="'summary-tier-' + index">
                  <td class="text-start">{{ qty }}</td>
                  <td>{{ currency(unitPriceFor(qty)) }}</td>

                  <td class="position-relative">
                    <div class="d-flex align-items-center justify-content-between">
                      <span>{{ currency(decorationTotalForQty(qty)) }}</span>
                      <button
                        v-if="selectedDecoration.length"
                        type="button"
                        class="btn btn-link btn-sm p-0 ms-2"
                        @click="toggleDecoPopup(qty)"
                        data-deco-trigger
                        title="Decoration breakdown"
                      >
                        <i class="bi bi-plus-circle"></i>
                      </button>
                    </div>

                    <div
                      v-if="decoPopupForQty === qty"
                      class="deco-popover shadow-sm border rounded-3 p-2 bg-white"
                      data-deco-popover
                      @click.stop
                    >
                      <div class="small fw-semibold mb-1">Decorations</div>
                      <ul class="list-unstyled small mb-1">
                        <li v-for="d in decorationBreakdownForQty(qty)" :key="d.name">
                          {{ d.name }} — {{ currency(d.unit) }} x {{ qty }} = {{ currency(d.unitTotal) }}
                          <div class="text-muted">Setup: {{ currency(d.setup) }}</div>
                        </li>
                      </ul>
                      <div class="small text-muted">Setup totals are not multiplied by quantity.</div>
                      <div class="text-end mt-1">
                        <button class="btn btn-sm btn-outline-secondary" @click="closeDecoPopup()">Close</button>
                      </div>
                    </div>
                  </td>

                  <td>
                    <div class="fw-semibold">{{ currency(subTotalForTierQty(qty)) }}</div>
                    <div v-if="selectedDecoration.length" class="small text-muted">
                      includes deco {{ currency(decorationUnitSumForQty(qty)) }}/unit + setup {{ currency(decorationSetupSum()) }}
                    </div>
                  </td>

                  <td class="text-end">
                    <button class="btn btn-sm btn-light text-danger" @click="removeQty(qty)" title="Remove">
                      <i class="bi bi-x-lg"></i>
                    </button>
                  </td>
                </tr>

                <!-- Custom “Other QTY” rows -->
                <tr v-for="(line, i) in customLines" :key="'custom-line-' + i">
                  <td class="text-start">{{ line.qty }}</td>
                  <td>{{ currency(unitPriceFor(line.qty)) }}</td>

                  <td class="position-relative">
                    <div class="d-flex align-items-center justify-content-between">
                      <span>{{ currency(decorationTotalForQty(line.qty)) }}</span>
                      <button
                        v-if="selectedDecoration.length"
                        type="button"
                        class="btn btn-link btn-sm p-0 ms-2"
                        @click="toggleDecoPopup(line.qty)"
                        data-deco-trigger
                        title="Decoration breakdown"
                      >
                        <i class="bi bi-plus-circle"></i>
                      </button>
                    </div>

                    <div
                      v-if="decoPopupForQty === line.qty"
                      class="deco-popover shadow-sm border rounded-3 p-2 bg-white"
                      data-deco-popover
                      @click.stop
                    >
                      <div class="small fw-semibold mb-1">Decorations</div>
                      <ul class="list-unstyled small mb-1">
                        <li v-for="d in decorationBreakdownForQty(line.qty)" :key="d.name">
                          {{ d.name }} — {{ currency(d.unit) }} x {{ line.qty }} = {{ currency(d.unitTotal) }}
                          <div class="text-muted">Setup: {{ currency(d.setup) }}</div>
                        </li>
                      </ul>
                      <div class="small text-muted">Setup totals are not multiplied by quantity.</div>
                      <div class="text-end mt-1">
                        <button class="btn btn-sm btn-outline-secondary" @click="closeDecoPopup()">Close</button>
                      </div>
                    </div>
                  </td>

                  <td>
                    <div class="fw-semibold">{{ currency(subTotalForCustomQty(line.qty)) }}</div>
                    <div v-if="selectedDecoration.length" class="small text-muted">
                      includes deco {{ currency(decorationUnitSumForQty(line.qty)) }}/unit + setup {{ currency(decorationSetupSum()) }}
                    </div>
                  </td>

                  <td class="text-end">
                    <button class="btn btn-sm btn-light text-danger" @click="removeCustomLine(i)" title="Remove">
                      <i class="bi bi-x-lg"></i>
                    </button>
                  </td>
                </tr>

                <tr v-if="lineCount > 0" class="fw-bold table-success">
                  <td colspan="3">Grand Total</td>
                  <td colspan="2">{{ currency(grandTotal) }}</td>
                </tr>
              </tbody>
            </table>
            <div v-if="lineCount === 0" class="text-muted small">
              Select quantities or add an “Other QTY” to see totals.
            </div>
          </div>

          <!-- CTA -->
          <div class="d-flex flex-wrap gap-2">
            <button
              class="btn order-btn btn-pill"
              @click="orderNow"
              :disabled="!selectedQty.length && !customLines.length || ordering"
            >
              <i class="bi bi-bag-check me-2"></i>
              <span v-if="!ordering">Order Now</span>
              <span v-else>Adding...</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- FULL-WIDTH TABS (unchanged content omitted for brevity) -->
    <div class="row mt-4 mt-lg-5">
      <div class="col-12">
        <div class="tabs-wrap rounded-4 shadow-sm overflow-hidden">

          <!-- Tabs header -->
          <ul class="nav nav-tabs nav-tabs-modern flex-nowrap overflow-auto px-2 px-sm-3 py-2" id="productTabs" role="tablist">
            <li class="nav-item me-2" role="presentation">
              <button
                class="nav-link active"
                id="tab-more"
                data-bs-toggle="tab"
                data-bs-target="#pane-more"
                type="button"
                role="tab"
                aria-controls="pane-more"
                aria-selected="true"
              >
                <i class="bi bi-info-circle me-2"></i> More Details
              </button>
            </li>

            <li class="nav-item me-2" role="presentation">
              <button
                class="nav-link"
                id="tab-quote"
                data-bs-toggle="tab"
                data-bs-target="#pane-quote"
                type="button"
                role="tab"
                aria-controls="pane-quote"
                aria-selected="false"
              >
                <i class="bi bi-lightning-charge me-2"></i> Quick Quote
              </button>
            </li>

            <li class="nav-item me-2" role="presentation">
              <button
                class="nav-link"
                id="tab-admin"
                data-bs-toggle="tab"
                data-bs-target="#pane-admin"
                type="button"
                role="tab"
                aria-controls="pane-admin"
                aria-selected="false"
              >
                <i class="bi bi-gear me-2"></i> Admin
              </button>
            </li>

            <li class="nav-item ms-auto" role="presentation">
              <a class="nav-link nav-link-contact" id="tab-contact" :href="contactHref">
                <i class="bi bi-chat-dots me-2"></i> Contact
              </a>
            </li>
          </ul>

          <!-- Tabs panels -->
          <div class="tabs-panel border-0 p-3 p-md-4 bg-white" id="productTabsContent">
            <!-- More Details -->
            <div class="tab-pane fade show active" id="pane-more" role="tabpanel" aria-labelledby="tab-more">
              <div class="details-grid row g-3 g-md-4">
                <div class="col-md-7">
                  <p v-if="descriptionMain" class="mb-2 text-secondary">{{ descriptionMain }}</p>
                  <ul class="mb-0 text-secondary small list-unstyled">
                    <li
                      v-for="item in specsList"
                      :key="item.label"
                      class="d-flex align-items-start mb-2"
                    >
                      <i class="bi bi-check2-circle text-success me-2 mt-1"></i>
                      <span>
                        {{ item.label }}:
                        <template v-if="Array.isArray(item.value)">
                          {{ item.value.join(', ') }}
                        </template>
                        <template v-else>
                          {{ item.value }}
                        </template>
                      </span>
                    </li>
                  </ul>
                </div>
                <!-- <div class="col-md-5">
                  <div class="mini-card h-100 p-3 p-md-4 rounded-4">
                    <div class="d-flex align-items-center mb-2">
                      <div class="badge bg-success-subtle text-success border border-success-subtle me-2">Popular</div>
                      <span class="small text-muted">Why customers love it</span>
                    </div>
                    <ul class="small text-secondary mb-0 ps-3">
                      <li>Durable stitching</li>
                      <li>Rich colour longevity</li>
                      <li>Comfort fit for active kids</li>
                    </ul>
                  </div>
                </div> -->
              </div>
            </div>

            <!-- Quick Quote -->
            <div class="tab-pane fade" id="pane-quote" role="tabpanel" aria-labelledby="tab-quote">
              <form class="row g-3" @submit.prevent="submitQuote">
                <div class="col-md-6">
                  <label class="form-label">Name</label>
                  <input type="text" class="form-control" v-model="quote.name" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label">Email</label>
                  <input type="email" class="form-control" v-model="quote.email" required />
                </div>
                <div class="col-md-6">
                  <label class="form-label">Phone</label>
                  <input type="tel" class="form-control" v-model="quote.phone" />
                </div>
                <div class="col-md-6">
                  <label class="form-label">Company</label>
                  <input type="text" class="form-control" v-model="quote.company" />
                </div>

                <div class="col-sm-6">
                  <label class="form-label">Desired Quantity</label>
                  <div class="input-group">
                    <button class="btn btn-outline-secondary" type="button" @click="quoteQtyDec"><i class="bi bi-dash"></i></button>
                    <input
                      type="number"
                      class="form-control text-center"
                      v-model.number="quote.qty"
                      :min="minQty"
                      @keydown="blockInvalidKeys"
                      @blur="normalizeQuoteQty"
                    />
                    <button class="btn btn-outline-secondary" type="button" @click="quoteQtyInc"><i class="bi bi-plus"></i></button>
                  </div>
                  <div class="form-text">
                    Unit price {{ currency(unitPriceFor(quote.qty)) }} (tier {{ floorTier(quote.qty) }})
                  </div>
                </div>

                <div class="col-12">
                  <label class="form-label">Message</label>
                  <textarea class="form-control" rows="3" v-model="quote.message" placeholder="Tell us about branding, delivery date, etc."></textarea>
                </div>

                <div class="col-12">
                  <div class="small text-muted mb-1">Current selections:</div>
                  <div class="chip-group">
                    <span v-for="(line, i) in quoteSelections" :key="'qs-' + i" class="chip">
                      <i class="bi bi-tag me-1"></i>{{ line }}
                    </span>
                    <span v-if="selectedDecoration.length" class="chip">
                      <i class="bi bi-brush me-1"></i>Decoration: {{ selectedDecoration.join(', ') }}
                    </span>
                  </div>
                </div>

                <div class="col-12 d-flex gap-2">
                  <button type="submit" class="btn btn-success btn-pill">
                    <i class="bi bi-send me-2"></i> Send Enquiry
                  </button>
                  <button type="button" class="btn btn-outline-secondary btn-pill" @click="resetQuote">
                    <i class="bi bi-arrow-counterclockwise me-2"></i> Reset
                  </button>
                </div>

                <div v-if="quoteSent" class="col-12">
                  <div class="alert alert-success py-2 mb-0">
                    <i class="bi bi-check2-circle me-1"></i> Thanks! Your enquiry has been noted (demo only).
                  </div>
                </div>
              </form>
            </div>

            <!-- Admin -->
            <div class="tab-pane fade" id="pane-admin" role="tabpanel" aria-labelledby="tab-admin">
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="border rounded-4 p-3 h-100 bg-body-tertiary">
                    <dl class="row mb-0 small">
                      <dt class="col-5">Product Code:</dt>
                      <dd class="col-7 mb-0">{{ product.sku }}</dd>
                      <dt class="col-5">Supplier Code:</dt>
                      <dd class="col-7 mb-0">{{ product.supplierCode }}</dd>
                      <dt class="col-5">Supplier Name:</dt>
                      <dd class="col-7 mb-0">{{ product.supplierName }}</dd>
                    </dl>
                  </div>
                </div>
                <div class="col-md-6 admin-pricing">
                  <div class="border rounded-4 p-3 h-100 bg-body-tertiary">
                    <div class="table-responsive">
                      <table class="table table-sm table-bordered text-center mb-0 align-middle">
                        <thead class="table-light">
                          <tr>
                            <th class="text-start">Quantity</th>
                            <th v-for="(q) in quantities" :key="'head-' + q">{{ q }}</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr v-if="quantities.length">
                            <td class="text-start">Unit Price</td>
                            <td v-for="(q, i) in quantities" :key="'price-' + q">
                              {{ currency(prices[i]) }}
                            </td>
                          </tr>
                          <tr v-else>
                            <td class="text-center" colspan="99">No pricing tiers available</td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Contact tab = link in the nav -->
          </div>
        </div>
      </div>
    </div>

    <!-- Stock Count Modal -->
    <div v-if="showStock" class="stock-modal d-flex align-items-center justify-content-center">
      <div class="stock-modal-content card shadow-lg border-0">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Stock Count</h5>
          <button class="btn-close" @click="showStock = false" aria-label="Close"></button>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-striped text-center mb-0">
            <tbody>
              <tr v-for="i in 5" :key="i">
                <td>Size {{ i }}</td>
                <td>{{ Math.floor(Math.random() * 100) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Toasts -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
      <div
        v-for="t in toasts"
        :key="t.id"
        class="toast show align-items-center border-0 shadow-lg overflow-hidden fancy-toast"
        :class="variantClass(t.variant)"
        role="status"
        aria-live="polite"
        aria-atomic="true"
      >
        <div class="d-flex">
          <div class="toast-body d-flex align-items-start">
            <i :class="['bi', t.icon, 'me-2', 'fs-5']"></i>
            <div>
              <div class="fw-semibold">{{ t.title }}</div>
              <div class="small" v-if="t.message">{{ t.message }}</div>
              <div v-if="t.actions && t.actions.length" class="mt-2 d-flex gap-2">
                <button
                  v-for="(a,i) in t.actions"
                  :key="i"
                  class="toast-action"
                  @click="a.onClick && a.onClick(); removeToast(t.id)"
                >
                  <span>{{ a.label }}</span>
                  <i :class="['bi', a.icon || 'bi-arrow-right-short', 'ms-1']"></i>
                </button>
              </div>
            </div>
          </div>
          <button
            type="button"
            class="btn-close btn-close-white me-2 m-auto"
            aria-label="Close"
            @click="removeToast(t.id)"
          ></button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import apiClient from '@/axios'

// Emit to parent when initial data is loaded
const emit = defineEmits(['loaded'])

/* ---------------- API + product mapping ---------------- */
const route = useRoute()
const router = useRouter()

// Local fallback asset for images
const LOCAL_FALLBACK = new URL('../../assets/product/1.jpg', import.meta.url).href

// Exposed to template
const product = ref({
  sku: '',
  title: '',
  price: 0,            // "From" price (supp_margin applied)
  description: '',
  supplierCode: '',
  supplierName: '',
  selectedImage: '',   // default main image (from supplier folder)
  fallback: LOCAL_FALLBACK,
})

// Keep supplier margin for tier + decoration calc (factor, default 1)
const supplierMargin = ref(1)

/* ---------------- Helpers ---------------- */
const toNum = (v) => {
  const n = Number(v)
  return Number.isFinite(n) ? n : 0
}
const applyMargin = (price, margin) => {
  const base = toNum(price)
  const m = toNum(margin)
  const factor = m > 0 ? m : 1
  return +(base * factor).toFixed(2)
}
function getImageFileName(path) {
  if (!path) return ''
  const clean = String(path).split('?')[0]
  return clean.split('/').pop() || ''
}
function getSupplierProductImageUrl(suppCode, filename) {
  const fn = getImageFileName(filename)
  if (!suppCode || !fn) return ''
  return `https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/${suppCode}/${fn}`
}
function joinUrl(base, path) {
  if (!path) return ''
  if (/^https?:\/\//i.test(path)) return path
  if (!base) return path
  return `${String(base).replace(/\/$/, '')}/${String(path).replace(/^\//, '')}`
}
function normalizeUrl(u) {
  if (!u) return ''
  return String(u).replace(/\\\//g, '/').replace(/^http:\/\//i, 'https://').trim()
}

/* Map product */
const mapProduct = (raw) => {
  const basePrice = toNum(raw?.prod_from_price) || toNum(raw?.price) || 0
  const margin = toNum(raw?.prod_supp_margin) || toNum(raw?.supp_margin) || 1
  supplierMargin.value = margin
  const defaultMain = getSupplierProductImageUrl(raw?.prod_supplier_code, raw?.prod_image1)
  return {
    sku: raw?.prod_product_code ?? raw?.product_code ?? raw?.sku ?? '',
    title: raw?.product_name ?? raw?.prod_name ?? raw?.title ?? '',
    price: applyMargin(basePrice, margin),
    description: raw?.prod_long_description ?? raw?.prod_description ?? raw?.description ?? '',
    supplierCode: raw?.prod_supplier_code ?? raw?.supp_code ?? '',
    supplierName: raw?.supp_name ?? '',
    selectedImage: defaultMain || '',
    fallback: LOCAL_FALLBACK,
  }
}

/* FETCH */
const fetchProductDetail = async () => {
  try {
    const id = route.params.id
    const response = await apiClient.get(`/product-detail/${id}`)

    const raw = response.data?.product
    if (raw) {
      product.value = mapProduct(raw)
      selectedImage.value = product.value.selectedImage || placeholderImg
    }

    const rows = response.data?.qtyDetail || []
    loadQtyTiers(rows, supplierMargin.value)

    const decRaw = response.data?.Decoration || []
    decorationsData.value = mapDecorationData(decRaw)
    decoration.value = decorationsData.value.map(d => d.name)
    selectedDecoration.value = selectedDecoration.value.filter(n =>
      decorationsData.value.some(d => d.name === n)
    )

    const rawAlt = response.data?.newAlternativeImage
    await setGallery(rawAlt, raw, product.value.selectedImage)
  } catch (err) {
    console.error('Error fetching product detail:', err)
    if (!images.value.length) {
      images.value = [placeholderImg]
      selectedImage.value = images.value[0]
    }
  } finally {
    // Ensure a main image is always set
    if (!selectedImage.value) {
      if (!images.value.length) images.value = [placeholderImg]
      selectedImage.value = images.value[0] || placeholderImg
    }
    // Notify parent that product details finished loading
    emit('loaded')
  }
}
onMounted(fetchProductDetail)
watch(() => route.params.id, fetchProductDetail)

/* Quantity tiers */
const quantities = ref([])
const prices = ref([])
function loadQtyTiers(rows, margin) {
  const tiers = (rows || [])
    .map(r => ({
      qty: toNum(r.quab_quantity ?? r.qty ?? r.quantity),
      price: applyMargin(toNum(r.quab_price ?? r.price), margin),
    }))
    .filter(t => t.qty > 0 && Number.isFinite(t.price))
    .sort((a, b) => a.qty - b.qty)

  if (tiers.length) {
    quantities.value = tiers.map(t => t.qty)
    prices.value = tiers.map(t => t.price)
  } else {
    quantities.value = []
    prices.value = []
  }

  if (customQty.value < minQty.value) customQty.value = minQty.value
  if (quote.value.qty < minQty.value) quote.value.qty = minQty.value
}

/* Decoration */
const decoration = ref([])
const selectedDecoration = ref([])
const decorationsData = ref([])
function mapDecorationData(list) {
  if (!Array.isArray(list)) return []
  const mapped = list.map(it => {
    const name = (it?.decoration_name ?? it?.deco_name ?? it?.name ?? '').toString().trim()
    const code = (it?.decoration_code ?? it?.deco_print_type ?? '').toString().trim()
    const main = (it?.main_decoration ?? it?.deco_main_type ?? '').toString().trim()
    const setup = toNum(it?.setup_change ?? it?.deco_logo_setup_charge ?? 0)
    const show = it?.show_to_clients == null ? true : String(it.show_to_clients) !== '0'
    const tiers = []
    for (let i = 1; i <= 8; i++) {
      const q = toNum(it[`q${i}`]); const p = toNum(it[`p${i}`])
      if (q > 0 && p >= 0) tiers.push({ q, p })
    }
    tiers.sort((a, b) => a.q - b.q)
    return { name, code, main, setup, tiers, show }
  })
  const filtered = mapped.filter(d => d.show && d.name)
  const unique = []; const seen = new Set()
  for (const d of filtered) { if (!seen.has(d.name)) { seen.add(d.name); unique.push(d) } }
  return unique
}
const selectedDecorationData = computed(() =>
  decorationsData.value.filter(d => selectedDecoration.value.includes(d.name))
)
function decorationUnitPriceFor(decObj, qty) {
  if (!decObj?.tiers?.length) return 0
  const tiers = decObj.tiers
  const minTierQty = tiers[0].q
  const qSel = Math.max(toNum(qty), minTierQty)
  let unit = tiers[0].p
  for (const t of tiers) { if (t.q <= qSel) unit = t.p; else break }
  return applyMargin(unit, supplierMargin.value)
}
function decorationSetupSum() {
  if (!selectedDecorationData.value.length) return 0
  return +selectedDecorationData.value
    .reduce((sum, dec) => sum + applyMargin(dec.setup || 0, supplierMargin.value), 0)
    .toFixed(2)
}
function decorationUnitSumForQty(qty) {
  if (!selectedDecorationData.value.length) return 0
  const q = toNum(qty)
  return +selectedDecorationData.value
    .reduce((sum, dec) => sum + decorationUnitPriceFor(dec, q), 0)
    .toFixed(2)
}
function decorationTotalForQty(qty) {
  const q = toNum(qty)
  const unitSum = decorationUnitSumForQty(q)
  const setupSum = decorationSetupSum()
  return +((unitSum * q) + setupSum).toFixed(2)
}
function decorationBreakdownForQty(qty) {
  const q = toNum(qty)
  return selectedDecorationData.value.map(dec => {
    const unit = decorationUnitPriceFor(dec, q)
    const unitTotal = +(unit * q).toFixed(2)
    const setup = +applyMargin(dec.setup || 0, supplierMargin.value).toFixed(2)
    return { name: dec.name, unit, unitTotal, setup }
  })
}

/* Popover */
const decoPopupForQty = ref(null)
function toggleDecoPopup(qty) { decoPopupForQty.value = decoPopupForQty.value === qty ? null : qty }
function closeDecoPopup() { decoPopupForQty.value = null }
function handleOutsideClick(e) {
  if (decoPopupForQty.value == null) return
  const t = e.target
  if (t?.closest?.('[data-deco-popover]')) return
  if (t?.closest?.('[data-deco-trigger]')) return
  closeDecoPopup()
}
function handleKeydown(e) { if (e.key === 'Escape') closeDecoPopup() }
onMounted(() => {
  document.addEventListener('click', handleOutsideClick, true)
  document.addEventListener('touchstart', handleOutsideClick, true)
  document.addEventListener('keydown', handleKeydown)
})
onBeforeUnmount(() => {
  document.removeEventListener('click', handleOutsideClick, true)
  document.removeEventListener('touchstart', handleOutsideClick, true)
  document.removeEventListener('keydown', handleKeydown)
})

/* Description parsing (unchanged) */
const LABEL_STOPS = ['Material','Materials','Fabric','Colours','Colors','Sizes','Size','Inner packaging','Packaging','Box dimension','Box dimensions','Carton','Features','Feature','features','feature']
function htmlToText(html) {
  if (!html) return ''
  const input = String(html)
  try {
    const doc = new DOMParser().parseFromString(input, 'text/html')
    const text = doc.body.textContent || ''
    return text.replace(/\u00a0/g, ' ').replace(/\s+/g, ' ').trim()
  } catch {
    let s = input.replace(/<script[\s\S]*?<\/script>/gi, '')
      .replace(/<style[\s\S]*?<\/style>/gi, '')
      .replace(/<br\s*\/?>/gi, '\n')
      .replace(/<\/p>/gi, '\n')
      .replace(/<\/li>/gi, '\n')
    if (typeof s === 'string') {
      s = s.replace(/<[^>]+>/g, '')
    }
    if (typeof window !== 'undefined') {
      const ta = document.createElement('textarea')
      ta.innerHTML = s
      s = ta.value
    }
    return s.replace(/\u00a0/g, ' ').replace(/\s+/g, ' ').trim()
  }
}
const descriptionPlain = computed(() => htmlToText(product.value.description || ''))
function trimEndPunct(s) { return String(s).replace(/\s*(?:[.;,]+)\s*$/, '') }
function cleanValue(s) {
  return trimEndPunct(String(s).replace(/\s+/g, ' ').replace(/([a-z])([A-Z])/g, '$1 $2').replace(/\s*\/\s*/g, ' / ').trim())
}
function extractSection(desc, labelVariants) {
  if (!desc) return ''
  const label = Array.isArray(labelVariants) ? labelVariants.join('|') : labelVariants
  const stops = LABEL_STOPS.join('|')
  const re = new RegExp(`(?:${label})\\s*:\\s*([\\s\\S]*?)(?=(?:${stops})\\s*:|$)`, 'i')
  const m = desc.match(re)
  if (!m) return ''
  return cleanValue(m[1])
}
function parseFeatureList(raw) {
  if (!raw) return []
  let s = String(raw).trim()
  if (/^\s*```math/.test(s)) {
    try { const parsed = JSON.parse(s); if (Array.isArray(parsed)) return parsed.map(x => trimEndPunct(String(x).trim())).filter(Boolean) } catch {}
  }
  s = s.replace(/^\s*```math|```\s*$/g, '').replace(/["']/g, '')
  return s.split(/(?:,|;|•|\.)\s*/g).map(x => trimEndPunct(x.trim())).filter(Boolean)
}
const specs = computed(() => {
  const d = descriptionPlain.value
  let material = extractSection(d, ['Material', 'Materials', 'Fabric'])
  const colours = extractSection(d, ['Colours', 'Colors'])
  const sizes = extractSection(d, ['Sizes', 'Size'])
  const packaging = extractSection(d, ['Inner packaging', 'Packaging'])
  const dimensions = extractSection(d, ['Box dimension', 'Box dimensions', 'Carton'])
  if (!material) {
    const mf = d.match(/Made\s+from\s+([^\.]+)\./i)
    if (mf) material = cleanValue(mf[1])
  }
  const featuresRaw = extractSection(d, ['Features?', 'Feature'])
  const features = parseFeatureList(featuresRaw)
  return { material, colours, sizes, packaging, dimensions, features }
})
const specsList = computed(() => {
  const out = []
  if (specs.value.material) out.push({ label: 'Material', value: specs.value.material })
  if (specs.value.sizes) out.push({ label: 'Sizes', value: specs.value.sizes })
  if (specs.value.colours) out.push({ label: 'Colours', value: specs.value.colours })
  if (specs.value.packaging) out.push({ label: 'Packaging', value: specs.value.packaging })
  if (specs.value.dimensions) out.push({ label: 'Dimensions', value: specs.value.dimensions })
  if (specs.value.features?.length) out.push({ label: 'Features', value: specs.value.features })
  return out
})
const descriptionMain = computed(() => {
  const d = descriptionPlain.value
  const labels = LABEL_STOPS.join('|')
  const re = new RegExp(`([\\s\\S]*?)(?=(?:${labels})\\s*:|$)`, 'i')
  const m = d.match(re)
  const main = m ? m[1] : d
  return trimEndPunct(main.replace(/\s+/g, ' ').trim())
})

/* GALLERY */
const images = ref([]); const selectedImage = ref(''); const selectedThumbIndex = ref(0)
const placeholderImg = LOCAL_FALLBACK
function canLoadImage(url, timeoutMs = 8000) {
  return new Promise((resolve) => {
    const img = new Image()
    const timer = setTimeout(() => { cleanup(); resolve(false) }, timeoutMs)
    const cleanup = () => { clearTimeout(timer); img.onload = null; img.onerror = null }
    img.onload = () => { cleanup(); resolve(true) }
    img.onerror = () => { cleanup(); resolve(false) }
    img.src = url
  })
}
async function filterValidImages(urls) {
  const unique = [...new Set(urls.map(normalizeUrl).filter(Boolean))]
  const checks = await Promise.all(unique.map((u) => canLoadImage(u)))
  return unique.filter((u, i) => checks[i])
}
function parseAlternativeImages(raw) {
  let arr = []
  if (Array.isArray(raw)) arr = raw
  else if (typeof raw === 'string' && raw.trim()) { try { arr = JSON.parse(raw) } catch { arr = [] } }
  return [...new Set(arr.map(normalizeUrl).filter(Boolean))]
}
function extractProductImages(raw) {
  const base = raw?.supp_product_image_path || ''
  const out = []
  if (!raw) return out
  for (let i = 1; i <= 12; i++) { const key = `prod_image${i}`; if (raw[key]) out.push(joinUrl(base, raw[key])) }
  if (!out.length) { Object.keys(raw).forEach(k => { if (/image/i.test(k) && typeof raw[k] === 'string' && raw[k]) out.push(joinUrl(base, raw[k])) }) }
  return [...new Set(out.map(normalizeUrl).filter(Boolean))]
}
async function setGallery(altRaw, productRaw, primaryUrl) {
  const alt = parseAlternativeImages(altRaw)
  const baseImgs = extractProductImages(productRaw)
  const primary = normalizeUrl(primaryUrl)
  const combined = (primary ? [primary] : []).concat(alt, baseImgs)
  const valid = await filterValidImages(combined)
  images.value = valid.length ? valid : [placeholderImg]
  selectedThumbIndex.value = 0
  selectedImage.value = images.value[0]
}
function removeImageAt(index) {
  if (index < 0) return
  images.value.splice(index, 1)
  if (images.value.length) {
    if (selectedThumbIndex.value >= images.value.length) selectedThumbIndex.value = 0
    selectedImage.value = images.value[selectedThumbIndex.value]
  } else {
    images.value = [placeholderImg]; selectedImage.value = placeholderImg; selectedThumbIndex.value = 0
  }
}
function onMainImgError() {
  const idx = images.value.indexOf(selectedImage.value)
  if (idx !== -1) removeImageAt(idx)
  else selectedImage.value = placeholderImg
}
function onThumbError(i) { removeImageAt(i) }

/* Existing UI/state */
const minQty = computed(() => quantities.value.length ? Math.min(...quantities.value) : 1)
const additionalInfo = ref('')
const selectedQty = ref([])
const customLines = ref([])
const showCustomQty = ref(false)
const customQty = ref(minQty.value)
const contactHref = '/contact'
const currency = (v) => `$${toNum(v).toFixed(2)}`
const findTierIndex = (qty) => {
  const q = Math.max(toNum(qty), minQty.value)
  let idx = 0
  for (let i = 0; i < quantities.value.length; i++) { if (quantities.value[i] <= q) idx = i; else break }
  return idx
}
const floorTier = (qty) => quantities.value[findTierIndex(qty)]
const unitPriceFor = (qty) => {
  if (!quantities.value.length || !prices.value.length) return 0
  const idx = findTierIndex(qty)
  return prices.value[idx] || 0
}
function subTotalForTierQty(qty) {
  const q = toNum(qty)
  const baseUnit = unitPriceFor(q) || 0
  const baseTotal = +(q * baseUnit).toFixed(2)
  return +(baseTotal + decorationTotalForQty(q)).toFixed(2)
}
function subTotalForCustomQty(qty) {
  const q = toNum(qty)
  const baseUnit = unitPriceFor(q) || 0
  const baseTotal = +(q * baseUnit).toFixed(2)
  return +(baseTotal + decorationTotalForQty(q)).toFixed(2)
}
const selectedTotal = computed(() =>
  selectedQty.value.reduce((sum, qty) => sum + subTotalForTierQty(qty), 0)
)
const customTotal = computed(() =>
  customLines.value.reduce((sum, line) => sum + subTotalForCustomQty(line.qty), 0)
)
const grandTotal = computed(() => +(selectedTotal.value + customTotal.value).toFixed(2))
const lineCount = computed(() => selectedQty.value.length + customLines.value.length)
const quoteSelections = computed(() => {
  const tiers = selectedQty.value.map((q) => `${q} @ ${currency(unitPriceFor(q))}`)
  const customs = customLines.value.map((l) => `${l.qty} @ ${currency(unitPriceFor(l.qty))}`)
  return [...tiers, ...customs]
})

/* Thumbs interactions */
const thumbContainer = ref(null)
let isDragging = false
let startX, scrollLeft
const selectImage = (i) => { selectedImage.value = images.value[i]; selectedThumbIndex.value = i }
const startDrag = (e) => {
  isDragging = true
  startX = e.type.includes('mouse') ? e.pageX : e.touches[0].pageX
  scrollLeft = thumbContainer.value?.scrollLeft || 0
}
const onDrag = (e) => {
  if (!isDragging) return
  e.preventDefault()
  const x = e.type.includes('mouse') ? e.pageX : e.touches[0].pageX
  const walk = (startX - x) * 1.5
  if (thumbContainer.value) thumbContainer.value.scrollLeft = scrollLeft + walk
}
const stopDrag = () => { isDragging = false }
const removeQty = (qty) => { selectedQty.value = selectedQty.value.filter((q) => q !== qty) }
const incCustom = () => (customQty.value = (customQty.value || minQty.value) + 1)
const decCustom = () => (customQty.value = Math.max(minQty.value, (customQty.value || minQty.value) - 1))
const normalizeCustom = () => {
  if (!Number.isFinite(customQty.value)) customQty.value = minQty.value
  customQty.value = Math.max(minQty.value, Math.floor(customQty.value))
}
const addCustomLine = () => { normalizeCustom(); if (customQty.value >= minQty.value) customLines.value.push({ qty: customQty.value }) }
const removeCustomLine = (i) => customLines.value.splice(i, 1)
const blockInvalidKeys = (e) => {
  const allowed = ['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight']
  if (allowed.includes(e.key)) return
  if (!/^\d$/.test(e.key)) e.preventDefault()
}
const showStock = ref(false)

/* Quick Quote (unchanged core) */
const quote = ref({ name: '', email: '', phone: '', company: '', qty: minQty.value, message: '' })
const normalizeQuoteQty = () => {
  if (!Number.isFinite(quote.value.qty)) quote.value.qty = minQty.value
  quote.value.qty = Math.max(minQty.value, Math.floor(quote.value.qty))
}
const quoteQtyInc = () => (quote.value.qty = (quote.value.qty || minQty.value) + 1)
const quoteQtyDec = () => (quote.value.qty = Math.max(minQty.value, (quote.value.qty || minQty.value) - 1))
const quoteSent = ref(false)
const resetQuote = () => { quote.value = { name: '', email: '', phone: '', company: '', qty: minQty.value, message: '' }; quoteSent.value = false }
const submitQuote = () => {
  normalizeQuoteQty()
  console.log('Quick Quote:', { ...quote.value, selections: quoteSelections.value, decorations: selectedDecoration.value })
  quoteSent.value = true
  setTimeout(() => (quoteSent.value = false), 4000)
}
watch(minQty, (v) => {
  if (customQty.value < v) customQty.value = v
  if (quote.value.qty < v) quote.value.qty = v
})

/* ---------------- CART (stateless) ---------------- */
const CART_API = '/cart'
function getOrCreateSessionId() {
  const k = 'cart_session_id'
  let id = localStorage.getItem(k)
  if (!id) { id = 'cs_' + Math.random().toString(36).slice(2) + Date.now().toString(36); localStorage.setItem(k, id) }
  return id
}
function buildCartPayload() {
  const payload = {
    proCode: product.value.sku,
    cart_session_id: getOrCreateSessionId(),
    quantity: [],
    decoName: [],
    additionalInfo: (additionalInfo.value || '').trim(),
  }
  const addRow = (qty) => {
    const q = toNum(qty)
    const baseUnit = unitPriceFor(q) || 0
    const decoUnit = decorationUnitSumForQty(q) || 0
    const setupSum = decorationSetupSum() || 0
    const unitWithDeco = +(baseUnit + decoUnit).toFixed(2)
    const lineTotal = +(q * unitWithDeco + setupSum).toFixed(2)
    payload.quantity.push(`${q}-${lineTotal.toFixed(2)}`)
    const decList = selectedDecorationData.value.map((d) => {
      const unit  = +decorationUnitPriceFor(d, q).toFixed(2)
      const setup = +applyMargin(d.setup || 0, supplierMargin.value).toFixed(2)
      return { name: d.name, unit, setup }
    })
    payload.decoName[payload.quantity.length - 1] = decList.length ? JSON.stringify(decList) : ''
  }
  selectedQty.value.forEach((q) => addRow(q))
  customLines.value.forEach((l) => addRow(l.qty))
  return payload
}

/* Toasts (nice, auto-hide) */
const toasts = ref([])
const variantClass = (v) => `text-bg-${v || 'success'}`
function pushToast({ title = '', message = '', variant = 'success', icon = 'bi-info-circle', timeout = 4000, actions = [] } = {}) {
  const id = Date.now() + Math.random()
  const toast = { id, title, message, variant, icon, actions }
  toasts.value.push(toast)
  if (timeout > 0) {
    toast._timer = setTimeout(() => removeToast(id), timeout)
  }
  return id
}
function removeToast(id) {
  const i = toasts.value.findIndex(t => t.id === id)
  if (i !== -1) {
    const t = toasts.value[i]
    if (t?._timer) clearTimeout(t._timer)
    toasts.value.splice(i, 1)
  }
}
function notifySuccess(message, opts = {}) {
  return pushToast({ title: 'Added to cart', message, variant: 'success', icon: 'bi-bag-check-fill', ...opts })
}
function notifyError(message, opts = {}) {
  return pushToast({ title: 'Something went wrong', message, variant: 'danger', icon: 'bi-exclamation-triangle-fill', ...opts })
}

const ordering = ref(false)
async function orderNow() {
  const payload = buildCartPayload()
  if (!payload.quantity.length) {
    notifyError('Please select at least one quantity.', { timeout: 3000 })
    return
  }
  ordering.value = true
  try {
    const res = await apiClient.post(CART_API, payload)
    const inserted = res?.data?.inserted || payload.quantity.length
    notifySuccess(`${inserted} line${inserted > 1 ? 's' : ''} added to your cart.`, {
      actions: [
        { label: 'View cart', icon: 'bi-cart2', onClick: () => router.push('/cart') }
      ],
      timeout: 4000
    })
  } catch (err) {
    const status = err?.response?.status
    const msg = err?.response?.data?.message || err?.message || 'Please try again.'
    notifyError(`${msg}${status ? ` (HTTP ${status})` : ''}`)
  } finally {
    ordering.value = false
  }
}
</script>

<style scoped>
:root {
	--brand: #198754;
}
/* Gallery */
.product-gallery .main-image {
	height: 460px;
	background: linear-gradient(180deg, #f8faf9 0%, #f3f6f4 100%);
	display: flex;
	align-items: center;
	justify-content: center;
	border-radius: 1rem 1rem 0 0;
	overflow: hidden;
}

.hover-zoom {
	width: 100%;
	height: 100%;
	object-fit: contain;
	transition: transform 0.35s ease;
}

.hover-zoom:hover {
	transform: scale(1.03);
}

/* Thumbs */
.thumb-strip {
	cursor: grab;
	user-select: none;
	overflow-x: auto;
	border-radius: 0 0 1rem 1rem;
}

.thumb-strip::-webkit-scrollbar {
	display: none;
}

.thumb-wrapper {
	width: 100px;
	height: 100px;
	flex-shrink: 0;
	overflow: hidden;
	border: 2px solid transparent;
	background: #fff;
}

.thumb-wrapper.selected {
	border-color: var(--brand);
	box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.12);
}

.thumb-img {
	width: 100%;
	height: 100%;
	object-fit: cover;
}

/* Quantity chips */
.tier-card {
	border-radius: 0.75rem;
	padding: 0.7rem 0.75rem;
	text-align: center;
}

.btn-check:checked+.tier-card {
	color: #fff;
	background: linear-gradient(135deg, #25a567, #198754);
	border-color: transparent;
	box-shadow: 0 0.25rem 1rem rgba(25, 135, 84, 0.25);
	transform: translateY(-1px);
}

/* Other QTY collapse */
.fade-collapse-enter-active,
.fade-collapse-leave-active {
	transition: opacity 0.15s ease, max-height 0.2s ease;
}

.fade-collapse-enter-from,
.fade-collapse-leave-to {
	opacity: 0;
	max-height: 0;
}

.custom-qty-card {
	border-radius: 0.75rem;
}

/* Buttons */
.btn-pill {
	border-radius: 999px;
}

.order-btn {
	background-color: #198754;
	color: #fff;
	font-size: 1.05rem;
	padding: 0.75rem 1.6rem;
	border-radius: 999px;
	box-shadow: 0 0.5rem 1.25rem rgba(25, 135, 84, 0.25);
	transition: transform 0.12s ease, box-shadow 0.2s ease;
}

.order-btn:hover {
	transform: translateY(-1px);
	box-shadow: 0 0.65rem 1.5rem rgba(25, 135, 84, 0.3);
}

/* Tabs/tables/modal (unchanged) */
.stock-modal {
	position: fixed;
	inset: 0;
	background: rgba(26, 32, 39, 0.45);
	backdrop-filter: blur(2px);
	z-index: 1050;
	padding: 1rem;
	animation: fadeIn 0.15s ease-out;
}

.stock-modal-content {
	width: min(560px, 96vw);
}

@keyframes fadeIn {
	from {
		opacity: 0;
		transform: scale(0.98);
	}

	to {
		opacity: 1;
		transform: scale(1);
	}
}

.tabs-wrap {
	background: #fff;
	position: relative;
	border: 1px solid rgba(0, 0, 0, .06);
}

.tabs-wrap::before {
	content: "";
	position: absolute;
	inset: 0 0 auto 0;
	height: 4px;
	background: linear-gradient(90deg, #25a567, #198754 55%, #39c785);
	opacity: .9;
}

.nav-tabs-modern {
	border-bottom: 0;
	background: linear-gradient(180deg, #f8faf9, #f2f6f4);
	display: flex;
	flex-wrap: nowrap;
	overflow-x: auto;
	-webkit-overflow-scrolling: touch;
	gap: .5rem;
}

.nav-tabs-modern::-webkit-scrollbar {
	height: 6px;
}

.nav-tabs-modern::-webkit-scrollbar-thumb {
	background: rgba(0, 0, 0, .15);
	border-radius: 4px;
}

.nav-tabs-modern .nav-link {
	border: 0 !important;
	color: #47605b;
	background: transparent;
	border-radius: 999px;
	padding: .6rem 1rem;
	font-weight: 600;
	transition: all .18s ease;
	white-space: nowrap;
}

.nav-tabs-modern .nav-link:hover {
	color: #198754;
	background: rgba(25, 135, 84, .08);
}

.nav-tabs-modern .nav-link.active {
	color: #fff !important;
	background: linear-gradient(135deg, #25a567, #198754);
	box-shadow: 0 6px 18px rgba(25, 135, 84, .25);
	transform: translateY(-1px);
}

.tabs-panel>.tab-pane:not(.active) {
	display: none;
}

.nav-tabs-modern .nav-link-contact {
	color: #198754;
	font-weight: 600;
}

.nav-tabs-modern .nav-link-contact:hover {
	background: rgba(25, 135, 84, .08);
}

@media (max-width: 576px) {

	.admin-meta dl.row>dt,
	.admin-meta dl.row>dd {
		flex: 0 0 100%;
		max-width: 100%;
	}

	.admin-meta dl.row>dt {
		margin-top: .25rem;
	}
}

.admin-pricing .table {
	min-width: 720px;
}

@media (min-width: 992px) {
	.admin-pricing .table {
		min-width: 100%;
	}
}

.tabs-panel {
	backdrop-filter: saturate(1.1);
}

.tabs-panel .tab-pane {
	animation: tabFade .2s ease;
}

@keyframes tabFade {
	from {
		opacity: 0;
		transform: translateY(2px);
	}

	to {
		opacity: 1;
		transform: translateY(0);
	}
}

.mini-card {
	background: linear-gradient(180deg, #f8faf9, #f4f9f5);
	border: 1px solid rgba(25, 135, 84, .12);
}

.chip-group {
	display: flex;
	flex-wrap: wrap;
	gap: .5rem;
}

.chip {
	display: inline-flex;
	align-items: center;
	padding: .35rem .6rem;
	border-radius: 999px;
	background: #f1f6f3;
	color: #2f4c44;
	border: 1px solid rgba(25, 135, 84, .18);
	font-size: .85rem;
}

/* Toasts */
/* Toast action: modern gradient pill with glow */
.toast-action {
  appearance: none;
  border: 0;
  outline: 0;
  cursor: pointer;

  display: inline-flex;
  align-items: center;
  gap: .45rem;

  padding: .5rem 1rem;
  border-radius: 999px;
  font-weight: 700;
  letter-spacing: .2px;
  color: #fff;

  /* Animated gradient fill */
  --ta-from: #34d399;  /* mint/green */
  --ta-mid:  #06b6d4;  /* cyan */
  --ta-to:   #3b82f6;  /* blue */
  background: linear-gradient(135deg, var(--ta-from), var(--ta-mid), var(--ta-to));
  background-size: 200% 200%;

  /* Depth + gloss */
  box-shadow:
    0 10px 22px rgba(59, 130, 246, .35),
    inset 0 1px 0 rgba(255,255,255,.35);
  transition:
    transform .15s ease,
    box-shadow .25s ease,
    background-position .6s ease,
    opacity .2s ease;
}

.toast-action:hover {
  transform: translateY(-1px);
  background-position: 100% 0%;
  box-shadow:
    0 14px 28px rgba(59, 130, 246, .42),
    inset 0 1px 0 rgba(255,255,255,.4);
}

.toast-action:active {
  transform: translateY(0);
  box-shadow:
    0 8px 18px rgba(59, 130, 246, .35),
    inset 0 1px 0 rgba(255,255,255,.35);
}

.toast-action:focus-visible {
  outline: 2px solid rgba(255,255,255,.85);
  outline-offset: 2px;
}

.toast-action .bi { font-size: 1.05rem; }

/* Optional: harmonize gradient with toast variant */
.text-bg-success.fancy-toast .toast-action {
  --ta-from: #22c55e; /* green */
  --ta-mid:  #10b981; /* teal */
  --ta-to:   #06b6d4; /* cyan */
}
.text-bg-danger.fancy-toast .toast-action {
  --ta-from: #f43f5e; /* rose */
  --ta-mid:  #ef4444; /* red */
  --ta-to:   #fb7185; /* pink */
}
.text-bg-info.fancy-toast .toast-action {
  --ta-from: #06b6d4; /* cyan */
  --ta-mid:  #3b82f6; /* blue */
  --ta-to:   #60a5fa; /* light blue */
}

/* Popover */
.deco-popover {
	position: absolute;
	top: 100%;
	right: 0;
	z-index: 99;
	min-width: 260px;
}
</style>