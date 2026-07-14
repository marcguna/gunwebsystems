<template>
  <section class="contact-section">
    <div class="container contact-wrapper">
      <!-- Left: Details -->
      <div class="details">
        <h2 class="title">Contact Us</h2>
        <div class="underline"></div>

        <p class="line">
          <strong>Address:</strong> 15 Tombo Street, Capalaba, Queensland, 4157 Australia
        </p>
        <p class="line">
          <strong>Phone: </strong>
          <a href="tel:+610294530373" class="link">+61 02 9453 0373</a>
        </p>
        <p class="line">
          <strong>Email: </strong>
          <a href="mailto:enquire@micromarketingltd.com" class="link">enquire@micromarketingltd.com</a>
        </p>
      </div>

      <!-- Right: Logo -->
      <div class="logo-box">
        <img src="@/assets/clients/APPA-Member-Logo.png" alt="Appa Logo" class="logo-img" />
      </div>
    </div>
  </section>
</template>

<style scoped>
.contact-section {
  background: #c8c8c8;
  padding: 60px 20px;
  text-align: center; /* centers the whole container horizontally */
}

.contact-wrapper {
  display: flex;
  justify-content: center; /* horizontally center the content */
  align-items: center;    /* vertically center logo with text */
  gap: 40px;              /* spacing between text and logo */
  flex-wrap: wrap;        /* allows wrapping on smaller screens */
  max-width: 1000px;
  margin: 0 auto;
}

.details {
  font-size: 18px;
  line-height: 1.6;
  color: #000;
  font-weight: 400;
  text-align: center; /* center text */
}

.title {
  font-size: 2rem;
  font-weight: 600;
  color: #000;
  margin-bottom: 8px;
}

.underline {
  height: 4px;
  width: 120px;
  background: var(--site-font-color) !important;;
  margin: 0 auto 25px auto; /* center underline */
  border-radius: 10px;
}

.line {
  margin-bottom: 8px;
}

.link {
  color: #1f7f85;
  text-decoration: none;
}

.link:hover {
  text-decoration: underline;
}

/* Logo */
.logo-box {
  flex-shrink: 0;
}

.logo-img {
  width: 180px;
  height: auto;
  object-fit: contain;
  border-radius: 10px;
}

/* Mobile View */
@media (max-width: 768px) {
  .contact-wrapper {
    flex-direction: column;
  }

  .logo-img {
    width: 150px;
    margin-top: 20px;
  }
}
</style>
