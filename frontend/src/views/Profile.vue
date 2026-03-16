<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useQuestionStore } from '../stores/questions'; // Adjust path
import api from '../api/axios'; // Adjust path to your axios instance
import { useAuthStore } from '../stores/auth';

const questionStore = useQuestionStore();
const authStore = useAuthStore();

// State variables
const isLoading = ref(true);
const activeTab = ref('questions'); // Replaces Alpine.js x-data

const currentUser = ref<any>(null);
const myQuestions = ref<any[]>([]);
// const myFavorites = ref<any[]>([]); // Ready for when you add the favorites tab!

// Fetch data on mount
onMounted(async () => {
    try {
        // Fetch the profile data (questions & favorites)
        const profileResponse = await api.get('/profile');
        myQuestions.value = profileResponse.data.myQuestions;
        // myFavorites.value = profileResponse.data.favorites;

        // Fetch the authenticated user's details
        // Note: Once we build the AuthStore, you won't need this API call here!
        const userResponse = await api.get('/user');
        currentUser.value = userResponse.data;
    } catch (error) {
        console.error("Failed to load profile data", error);
    } finally {
        isLoading.value = false;
    }
});

const deleteQuestion = async (id: number) => {
    if (confirm('Delete this question?')) {
        try {
            await questionStore.delete_question(id);
            // Optimistic UI update: instantly remove it from the profile list
            myQuestions.value = myQuestions.value.filter(q => q.id !== id);
        } catch (error) {
            console.error("Failed to delete", error);
        }
    }
};

// Date formatter to mimic Laravel's ->format('d M, Y') and format('M Y')
const formatDate = (dateString: string, format: 'full' | 'monthYear' = 'full') => {
    const date = new Date(dateString);
    if (format === 'monthYear') {
        return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
    }
    return date.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
};
</script>

<template>
    <div class="bg-gray-50 min-h-screen py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div v-if="isLoading" class="flex justify-center py-20">
                <p class="text-gray-500 font-bold">Loading profile...</p>
            </div>

            <div v-else>
                <div v-if="currentUser && currentUser.name" class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm mb-8">
                    <div class="flex flex-col md:flex-row items-center gap-6">
                        <div class="h-24 w-24 rounded-2xl bg-indigo-600 flex items-center justify-center text-white text-4xl font-black shadow-lg shadow-indigo-200 uppercase">
                            {{ currentUser.name.substring(0, 2) }}
                        </div>
                        
                        <div class="text-center md:text-left flex-grow">
                            <h1 class="text-3xl font-bold text-gray-900">{{ currentUser.name }}</h1>
                            <p class="text-gray-500">{{ currentUser.email }}</p>
                            <div class="flex flex-wrap justify-center md:justify-start gap-3 mt-4">
                                <span class="px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full text-xs font-bold uppercase tracking-wider">
                                    {{ currentUser.role || 'Member' }} Account
                                </span>
                                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-bold uppercase tracking-wider">
                                    Member since {{ currentUser.created_at ? formatDate(currentUser.created_at, 'monthYear') : '' }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex gap-2">
                            <button class="bg-white border border-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-bold hover:bg-gray-50 transition">
                                Edit Profile
                            </button>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex gap-8 border-b border-gray-200 mb-8">
                        <button @click="activeTab = 'questions'"
                            :class="activeTab === 'questions' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                            class="pb-4 border-b-2 font-bold transition">
                            My Questions ({{ myQuestions.length }})
                        </button>
                        </div>

                    <div v-show="activeTab === 'questions'" class="space-y-6">
                        
                        <template v-if="myQuestions.length > 0">
                            <div v-for="question in myQuestions" :key="question.id"
                                class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4 hover:shadow-md transition">
                                
                                <div class="flex-grow">
                                    <span class="text-xs font-bold text-gray-400 uppercase">
                                        {{ formatDate(question.created_at) }}
                                    </span>
                                    <h3 class="text-lg font-bold text-gray-900 mt-1 hover:text-indigo-600 transition">
                                        <router-link :to="`/questions/${question.id}`">{{ question.title }}</router-link>
                                    </h3>
                                    <div class="flex items-center gap-3 mt-2 text-sm text-gray-500">
                                        <span><i class="fa-regular fa-comment mr-1"></i> {{ question.responses_count || 0 }} answers</span>
                                        <span v-if="question.location"><i class="fa-solid fa-location-dot mr-1"></i> {{ question.location }}</span>
                                    </div>
                                </div>
                                
                                <div class="flex gap-2 w-full md:w-auto mt-4 md:mt-0">
                                    <router-link :to="`/questions/${question.id}/edit`"
                                        class="flex-grow md:flex-none text-center px-4 py-2 bg-blue-50 text-blue-600 rounded-lg font-bold hover:bg-blue-100 transition text-sm">
                                        Edit
                                    </router-link>
                                    <button @click="deleteQuestion(question.id)"
                                        class="flex-grow md:flex-none w-full text-center px-4 py-2 bg-red-50 text-red-600 rounded-lg font-bold hover:bg-red-100 transition text-sm">
                                        Delete
                                    </button>
                                </div>
                                
                            </div>
                        </template>

                        <div v-else class="bg-white p-12 rounded-3xl text-center border-2 border-dashed border-gray-100">
                            <p class="text-gray-500 italic mb-2">You haven't posted any questions yet.</p>
                            <router-link to="/questions/create" class="text-indigo-600 font-bold hover:underline">
                                Ask your first question
                            </router-link>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</template>