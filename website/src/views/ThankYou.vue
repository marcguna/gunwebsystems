<template>
  <div class="thankyou-page">

    <div class="thankyou-card">

      <div class="success-icon">
        ✓
      </div>

      <h1>Thank You!</h1>

      <p class="main-text">
        Thank you for your quote request.
      </p>

      <p class="sub-text">
        Our team has received your enquiry and will get back to you shortly.
      </p>

      <div class="button-group">

        <router-link
          to="/"
          class="home-btn"
        >
          Back to Home
        </router-link>

        <router-link
          to="/products"
          class="shop-btn"
        >
          Continue Browsing
        </router-link>

      </div>

    </div>

  </div>
</template>

<script setup>
import { onMounted } from 'vue'

onMounted(() => {
  window.scrollTo(0, 0)
})
</script>

<style scoped>

.thankyou-page{
  min-height:80vh;
  display:flex;
  justify-content:center;
  align-items:center;
  padding:40px 20px;
  background:#f8f8f8;
}

.thankyou-card{
  max-width:570px;
  width:100%;
  background:#fff;
  padding:60px 40px;
  border-radius:20px;
  text-align:center;
  box-shadow:0 10px 40px rgba(0,0,0,0.08);
}

.success-icon{
  width: 80px;
  height: 80px;
  margin: 0 auto 15px;
  border-radius: 50%;
  background: #28a745;
  color: #fff;
  font-size: 35px;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
}

h1{
  font-size:42px;
  font-weight:700;
  margin-bottom:15px;
  color:#222;
}

.main-text{
  font-size:20px;
  color:#333;
  margin-bottom:10px;
}

.sub-text{
  color:#666;
  line-height:1.8;
  max-width:500px;
  margin:0 auto 35px;
}

.button-group{
  display:flex;
  justify-content:center;
  gap:15px;
  flex-wrap:wrap;
}

.home-btn,
.shop-btn{
  text-decoration:none;
  padding:6px 10px;
  border-radius:8px;
  font-weight:600;
  transition:all .3s ease;
}

.home-btn{
  background:var(--theme-color) !important;;
  color:#fff;
}

.home-btn:hover{
  background:#000;
  /* transform:translateY(-2px); */
}

.shop-btn{
  border:2px solid var(--theme-color) !important;;
  color:var(--theme-color) !important;;
}

.shop-btn:hover{
  background:var(--theme-color) !important;;
  color:#fff;
}

@media (max-width:768px){

  .thankyou-card{
    padding:40px 25px;
  }

  h1{
    font-size:32px;
  }

  .main-text{
    font-size:18px;
  }

  .success-icon{
    width:90px;
    height:90px;
    font-size:45px;
  }

  .button-group{
    flex-direction:column;
  }

  .home-btn,
  .shop-btn{
    width:100%;
  }
}

</style>