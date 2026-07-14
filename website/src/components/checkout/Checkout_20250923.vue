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

    <!-- Loader with fade transition -->
    <transition name="fade">
      <div v-if="isLoading" class="page-loader">
        <div class="loader-card">
          <div class="loader-spinner">
            <span></span><span></span><span></span><span></span>
          </div>
          <div class="loader-text">
            Loading checkout...
            <div class="loader-sub">Preparing your order</div>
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
                <h5 class="fw-bold mb-3">Billing & Order Details</h5>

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

                    <div class="col-md-3">
                      <label class="form-label">State *</label>
                      <input v-model="form.state" type="text" class="form-control" />
                    </div>

                    <div class="col-md-3">
                      <label class="form-label">Postcode *</label>
                      <input v-model="form.postcode" type="text" class="form-control" />
                    </div>

                    <div class="col-md-6">
                      <label class="form-label">Country *</label>
                      <input v-model="form.country" type="text" class="form-control" />
                    </div>
                    
                    <div class="col-md-6">
                      <label class="form-label">Upload your logo</label>
                      <input type="file" class="form-control" @change="handleFileUpload"/>
                    </div>
                    
                    <!-- Quantity -->
                    <div class="col-md-6">
                      <label class="form-label">Approximate Quantity</label>
                      <input v-model="form.quantity" type="number" class="form-control" @keypress="isNumber($event)" />
                    </div>

                    <!-- Colours -->
                    <div class="col-md-6">
                      <label class="form-label">Number of Colours *</label>
                      <input v-model="form.colors" type="number" class="form-control" @keypress="isNumber($event)" />
                    </div>

                    <!-- Data Required -->
                    <div class="col-md-6">
                      <label class="form-label">Data Required *</label>
                      <input v-model="form.dataRequired" type="text" class="form-control" />
                    </div>

                    <div class="col-md-12">
                      <label class="form-label">Additional Information</label>
                      <textarea v-model="form.additionalInfo" class="form-control" rows="3"></textarea>
                    </div>
                  </div>

                  <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-success rounded-pill fw-semibold py-2">
                      Place Order <i class="bi bi-check2-circle ms-2"></i>
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Right order summary -->
            <div class="col-lg-4">
              <div class="cart-summary-box shadow-sm p-4 rounded-3 bg-white">
                <h5 class="fw-bold mb-3">Order Summary</h5>
                <div v-for="item in cartItems" :key="item.id" class="d-flex justify-content-between small mb-2">
                  <span>{{ item.product_name }}</span>
                  <span>{{ formatCurrency((item.price ?? item.cart_product_price ?? 0) * (item.qty ?? 1)) }}</span>
                </div>
                <hr />
                <div class="d-flex justify-content-between fw-bold">
                  <span>Subtotal</span>
                  <span>{{ formatCurrency(cartSubtotal) }}</span>
                </div>
              </div>
            </div>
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
import { ref, computed, onMounted } from "vue"
import apiClient from "@/axios"
import { useCartStore } from "@/composables/useCartStore"

// Cart store
const cartStore = useCartStore()
const cartCount = cartStore.cartCount ?? ref(0)

// ✅ use admin auth store
import { useAdminAuth } from '@/composables/useAdminAuth'

// Reactive reference to track admin status
const { isAdmin, adminUser } = useAdminAuth()

const isLoading = ref(true)

const cartItems = ref([])
const cartSubtotal = computed(() => cartItems.value.reduce((sum, it) => {
  const price = Number(it.price ?? it.cart_product_price ?? 0)
  const qty = Number(it.qty ?? 1)
  return sum + price
}, 0))

// Client management
const clientSearch = ref("")
const selectedClient = ref(null)
const dropdownOpen = ref(false)
const dropdownRef = ref(null)
const clientList = ref([])
const filteredClients = computed(() => clientList.value.filter(c =>
  (c.clie_fname + " " + c.clie_lname).toLowerCase().includes(clientSearch.value.toLowerCase()) ||
  c.email.toLowerCase().includes(clientSearch.value.toLowerCase()) ||
  (c.clie_company || "").toLowerCase().includes(clientSearch.value.toLowerCase())
))

