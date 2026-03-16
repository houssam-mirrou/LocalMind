<script setup lang="ts">
import { ref } from "vue";
import { useAuthStore } from "../../stores/auth";
// import { useRouter } from "vue-router"; // Uncomment if you route after login

const auth = useAuthStore();

const email = ref("");
const password = ref("");
const remember = ref(false); // Bound to the Remember Me checkbox

// UI State
const isLoading = ref(false);
const showPassword = ref(false);

// Error handling
const validationErrors = ref<Record<string, string[]>>({});
const invalid_credentials = ref("");

const togglePassword = () => {
  showPassword.value = !showPassword.value;
};

const handleLogin = async () => {
  validationErrors.value = {};
  invalid_credentials.value = "";
  isLoading.value = true;

  const credentials = {
    email: email.value,
    password: password.value,
    remember: remember.value, 
  };

  try {
    await auth.login(credentials);
  } catch (error: any) {
    if (error.response && error.response.status === 422) {
      // Handles missing fields or invalid email formats
      validationErrors.value = error.response.data.errors;
    } else if (error.response && error.response.status === 401) {
      // Handles wrong email/password combinations
      invalid_credentials.value = error.response.data.message;
    } else {
      console.error("An unexpected error occurred:", error);
      alert("Something went wrong. Please try again.");
    }
  } finally {
    isLoading.value = false;
  }
};
</script>

<template>
  <div class="flex-grow flex items-center justify-center px-4 py-12">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
      
      <div class="bg-indigo-600 p-8 text-center text-white">
        <h1 class="text-3xl font-bold tracking-tight">Welcome Back</h1>
        <p class="text-indigo-100 mt-2">Log in to your GeoAsk account</p>
      </div>

      <form @submit.prevent="handleLogin" class="p-8 space-y-6">
        
        <div v-if="invalid_credentials" class="bg-red-50 text-red-600 border border-red-200 p-4 rounded-xl text-sm text-center font-medium">
          {{ invalid_credentials }}
        </div>

        <div>
          <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
          <div class="relative">
            <i class="fa-regular fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input
              v-model="email"
              type="email"
              id="email"
              required
              autofocus
              :class="['w-full pl-10 pr-4 py-3 rounded-xl border focus:ring-2 focus:ring-indigo-500 outline-none transition', validationErrors.email ? 'border-red-500' : 'border-gray-200']"
              placeholder="name@example.com"
            />
          </div>
          <p v-if="validationErrors.email" class="text-red-500 text-xs mt-1">{{ validationErrors.email[0] }}</p>
        </div>

        <div>
          <div class="flex justify-between mb-1">
            <label for="password" class="text-sm font-semibold text-gray-700">Password</label>
            <a href="#" class="text-xs text-indigo-600 hover:underline">Forgot password?</a>
          </div>
          <div class="relative">
            <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input
              v-model="password"
              :type="showPassword ? 'text' : 'password'"
              id="password"
              required
              :class="['w-full pl-10 pr-12 py-3 rounded-xl border focus:ring-2 focus:ring-indigo-500 outline-none transition', validationErrors.password ? 'border-red-500' : 'border-gray-200']"
              placeholder="••••••••"
            />
            <button
              type="button"
              @click="togglePassword"
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-indigo-600"
            >
              <i :class="showPassword ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
            </button>
          </div>
          <p v-if="validationErrors.password" class="text-red-500 text-xs mt-1">{{ validationErrors.password[0] }}</p>
        </div>

        <div class="flex items-center justify-between">
          <label class="flex items-center cursor-pointer">
            <input
              v-model="remember"
              type="checkbox"
              class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 cursor-pointer"
            />
            <span class="ml-2 text-sm text-gray-600 select-none">Remember me</span>
          </label>
        </div>

        <button
          type="submit"
          :disabled="isLoading"
          class="w-full bg-indigo-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-indigo-700 transition transform active:scale-[0.98] shadow-lg shadow-indigo-100 disabled:opacity-70 disabled:cursor-not-allowed"
        >
          <i v-if="isLoading" class="fa-solid fa-spinner fa-spin mr-2"></i>
          {{ isLoading ? 'Signing In...' : 'Sign In' }}
        </button>

        <div class="text-center pt-4 border-t border-gray-100 mt-6">
          <p class="text-gray-500 text-sm">
            Don't have an account?
            <router-link to="/register" class="text-indigo-600 font-bold hover:underline">Create an account</router-link>
          </p>
        </div>

      </form>
    </div>
  </div>
</template>