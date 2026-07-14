import { createRouter, createWebHistory } from 'vue-router'
import Home from '@/views/home.vue'  // Make sure path and name matches
import MainCategory from '@/views/main_category.vue'  // Make sure path and name matches
import SubCategory from '@/views/sub_category.vue'  // Make sure path and name matches
import ProductsList from '@/views/product-list.vue'
import ProductDetail from '@/views/product_detail.vue'
import ClientLogin from '@/views/client_login.vue'
import ViewCart from '@/views/view_cart.vue'
import Checkout from '@/views/checkout.vue'
import ContactUs from '@/views/contact_us.vue'
import CommonPage from '@/views/common_pages.vue'
import ThankYou from '@/views/ThankYou.vue'

const routes = [
  {
    path: '/', // ✅ Add the new route
    name: 'Home',
    component: Home,
  },
  {
    path: '/products', // ✅ Add the new route
    name: 'MainCategory',
    component: MainCategory,
  },
  {
    path: '/sub-category/:id', // ✅ Add the new route
    name: 'SubCategory',
    component: SubCategory,
  },
  {
    path: '/products-list/:id/:mId', // ✅ Add the new route
    name: 'ProductsList',
    component: ProductsList,
  },
  {
    path: '/product-detail/:id', // ✅ Add the new route
    name: 'ProductDetail',
    component: ProductDetail,
  },
  {
    path: '/ClientLogin',
    name: 'ClientLogin',
    component: ClientLogin,
  },
  {
    path: '/Cart',
    name: 'ViewCart',
    component: ViewCart,
  },
  {
    path: '/Checkout',
    name: 'Checkout',
    component: Checkout,
  },
  {
    path: '/contact-us',
    name: 'ContactUs',
    component: ContactUs,
  },
  {
    path: '/search-list',
    name: 'search_list',
    component: () => import('@/views/search_list.vue')
  },
  {
    path: '/about-us',
    name: 'about-us',
    component: CommonPage,
    meta: {
      pageKey: 'aboutUs',
      title: 'About Us',
    },
  },
  {
    path: '/terms-conditions',
    name: 'terms',
    component: CommonPage,
    meta: {
      pageKey: 'terms',
      title: 'Terms & Conditions',
    },
  },
  {
    path: '/privacy-policy',
    name: 'privacy',
    component: CommonPage,
    meta: {
      pageKey: 'privacyPolicy',
      title: 'Privacy Policy',
    },
  },
  {
    path: '/faqs',
    name: 'faqs',
    component: CommonPage,
    meta: {
      pageKey: 'faqs',
      title: 'FAQs',
    },
  },
  {
    path: '/blog',
    name: 'Blog',
    component: () => import('@/views/Blog.vue')
  },
  {
    path: '/branding',
    name: 'Branding',
    component: () => import('@/views/Branding.vue')
  },
  {
    path: '/design',
    name: 'Design',
    component: CommonPage,
    meta: {
      pageKey: 'Design',
      title: 'Design',
    },
  },
  {
    path: '/print',
    name: 'Print',
    component: CommonPage,
    meta: {
      pageKey: 'Print',
      title: 'Print',
    },
  },
  {
    path: '/kitting',
    name: 'Kitting',
    component: CommonPage,
    meta: {
      pageKey: 'Kitting',
      title: 'Kitting',
    },
  },
  {
    path: '/fulfilment',
    name: 'Fulfilment',
    component: CommonPage,
    meta: {
      pageKey: 'Fulfilment',
      title: 'Fulfilment',
    },
  },
  {
    path: '/storage',
    name: 'Storage',
    component: CommonPage,
    meta: {
      pageKey: 'Storage',
      title: 'Storage',
    },
  },
  {
    path: '/thank-you',
    name: 'ThankYou',
    component: ThankYou,
  },
]

const router = createRouter({
  history: createWebHistory('/clientdemosite/'),
  routes,

  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition
    }

    return {
      top: 0,
      left: 0,
      behavior: 'instant',
    }
  },
})

router.beforeEach((to, from, next) => {
  if (to.meta.title) {
    document.title = to.meta.title
  } else {
    document.title = 'Promowebsites Demo 2'
  }

  next()
})

export default router