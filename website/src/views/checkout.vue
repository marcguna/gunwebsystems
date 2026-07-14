<template>
  <!-- <BannerWithBreadcrumb
    title="🛒 My Cart"
    :breadcrumbs="[
      { label: 'Home', link: '/' },
      { label: 'Checkout' }
    ]"
  /> -->
  <Checkout />
</template>

<script setup>
import BannerWithBreadcrumb from '@/components/common/BannerWithBreadcrumb.vue'
import Checkout from '@/components/checkout/Checkout.vue'
</script>
