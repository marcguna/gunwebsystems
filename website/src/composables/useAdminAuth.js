// src/composables/useAdminAuth.js
import { ref, onMounted } from 'vue'
import apiClient from '@/axios' // ✅ must point to https://localhost/promoweb (NOT /api)

const isAdmin = ref(false)
const adminUser = ref(null)

export async function checkAdmin() {
  try {
    const res = await apiClient.get('/adminuser/session-check', {
      withCredentials: true
    })
    if (res.data.logged_in) {
      isAdmin.value = true
      adminUser.value = res.data.user
    } else {
      isAdmin.value = false
      adminUser.value = null
    }
  } catch (err) {
    console.error('Admin check failed', err)
    isAdmin.value = false
    adminUser.value = null
  }
}

export function useAdminAuth() {
  onMounted(() => {
    checkAdmin()
  })
  return { isAdmin, adminUser, checkAdmin }
}