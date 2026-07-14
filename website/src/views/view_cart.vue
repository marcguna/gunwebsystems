<template>
  <!-- <BannerWithBreadcrumb
    title="🛒 My Cart"
    :breadcrumbs="[
      { label: 'Home', link: '/' },
      { label: 'My Cart' }
    ]"
  /> -->
  <ViewCartList />
</template>

<script setup>
import BannerWithBreadcrumb from '@/components/common/BannerWithBreadcrumb.vue'
import ViewCartList from '@/components/cart/ViewCart.vue'
</script>
