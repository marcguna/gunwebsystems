<template>
  <div class="container py-4 checkout-page">

  <!-- ✅ Notification messages (top-right corner) -->
    <transition name="toast-slide">
      <div
        v-if="notification.show"
        class="toast-message"
        :class="notification.type"
      >
        {{ notification.message }}
      </div>
    </transition>

    <!-- Toast -->
    <transition name="toast-slide">
      <div v-if="showToast" class="toast-message" :class="toastType">
        {{ notification.message }}
      </div>
    </transition>

      <!-- Full-page loader -->
      <transition name="fade">
        <div v-if="isLoading" class="page-loader">
          <div class="loader-card">
            <div class="loader-image">
              <!-- <img src="@/assets/Chunk.svg" alt="Loading..." /> -->
            </div>
            <div class="loader-text">
              Loading your cart...
            </div>
          </div>
        </div>

      <div v-else>
        <!-- <h2 class="fw-bold mb-4 text-center">Checkout</h2> -->

        <!-- Admin: Select client -->
        <div v-if="isAdmin" class="mb-4">
          <label class="form-label fw-semibold">Select Client</label>
          <div class="dropdown w-50" ref="dropdown">
            <button
              class="btn btn-outline-secondary w-100 text-start"
              type="button"
              @click="dropdownOpen = !dropdownOpen"
            >
              {{ selectedClient
                ? `${selectedClient.clie_fname} ${selectedClient.clie_lname} (${selectedClient.clie_company || ''})`
                : "Search and select a client" }}
            </button>

            <ul
              v-if="dropdownOpen"
              class="dropdown-menu w-100 p-2 show"
              style="display:block; position:absolute; max-height:250px; overflow-y:auto; z-index:2000;"
            >
              <li class="px-2">
                <input
                  type="text"
                  v-model="clientSearch"
                  class="form-control mb-2"
                  placeholder="Search..."
                  @click.stop
                />
              </li>

              <li v-for="c in filteredClients" :key="c.id">
                <a href="#" class="dropdown-item" @click.prevent="selectClient(c)">
                  {{ c.clie_fname }} {{ c.clie_lname }} ({{ c.clie_company || '' }}) - {{ c.email }}
                </a>
              </li>

              <li v-if="!filteredClients.length" class="dropdown-item text-muted">No results</li>
            </ul>
          </div>
        </div>

        <!-- Checkout Form -->
        <div v-if="!isAdmin || (isAdmin && selectedClient)">
          <div class="row">
            <div class="col-lg-8">
              <div class="checkout-card shadow-sm p-4 rounded-3 bg-white">
                <h5 class="fw-bold mb-3">Please supply your details</h5>

                <form @submit.prevent="submitCheckout">
                  <div class="row g-3">

                    <!-- First Name -->
                    <div class="col-md-6">
                      <label class="form-label">First Name *</label>
                      <input v-model="form.firstName" type="text" class="form-control" />
                    </div>

                    <!-- Last Name -->
                    <div class="col-md-6">
                      <label class="form-label">Surname *</label>
                      <input v-model="form.lastName" type="text" class="form-control" />
                    </div>

                    <!-- Company -->
                    <div class="col-md-12">
                      <label class="form-label">Company Name *</label>
                      <input v-model="form.company" type="text" class="form-control" />
                    </div>

                    <!-- Email -->
                    <div class="col-md-6">
                      <label class="form-label">Email *</label>
                      <input v-model="form.email" type="email" class="form-control" />
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6">
                      <label class="form-label">Contact Number *</label>
                      <input v-model="form.phone" type="tel" class="form-control" />
                    </div>

                    <!-- Address -->
                    <div class="col-md-12">
                      <label class="form-label">Street Address *</label>
                      <input v-model="form.address1" type="text" class="form-control" />
                    </div>

                    <div class="col-md-6">
                      <label class="form-label">State *</label>
                      <input v-model="form.state" type="text" class="form-control" />
                    </div>

                    <div class="col-md-6">
                      <label class="form-label">Postcode *</label>
                      <input v-model="form.postcode" type="text" class="form-control" />
                    </div>
                    
                    <div class="col-md-6">
                      <label class="form-label">Upload your logo</label>
                      <input type="file" class="form-control" @change="handleFileUpload"/>
                    </div>

                    <!-- Colours -->
                    <div class="col-md-6">
                      <label class="form-label">Number of Colours</label>
                      <input v-model="form.colors" type="number" class="form-control" min="0" @keydown="blockInvalidKeys" @input="preventNegative"/>
                    </div>

                    <!-- Data Required -->
                    <div class="col-md-6">
                      <label class="form-label">Date Required</label>
                      <input v-model="form.dateRequired" type="date" class="form-control" :min="today"/>
                    </div>

                    <div class="col-md-12">
                      <label class="form-label">Additional Information</label>
                      <textarea v-model="form.additionalInfo" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-md-6">
                      <div class="g-recaptcha"></div>
                    </div>

                  </div>

                  <div class="d-grid mt-4">
                    <button
                      type="submit"
                      class="btn btn-success rounded-pill fw-semibold py-2"
                      :disabled="isSubmitting"
                    >

                      <template v-if="isSubmitting">
                        <span
                          class="spinner-border spinner-border-sm me-2"
                          role="status"
                        ></span>

                        Sending Quote Request...
                      </template>

                      <template v-else>
                        Send Quote Request
                        <i class="bi bi-check2-circle ms-2"></i>
                      </template>

                    </button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Right order summary -->
            <!-- <div class="col-lg-4">
              <div class="cart-summary-box shadow-sm p-4 rounded-3 bg-white">
                <h5 class="fw-bold mb-3">Order Summary</h5>
                <div v-for="item in cartItems" :key="item.id" class="d-flex small mb-2 align-items-center">
                  <span class="flex-grow-1 text-truncate">{{ item.product_name }}</span>
                  <span style="width: 40px; text-align: center;">
                    {{ item.cart_product_qty ?? 0 }}
                  </span>
                  <span v-if="isAdmin" style="width: 100px; text-align: right;">
                    {{ formatCurrency((item.price ?? item.cart_product_price ?? 0) * (item.qty ?? 1)) }}
                  </span>
                </div>

                <hr />
                <div v-if="isAdmin" class="d-flex justify-content-between fw-bold">
                  <span>Subtotal</span>
                  <span>{{ formatCurrency(cartSubtotal) }}</span>
                </div>
              </div>
            </div> -->
          </div>
        </div>

        <div v-else class="alert alert-info text-center mt-4">
          Please select a client to proceed with checkout.
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, reactive , computed, onMounted } from "vue"
import { fetchHomeData } from '@/composables/useHomeData'
import apiClient from "@/axios"
import { useCartStore } from "@/composables/useCartStore"
import router from "@/router"
import { useAdminAuth } from '@/composables/useAdminAuth'