// Form & Validation
const form = ref({
  firstName:"", lastName:"", company:"", email:"", phone:"",
  address1:"", state:"", postcode:"", country:"",
  quantity:"", colors:"", dataRequired:""
})
const formErrors = ref({})

// Toast notification
const notification = ref({ show:false, type:"", message:"" })
function showNotification(type, msg) {
  notification.value = { show:true, type, message:msg }
  setTimeout(() => notification.value.show = false, 4000)
}

// numeric only
function isNumber(evt) {
  const charCode = evt.which ? evt.which : evt.keyCode
  if (charCode < 48 || charCode > 57) evt.preventDefault()
}

async function fetchClients() {
  try {
    const res = await apiClient.get("/home-data")
    clientList.value = res.data?.clientDetails || []
  } catch (err) {
    console.error("Failed to fetch clients", err)
  }
}
async function fetchCartDetails() {
  try {
    const res = await apiClient.get("/home-data", {
      headers: { "X-Cart-Session-Id": localStorage.getItem("cart_session_id") }
    })
    cartItems.value = res.data?.cartDetails?.cartDetails || []
  } finally {
    isLoading.value = false
  }
}

// client selection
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
  form.value.country = c.name
}
function restoreClientFromStorage() {
  const saved = localStorage.getItem("selectedClient")
  if (saved) {
    const client = JSON.parse(saved)
    selectedClient.value = client
    fillFormFromClient(client)
  }
}

async function submitCheckout() {
  try {
    // ✅ Frontend required validation before request
    if (!form.value.firstName || form.value.firstName.trim() === '') {
      showNotification('error', 'Please enter your first name')
      return
    }
    if (!form.value.lastName || form.value.lastName.trim() === '') {
      showNotification('error', 'Please enter your surname')
      return
    }
    if (!form.value.company || form.value.company.trim() === '') {
      showNotification('error', 'Please enter your company name')
      return
    }
    if (!form.value.email || form.value.email.trim() === '') {
      showNotification('error', 'Please enter your email address')
      return
    }
    if (!form.value.phone || form.value.phone.trim() === '') {
      showNotification('error', 'Please enter your contact number')
      return
    }
    if (!form.value.address1 || form.value.address1.trim() === '') {
      showNotification('error', 'Please enter your street address')
      return
    }
    if (!form.value.state || form.value.state.trim() === '') {
      showNotification('error', 'Please enter your state')
      return
    }
    if (!form.value.postcode || form.value.postcode.trim() === '') {
      showNotification('error', 'Please enter your postcode')
      return
    }
    if (!form.value.country || form.value.country.trim() === '') {
      showNotification('error', 'Please enter your country')
      return
    }
    if (!form.value.colors || form.value.colors.toString().trim() === '') {
      showNotification('error', 'Please enter number of colours')
      return
    }
    if (!form.value.dataRequired || form.value.dataRequired.trim() === '') {
      showNotification('error', 'Please provide data required')
      return
    }

    // ✅ Build request data
    const requestData = new FormData()
    requestData.append("firstName", form.value.firstName.trim())
    requestData.append("lastName", form.value.lastName.trim())
    requestData.append("company", form.value.company.trim())
    requestData.append("email", form.value.email.trim())
    requestData.append("phone", form.value.phone.trim())
    requestData.append("address1", form.value.address1.trim())
    requestData.append("state", form.value.state.trim())
    requestData.append("postcode", form.value.postcode.trim())
    requestData.append("country", form.value.country.trim())
    requestData.append("quantity", form.value.quantity ? form.value.quantity.toString() : "")
    requestData.append("colors", form.value.colors.toString())
    requestData.append("dataRequired", form.value.dataRequired.trim())
    requestData.append("additionalInfo", form.value.additionalInfo ? form.value.additionalInfo.trim() : "")

    // ✅ If file uploaded
    if (form.value.new_logo) {
      requestData.append("new_logo", form.value.new_logo)
    }

    console.log("Sending checkout request:", Object.fromEntries(requestData.entries()))

    const response = await apiClient.post("/PlaceOrder", requestData, {
      headers: {
        "Content-Type": "multipart/form-data",
        "X-Cart-Session-Id": localStorage.getItem("cart_session_id"),
      },
    })

    // On success
    showNotification("success", "Your order has been placed successfully ✅")
    console.log("Checkout success:", response.data)
    cartItems.value = response.data?.cartDetails?.cartDetails || []
    cartCount.value = cartItems.value.length

    // Reset form (if you wish)
    // Object.keys(form.value).forEach(k => form.value[k] = "")

  } catch (error) {
    console.error("Checkout Error:", error)

    let errorMessage = "Failed to place order. Please try again."
    cartItems.value = []
    cartCount.value = 0

    if (error.response?.data?.message) {
      errorMessage = error.response.data.message
    } else if (error.response?.data?.errors) {
      console.log("Server validation errors:", error.response.data.errors)
      errorMessage = "Please check your input and try again."
    }

    showNotification("error", errorMessage)
  }
}

