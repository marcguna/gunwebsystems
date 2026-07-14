<template>
  <section class="services">
    <h2 class="section-title">Our Services</h2>

    <div class="services-grid">
      
      <!-- SOURCE -->
      <div class="service-item">
        <img src="@/assets/icons/source.png" alt="Source" class="icon" />
        <h3 class="title">SOURCE</h3>
        <p class="description">
          We source quality promotional products and corporate gifts from trusted global and Australian suppliers, ensuring reliability, consistency and value.
        </p>
      </div>

      <!-- BRAND -->
      <div class="service-item">
        <img src="@/assets/icons/brand.png" alt="Brand" class="icon" />
        <h3 class="title">BRAND</h3>
        <p class="description">
          Our branding specialists use the most ideal techniques to customise products that reflect your event or brand identity.
        </p>
      </div>

      <!-- PROMOTE -->
      <div class="service-item">
        <img src="@/assets/icons/promote.png" alt="Promote" class="icon" />
        <h3 class="title">PROMOTE</h3>
        <p class="description">
          Our focus is to provide effective promotional solutions, including fulfillment, packaging and delivery on brand and on time.
        </p>
      </div>

    </div>
  </section>
</template>

<script setup>
// no script needed
</script>

<style scoped>

/* Section */
.services {
  padding: 0 1rem;
  max-width: 1200px;
  margin: 0 auto;
  text-align: center;
}

/* Heading */
.section-title {
  font-size: 34px;
  font-weight: 800;
  color: var(--site-font-color) !important;;
  margin-bottom: 3rem;
}

/* Grid */
.services-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 50px;
}

@media (min-width: 768px) {
  .services-grid {
    grid-template-columns: repeat(3, 1fr);
    gap: 60px;
  }
}

/* Item */
.service-item {
  display: flex;
  flex-direction: column;
  align-items: center;
}

/* 🔥 Bigger Icons */
.icon {
  width: 110px !important;
  height: auto;
  margin-bottom: 25px;
}

/* Title */
.title {
  font-size: 22px;
  font-weight: 800;
  color: var(--site-font-color) !important;;
  letter-spacing: 2px;
  margin-bottom: 15px;
}

/* Description */
.description {
  font-size: 18px;
  line-height: 1.7;
  color: #333;
  max-width: 280px;
}

/* 📱 Mobile Optimization */
@media (max-width: 480px) {
  .section-title {
    font-size: 26px;
    margin-bottom: 40px;
  }

  .icon {
    width: 90px;
  }

  .title {
    font-size: 18px;
  }

  .description {
    font-size: 14px;
  }
}

</style>