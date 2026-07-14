import axios from 'axios'

const apiClient = axios.create({
  // Same-origin path → Vite proxies to live Laravel API / database
  baseURL: '/clientdemosite/admin_controller/api/',
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
  withCredentials: true,
})

/**
 * 🔑 Generate or reuse cart session ID
 */
function getOrCreateSessionId () {
  const KEY = 'cart_session_id'
  let id = localStorage.getItem(KEY)

  if (!id) {
    id = 'cs_' + Math.random().toString(36).slice(2) + Date.now().toString(36)
    localStorage.setItem(KEY, id)

    // ✅ IMPORTANT: persist cookie properly
    document.cookie = `cart_session_id=${id}; path=/; max-age=31536000`
  }

  return id
}

/**
 * 🔄 Attach session ID + API key to every request
 */
apiClient.interceptors.request.use(config => {
  const sessionId = getOrCreateSessionId()

  config.headers['X-Cart-Session-Id'] = sessionId

  config.headers['X-API-KEY'] =
    import.meta.env.VITE_APP_API_KEY || 'super_secret_key_123456'

  return config
})

/**
 * 🔁 Optional: Response interceptor for debugging
 */
apiClient.interceptors.response.use(
  response => response,
  error => {
    console.error('❌ API Error:', error?.response || error)
    return Promise.reject(error)
  }
)

export default apiClient
