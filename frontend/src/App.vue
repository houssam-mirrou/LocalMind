<script setup lang="ts">
import { onMounted } from "vue";
import Navbar from "./components/layouts/Navbar.vue";
import { useAuthStore } from "./stores/auth";

const auth = useAuthStore();

onMounted(async()=> {
  if(auth.token){
    await auth.fetchUser();
    console.log(auth.user);

  }
});


</script>

<template>
  <Navbar />
  <router-view />
</template>
