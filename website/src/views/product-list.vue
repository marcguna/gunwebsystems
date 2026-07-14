<script setup>
import { ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import ProductList from '@/components/product_list/ProductList.vue'

const route = useRoute()
const topCatId = ref(route.params.id)

watch(
  () => route.params.id,
  (newId) => {
    topCatId.value = newId
  }
)
</script>

<template>
  <!-- ProductList owns the single products-list API fetch -->
  <ProductList :id="topCatId" />
</template>
