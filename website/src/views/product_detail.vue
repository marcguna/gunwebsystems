<script setup>
import { ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import ProductDetail from '@/components/product_detail/ProductDetail.vue'

const route = useRoute()
const productIds = ref(route.params.id)

watch(
  () => route.params.id,
  (newId) => {
    productIds.value = newId
  }
)
</script>

<template>
  <!-- ProductDetail owns the single product-detail API fetch -->
  <ProductDetail :id="productIds" />
</template>
