<template>
  <div class="login-container d-flex align-items-center justify-content-center">
    <div class="login-card shadow">
      <h4 class="fw-bold text-center mb-3 text-white">Welcome Back</h4>

      <form @submit.prevent="handleLogin">
        <!-- Email -->
        <div class="form-floating mb-3">
          <input v-model="email" type="email" id="emailInput" class="form-control" placeholder="Email" required />
          <label for="emailInput">Email</label>
        </div>

        <!-- Password -->
        <div class="form-floating mb-3">
          <input v-model="password" type="password" id="passwordInput" class="form-control" placeholder="Password" required />
          <label for="passwordInput">Password</label>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3 text-white">
          <label>
            <input type="checkbox" v-model="remember" /> Remember me
          </label>
        </div>

        <div class="d-grid">
          <button type="submit" class="btn login-btn">
            <span class="btn-text">Login</span>
          </button>
        </div>
      </form>
    </div>

    <!-- ⚡ Toast -->
    <transition name="toast-slide">
      <div v-if="showToast" class="toast-message" :class="toastType">
        {{ toastMessage }}
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import apiClient from "@/axios";

const email = ref("");
const password = ref("");
const remember = ref(true);
const router = useRouter();

// Toast state
const showToast = ref(false);
const toastMessage = ref("");
const toastType = ref("success");

function triggerToast(msg, type = "success") {
  toastMessage.value = msg;
  toastType.value = type;
  showToast.value = true;
  setTimeout(() => (showToast.value = false), 2000);
}

async function handleLogin() {
  try {
    const res = await apiClient.post("/client-login", {
      email: email.value,
      password: password.value,
      remember: remember.value,
    });

    if (res.data.success) {
      // ✅ Save login state to localStorage
      localStorage.setItem("client_logged_in", "true");
      localStorage.setItem("client_id", res.data.clients.id);   // ✅ Store client id locally

      triggerToast("Login successful ✅", "success");

      // notify other tabs/components
      window.dispatchEvent(new Event("storage"));

      setTimeout(() => {
        router.push("/"); // redirect to Home
      }, 1500);
    } else {
      triggerToast(res.data.message || "Invalid credentials ❌", "error");
    }
  } catch (err) {
    console.error("Login failed:", err.response?.data || err.message);
    triggerToast("Invalid credentials ❌", "error");
  }
}
</script>

<style scoped>
/* Same styles you already have, with toast slides */
.login-container {
  min-height: 100vh;
  background: linear-gradient(135deg, #fff, #aeaeae, #fff);
  padding: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
}
.login-card {
  background: linear-gradient(135deg, #97c313, #198754, #98c314);
  border-radius: 16px;
  padding: 40px;
  max-width: 420px;
  width: 100%;
}
.login-btn {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 12px 36px;
  font-size: 1rem;
  font-weight: 600;
  color: #fff;
  background: #111;
  border: none;
  border-radius: 50px;
  cursor: pointer;
  overflow: hidden;
}
.login-btn::before {
  content: "";
  position: absolute;
  inset: 0;
  padding: 2px;
  border-radius: inherit;
  background: linear-gradient(
    90deg,
    #ff0057,
    #ff7c00,
    #ffef00,
    #00e676,
    #00b0ff,
    #d500f9,
    #ff0057
  );
  background-size: 300% 300%;
  animation: animatedBorder 5s linear infinite;
  -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
  mask-composite: exclude;
  z-index: -1;
}
@keyframes animatedBorder {
  0% { background-position:0% 50% }
  50%{ background-position:100% 50% }
  100%{ background-position:0% 50% }
}
.toast-message {
  position: fixed;
  bottom: 20px;
  right: 20px;
  padding: .75rem 1.25rem;
  border-radius: 6px;
  font-size: 0.9rem;
  font-weight: 500;
  color: #fff;
  z-index: 3000;
  box-shadow: 0 4px 12px rgba(0,0,0,.2);
}
.toast-message.success { background:var(--theme-color) !important; }
.toast-message.error { background:#dc3545 }
.toast-slide-enter-active,.toast-slide-leave-active { transition: all .4s ease }
.toast-slide-enter-from { opacity:0; transform:translateX(120%) }
.toast-slide-leave-to { opacity:0; transform:translateX(120%) }
</style>