// Cart store
const cartStore = useCartStore()
const cartCount = cartStore.cartCount ?? ref(0)

// Admin auth
const { isAdmin, adminUser } = useAdminAuth()

const isLoading = ref(true)

const isSubmitting = ref(false)

const today = new Date().toISOString().split('T')[0]

const cartItems = ref([])
const cartSubtotal = computed(() => cartItems.value.reduce((sum, it) => {
  const price = Number(it.price ?? it.cart_product_price ?? 0)
  return sum + price
}, 0))

// Client management
const clientSearch = ref("")
const selectedClient = ref(null)
const dropdownOpen = ref(false)
const dropdownRef = ref(null)
const clientList = ref([])

const filteredClients = computed(() =>
  clientList.value.filter(c =>
    (c.clie_fname + " " + c.clie_lname).toLowerCase().includes(clientSearch.value.toLowerCase()) ||
    c.email.toLowerCase().includes(clientSearch.value.toLowerCase()) ||
    (c.clie_company || "").toLowerCase().includes(clientSearch.value.toLowerCase())
  )
)

function blockInvalidKeys(e) {
  // Block: -, +, e, E
  if (['-', '+', 'e', 'E'].includes(e.key)) {
    e.preventDefault()
  }
}

function preventNegative(e) {
  if (e.target.value < 0) {
    e.target.value = 0
    form.value.colors = 0
  }
}

// ---------------- reCAPTCHA (FINAL WORKING VERSION)
// ----------------
const recaptchaWidgetId = ref(null)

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

