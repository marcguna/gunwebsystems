<template>
  <footer class="footer">
    <div class="container">

      <div class="footer-wrapper">

        <!-- LEFT LOGO -->
        <div class="footer-logo-col">
          <img
            :src="logoUrl" :alt="siteSetting?.site_name || 'Logo'"
            class="footer-logo"
          />
        </div>

        <!-- COMPANY -->
        <div class="footer-column">
          <h4 class="footer-title">Company</h4>

          <ul class="footer-links">
            <li>
              <router-link to="/about-us">About us</router-link>
            </li>

            <li>
              <router-link to="/contact-us">Our Location</router-link>
            </li>

            <li>
              <a :href="`tel:${siteSetting?.site_tel_number || ''}`">
                {{ siteSetting?.site_tel_number || '' }}
              </a>
            </li>

            <li>
              <a :href="`mailto:${siteSetting?.site_email || ''}`">
                {{ siteSetting?.site_email || '' }}
              </a>
            </li>
          </ul>
        </div>

        <!-- SERVICES -->
        <div class="footer-column">
          <h4 class="footer-title">Customer Service</h4>

          <ul class="footer-links">
            <li><router-link to="/design">Design</router-link></li>
            <li><router-link to="/print">Print</router-link></li>
            <li><router-link to="/kitting">Kitting</router-link></li>
            <li><router-link to="/fulfilment">Fulfilment</router-link></li>
            <li><router-link to="/storage">Storage</router-link></li>
          </ul>
        </div>

        <!-- SOCIAL -->
        <div class="footer-column social-column">
          <h4 class="footer-title">Stay Connected</h4>

          <div class="social-icons">
            <a
              :href="siteSetting?.site_instagram || 'javascript:void(0)'"
              target="_blank"
              rel="noopener noreferrer"
            >
              <i class="bi bi-instagram"></i>
            </a>

            <a
              :href="siteSetting?.site_facebook || 'javascript:void(0)'"
              target="_blank"
              rel="noopener noreferrer"
            >
              <i class="bi bi-facebook"></i>
            </a>

            <a
              :href="siteSetting?.site_linkedIn || 'javascript:void(0)'"
              target="_blank"
              rel="noopener noreferrer"
            >
              <i class="bi bi-linkedin"></i>
            </a>
          </div>

          <p class="footer-description">
            Be one of the first to receive new product launches,
            sale offers, client stories & more.
          </p>

          <router-link to="/contact-us" class="quote-btn">
            Contact for Quote
          </router-link>
        </div>

      </div>

    </div>
  </footer>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, inject, computed, watch } from 'vue'
import { useRouter } from "vue-router";
import apiClient from '@/axios'
import { useCartStore } from '@/composables/useCartStore'
import { useAdminAuth } from '@/composables/useAdminAuth'

const { isAdmin } = useAdminAuth()

const siteSetting = inject('siteSetting')

const logoUrl = computed(() => {
  if (!siteSetting.value?.site_logo) {
    return new URL('@/assets/logo/logo.png', import.meta.url).href
  }
  return `https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/public/${siteSetting.value.site_logo}`
})
</script>

<style scoped>

/* FOOTER */
.footer {
  background: #ffffff;
  padding: 70px 0 60px;
  color: var(--theme-color);
  overflow: hidden;
  border-top: 1px solid rgba(58, 131, 197, 0.12);
}

/* CONTAINER */
.container {
  width: 100%;
  max-width: 1380px;
  margin: auto;
  padding: 0 40px;
  box-sizing: border-box;
}

/* GRID */
.footer-wrapper {
  display: grid;
  grid-template-columns: 300px 1fr 1fr 1fr;
  gap: 80px;
  align-items: start;
}

/* LOGO */
.footer-logo {
  width: 100%;
  max-width: 270px;
  object-fit: contain;
}

/* TITLE */
.footer-title {
  font-size: 22px;
  font-weight: 700;
  color: var(--theme-color);
  margin-bottom: 30px;
}

/* LINKS */
.footer-links {
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-links li {
  margin-bottom: 26px;
  line-height: 1.4;
}

/* LINKS STYLE */
.footer-links a {
  color: var(--theme-color);
  text-decoration: none;
  font-size: 18px;
  font-weight: 400;
  transition: 0.3s ease;
}

.footer-links a:hover {
  color: #001537;
  opacity: 0.85;
}

/* SOCIAL */
.social-icons {
  display: flex;
  gap: 18px;
  margin-bottom: 30px;
}

.social-icons a {
  color: var(--theme-color);
  font-size: 40px;
  transition: 0.3s ease;
}

.social-icons a:hover {
  transform: translateY(-3px);
  color: #001537;
}

/* DESCRIPTION */
.footer-description {
  color: var(--theme-color);
  font-size: 18px;
  line-height: 1.7;
  margin-bottom: 30px;
  max-width: 320px;
}

/* BUTTON */
.quote-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;

  background: var(--theme-color) !important;
  color: #fff;
  text-decoration: none;

  padding: 14px 28px;
  border-radius: var(--radius-md, 14px);

  font-size: 16px;
  font-weight: 600;

  transition: 0.3s ease;
}

.quote-btn:hover {
  background: var(--theme-color) !important;
  color: #fff;
  filter: brightness(0.92);
}

/* =========================
   LARGE SCREEN
========================= */
@media (max-width: 1200px) {

  .footer-wrapper {
    grid-template-columns: 240px 1fr 1fr 1fr;
    gap: 50px;
  }

  .footer-links a {
    font-size: 17px;
  }

  .footer-description {
    font-size: 17px;
  }

}

/* =========================
   TABLET
========================= */
@media (max-width: 992px) {

  .footer {
    padding: 60px 0;
  }

  .footer-wrapper {
    grid-template-columns: 1fr 1fr;
    gap: 50px;
  }

  .footer-logo-col {
    grid-column: span 2;
    text-align: center;
  }

  .footer-logo {
    max-width: 240px;
  }

}

/* =========================
   MOBILE
========================= */
@media (max-width: 768px) {

  .container {
    padding: 0 24px;
  }

  .footer {
    padding: 50px 0;
  }

  .footer-wrapper {
    grid-template-columns: 1fr;
    gap: 45px;
    text-align: center;
  }

  .footer-logo-col {
    grid-column: unset;
  }

  .footer-logo {
    max-width: 220px;
    margin: auto;
  }

  .footer-title {
    margin-bottom: 22px;
    font-size: 24px;
  }

  .footer-links li {
    margin-bottom: 18px;
  }

  .footer-links a {
    font-size: 17px;
  }

  .social-icons {
    justify-content: center;
    margin-bottom: 24px;
  }

  .social-icons a {
    font-size: 36px;
  }

  .footer-description {
    max-width: 100%;
    margin: 0 auto 28px;
    font-size: 17px;
  }

  .quote-btn {
    width: 100%;
    max-width: 280px;
    margin: auto;
  }

}

/* =========================
   SMALL MOBILE
========================= */
@media (max-width: 480px) {

  .footer-title {
    font-size: 22px;
  }

  .footer-links a {
    font-size: 16px;
  }

  .footer-description {
    font-size: 16px;
    line-height: 1.6;
  }

  .quote-btn {
    padding: 13px 20px;
    font-size: 15px;
  }

}

</style>