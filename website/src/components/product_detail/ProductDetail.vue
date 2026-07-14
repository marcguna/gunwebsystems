<template>
  <div class="container py-4 product-detail">
    <!-- Full-page loader -->
    <transition name="fade">
      <div v-if="pageLoading" class="page-loader">
        <div class="loader-card">
          <div class="loader-image">
            <!-- <img src="@/assets/Chunk.svg" alt="Loading..." /> -->
          </div>
          <div class="loader-text">
            Preparing your product...
          </div>
        </div>
      </div>
    </transition>

    <div class="row gx-lg-5 align-items-start">
      <!-- LEFT: Gallery -->
      <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm product-gallery">
          <div class="main-image">
            <img :src="selectedImage" class="img-fluid hover-zoom" alt="Product image" loading="eager" decoding="async" />
          </div>

          <!-- Thumbnails -->
          <div class="thumb-wrapper-container position-relative">
  
            <!-- LEFT BUTTON -->
            <button class="scroll-btn left" @click="scrollLeftBtn">
              <i class="bi bi-chevron-left"></i>
            </button>


            <!-- THUMB STRIP -->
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
              >
                <img :src="img" class="thumb-img" loading="lazy" decoding="async" />
              </button>
            </div>

            <!-- RIGHT BUTTON -->
            <button class="scroll-btn right" @click="scrollRightBtn">
              <i class="bi bi-chevron-right"></i>
            </button>

          </div>
        </div>
      </div>

      <!-- RIGHT: Summary + Options -->
      <div class="col-lg-6 mb-4">
        <div class="position-lg-sticky" style="top: 1.25rem;">
          <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge text-success">Product Code</span>
            <span class="small text-muted">{{ product.NewProCode }}</span>
          </div>

          <h3 class="fw-semibold mb-1">{{ product.title }}</h3>
          <div class="text-success fs-5 fw-bold mb-3">
            <span class="badge text-success">Price From </span>
            <span class="small text-muted"> {{ currency(product.price) }}</span>
          </div>

          <!-- 1. Quantity tiers -->
          <div class="mb-4">
            <label class="form-label fw-semibold text-success" style="font-size: 1.2rem;">1. Choose Quantity</label>
            <div class="row g-2 row-cols-2 row-cols-sm-3 row-cols-md-4">
              <div class="col" v-for="(qty, i) in quantities" :key="'tier-' + i">
                <input class="btn-check" type="checkbox" :id="'qty-' + i" :value="qty" v-model="selectedQty" />
                <label class="btn btn-outline-success w-100 tier-card" :for="'qty-' + i">
                  <div class="small text-muted lh-1">Qty</div>
                  <div class="h5 mb-1">{{ qty }}</div>
                  <div class="small fw-semibold" v-if="isAdmin">{{ currency(prices[i]) }} ea</div>
                </label>
              </div>
            </div>

            <!-- Other QTY -->
            <div class="mt-3 d-flex flex-wrap align-items-center gap-2">
              <!-- CHANGE #1: Use toggleOtherQty to clear selected tiers -->
              <button class="btn btn-outline-success btn-sm btn-pill" type="button" @click="toggleOtherQty">
                <i class="bi bi-plus-circle me-1"></i> Other QTY
              </button>
              <span class="text-muted small" v-if="isAdmin">Minimum {{ minQty }}</span>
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

                  <div class="small" v-if="isAdmin">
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
            <label class="form-label fw-semibold text-success" style="font-size: 1.2rem;">2. Choose Decoration</label>
            <div class="list-group list-group-flush border rounded-3 shadow-sm">
              <label v-for="(d, i) in decoration" :key="i" class="list-group-item d-flex align-items-center">
                <input class="form-check-input me-2" type="checkbox" v-model="selectedDecoration" :value="d" />
                {{ d }}
              </label>
            </div>
          </div>

          <!-- Additional Info -->
          <div class="mb-4">
            <label class="form-label fw-semibold text-success" style="font-size: 1.2rem;">Additional Information</label>
            <textarea class="form-control" rows="3" v-model="additionalInfo" placeholder="Tell us about sizes, delivery, or special notes"></textarea>
          </div>

          <!-- Quick actions -->
          <div class="mb-4 d-flex flex-wrap gap-2">
            <button class="btn btn-outline-success btn-pill" @click="showStock = true" @mouseenter="(!stockHtml && !stockLoading) && loadStock()">
                <i class="bi bi-box-seam me-1"></i> Display Stock Count
            </button>
            <button v-if="specSheetUrl" class="btn btn-outline-secondary btn-pill" @click="openSpecSheet">
              <i class="bi bi-file-earmark-text me-1"></i> Spec Sheet
            </button>
            <button v-if="CatWalkUrl" class="btn btn-outline-secondary btn-pill" @click="openCatWalk">
              <i class="bi bi-camera-video me-1"></i> Cat Walk Video
            </button>
          </div>

          <!-- Pricing Summary -->
          <div class="p-3 mb-3 border bg-body-tertiary rounded-4 shadow-sm">
            <h6 class="mb-3">Selected Quantities</h6>
            <table class="table table-sm align-middle mb-0">
              <thead>
                <tr class="small text-muted">
                  <th class="text-start">Qty</th>
                  <th v-if="isAdmin">Unit Price</th>
                  <th v-if="isAdmin">Decoration</th>
                  <th v-if="isAdmin">Sub Total</th>
                  <th class="text-end"> </th>
                </tr>
              </thead>
              <tbody>
                <!-- Selected tier rows -->
                <tr v-for="(qty, index) in selectedQty" :key="'summary-tier-' + index">
                  <td class="text-start">{{ qty }}</td>
                  <td v-if="isAdmin">{{ currency(unitPriceFor(qty)) }}</td>

                  <td v-if="isAdmin" class="position-relative">
                    <div class="d-flex align-items-center justify-content-between">
                      <span v-if="isAdmin">{{ currency(decorationTotalForQty(qty)) }}</span>
                      <button v-if="isAdmin && selectedDecoration.length"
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

                  <td v-if="isAdmin">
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
                  <td v-if="isAdmin">{{ currency(unitPriceFor(line.qty)) }}</td>

                  <td class="position-relative">
                    <div class="d-flex align-items-center justify-content-between">
                      <span v-if="isAdmin">{{ currency(decorationTotalForQty(line.qty)) }}</span>
                      <button v-if="isAdmin && selectedDecoration.length"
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

                  <td v-if="isAdmin">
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
                
                <template v-if="isAdmin">
                  <tr v-if="lineCount > 0" class="fw-bold table-success">
                    <td colspan="3">Grand Total</td>
                    <td colspan="2">{{ currency(grandTotal) }}</td>
                  </tr>
                </template>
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
              <span v-if="!ordering">Request Quote</span>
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

            <template v-if="isAdmin">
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
            </template>
            <template v-else>
              
            </template>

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

                <div class="col-sm-6">
                  <label class="form-label">Quantity</label>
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
                    <!-- Unit price {{ currency(unitPriceFor(quote.qty)) }} (tier {{ floorTier(quote.qty) }}) -->
                  </div>
                </div>

                <!-- Inside your form -->
                <div class="col-md-6">
                  <label class="form-label">Print Colors</label>
                  <select v-model="quote.printColours" class="form-control">
                    <option value="">Select Print Colors</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4r">4 or More</option>
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label">Company</label>
                  <input type="text" class="form-control" v-model="quote.company" />
                </div>
                <div class="col-md-6">
                  <label class="form-label">State</label>
                  <input type="text" class="form-control" v-model="quote.state" />
                </div>
                <div class="col-md-6">
                  <label class="form-label">Phone</label>
                  <input type="tel" class="form-control" v-model="quote.phone" />
                </div>

                <div class="col-md-6">
                  <label class="form-label">Comments</label>
                  <textarea v-model="quote.comments" class="form-control" rows="1"></textarea>
                </div>

                <!-- reCAPTCHA -->
                <div class="col-12">
                  <div class="g-recaptcha"></div>
                </div>

                <div class="col-12 d-flex gap-2">
                  <button type="submit" class="btn btn-success btn-pill">
                    <i class="bi bi-send me-2"></i> Send Enquiry
                  </button>
                  <button type="button" class="btn btn-outline-secondary btn-pill" @click="resetQuote">
                    <i class="bi bi-arrow-counterclockwise me-2"></i> Reset
                  </button>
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
          <!-- Loading -->
          <div v-if="stockLoading" class="text-center py-4">
            <div class="spinner-border text-success" role="status"></div>
            <div class="mt-2 small text-muted">Fetching live stock...</div>
          </div>

          <!-- Error -->
          <div v-else-if="stockError" class="alert alert-danger mb-0">
            {{ stockError }}
          </div>

          <!-- Injected supplier HTML (sanitized) -->
          <div v-else ref="stockContainer" v-html="stockHtml"></div>
        </div>
      </div>
    </div>

    <!-- Toasts -->
    <div class="toast-container position-fixed end-0 p-3" style="bottom: 25%; z-index: 1100;">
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
              <div v-if="t.actions && t.actions.length" class="mt-2 d-flex flex-column gap-2">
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
// Import necessary Vue functions for reactivity and lifecycle hooks
import { ref, computed, onMounted, onBeforeUnmount, watch, nextTick } from 'vue'
// Import router hooks to access route parameters and router instance
import { useRoute, useRouter } from 'vue-router'
// Import axios instance for making API requests
import apiClient from '@/axios'

