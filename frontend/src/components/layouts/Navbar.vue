<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth';

const router = useRouter();
const auth = useAuthStore();

// Define the missing logout function
const handleLogout = async () => {
  try {
    await auth.logout(); // Uncomment this when your store has a logout action
    router.push('/login');
  } catch (error) {
    console.error("Logout failed", error);
  }
};
</script>

<template>
  <nav class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16 items-center">
        
        <router-link to="/" class="flex items-center gap-2 text-indigo-600 font-bold text-2xl">
          <i class="fa-solid fa-location-dot"></i>
          <span>GeoAsk</span>
        </router-link>

        <div class="hidden md:flex items-center space-x-8">
          <router-link to="/questions" class="text-gray-600 hover:text-indigo-600 transition">
            Browse Questions
          </router-link>
          <router-link to="/stats" class="text-gray-600 hover:text-indigo-600 transition">
            Stats
          </router-link>

          <div class="h-6 w-px bg-gray-200"></div>

          <template v-if="!auth.user">
            <router-link to="/login" class="text-gray-600 font-medium cursor-pointer">
              Log In
            </router-link>
            <router-link to="/register" class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 transition shadow-md cursor-pointer">
              Sign Up
            </router-link>
          </template>

          <div v-else class="flex items-center gap-6">
            <router-link to="/favorites" class="flex items-center gap-1 text-gray-600 font-medium hover:text-red-500 transition">
              <i class="fa-solid fa-heart text-red-400"></i>
              Favorites
            </router-link>

            <router-link v-if="auth.user.role === 'admin'" to="/admin" class="flex items-center gap-1 text-red-600 font-bold hover:text-red-700">
              <i class="fa-solid fa-user-shield"></i>
              Admin Panel
            </router-link>
            <router-link v-else to="/profile" class="flex items-center gap-1 text-indigo-600 font-medium hover:text-indigo-700">
              <i class="fa-solid fa-circle-user"></i>
              My Profile
            </router-link>

            <button @click="handleLogout" class="text-gray-500 hover:text-gray-800 transition text-sm flex items-center gap-1">
              <i class="fa-solid fa-arrow-right-from-bracket"></i>
              Logout
            </button>
          </div>

        </div>
      </div>
    </div>
  </nav>
</template>