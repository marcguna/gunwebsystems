import { ref, provide, inject } from 'vue'
import { cartCount, fetchHomeData, setCartCount } from './useHomeData'

const cartCountSymbol = Symbol('cart-count')

/**
 * Provide the cart store (call this once in App.vue)
 */
export function provideCartStore() {
  async function fetchCount({ force = false } = {}) {
    try {
      const data = await fetchHomeData({ force })
      setCartCount(data?.cartCount?.total ?? 0)
    } catch (err) {
      console.error('Cart count fetch failed:', err)
      setCartCount(0)
    }
  }

  // Do not fetch here — App.vue bootstrap owns the single /home-data call.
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