async function initRecaptcha() {

  await loadRecaptchaScript()

  const init = setInterval(() => {

    // wait until checkout form exists
    if (isAdmin.value && !selectedClient.value) return

    const el = document.querySelector('.g-recaptcha')

    if (window.grecaptcha && window.grecaptcha.render && el) {

      clearInterval(init)

      if (!recaptchaWidgetId.value) {
        recaptchaWidgetId.value = grecaptcha.render(el, {
          sitekey: '6Lc7mPErAAAAAIbjPLW2UivJDQChr9u0-arY8vZC', // ✅ Your site key
        })

        console.log('reCAPTCHA initialized ✅', recaptchaWidgetId.value)
      }
    }

  }, 300)
}

// ---------------- Form
// ----------------
const form = ref({
  firstName:"", 
  lastName:"", 
  company:"", 
  email:"", 
  phone:"",
  address1:"", 
  state:"", 
  postcode:"", 
  colors:"", 
  dateRequired:"",
  additionalInfo:"",
  new_logo:null
})

const notification = ref({ show:false, type:"", message:"" })

function showNotification(type, msg) {
  notification.value = { show:true, type, message:msg }
  setTimeout(() => notification.value.show = false, 4000)
}

function isNumber(evt) {
  const charCode = evt.which ? evt.which : evt.keyCode
  if (charCode < 48 || charCode > 57) evt.preventDefault()
}

async function fetchClients() {
  try {
    const data = await fetchHomeData()
    clientList.value = data?.clientDetails || []
  } catch (err) {
    console.error("Failed to fetch clients", err)
  }
}

async function fetchCartDetails() {
  try {
    const data = await fetchHomeData()

    console.log("🔥 CART DATA:", data)

    cartItems.value = data?.cartDetails?.cartDetails || []
  } finally {
    isLoading.value = false
  }
}

// Client selection
function selectClient(c) {
  selectedClient.value = c
  dropdownOpen.value = false
  localStorage.setItem("selectedClient", JSON.stringify(c))
  fillFormFromClient(c)
}

function fillFormFromClient(c) {
  form.value.firstName = c.clie_fname
  form.value.lastName = c.clie_lname
  form.value.company = c.clie_company
  form.value.email = c.email
  form.value.phone = c.clie_telephone
  form.value.address1 = c.clie_address1
  form.value.state = c.clie_state
  form.value.postcode = c.clie_postcode
}

function restoreClientFromStorage() {
  const saved = localStorage.getItem("selectedClient")
  if (saved) {
    const client = JSON.parse(saved)
    selectedClient.value = client
    fillFormFromClient(client)
  }
}

// ---------------- Submit
// ----------------
// async function submitCheckout() {

//   const token = grecaptcha.getResponse(recaptchaWidgetId.value)

//   if (!token) {
//     showNotification('error', 'Please complete the reCAPTCHA verification')
//     return
//   }

//   if (!form.value.firstName?.trim()) return showNotification('error','Please enter your first name')
//   if (!form.value.lastName?.trim()) return showNotification('error','Please enter your surname')
//   if (!form.value.company?.trim()) return showNotification('error','Please enter your company name')
//   if (!form.value.email?.trim()) return showNotification('error','Please enter your email address')
//   if (!form.value.phone?.trim()) return showNotification('error','Please enter your contact number')
//   if (!form.value.address1?.trim()) return showNotification('error','Please enter your street address')
//   if (!form.value.state?.trim()) return showNotification('error','Please enter your state')
//   if (!form.value.postcode?.trim()) return showNotification('error','Please enter your postcode')

//   const requestData = new FormData()
//   Object.entries(form.value).forEach(([k,v]) => {
//     if (v !== null) requestData.append(k,v)
//   })

//   requestData.append("g-recaptcha-response", token)

//   try {
//     await apiClient.post("/PlaceOrder", requestData, {
//       headers: {
//         "Content-Type": "multipart/form-data",
//         "X-Cart-Session-Id": localStorage.getItem("cart_session_id"),
//       },
//     })

//     router.push('/thank-you')

//     window.scrollTo({
//       top: 0,
//       behavior: 'smooth'
//     })

