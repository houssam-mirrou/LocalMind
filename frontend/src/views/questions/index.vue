<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { useQuestionStore } from '../../stores/questions'; 
import { useAuthStore } from '../../stores/auth';
const questionStore = useQuestionStore();
const authStore = useAuthStore(); 

// Mocking the current user ID for the "edit/delete" checks until you connect your Auth store
const currentUserId = ref<number | null>(1); 

// Bind your search form inputs to these refs
const filters = ref({
    search: '',
    location: '',
    sort: 'newest'
});

// Fetch questions when the page loads
onMounted(async () => {
    await questionStore.get_all_questions();
});

// Prevent form submission and handle search in Vue
const handleSearch = () => {
    // For now, this just logs. You'll need to update your Laravel backend 
    // to accept these filter parameters and update your store to send them!
    console.log('Searching with:', filters.value);
};

// Handle deletion without page reload
const handleDelete = async (id: number) => {
    if (confirm('Are you sure you want to delete this question?')) {
        await questionStore.delete_question(id);
    }
};

// Handle favorite toggle (You will need to add toggle_favorite to your store!)
const handleFavorite = async (id: number) => {
    console.log(`Toggling favorite for question ${id}`);
    // await questionStore.toggle_favorite(id);
};

// Quick helper to format dates nicely
const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric', month: 'short', day: 'numeric'
    });
};
</script>

<template>
    <div class="bg-gray-50 min-h-screen">
        <div class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:px-8">
                <div class="flex flex-row justify-between pb-5 items-center">
                    <h1 class="text-3xl font-extrabold text-gray-900 mb-6">Explore the Community</h1>
                    <router-link to="/questions/create"
                        class="inline-flex items-center justify-center gap-2 bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100 whitespace-nowrap">
                        <i class="fa-solid fa-plus-circle text-lg"></i>
                        Post a Question
                    </router-link>
                </div>

                <form @submit.prevent="handleSearch" class="flex flex-col lg:flex-row gap-4">
                    <div class="flex-grow relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" v-model="filters.search"
                            placeholder="Search by title or keyword..."
                            class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition bg-gray-50">
                    </div>

                    <div class="relative w-full lg:w-64">
                        <i class="fa-solid fa-location-dot absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" v-model="filters.location"
                            placeholder="Location (e.g. Paris)"
                            class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 outline-none transition bg-gray-50">
                    </div>

                    <select v-model="filters.sort"
                        class="px-6 py-3 rounded-xl border border-gray-200 bg-gray-50 focus:ring-2 focus:ring-indigo-500 outline-none font-medium text-gray-700">
                        <option value="distance">Sort by: Distance</option>
                        <option value="newest">Sort by: Newest</option>
                        <option value="popular">Sort by: Popular</option>
                    </select>

                    <button type="submit"
                        class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                        Search
                    </button>
                </form>
            </div>
        </div>

        <main class="max-w-5xl mx-auto px-4 py-10 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-lg font-semibold text-gray-600">Showing {{ questionStore.questions?.length || 0 }} Questions</h2>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-400">Filter:</span>
                    <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full uppercase">All Questions</span>
                </div>
            </div>

            <div class="space-y-6">
                <template v-if="questionStore.questions && questionStore.questions.length > 0">
                    <div v-for="question in questionStore.questions" :key="question.id" 
                         class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition group">
                        
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold uppercase">
                                    {{ question.user?.name?.substring(0, 2) || 'QU' }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-gray-900">{{ question.user?.name || 'Unknown User' }}</p>
                                    <p class="text-xs text-gray-400">{{ formatDate(question.created_at) }}</p>
                                </div>
                            </div>
                            <span class="text-xs font-semibold text-green-600 bg-green-50 px-3 py-1 rounded-full flex items-center gap-1">
                                <i class="fa-solid fa-location-dot text-[10px]"></i> {{ question.location || 'Global' }}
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
                            <div class="flex items-center gap-6">
                                <span class="text-sm text-gray-500 flex items-center gap-1.5">
                                    <i class="fa-regular fa-comment text-indigo-500"></i>
                                    <strong>{{ question.responses?.length || 0 }}</strong> answers
                                </span>
                                
                                <button v-if="currentUserId" @click.prevent="handleFavorite(question.id)"
                                    class="text-sm hover:text-red-500 transition flex items-center gap-1.5">
                                    <i class="fa-heart text-gray-300 hover:text-red-500"></i>
                                </button>
                            </div>

                            <div class="flex gap-2">
                                <template v-if="currentUserId === question.user_id">
                                    <router-link :to="`/questions/${question.id}/edit`"
                                        class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded hover:bg-blue-100">
                                        Edit
                                    </router-link>

                                    <button @click="handleDelete(question.id)"
                                        class="text-xs font-bold text-red-600 bg-red-50 px-2 py-1 rounded hover:bg-red-100">
                                        Delete
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                <div v-else class="bg-white p-12 rounded-2xl text-center border border-gray-200">
                    <p class="text-gray-500 text-lg">No questions found matching your criteria.</p>
                </div>
            </div>

            <div class="mt-12">
                </div>
        </main>
    </div>
</template>