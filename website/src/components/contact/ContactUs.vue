<template>
  <div class="contact-page">
    <div class="container py-5 contact-page-inner">
      <div class="row justify-content-center">
        <div class="col-12">
          <div class="contact-wrapper d-flex flex-column flex-lg-row overflow-hidden">
            <!-- Left Side: Info -->
            <div class="info-section p-4 p-lg-5">
              <h2 class="section-title fw-bold mb-4">Get in Touch</h2>
              <hr class="section-divider my-4" />
              <p class="info-line mb-2">
                <i class="bi bi-geo-alt-fill me-2"></i>
                {{ siteSetting?.site_name || 'Promowebsites Demo 2 Pty Ltd' }}
              </p>
              <p class="info-line ms-4">{{ siteSetting?.site_address || '' }}</p>
              <p class="info-line mb-2">
                <i class="bi bi-telephone-fill me-2"></i>
                <a
                  :href="`tel:${siteSetting?.site_tel_number || ''}`"
                  class="info-link text-decoration-none text-nowrap"
                >
                  {{ siteSetting?.site_tel_number || '' }}
                </a>
              </p>
              <p class="info-line">
                <i class="bi bi-envelope-fill me-2"></i>
                <a
                  :href="`mailto:${siteSetting?.site_email || ''}`"
                  class="info-link text-decoration-none text-nowrap"
                >
                  {{ siteSetting?.site_email || '' }}
                </a>
              </p>
            </div>

            <!-- Right Side: Form -->
            <div class="form-section bg-white p-4 p-lg-5 flex-grow-1">
              <h3 class="section-title fw-semibold mb-4">Send Us a Message</h3>
              <form @submit.prevent="handleSubmit">
                <div class="form-floating mb-3">
                  <input v-model="form.name" type="text" class="form-control contact-input" id="name" placeholder="Name" required>
                  <label for="name">Name *</label>
                </div>
                <div class="form-floating mb-3">
                  <input v-model="form.email" type="email" class="form-control contact-input" id="email" placeholder="Email" required>
                  <label for="email">Email *</label>
                </div>
                <div class="form-floating mb-3">
                  <input v-model="form.subject" type="text" class="form-control contact-input" id="subject" placeholder="Subject" required>
                  <label for="subject">Subject *</label>
                </div>
                <div class="form-floating mb-3">
                  <textarea v-model="form.enquiry" class="form-control contact-input" placeholder="Message" id="message" style="height: 150px" required></textarea>
                  <label for="message">Message *</label>
                </div>

                <div class="col-12">
                  <div class="g-recaptcha"></div>
                </div>
                <br>

                <button type="submit" class="btn contact-submit-btn px-4">Send Message</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Map Section -->
      <div class="row mt-5">
        <div class="col-12">
          <div class="map-wrap ratio ratio-16x9 overflow-hidden">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3544.9462088318865!2d152.9794874751826!3d-27.314872010126535!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x24c9f5a4f0f0871%3A0xbd347d400f1096ab!2sMicromarketing%20Australia!5e0!3m2!1sen!2slk!4v1781241033516!5m2!1sen!2slk"
              style="border:0;"
              allowfullscreen
              loading="lazy">
            </iframe>
          </div>
        </div>
      </div>
    </div>

    <transition name="toast-slide">
      <div v-if="showToast" class="toast-message" :class="toastType">
        {{ notification.message }}
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, onMounted, inject } from 'vue'
import apiClient from '@/axios'

const siteSetting = inject('siteSetting')

const recaptchaWidgetId = ref(null)

const form = ref({
  name: "",
  email: "",
  number: "",
  subject: "",
  enquiry: "",
})

const showToast = ref(false)
const toastType = ref('success')
const notification = ref({ message: '' })

let toastTimer = null

function showNotification(type, message, timeout = 3000) {
  toastType.value = type
  notification.value.message = message
  showToast.value = true

  if (toastTimer) clearTimeout(toastTimer)
  toastTimer = setTimeout(() => {
    showToast.value = false
  }, timeout)
}

function notifyError(msg) {
  showNotification('error', msg)
}

function notifySuccessQuickQuote(msg) {
  showNotification('success', msg)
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
  document.title = 'Contact Us'
  await loadRecaptchaScript()

  const init = setInterval(() => {
    const el = document.querySelector('.g-recaptcha')
    if (window.grecaptcha && window.grecaptcha.render && el) {
      clearInterval(init)
      recaptchaWidgetId.value = window.grecaptcha.render(el, {
        sitekey: import.meta.env.VITE_RECAPTCHA_SITE_KEY,
      })
    }
  }, 300)
})

function resetForm() {
  form.value = { name: "", email: "", number: "", subject: "", enquiry: "" }
}

