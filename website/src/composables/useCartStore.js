import { ref, provide, inject } from 'vue'
import apiClient from '@/axios'

// unique symbol (avoid naming collisions)
const cartCountSymbol = Symbol('cart-count')

/**
 * Provide the cart store (call this once in App.vue)
 */
export function provideCartStore() {
  const cartCount = ref(0)   // ✅ reactive cart count

  // Function to fetch count from backend
  async function fetchCount() {
    try {
      const res = await apiClient.get('/home-data')
      // response: { cartCount: { total: N } }
      cartCount.value = res?.data?.cartCount?.total ?? 0
    } catch (err) {
      console.error('Cart count fetch failed:', err)
      cartCount.value = 0   // fallback on error
    }
  }

  // call immediately when app loads
  fetchCount()

  // provide state + updater globally
  provide(cartCountSymbol, { cartCount, fetchCount })
}

/**
 * Use the injected cart store (call inside child components)
 */
export function useCartStore() {
  const store = inject(cartCountSymbol)
  if (!store) {
    throw new Error('useCartStore must be used after provideCartStore() in App.vue')
  }
  return store
}