import { useSeoMeta } from '@unhead/vue'
// Emit to parent when initial data is loaded
// Define events that this component can emit to its parent
const emit = defineEmits(['loaded'])

// ✅ use cart store
import { useCartStore } from '@/composables/useCartStore'

// get access to fetchCount so we can re-pull from backend
const { fetchCount } = useCartStore()

// ✅ use admin auth store
import { useAdminAuth } from '@/composables/useAdminAuth'

// Reactive reference to track admin status
const { isAdmin, adminUser } = useAdminAuth()

// Local full-page loader state (internal to this component)
const pageLoading = ref(true)

/* ---------------- API + product mapping ---------------- */
// Get the current route object
const route = useRoute()
// Get the router instance
const router = useRouter()
// Local fallback asset for images
// Define a constant for the local fallback image URL
const LOCAL_FALLBACK = new URL('../../assets/product/1.jpg', import.meta.url).href
// Exposed to template
// Reactive reference for the product data object
const product = ref({
  sku: '',               // Product SKU/code
  NewProCode: '',        // New product code for cart (same as SKU or prod_product_code)
  title: '',             // Product title/name
  price: 0,              // Starting "From" price after margin
  description: '',       // Product description
  supplierCode: '',      // Supplier's code for the product
  supplierName: '',      // Name of the supplier
  selectedImage: '',     // Currently selected main image URL
  fallback: LOCAL_FALLBACK, // Fallback image if others fail
})
// Keep supplier margin for tier + decoration calc (factor, default 1)
// Reactive reference for the supplier margin factor
const supplierMargin = ref(1)

// NEW: system master from backend (can be a number or { sysm_value })
const systemMaster = ref(null)
const threshold = computed(() => {
  const sm = systemMaster.value
  const raw = sm && typeof sm === 'object' ? (sm.sysm_value ?? sm.value ?? sm) : sm
  const n = Number(raw)
  return Number.isFinite(n) ? n : 0
})

/* ---------------- Helpers ---------------- */
// Helper function to convert value to number, defaulting to 0 if invalid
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

/* ----------------------------------------
   Helpers
---------------------------------------- */

// Extract filename from path
function getImageFileName(path) {
  if (!path) return ''
  const clean = String(path).split('?')[0]
  return clean.split('/').pop() || ''
}