//     // showNotification("success", "Thank you for your quote request - our team will be in touch with you soon. ✅")

//     // setTimeout(() => router.push('/'), 3000)

//   } catch (error) {

//     let msg = "Failed to place order. Please try again."
//     if (error.response?.data?.message) msg = error.response.data.message
//     showNotification("error", msg)
//   }
// }

async function submitCheckout() {

  if (isSubmitting.value) return

  const token = grecaptcha.getResponse(recaptchaWidgetId.value)

  if (!token) {
    showNotification('error', 'Please complete the reCAPTCHA verification')
    return
  }

  if (!form.value.firstName?.trim()) return showNotification('error','Please enter your first name')
  if (!form.value.lastName?.trim()) return showNotification('error','Please enter your surname')
  if (!form.value.company?.trim()) return showNotification('error','Please enter your company name')
  if (!form.value.email?.trim()) return showNotification('error','Please enter your email address')
  if (!form.value.phone?.trim()) return showNotification('error','Please enter your contact number')
  if (!form.value.address1?.trim()) return showNotification('error','Please enter your street address')
  if (!form.value.state?.trim()) return showNotification('error','Please enter your state')
  if (!form.value.postcode?.trim()) return showNotification('error','Please enter your postcode')

  isSubmitting.value = true

  const requestData = new FormData()

  Object.entries(form.value).forEach(([k,v]) => {
    if (v !== null) requestData.append(k,v)
  })

  requestData.append("g-recaptcha-response", token)

  try {

    await apiClient.post("/PlaceOrder", requestData, {
      headers: {
        "Content-Type": "multipart/form-data",
        "X-Cart-Session-Id": localStorage.getItem("cart_session_id"),
      },
    })

    router.push('/thank-you')

    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    })

  } catch (error) {

    let msg = "Failed to place order. Please try again."

    if (error.response?.data?.message) {
      msg = error.response.data.message
    }

    showNotification("error", msg)

    isSubmitting.value = false

  }
}

function handleFileUpload(e) {
  form.value.new_logo = e.target.files[0] || null
}

// ---------------- Mount
// ----------------
onMounted(async () => {

  if (isAdmin.value) {
    await fetchClients()
    restoreClientFromStorage()
  }

  await fetchCartDetails()

  // ✅ start recaptcha AFTER everything
  initRecaptcha()

})

function formatCurrency(val) {
  return new Intl.NumberFormat("en-US",{style:"currency",currency:"AUD"}).format(val||0)
}
</script>


<style scoped>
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

.btn:disabled {
  opacity: 0.85;
  cursor: not-allowed;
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

.checkout-card{background:#fff;border-radius:12px;margin-bottom:1.5rem;}
.form-label{font-weight:600;color:#333;}
.form-control,.form-select{border-radius:8px;border:1px solid #e2e8f0;font-size:.95rem;}
.form-control:focus,.form-select:focus{border-color:var(--theme-color) !important;;box-shadow:0 0 0 .15rem rgba(25,135,84,.25);}
.btn{border-radius:50px;font-weight:600;transition:all .2s;}
.btn:hover{transform:translateY(-2px);box-shadow:0 4px 10px rgba(0,0,0,.08);}
.cart-summary-box{background:#fff;border-radius:12px;margin-top:1rem;}
.cart-summary-box h5{border-bottom:1px solid #eee;padding-bottom:10px;margin-bottom:.5rem;}

.dropdown-item:hover {
  background-color: rgba(25,135,84,0.1) !important;
}

/* ===== Toast ===== */
.toast-message{position:fixed;bottom:20px;right:20px;padding:.75rem 1.25rem;border-radius:6px;font-size:.9rem;font-weight:500;color:#fff;z-index:3000;box-shadow:0 4px 12px rgba(0,0,0,.2)}
.toast-message.success{background-color:var(--theme-color) !important;}
.toast-message.error{background-color:#dc3545}
.toast-message.info{background-color:#0dcaf0}
.toast-slide-enter-active,.toast-slide-leave-active{transition:all .4s ease}
.toast-slide-enter-from{opacity:0;transform:translateX(120%)}
.toast-slide-leave-to{opacity:0;transform:translateX(120%)}
</style>