const handleSubmit = async () => {
  if (recaptchaWidgetId.value === null) {
    notifyError('reCAPTCHA not loaded yet. Please wait a moment.')
    return
  }

  const token = window.grecaptcha.getResponse(recaptchaWidgetId.value)
  if (!token) {
    notifyError('Please complete the reCAPTCHA verification')
    return
  }

  try {
    const requestData = {
      full_name: form.value.name.trim(),
      email: form.value.email.trim(),
      number: form.value.number.trim(),
      subject: form.value.subject.trim(),
      enquiry: form.value.enquiry.trim(),
      'g-recaptcha-response': token,
    }

    const response = await apiClient.post('/contactus', requestData)

    notifySuccessQuickQuote(response.data?.message || '✅ Thank you for contacting us — our team will be in touch soon.')
    resetForm()
    window.grecaptcha.reset(recaptchaWidgetId.value)
  } catch (error) {
    let msg = 'Failed to send enquiry. Please try again.'
    if (error.response?.data?.message) msg = error.response.data.message
    notifyError(msg)
    window.grecaptcha.reset(recaptchaWidgetId.value)
  }
}
</script>

<style scoped>
.contact-page {
  background: #ffffff;
}

/* Match products page width (85%) */
.contact-page-inner {
  width: 85% !important;
  max-width: 85% !important;
  margin-left: auto !important;
  margin-right: auto !important;
}

.contact-wrapper {
  border: 1px solid rgba(93, 162, 19, 0.12);
  border-radius: var(--radius-md, 14px);
  background: #fff;
  box-shadow: 0 8px 24px rgba(46, 46, 46, 0.05);
}

.info-section {
  flex: 0 0 40%;
  background: var(--soft-bg, #f5f7fa);
  color: var(--theme-color);
}

.form-section {
  border-left: 1px solid rgba(93, 162, 19, 0.1);
}

.section-title {
  font-family: var(--heading-font-family, "Montserrat", sans-serif);
  color: var(--theme-color) !important;
  font-size: 1.1em;
  letter-spacing: -0.02em;
}

.section-divider {
  border: 0;
  border-top: 1px solid rgba(93, 162, 19, 0.25);
  opacity: 1;
}

.info-line {
  color: var(--theme-color);
  font-size: 1.05rem;
  line-height: 1.6;
}

.info-link {
  color: var(--theme-color) !important;
}

.info-link:hover {
  opacity: 0.85;
}

.contact-input {
  border-radius: var(--radius-md, 14px) !important;
  border-color: rgba(93, 162, 19, 0.25);
}

.contact-input:focus {
  border-color: var(--theme-color);
  box-shadow: 0 0 0 0.2rem rgba(93, 162, 19, 0.15);
}

.form-floating textarea.form-control {
  padding-top: 2rem;
  padding-bottom: 0.625rem;
  line-height: 1.4;
}

.contact-submit-btn {
  background: var(--theme-color) !important;
  border: 1px solid var(--theme-color) !important;
  color: #fff !important;
  border-radius: var(--radius-md, 14px);
  font-weight: 600;
  min-height: 44px;
  transition: filter 0.2s ease, transform 0.2s ease;
}

.contact-submit-btn:hover {
  background: var(--accent-color, #FEBF01) !important;
  border-color: var(--accent-color, #FEBF01) !important;
  color: #2E2E2E !important;
  filter: none;
  transform: translateY(-1px);
}

.map-wrap {
  border-radius: var(--radius-md, 14px);
  box-shadow: 0 8px 24px rgba(46, 46, 46, 0.05);
  border: 1px solid rgba(93, 162, 19, 0.12);
}

@media (max-width: 991.98px) {
  .form-section {
    border-left: 0;
    border-top: 1px solid rgba(93, 162, 19, 0.1);
  }
}

@media (max-width: 768px) {
  .contact-page-inner {
    width: 92% !important;
    max-width: 92% !important;
  }
}

/* ===== Toast ===== */
.toast-message {
  position: fixed;
  bottom: 20px;
  right: 20px;
  padding: .75rem 1.25rem;
  border-radius: var(--radius-md, 14px);
  font-size: .9rem;
  font-weight: 500;
  color: #fff;
  z-index: 3000;
  box-shadow: 0 4px 12px rgba(0, 0, 0, .2);
}
.toast-message.success { background-color: var(--theme-color) !important; }
.toast-message.error { background-color: #dc3545; }
.toast-message.info { background-color: var(--theme-color) !important; }
.toast-slide-enter-active,
.toast-slide-leave-active { transition: all .4s ease; }
.toast-slide-enter-from { opacity: 0; transform: translateX(120%); }
.toast-slide-leave-to { opacity: 0; transform: translateX(120%); }
</style>
