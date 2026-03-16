<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { useQuestionStore } from '../stores/questions'; // Adjust path
import api from '../api/axios'; // Adjust path

const questionStore = useQuestionStore();
const isLoading = ref(true);

// Fetch favorites when the page loads
onMounted(async () => {
    try {
        await questionStore.get_all_favorites();
    } catch (error) {
        console.error("Failed to load favorites", error);
    } finally {
        isLoading.value = false;
    }
});

// Create a computed property to easily access the store's data
const favorites = computed(() => questionStore.favorite_questions || []);

// Handle removing a favorite without reloading the page
const removeFavorite = async (questionId: number) => {
    try {
        // Optimistic UI update: instantly filter it out of the Pinia store array
        questionStore.favorite_questions = questionStore.favorite_questions.filter(
            (q: any) => q.id !== questionId
        );
        
        // Send the toggle request to the backend
        await api.post(`/favorites/${questionId}/toggle`);
    } catch (error) {
        console.error("Failed to remove from favorites", error);
        // If it fails, you could technically refetch the favorites here to undo the optimistic update
    }
};

// Quick helper to replace Laravel's diffForHumans()
const timeAgo = (dateString: string) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.round((now.getTime() - date.getTime()) / 1000);
    const days = Math.floor(seconds / (3600 * 24));
    
    if (days > 0) return `${days} days ago`;
    return 'Today';
};
</script>

<template>
    <div class="bg-gray-50 min-h-screen">
        <div class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="h-12 w-12 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-2xl shadow-sm">
                            <i class="fa-solid fa-heart"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-extrabold text-gray-900">Your Favorites</h1>
                            <p class="text-gray-500 mt-1">Quick access to the discussions you saved.</p>
                        </div>
                    </div>
                    <router-link to="/questions"
                        class="hidden md:block bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                        Browse More
                    </router-link>
                </div>
            </div>
        </div>

        <main class="max-w-5xl mx-auto px-4 py-10 sm:px-6 lg:px-8">
            
            <div v-if="isLoading" class="flex justify-center py-12">
                <p class="text-gray-500 font-bold">Loading your favorites...</p>
            </div>

            <div v-else class="space-y-6">
                <template v-if="favorites.length > 0">
                    <div v-for="question in favorites" :key="question.id"
                        class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition group relative overflow-hidden">
                        
                        <div class="absolute top-0 left-0 w-1.5 h-full bg-red-400"></div>

                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold uppercase">
                                    {{ question.user?.name?.substring(0, 2) || 'QU' }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">{{ question.user?.name || 'Unknown User' }}</p>
                                    <p class="text-xs text-gray-400">{{ timeAgo(question.created_at) }}</p>
                                </div>
                            </div>
                            <span v-if="question.location" class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full flex items-center gap-1">
                                <i class="fa-solid fa-location-dot text-[10px]"></i> {{ question.location }}
                            </span>
                        </div>

                        <router-link :to="`/questions/${question.id}`" class="block">
                            <h3 class="text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition mb-2">
                                {{ question.title }}
                            </h3>
                            <p class="text-gray-600 line-clamp-2">
                                {{ question.body }} 
                            </p>
                        </router-link>

                        <div class="mt-6 flex items-center justify-between border-t pt-4">
                            
                            <span class="text-sm text-gray-500 flex items-center gap-1.5">
                                <i class="fa-regular fa-comment text-indigo-500"></i>
                                <strong>{{ question.responses?.length || 0 }}</strong> answers
                            </span>

                            <button @click.prevent="removeFavorite(question.id)"
                                class="text-sm text-red-500 hover:text-red-700 transition flex items-center gap-1.5 font-bold cursor-pointer">
                                <i class="fa-solid fa-heart"></i>
                                Remove from Favorites
                            </button>
                            
                            <router-link :to="`/questions/${question.id}`"
                                class="text-sm font-bold text-indigo-600 hover:underline">
                                View Full Thread →
                            </router-link>
                        </div>
                    </div>
                </template>

                <div v-else class="bg-white p-16 rounded-3xl text-center border-2 border-dashed border-gray-200">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-50 text-gray-300 rounded-full mb-4">
                        <i class="fa-solid fa-bookmark text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">No favorites yet</h3>
                    <p class="text-gray-500 mb-8 max-w-sm mx-auto">
                        Found a question you want to keep? Hit the heart icon to save it here.
                    </p>
                    <router-link to="/questions"
                        class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                        Explore Questions
                    </router-link>
                </div>

            </div>

            <div v-if="false" class="mt-12">
                </div>
        </main>
    </div>
</template>