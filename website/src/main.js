import { createApp, h, Suspense } from 'vue'
import { createHead } from '@vueuse/head'
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap' // JS for toggling
import 'bootstrap-icons/font/bootstrap-icons.css'
import 'bootstrap/dist/js/bootstrap.bundle.min.js'
import '@vueform/slider/themes/default.css'
import Toast from "vue-toastification"
import "vue-toastification/dist/index.css"
import './style.css'

import App from './App.vue'
import router from './router'

const head = createHead()

// wrap App inside Suspense with a fallback spinner
const app = createApp({
  render: () =>
    h(Suspense, null, {
      default: () => h(App),
      fallback: () =>
        h('div', { class: 'd-flex justify-content-center align-items-center vh-100' }, [
          h(
          'div',
          {
            class: 'spinner-border spinner-theme',
            role: 'status',
            style: 'color: #007bff; width: 3rem; height: 3rem;',
          },
          [
            h('span', { class: 'visually-hidden' }, 'Loading...')
          ]
        ),
          h('span', { class: 'ms-3 fw-bold' }, 'Loading...')
        ])
    }),
})

const options = {
  position: "top-right",
  timeout: 3000,
}

app.use(Toast, options)
app.use(router)
app.use(head)       // ✅ important: register head
app.mount('#app')