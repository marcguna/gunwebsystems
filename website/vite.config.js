import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import path from 'path'

export default defineConfig({
  base: '/clientdemosite/',  // 👈 this is the important change
  plugins: [vue()],
  resolve: {
    alias: {
      '@': path.resolve(__dirname, './src'),
    },
  },
  server: {
    proxy: {
      // Proxy API calls to the live Laravel backend (connected to DB)
      '/clientdemosite/admin_controller': {
        target: 'https://newmpsrapid.mypromosearch.au',
        changeOrigin: true,
        secure: true,
      },
    },
  },
})

