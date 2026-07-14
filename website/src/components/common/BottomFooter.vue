<template>
  <footer class="bottom-footer py-3">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start">
      <!-- Left copyright -->
      <div class="mb-2 mb-md-0">
        Copyright © {{ new Date().getFullYear() }} <strong>{{ siteSetting?.site_name || 'Promowebsites Demo 2 Pty Ltd' }}</strong> All rights reserved.
      </div>

      <!-- Center menu links -->
      <!-- <div class="footer-menus d-flex flex-column flex-md-row align-items-center mb-2 mb-md-0">
        <router-link to="/terms-conditions" class="footer-link mx-2 my-1 my-md-0">Terms & Conditions</router-link>
        <a href="#" class="footer-link mx-2 my-1 my-md-0">Catalogues</a>
        <a href="#" class="footer-link mx-2 my-1 my-md-0">Unique Items</a>
        <a href="#" class="footer-link mx-2 my-1 my-md-0">Global Reach</a>
        <router-link to="/privacy-policy" class="footer-link mx-2 my-1 my-md-0">Privacy Policy</router-link>
      </div> -->

      <!-- Right admin login -->
      <div>
        <template v-if="isAdmin">
          Logged in as <strong>{{ adminUser?.user_name }}</strong> |

          <a
            href="https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/admin"
            class="footer-link"
            target="_blank"
            rel="noopener"
          >
            Admin Panel
          </a>
          |

          <button
            type="button"
            class="footer-link btn btn-link p-0 align-baseline"
            :disabled="loggingOut"
            @click="logoutAdmin"
          >
            {{ loggingOut ? 'Logging out...' : 'Logout' }}
          </button>
        </template>

        <template v-else>
          <a
            href="https://newmpsrapid.mypromosearch.au/clientdemosite/admin_controller/login"
            class="footer-link"
            target="_blank"
            rel="noopener"
          >
            Admin Login
          </a>
        </template>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { ref, inject, computed, } from 'vue'
import { useAdminAuth } from '@/composables/useAdminAuth'

const { isAdmin, adminUser } = useAdminAuth()

const siteSetting = inject('siteSetting')

const loggingOut = ref(false)

const BASE = 'https://newmpsrapid.mypromosearch.au/clientdemosite'

// Extract CSRF token from HTML (Laravel often uses: <input type="hidden" name="_token" value="...">)
// Some systems use meta: <meta name="csrf-token" content="...">
function extractCsrfToken(html) {
  // 1) meta tag
  const metaMatch = html.match(/<meta\s+name=["']csrf-token["']\s+content=["']([^"']+)["']/i)
  if (metaMatch?.[1]) return metaMatch[1]

  // 2) hidden input _token
  const inputMatch = html.match(/name=["']_token["']\s+value=["']([^"']+)["']/i)
  if (inputMatch?.[1]) return inputMatch[1]

  // 3) Django-style token (just in case)
  const djMatch = html.match(/name=["']csrfmiddlewaretoken["']\s+value=["']([^"']+)["']/i)
  if (djMatch?.[1]) return djMatch[1]

  return null
}

async function logoutAdmin() {
  if (loggingOut.value) return
  loggingOut.value = true

  try {
    /**
     * IMPORTANT:
     * We fetch the login page HTML (same domain) to get a fresh CSRF token,
     * then send POST logout with that token.
     */
    const loginRes = await fetch(`${BASE}/admin_controller/login`, {
      method: 'GET',
      credentials: 'include', // include session cookies
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
    })

    const loginHtml = await loginRes.text()
    const csrf = extractCsrfToken(loginHtml)

    if (!csrf) {
      // If no token found, backend must provide an API logout or CORS/CSRF config.
      // We redirect to login anyway (user will still be logged in if session persists).
      window.location.href = `${BASE}/admin_controller/login`
      return
    }

    // POST logout with CSRF token
    const body = new URLSearchParams()
    // Laravel token field
    body.set('_token', csrf)
    // Django token field (harmless if backend ignores)
    body.set('csrfmiddlewaretoken', csrf)

    const logoutRes = await fetch(`${BASE}/admin_controller/logout`, {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'X-Requested-With': 'XMLHttpRequest',
      },
      body: body.toString(),
      redirect: 'follow',
    })

    // Even if backend redirects, we force the next step:
    // Go to login with a cache-bust so browser doesn't reuse cached authenticated page.
    window.location.href = `${BASE}/admin_controller/login?logged_out=1&t=${Date.now()}`
  } catch (e) {
    console.error('Logout failed:', e)
    // fallback
    window.location.href = `${BASE}/admin_controller/login`
  } finally {
    loggingOut.value = false
  }
}
</script>


<style scoped>
.bottom-footer {
  background-color: #ffffff !important;
  color: var(--theme-color);
  font-size: 14px;
  font-weight: 400;
  border-top: 1px solid rgba(58, 131, 197, 0.12);
}

/* Footer links */
.footer-link {
  color: var(--theme-color);
  text-decoration: none;
}

.mx-4 {
  margin-right: 3.5rem !important;
  margin-left: 0.5rem !important;
}

.footer-link:hover {
  color: #001537;
  text-decoration: none;
}

/* Center menu alignment for mobile */
.footer-menus {
  text-align: center;
}

/* Optional spacing adjustments for mobile */
@media (max-width: 767px) {
  .bottom-footer .container {
    flex-direction: column;
    gap: 0.5rem;
  }
}
</style>
