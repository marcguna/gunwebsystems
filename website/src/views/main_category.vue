<template>
  <!-- <BannerWithBreadcrumb
    title="Shop by Category"
    :breadcrumbs="[
      { label: 'Home', link: '/' },
      { label: 'Shop by Category' }
    ]"
  /> -->
  <MainCategoryList />
</template>

<script setup>
import BannerWithBreadcrumb from '@/components/common/BannerWithBreadcrumb.vue'
import MainCategoryList from '@/components/main_category/mainCategory.vue'
</script>