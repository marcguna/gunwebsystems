import { ref, shallowRef } from 'vue'
import apiClient from '@/axios'

const homeData = shallowRef(null)
const homeDataPromise = ref(null)
const homeDataError = ref(null)
export const cartCount = ref(0)

/**
 * Fetch /home-data once and reuse across the app.
 * Concurrent callers share the same in-flight promise.
 */
export function fetchHomeData({ force = false } = {}) {
  if (!force && homeData.value) {
    return Promise.resolve(homeData.value)
  }

  if (!force && homeDataPromise.value) {
    return homeDataPromise.value
  }

  homeDataPromise.value = apiClient
    .get('/home-data')
    .then((res) => {
      homeData.value = res.data || {}
      cartCount.value = res.data?.cartCount?.total ?? 0
      homeDataError.value = null
      return homeData.value
    })
    .catch((err) => {
      homeDataError.value = err
      console.error('home-data fetch failed:', err)
      throw err
    })
    .finally(() => {
      homeDataPromise.value = null
    })

  return homeDataPromise.value
}

export function useHomeData() {
  return {
    homeData,
    homeDataError,
    cartCount,
    fetchHomeData,
  }
}

export function setCartCount(n) {
  cartCount.value = n ?? 0
}
