<script setup lang="ts">
import { ref } from "vue";
import { useAuthStore } from "../../stores/auth";

const name = ref("");
const email = ref("");
const password = ref("");
const passwordConfirm = ref("");
const auth = useAuthStore();

const isLoading = ref(false);
const showPassword = ref(false);

const validationErrors = ref<Record<string, string[]>>({});

const togglePassword = () => {
  showPassword.value = !showPassword.value;
};

const handleRegister = async () => {
  validationErrors.value = {};
  
  if (password.value !== passwordConfirm.value) {
    validationErrors.value = { passwordConfirm: ["Passwords don't match."] };
    return;
  }

  isLoading.value = true;
  
  const credentials = {
    name: name.value,
    email: email.value,
    password: password.value,
    password_confirmation: passwordConfirm.value
  };

  try {
    await auth.register(credentials);
  } catch (error: any) {
    if (error.response && error.response.status === 422) {
      validationErrors.value = error.response.data.errors;
    } else {
      console.error('An unexpected error occurred:', error);
      alert('Something went wrong. Please try again.');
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
        <h1 class="text-3xl font-bold tracking-tight">Join GeoAsk</h1>
        <p class="text-indigo-100 mt-2">Connect with your local community</p>
      </div>

      <form @submit.prevent="handleRegister" class="p-8 space-y-5">
        
        <div>
          <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Full Name</label>
          <div class="relative">
            <i class="fa-regular fa-user absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input
              type="text"
              id="name"
              v-model="name"
              autofocus
              :class="['w-full pl-10 pr-4 py-3 rounded-xl border focus:ring-2 focus:ring-indigo-500 outline-none transition', validationErrors.name ? 'border-red-500' : 'border-gray-200 focus:border-indigo-500']"
              placeholder="John Doe"
            />
          </div>
          <p v-if="validationErrors.name" class="text-red-500 text-xs mt-1">{{ validationErrors.name[0] }}</p>
        </div>

        <div>
          <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Email Address</label>
          <div class="relative">
            <i class="fa-regular fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input
              type="email"
              id="email"
              v-model="email"
              required
              :class="['w-full pl-10 pr-4 py-3 rounded-xl border focus:ring-2 focus:ring-indigo-500 outline-none transition', validationErrors.email ? 'border-red-500' : 'border-gray-200 focus:border-indigo-500']"
              placeholder="name@example.com"
            />
          </div>
          <p v-if="validationErrors.email" class="text-red-500 text-xs mt-1">{{ validationErrors.email[0] }}</p>
        </div>

        <div>
          <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
          <div class="relative">
            <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input
              :type="showPassword ? 'text' : 'password'"
              id="password"
              v-model="password"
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

        <div>
          <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">Confirm Password</label>
          <div class="relative">
            <i class="fa-solid fa-check-double absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input
              :type="showPassword ? 'text' : 'password'"
              id="password_confirmation"
              v-model="passwordConfirm"
              required
              :class="['w-full pl-10 pr-4 py-3 rounded-xl border focus:ring-2 focus:ring-indigo-500 outline-none transition', validationErrors.passwordConfirm ? 'border-red-500' : 'border-gray-200']"
              placeholder="••••••••"
            />
          </div>
          <p v-if="validationErrors.passwordConfirm" class="text-red-500 text-xs mt-1">{{ validationErrors.passwordConfirm[0] }}</p>
        </div>

        <button
          type="submit"
          :disabled="isLoading"
          class="w-full bg-indigo-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-indigo-700 transition transform active:scale-[0.98] shadow-lg shadow-indigo-100 mt-2 disabled:opacity-70 disabled:cursor-not-allowed"
        >
          <i v-if="isLoading" class="fa-solid fa-spinner fa-spin mr-2"></i>
          {{ isLoading ? 'Creating Account...' : 'Create My Account' }}
        </button>

        <p class="text-center text-gray-500 text-sm mt-6">
          Already have an account?
          <router-link to="/login" class="text-indigo-600 font-bold hover:underline">Log in here</router-link>
        </p>

      </form>
    </div>
  </div>
</template>