// Normalize URL (fix slashes + force https)
function normalizeUrl(u) {
  if (!u) return ''
  return String(u)
    .replace(/\\\//g, '/')
    .replace(/^http:\/\//i, 'https://')
    .trim()
}

// Join base + path safely
function joinUrl(base, path) {
  if (!path) return ''
  if (/^https?:\/\//i.test(path)) return path
  if (!base) return path
  return `${String(base).replace(/\/$/, '')}/${String(path).replace(/^\//, '')}`
}

/* ----------------------------------------
   Image URL Builders
---------------------------------------- */

const LOCAL_BASE_URL = 'https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/'
// Local image (your server)
function getLocalImageUrl(supplierCode, imageName) {
  const fn = getImageFileName(imageName)
  if (!supplierCode || !fn) return ''
  return `${LOCAL_BASE_URL}product_images/thum_images/${supplierCode}/${fn}`
}

// External server image
function getServerImageUrl(supplierCode, imageName) {
  const fn = getImageFileName(imageName)
  if (!supplierCode || !fn) return ''
  return `https://www.mypromosearch.com.au/vcquotesystem/resources/product_images/${supplierCode}/${fn}`
}

/* ----------------------------------------
   Resolver (MAIN LOGIC)
---------------------------------------- */

function resolveProductImage(raw) {
  const supplierCode = raw?.prod_supplier_code ?? raw?.supp_code ?? ''
  const imageName = raw?.prod_image1 ?? ''
  const pathType = raw?.supp_product_image_path ?? ''

  let url = ''

  if (pathType === 'image_local_path') {
    url = getLocalImageUrl(supplierCode, imageName)
  } 
  else if (pathType === 'image_server_path') {
    url = getServerImageUrl(supplierCode, imageName)
  } 
  else {
    // fallback strategy (try local first, then server)
    url = getLocalImageUrl(supplierCode, imageName) 
       || getServerImageUrl(supplierCode, imageName)
  }

  return normalizeUrl(url)
}

/* ----------------------------------------
   Map Product
---------------------------------------- */

// ✅ SEO
const metaTitle = ref('')
const metaDescription = ref('')
const metaKeywords = ref('')

useSeoMeta({
  title: () => metaTitle.value,

  description: () => metaDescription.value,

  keywords: () => metaKeywords.value,

  ogTitle: () => metaTitle.value,

  ogDescription: () => metaDescription.value,

  ogType: 'product',

  twitterCard: 'summary_large_image',

  twitterTitle: () => metaTitle.value,

  twitterDescription: () => metaDescription.value,
})

const mapProduct = (raw) => {
  
  const basePrice = toNum(raw?.prod_from_price) || toNum(raw?.price) || 0
  const margin = toNum(raw?.prod_supp_margin) || toNum(raw?.supp_margin) || 1

  supplierMargin.value = margin
  const defaultMain = resolveProductImage(raw)

  return {
    sku: raw?.prod_product_code ?? raw?.product_code ?? raw?.sku ?? '',
    title: raw?.product_name ?? raw?.prod_name ?? raw?.title ?? '',
    seoTitle: raw?.prod_seo_title ?? raw?.seo_title ?? '',
    price: applyMargin(basePrice, margin),
    description: raw?.prod_long_description ?? raw?.prod_description ?? raw?.description ?? '',
    supplierCode: raw?.prod_supplier_code ?? raw?.supp_code ?? '',
    supplierName: raw?.supp_name ?? '',
    selectedImage: defaultMain || '',
    fallback: LOCAL_FALLBACK,
    NewProCode: (
                  raw?.prod_product_code ??
                  raw?.product_code ??
                  raw?.sku ??
                  ''
                ).replace(/_[^_]+$/, '')
  }
}

/* FETCH */
const fetchProductDetail = async () => {
  pageLoading.value = true
  try {
    const id = route.params.id
    const response = await apiClient.get(`product-detail/${id}`)

    // NEW: read systemMaster early so preselect uses the threshold
    systemMaster.value = response.data?.systemMaster ?? null

    // Set Spec Sheet & Cat Walk URLs
    specSheetUrl.value = normalizeUrl(response.data?.prodSpecSheet || '')
    CatWalkUrl.value = normalizeUrl(response.data?.CatWalk || '')

    // Reuse stock HTML from this response — avoid a second full product-detail call
    if (response.data?.prodStockCount && typeof response.data.prodStockCount === 'string') {
      const clean = sanitizeStockHtml(response.data.prodStockCount)
      stockHtml.value = clean
      setCachedStock(clean)
    }

    const raw = response.data?.product
    if (raw) {

      product.value = mapProduct(raw)

      selectedImage.value =
        product.value.selectedImage || placeholderImg

      // ✅ SEO TITLE
      metaTitle.value =
        raw?.product_name ??
        raw?.prod_name ??
        raw?.title ??
        'Product Detail'

      // ✅ SEO DESCRIPTION
      metaDescription.value =
        raw?.prod_long_description ??
        raw?.prod_description ??
        raw?.description ??
        'Browse product details.'

      // ✅ SEO KEYWORDS
      metaKeywords.value = [
        raw?.product_name,
        raw?.prod_name,
        raw?.prod_supplier_code,
        raw?.supp_name,
        raw?.prod_product_code,
        'promotional products',
        'custom branding',
        'corporate gifts'
      ]
        .filter(Boolean)
        .join(', ')
    }

    const rows = response.data?.qtyDetail || []
    await loadQtyTiers(rows, supplierMargin.value) // preselect now respects threshold

    const decRaw = response.data?.Decoration || []
    decorationsData.value = mapDecorationData(decRaw)
    decoration.value = decorationsData.value.map(d => d.name)
    selectedDecoration.value = selectedDecoration.value.filter(n =>
      decorationsData.value.some(d => d.name === n)
    )

    // CHANGE #2: Auto-preselect decoration if only one and it is "Print Included"
    if (decorationsData.value.length === 1) {
      const onlyDeco = decorationsData.value[0]
      if ((onlyDeco?.name || '').trim().toLowerCase() === 'print included') {
        selectedDecoration.value = [onlyDeco.name]
      }
    }

    const rawAlt = response.data?.newAlternativeImage
    await setGallery(rawAlt, raw, product.value.selectedImage)
  } catch (err) {
    console.error('Error fetching product detail:', err)
    if (!images.value.length) {
      images.value = [placeholderImg]
      selectedImage.value = images.value[0]
    }
  } finally {
    if (!selectedImage.value) {
      if (!images.value.length) images.value = [placeholderImg]
      selectedImage.value = images.value[0] || placeholderImg
    }
    pageLoading.value = false
    emit('loaded')
  }
}

onMounted(fetchProductDetail)
watch(() => route.params.id, () => {
  specSheetUrl.value = ''
})

/* Quantity tiers */
const quantities = ref([])
const prices = ref([])
const selectedQty = ref([])

// NEW: visible tiers according to threshold (for rendering only)
const visibleTiers = computed(() => {
  const th = threshold.value || 0
  const qs = quantities.value
  const ps = prices.value

  let out = qs.map((q, i) => ({ qty: q, price: ps[i] }))
              .filter(t => t.qty >= th)

  // 🔥 fallback if empty
  if (!out.length) {
    out = qs.map((q, i) => ({ qty: q, price: ps[i] }))
  }

  return out
})
const visibleQuantities = computed(() => visibleTiers.value.map(t => t.qty))
const visiblePrices = computed(() => visibleTiers.value.map(t => t.price))

async function loadQtyTiers(rows, margin) {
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

    // CHANGED: Auto-preselect the first tier >= systemMaster threshold
    const th = threshold.value || 0
    const idxFirstEligible = tiers.findIndex(t => t.qty >= th)
    if (idxFirstEligible !== -1) {
      selectedQty.value = [tiers[idxFirstEligible].qty]
    } else if (tiers.length >= 2) {
      // fallback to your original behavior: 2nd tier
      selectedQty.value = [tiers[1].qty]
    } else if (tiers.length === 1) {
      selectedQty.value = [tiers[0].qty]
    } else {
      selectedQty.value = []
    }

    await nextTick()
  } else {
    quantities.value = []
    prices.value = []
    selectedQty.value = []
  }

  if (customQty.value < minQty.value) customQty.value = minQty.value
  if (quote.value.qty < minQty.value) quote.value.qty = minQty.value
}

// Guide Price Range (uses margined prices[]: first = highest price, last = lowest price)
const guidePriceLow = computed(() => {
  const ps = prices.value
  return ps.length ? ps[ps.length - 1] : 0 // last tier price (highest qty)
})
const guidePriceHigh = computed(() => {
  const th = threshold.value || 0
  const qs = quantities.value
  const ps = prices.value

  const idx = qs.findIndex(q => q >= th)
  return idx !== -1 ? ps[idx] : (ps[0] || 0)
})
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
// Constant for labels to stop at in description parsing
const LABEL_STOPS = ['Material','Materials','Fabric','Colours','Colors','Sizes','Size','Inner packaging','Packaging','Box dimension','Box dimensions','Carton','Features','Feature','features','feature']
// Function to convert HTML to plain text
function htmlToText(html) {
  if (!html) return ''                           // Return empty if no HTML
  const input = String(html)                     // Convert to string
  try {
    const doc = new DOMParser().parseFromString(input, 'text/html') // Parse HTML
    const text = doc.body.textContent || ''      // Get text content
    return text.replace(/\u00a0/g, ' ').replace(/\s+/g, ' ').trim() // Normalize spaces
  } catch {
    let s = input.replace(/<script[\s\S]*?<\/script>/gi, '') // Remove scripts
      .replace(/<style[\s\S]*?<\/style>/gi, '')  // Remove styles
      .replace(/<br\s*\/?>/gi, '\n')             // Replace br with newline
      .replace(/<\/p>/gi, '\n')                  // Replace p end with newline
      .replace(/<\/li>/gi, '\n')                 // Replace li end with newline
    if (typeof s === 'string') {
      s = s.replace(/<[^>]+>/g, '')              // Strip remaining tags
    }
    if (typeof window !== 'undefined') {         // If in browser
      const ta = document.createElement('textarea') // Create textarea
      ta.innerHTML = s                           // Set HTML
      s = ta.value                               // Get decoded value
    }
    return s.replace(/\u00a0/g, ' ').replace(/\s+/g, ' ').trim() // Normalize
  }
}
// Computed for plain description text
const descriptionPlain = computed(() => htmlToText(product.value.description || ''))
// Function to trim ending punctuation
function trimEndPunct(s) { return String(s).replace(/\s*(?:[.;,]+)\s*$/, '') }
// Function to clean value string
function cleanValue(s) {
  return trimEndPunct(String(s).replace(/\s+/g, ' ').replace(/([a-z])([A-Z])/g, '$1 $2').replace(/\s*\/\s*/g, ' / ').trim())
}
// Function to extract section from description using regex
function extractSection(desc, labelVariants) {
  if (!desc) return ''                           // Return empty if no desc
  const label = Array.isArray(labelVariants) ? labelVariants.join('|') : labelVariants // Join labels for regex
  const stops = LABEL_STOPS.join('|')            // Join stops
  const re = new RegExp(`(?:${label})\\s*:\\s*([\\s\\S]*?)(?=(?:${stops})\\s*:|$)`, 'i') // Build regex
  const m = desc.match(re)                       // Match
  if (!m) return ''                              // Return empty if no match
  return cleanValue(m[1])                        // Clean and return captured group
}
// Function to parse feature list from raw string
function parseFeatureList(raw) {
  if (!raw) return []                            // Return empty if no raw
  let s = String(raw).trim()                     // Trim string
  if (/^\s*```math/.test(s)) {                   // If looks like JSON (odd check, perhaps typo for json)
    try { const parsed = JSON.parse(s); if (Array.isArray(parsed)) return parsed.map(x => trimEndPunct(String(x).trim())).filter(Boolean) } catch {} // Parse and process if array
  }
  s = s.replace(/^\s*```math/, '');            // Remove ```math
  return s.split(/(?:,|;|•|\.)\s*/g).map(x => trimEndPunct(x.trim())).filter(Boolean) // Split and clean list
}
// Computed for parsed specs
const specs = computed(() => {
  const d = descriptionPlain.value               // Get plain desc
  let material = extractSection(d, ['Material', 'Materials', 'Fabric']) // Extract material
  const colours = extractSection(d, ['Colours', 'Colors']) // Extract colours
  const sizes = extractSection(d, ['Sizes', 'Size']) // Extract sizes
  const packaging = extractSection(d, ['Inner packaging', 'Packaging']) // Extract packaging
  const dimensions = extractSection(d, ['Box dimension', 'Box dimensions', 'Carton']) // Extract dimensions
  if (!material) {                               // Fallback for material
    const mf = d.match(/Made\s+from\s+([^\.]+)\./i) // Regex match
    if (mf) material = cleanValue(mf[1])        // Set if found
  }
  const featuresRaw = extractSection(d, ['Features?', 'Feature']) // Extract features
  const features = parseFeatureList(featuresRaw) // Parse features
  return { material, colours, sizes, packaging, dimensions, features } // Return specs object
})
// Computed for specs list for template
const specsList = computed(() => {
  const out = []                                 // Initialize array
  if (specs.value.material) out.push({ label: 'Material', value: specs.value.material }) // Add material
  if (specs.value.sizes) out.push({ label: 'Sizes', value: specs.value.sizes }) // Add sizes
  if (specs.value.colours) out.push({ label: 'Colours', value: specs.value.colours }) // Add colours
  if (specs.value.packaging) out.push({ label: 'Packaging', value: specs.value.packaging }) // Add packaging
  if (specs.value.dimensions) out.push({ label: 'Dimensions', value: specs.value.dimensions }) // Add dimensions
  if (specs.value.features?.length) out.push({ label: 'Features', value: specs.value.features }) // Add features
  return out                                     // Return list
})
// Computed for main description (before specs)
const descriptionMain = computed(() => {
  const d = descriptionPlain.value               // Get plain desc
  const labels = LABEL_STOPS.join('|')           // Join labels
  const re = new RegExp(`([\\s\\S]*?)(?=(?:${labels})\\s*:|$)`, 'i') // Regex for main part
  const m = d.match(re)                          // Match
  const main = m ? m[1] : d                      // Get main or full
  return trimEndPunct(main.replace(/\s+/g, ' ').trim()) // Clean
})

/* GALLERY */
const images = ref([]); 
const selectedImage = ref(''); 
const selectedThumbIndex = ref(0)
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
  const combined = [...new Set((primary ? [primary] : []).concat(alt, baseImgs).map(normalizeUrl).filter(Boolean))]

  // Show immediately — do not block page on image probes
  images.value = combined.length ? combined : [placeholderImg]
  selectedThumbIndex.value = 0
  selectedImage.value = images.value[0]

  // Validate in background and prune broken URLs
  filterValidImages(combined).then((valid) => {
    if (!valid.length) return
    images.value = valid
    if (!valid.includes(selectedImage.value)) {
      selectedThumbIndex.value = 0
      selectedImage.value = valid[0]
    }
  }).catch(() => {})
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
// Computed min quantity
const minQty = computed(() => quantities.value.length ? Math.min(...quantities.value) : 1)
// Ref for additional info textarea
const additionalInfo = ref('')
// Ref for custom quantity lines
const customLines = ref([])
// Ref to show custom qty input
const showCustomQty = ref(false)
// Ref for custom qty value
const customQty = ref(minQty.value)
// Constant for contact link
const contactHref = '/contact-us'
// Function to format currency
const currency = (v) => `$${toNum(v).toFixed(2)}`
// Function to find tier index for qty
const findTierIndex = (qty) => {
  const q = Math.max(toNum(qty), minQty.value)   // Adjust qty
  let idx = 0                                    // Start at 0
  for (let i = 0; i < quantities.value.length; i++) { if (quantities.value[i] <= q) idx = i; else break } // Find last matching
  return idx                                     // Return index
}
// Function to get floor tier for qty
const floorTier = (qty) => quantities.value[findTierIndex(qty)]
// Function to get unit price for qty
const unitPriceFor = (qty) => {
  if (!quantities.value.length || !prices.value.length) return 0 // Return 0 if no data
  const idx = findTierIndex(qty)                 // Get index
  return prices.value[idx] || 0                  // Return price or 0
}
// Function to calculate subtotal for tier qty
function subTotalForTierQty(qty) {
  const q = toNum(qty)                           // Convert
  const baseUnit = unitPriceFor(q) || 0          // Get base unit
  const baseTotal = +(q * baseUnit).toFixed(2)   // Base total
  return +(baseTotal + decorationTotalForQty(q)).toFixed(2) // Add deco total
}
// Function to calculate subtotal for custom qty (same as above)
function subTotalForCustomQty(qty) {
  const q = toNum(qty)
  const baseUnit = unitPriceFor(q) || 0
  const baseTotal = +(q * baseUnit).toFixed(2)
  return +(baseTotal + decorationTotalForQty(q)).toFixed(2)
}
// Computed total for selected tiers
const selectedTotal = computed(() =>
  selectedQty.value.reduce((sum, qty) => sum + subTotalForTierQty(qty), 0) // Sum subtotals
)
// Computed total for custom lines
const customTotal = computed(() =>
  customLines.value.reduce((sum, line) => sum + subTotalForCustomQty(line.qty), 0) // Sum subtotals
)
// Computed grand total
const grandTotal = computed(() => +(selectedTotal.value + customTotal.value).toFixed(2))
// Computed line count
const lineCount = computed(() => selectedQty.value.length + customLines.value.length)
// Computed quote selections summary
const quoteSelections = computed(() => {
  const tiers = selectedQty.value.map((q) => `${q} @ ${currency(unitPriceFor(q))}`) // Tier strings
  const customs = customLines.value.map((l) => `${l.qty} @ ${currency(unitPriceFor(l.qty))}`) // Custom strings
  return [...tiers, ...customs]                  // Combine
})

/* Thumbs interactions */
const thumbContainer = ref(null)
const showLeft = ref(false)
const showRight = ref(true)

let isDragging = false
let startX = 0
let scrollLeft = 0

// Select image
const selectImage = (i) => {
  selectedImage.value = images.value[i]
  selectedThumbIndex.value = i
}

// Start drag
const startDrag = (e) => {
  isDragging = true
  startX = e.type.includes('mouse') ? e.pageX : e.touches[0].pageX
  scrollLeft = thumbContainer.value?.scrollLeft || 0
}

// Drag move
const onDrag = (e) => {
  if (!isDragging) return
  e.preventDefault()

  const x = e.type.includes('mouse') ? e.pageX : e.touches[0].pageX
  const walk = (startX - x) * 1.5

  if (thumbContainer.value) {
    thumbContainer.value.scrollLeft = scrollLeft + walk
    updateScrollButtons() // ✅ update arrows while dragging
  }
}

// Stop drag
const stopDrag = () => {
  isDragging = false
}

// Scroll buttons
const scrollLeftBtn = () => {
  if (!thumbContainer.value) return

  thumbContainer.value.scrollBy({
    left: -150,
    behavior: 'smooth'
  })
}

const scrollRightBtn = () => {
  if (!thumbContainer.value) return

  thumbContainer.value.scrollBy({
    left: 150,
    behavior: 'smooth'
  })
}

// Show/hide arrows
const updateScrollButtons = () => {
  const el = thumbContainer.value
  if (!el) return

  showLeft.value = el.scrollLeft > 0
  showRight.value = el.scrollLeft + el.clientWidth < el.scrollWidth
}

// Lifecycle
onMounted(() => {
  const el = thumbContainer.value
  if (!el) return

  // Update on scroll (best way)
  el.addEventListener('scroll', updateScrollButtons)

  // Initial check
  updateScrollButtons()
})


// Function to remove qty from selected
const removeQty = (qty) => { selectedQty.value = selectedQty.value.filter((q) => q !== qty) }
// Increment custom qty
const incCustom = () => (customQty.value = (customQty.value || minQty.value) + 1)
// Decrement custom qty
const decCustom = () => (customQty.value = Math.max(minQty.value, (customQty.value || minQty.value) - 1))
// Normalize custom qty
const normalizeCustom = () => {
  if (!Number.isFinite(customQty.value)) customQty.value = minQty.value // Set to min if invalid
  customQty.value = Math.max(minQty.value, Math.floor(customQty.value)) // Floor and min
}
// Add custom line
const addCustomLine = () => { normalizeCustom(); if (customQty.value >= minQty.value) customLines.value.push({ qty: customQty.value }) }
// Remove custom line by index
const removeCustomLine = (i) => customLines.value.splice(i, 1)
// Function to block invalid keys in number inputs
const blockInvalidKeys = (e) => {
  const allowed = ['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight'] // Allowed keys
  if (allowed.includes(e.key)) return             // Allow
  if (!/^\d$/.test(e.key)) e.preventDefault()    // Block non-digit
}
// Ref to show stock modal
const showStock = ref(false)

/* Quick Quote */
// Ref for quote form data
const quote = ref({ 
  name: '', 
  email: '', 
  phone: '', 
  company: '', 
  state: '',           
  qty: minQty.value, 
  printColours: '',     // Fixed: should be 'printColours' not 'printColors'
  comments: ''         // New field for additional comments
})

// Add reCAPTCHA token storage
const recaptchaToken = ref('')
const recaptchaWidgetId = ref(null)

// Normalize quote qty
const normalizeQuoteQty = () => {
  if (!Number.isFinite(quote.value.qty)) quote.value.qty = minQty.value
  quote.value.qty = Math.max(minQty.value, Math.floor(quote.value.qty))
}

// Increment quote qty
const quoteQtyInc = () => (quote.value.qty = (quote.value.qty || minQty.value) + 1)

// Decrement quote qty
const quoteQtyDec = () => (quote.value.qty = Math.max(minQty.value, (quote.value.qty || minQty.value) - 1))

// Ref for quote sent status
const quoteSent = ref(false)

// Reset quote form including new fields
const resetQuote = () => { 
  quote.value = { 
    name: '', 
    email: '', 
    phone: '', 
    company: '', 
    state: '',
    qty: minQty.value, 
    printColours: '',     // Fixed: should be 'printColours'
    comments: ''         // New field for additional comments
  }
  quoteSent.value = false
}

function loadRecaptchaScript() {
  return new Promise((resolve) => {
    if (window.grecaptcha) return resolve()
    const script = document.createElement('script')
    script.src = 'https://www.google.com/recaptcha/api.js?render=explicit'
    script.async = true
    script.defer = true
    script.onload = resolve
    document.head.appendChild(script)
  })
}

onMounted(async () => {
  await loadRecaptchaScript()

  const init = setInterval(() => {
    const el = document.querySelector('.g-recaptcha')
    if (window.grecaptcha && window.grecaptcha.render && el) {
      clearInterval(init)
      recaptchaWidgetId.value = grecaptcha.render(el, {
        sitekey: '6Lc7mPErAAAAAIbjPLW2UivJDQChr9u0-arY8vZC', // ✅ Your site key
      })
      console.log('reCAPTCHA initialized ✅', recaptchaWidgetId.value)
    }
  }, 300)
})

// Submit quote with reCAPTCHA and API integration
const submitQuote = async () => {
  normalizeQuoteQty()

  const token = grecaptcha.getResponse(recaptchaWidgetId.value)
  if (!token) {
    notifyError('Please complete the reCAPTCHA verification')
    return
  }

  // Validate required fields
  if (!quote.value.name || quote.value.name.trim() === '') {
    notifyError('Please enter your name')
    return
  }

  if (!quote.value.email || quote.value.email.trim() === '') {
    notifyError('Please enter your email')
    return
  }

  if (!quote.value.printColours || quote.value.printColours.trim() === '') {
    notifyError('Please select print colors')
    return
  }

  try {
    const requestData = {
      QuickQuote_FullName: quote.value.name.trim(),
      QuickQuote_Email: quote.value.email.trim(),
      proCode: product.value?.sku || '',
      proSeo: route.params?.id || '',
      proName: product.value?.title || '',
      QuickQuote_Quantity: parseInt(quote.value.qty),
      QuickQuote_PrintColours: quote.value.printColours.trim(),
      QuickQuote_Company: quote.value.company ? quote.value.company.trim() : '',
      QuickQuote_State: quote.value.state ? quote.value.state.trim() : '',
      QuickQuote_TelNumber: quote.value.phone ? quote.value.phone.trim() : '',
      QuickQuote_Comments: quote.value.comments ? quote.value.comments.trim() : '',
      'g-recaptcha-response': token
    };

    console.log('Sending request data:', requestData);

    const response = await apiClient.post('/QuickQuote', requestData);

    // ✅ Use notifySuccess here
    notifySuccessQuickQuote('Your enquiry has been sent successfully!')

    resetQuote()
    
    if (recaptchaWidgetId.value !== null) {
      grecaptcha.reset(recaptchaWidgetId.value)
    }
    
  } catch (error) {
    console.error('Quick Quote Error:', error);
    
    let errorMessage = 'Failed to send enquiry. Please try again.'
    
    if (error.response?.data?.message) {
      errorMessage = error.response.data.message
    } else if (error.response?.data?.errors) {
      console.log('Validation errors:', error.response.data.errors)
      errorMessage = 'Please check your input and try again.'
    }

    // ❌ Use notifyError here
    notifyError(errorMessage)
    
    if (recaptchaWidgetId.value !== null) {
      grecaptcha.reset(recaptchaWidgetId.value)
    }
  }
}

// Function for success notification
function notifySuccessQuickQuote(message, opts = {}) {
  return pushToast({
    title: 'Success',
    message,
    variant: 'success',
    icon: 'bi-send-check-fill',
    timeout: 6000, // 6 seconds
    ...opts
  })
}

// Watch minQty to adjust customs and quote
watch(minQty, (v) => {
  if (customQty.value < v) customQty.value = v
  if (quote.value.qty < v) quote.value.qty = v
})

/* ---------------- CART (stateless) ---------------- */
// Constant for cart API endpoint
const CART_API = '/cart'
// Function to get or create session ID
function getOrCreateSessionId() {
  const k = 'cart_session_id'                    // Key
  let id = localStorage.getItem(k)               // Get from storage
  if (!id) { id = 'cs_' + Math.random().toString(36).slice(2) + Date.now().toString(36); localStorage.setItem(k, id) } // Create if missing
  return id                                      // Return ID
}
// Function to build cart payload
function buildCartPayload() {
  const payload = {                              // Initialize payload
    proCode: product.value.sku,                  // Product code
    cart_session_id: getOrCreateSessionId(),     // Session ID
    quantity: [],                                // Quantity lines
    decoName: [],                                // Deco per line
    additionalInfo: (additionalInfo.value || '').trim(), // Trimmed info
  }

  // ✅ Attach client id if logged in
  const clientId = localStorage.getItem("client_id")
  if (clientId) {
    payload.client_id = clientId
  }

  const addRow = (qty) => {                      // Helper to add row
    const q = toNum(qty)                         // Convert qty
    const baseUnit = unitPriceFor(q) || 0        // Base unit
    const decoUnit = decorationUnitSumForQty(q) || 0 // Deco unit sum
    const setupSum = decorationSetupSum() || 0   // Setup sum
    const unitWithDeco = +(baseUnit + decoUnit).toFixed(2) // Total unit
    const lineTotal = +(q * unitWithDeco + setupSum).toFixed(2) // Line total
    payload.quantity.push(`${q}-${lineTotal.toFixed(2)}`) // Add qty-total string
    const decList = selectedDecorationData.value.map((d) => { // Map decos
      const unit  = +decorationUnitPriceFor(d, q).toFixed(2) // Unit
      const setup = +applyMargin(d.setup || 0, supplierMargin.value).toFixed(2) // Setup
      return { name: d.name, unit, setup }       // Deco object
    })
    payload.decoName[payload.quantity.length - 1] = decList.length ? JSON.stringify(decList) : '' // Stringify if any
  }
  selectedQty.value.forEach((q) => addRow(q))    // Add tiers
  customLines.value.forEach((l) => addRow(l.qty)) // Add customs
  return payload                                 // Return payload
}

/* Toasts (nice, auto-hide) */
const toasts = ref([])
const variantClass = (v) => `text-bg-${v || 'success'}`

function pushToast({ title = '', message = '', variant = 'success', icon = 'bi-info-circle', timeout = 4000, actions = [] } = {}) {
  const id = Date.now() + Math.random()          // Unique ID
  const toast = { id, title, message, variant, icon, actions } // Toast object
  toasts.value.push(toast)                       // Add to list
  if (timeout > 0) {                             // If timeout
    toast._timer = setTimeout(() => removeToast(id), timeout) // Set auto-remove
  }
  return id                                      // Return ID
}
// Function to remove toast by ID
function removeToast(id) {
  const i = toasts.value.findIndex(t => t.id === id) // Find index
  if (i !== -1) {                                // If found
    const t = toasts.value[i]                    // Get toast
    if (t?._timer) clearTimeout(t._timer)        // Clear timer
    toasts.value.splice(i, 1)                    // Remove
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
  if (!payload.quantity.length) return notifyError('Please select at least one quantity.')

  ordering.value = true
  try {
    const res = await apiClient.post('/cart', payload)
    const inserted = res?.data?.inserted || payload.quantity.length
    await fetchCount()
    notifySuccess(`${inserted} line${inserted>1?'s':''} added to cart`, {
      actions: [
        {
          label: 'View More Products',
          icon: 'bi-basket',
          onClick: () => router.push('/products')
        },

        {
          label: 'View Quote Request',
          icon: 'bi-cart2',
          onClick: () => router.push('/cart')
        }

      ]
    })
  } catch (err) {
    notifyError('Failed: ' + (err?.message ?? 'Please try again'))
  } finally {
    ordering.value = false
  }
}

// --- Stock modal state ---
const stockHtml = ref('')
const stockLoading = ref(false)
const stockError = ref('')
const stockContainer = ref(null)

// Local cache (10 minutes)
const STOCK_TTL_MS = 10 * 60 * 1000
const stockCacheKey = () => `stock:${route.params.id}`

function getCachedStock() {
  try {
    const raw = localStorage.getItem(stockCacheKey())
    if (!raw) return null
    const obj = JSON.parse(raw)
    if (!obj?.html || !obj?.t) return null
    if (Date.now() - obj.t > STOCK_TTL_MS) {
      localStorage.removeItem(stockCacheKey())
      return null
    }
    return obj.html
  } catch {
    return null
  }
}
function setCachedStock(html) {
  try {
    localStorage.setItem(stockCacheKey(), JSON.stringify({ html, t: Date.now() }))
  } catch {}
}

// One-flight + cancel support
let stockRequestPromise = null
let stockAbortController = null

// When modal opens, fetch once and wire the select behavior
watch(showStock, async (open) => {
  if (open) {
    await loadStock()
    // Wire up the select/tables after DOM updates
    setTimeout(wireStockDom, 0)
  }
})

// Reset cached stock when product changes and cancel any in-flight
watch(() => route.params.id, () => {
  try { stockAbortController?.abort() } catch {}
  stockRequestPromise = null
  stockHtml.value = ''
  stockError.value = ''
  stockLoading.value = false

  // Prefetch in background so modal opens instantly later
  scheduleStockPrefetch()
})

// Background prefetch on idle (so modal is instant)
function scheduleStockPrefetch() {
  if (stockHtml.value || stockLoading.value) return
  const runner = () => { loadStock().catch(() => {}) }
  if (typeof requestIdleCallback === 'function') {
    requestIdleCallback(runner, { timeout: 2000 })
  } else {
    setTimeout(runner, 800)
  }
}

// Fetch stock HTML from backend (same endpoint as your product detail)
async function loadStock() {
  // Use cached value if present
  if (stockHtml.value) return
  const cached = getCachedStock()
  if (cached) {
    stockHtml.value = cached
    stockError.value = ''
    stockLoading.value = false
    return
  }

  // Avoid duplicate requests
  if (stockRequestPromise) return stockRequestPromise

  stockLoading.value = true
  stockError.value = ''

  // Cancel previous request if any
  try { stockAbortController?.abort() } catch {}
  stockAbortController = new AbortController()

  const id = route.params.id

  stockRequestPromise = (async () => {
    try {
      const res = await apiClient.get(`/product-detail/${id}`, { signal: stockAbortController.signal })
      const html = res?.data?.prodStockCount
      if (!html || typeof html !== 'string') {
        throw new Error('Stock information is not available.')
      }
      const clean = sanitizeStockHtml(html)
      stockHtml.value = clean
      setCachedStock(clean)
      
    } catch (err) {
      // axios abort signals come through as CanceledError/ERR_CANCELED
      if (err?.name === 'CanceledError' || err?.code === 'ERR_CANCELED') return
      stockError.value = err?.response?.data?.message || err?.message || 'Failed to load stock.'
    } finally {
      stockLoading.value = false
      stockRequestPromise = null
    }
  })()

  return stockRequestPromise
}

// Remove <script> tags from the supplier HTML
function sanitizeStockHtml(raw) {
  if (typeof raw !== 'string') return ''
  const div = document.createElement('div')
  div.innerHTML = raw
  // Strip any scripts (CDN jQuery + inline)
  div.querySelectorAll('script').forEach(s => s.remove())
  return div.innerHTML
}

// Make the color <select> control toggle the .biz-color-tables (no jQuery)
function wireStockDom() {
  if (!stockContainer.value) return
  const root = stockContainer.value
  const select = root.querySelector('#view_stock_level_by_color')
  const tables = root.querySelectorAll('.biz-color-tables')

  const update = () => {
    tables.forEach(t => (t.style.display = 'none'))
    if (!select) return
    const active = root.querySelector(`#table_${select.value}`)
    if (active) active.style.display = ''
  }

  if (select) {
    // Avoid duplicate handlers if modal re-opens
    select.removeEventListener('change', update)
    select.addEventListener('change', update)
  }
  update()
}

// Optional: instant feel on hover without changing your button behavior
// If you want, add @mouseenter="if (!stockHtml && !stockLoading) loadStock()" to the button.

// Spec sheet URL (hide button if empty)
const specSheetUrl = ref('')
const CatWalkUrl = ref('')

function openSpecSheet() {
  const url = specSheetUrl.value
  if (!url) return
  window.open(url, '_blank', 'noopener,noreferrer')
}

function openCatWalk() {
  const url = CatWalkUrl.value
  if (!url) return
  window.open(url, '_blank', 'noopener,noreferrer')
}

/* ---------- SMALL CHANGES REQUESTED ---------- */
// CHANGE #1: When clicking "Other QTY", clear any preselected tier quantities
function toggleOtherQty() {
  showCustomQty.value = !showCustomQty.value
  if (showCustomQty.value) {
    selectedQty.value = []
  }
}
</script>

<style scoped>
:root {
	--brand: var(--theme-color) !important;;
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
	background: linear-gradient(135deg, var(--theme-color) , var(--theme-color) 55%, var(--theme-color));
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
	background-color: var(--button-color) !important;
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
  background: rgba(0,0,0,0.6);
  z-index: 9999;
  padding: 20px;
}

.stock-modal-content {
  width: 100%;
  max-width: 1000px;

  /* 🔥 reduce popup height */
  max-height: 85vh;

  overflow: hidden;
  border-radius: 12px;
}

/* 🔥 scroll area */
.stock-modal-content .card-body {
  overflow-y: auto;
  max-height: calc(85vh - 70px);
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
	background: linear-gradient(90deg, var(--theme-color) , var(--theme-color) 55%, var(--theme-color));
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
	color: var(--theme-color) !important;;
	background: rgba(25, 135, 84, .08);
}

.nav-tabs-modern .nav-link.active {
	color: #fff !important;
	background: linear-gradient(135deg, var(--theme-color), var(--theme-color));
	box-shadow: 0 6px 18px rgba(25, 135, 84, .25);
	transform: translateY(-1px);
}

.tabs-panel>.tab-pane:not(.active) {
	display: none;
}

.nav-tabs-modern .nav-link-contact {
	color: var(--theme-color) !important;;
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

@media (max-width: 768px) {
  .stock-modal-content {
    max-width: 95%;
    max-height: 90vh;
  }

  .stock-modal-content .card-body {
    max-height: calc(90vh - 65px);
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
  --ta-from: var(--theme-color) !important;;  /* mint/green */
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
  --ta-from: var(--theme-color) !important;; /* green */
  --ta-mid:  var(--theme-color) !important;; /* teal */
  --ta-to:   var(--theme-color) !important;; /* cyan */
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

/* Decoration list: gently cap the height with scroll */
.product-detail .list-group {
  max-height: 220px;   /* adjust to taste (200–300px usually feels nice) */
  overflow-y: auto;
  scrollbar-width: thin;                /* Firefox */
  scrollbar-color: rgba(0,0,0,.2) transparent;
}

/* Fancy scrollbar styling for Webkit (Chrome, Safari, Edge) */
.product-detail .list-group::-webkit-scrollbar {
  width: 6px;
}

.product-detail .list-group::-webkit-scrollbar-thumb {
  background-color: rgba(0,0,0,.25);
  border-radius: 4px;
}

.product-detail .list-group::-webkit-scrollbar-track {
  background: transparent;
}

.text-success
{
  color: var(--theme-color) !important;;
}

.toast.show.align-items-center.border-0.shadow-lg.overflow-hidden.fancy-toast.text-bg-success {
  background-color: var(--theme-color) !important;
}

/* Full-page loader */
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

/* Smooth pulsing animation for the logo */
@keyframes pulse {
  0%, 100% { transform: scale(1); opacity: 1; }
  50% { transform: scale(1.1); opacity: 0.8; }
}

.loader-text {
  font-weight: 700;
  color: var(--theme-color) !important;;
  letter-spacing: .3px;
}

.fade-enter-active, .fade-leave-active {
  transition: opacity .2s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

.thumb-wrapper-container {
  position: relative;
}

/* Thumbnail strip */
.thumb-strip {
  overflow-x: auto;
  scroll-behavior: smooth;
  scrollbar-width: none;
  position: relative;
  z-index: 1;
}

.thumb-strip::-webkit-scrollbar {
  display: none;
}

/* Arrow buttons */
.scroll-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  z-index: 20; /* ✅ keep HIGH */

  width: 40px;
  height: 40px;

  border: none;
  background: var(--theme-color) !important;; /* more transparent */
  backdrop-filter: blur(6px);

  display: flex;
  align-items: center;
  justify-content: center;

  cursor: pointer;
  border-radius: 50%;
  transition: all 0.2s ease;
}

/* Icon */
.scroll-btn i {
  font-size: 18px;
  color: #fff;
}

/* Hover effect */
.scroll-btn:hover {
  background: #000;
}

/* Position */
.scroll-btn.left {
  left: -20px;
}

.scroll-btn.right {
  right: -20px;
}
</style>