function handleFileUpload(event) {
  const file = event.target.files[0]
  form.value.new_logo = file || null
}

onMounted(async () => {
  if (isAdmin.value) {
    await fetchClients()
    restoreClientFromStorage()
  }
  await fetchCartDetails()
})
function formatCurrency(val) {
  return new Intl.NumberFormat("en-US", { style:"currency", currency:"AUD" }).format(val || 0)
}
</script>


<style scoped>
/* Loader styles */
.page-loader{position:fixed;inset:0;z-index:2100;display:flex;align-items:center;justify-content:center;background:radial-gradient(120% 120% at 50% -10%,#e7f5ee 0%,#f7fbf9 40%,#fff 70%),linear-gradient(180deg,rgba(25,135,84,.03),rgba(25,135,84,.06));}
.loader-card{background:rgba(255,255,255,.92);border:1px solid rgba(25,135,84,.18);border-radius:1.25rem;padding:2rem;text-align:center;backdrop-filter:blur(6px);box-shadow:0 12px 40px rgba(25,135,84,.18),0 6px 18px rgba(16,24,40,.08);}
.loader-spinner{width:66px;height:66px;margin:0 auto .75rem;position:relative;filter:drop-shadow(0 6px 14px rgba(25,135,84,.35));}
.loader-spinner span{box-sizing:border-box;position:absolute;inset:0;border:6px solid transparent;border-top-color:#198754;border-radius:50%;animation:spin 1s linear infinite;}
.loader-spinner span:nth-child(2){inset:8px;border-top-color:#34c38f;animation-duration:1.3s;}
.loader-spinner span:nth-child(3){inset:16px;border-top-color:#7ae1b7;animation-duration:1.6s;}
.loader-spinner span:nth-child(4){inset:24px;border-top-color:#c0f2dd;animation-duration:2s;}
@keyframes spin{to{transform:rotate(360deg)}}
.loader-text{font-weight:700;color:#198754}
.loader-sub{font-weight:500;color:#6c757d;font-size:.875rem;margin-top:.25rem}
.fade-enter-active,.fade-leave-active{transition:opacity .2s ease;}
.fade-enter-from,.fade-leave-to{opacity:0}

.checkout-card{background:#fff;border-radius:12px;margin-bottom:1.5rem;}
.form-label{font-weight:600;color:#333;}
.form-control,.form-select{border-radius:8px;border:1px solid #e2e8f0;font-size:.95rem;}
.form-control:focus,.form-select:focus{border-color:#198754;box-shadow:0 0 0 .15rem rgba(25,135,84,.25);}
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