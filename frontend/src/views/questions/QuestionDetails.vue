<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useQuestionStore } from '../../stores/questions'; 
import { useAuthStore } from '../../stores/auth';
import { useResponseStore } from '../../stores/responses';

const route = useRoute();
const router = useRouter();
const questionStore = useQuestionStore();
const authStore = useAuthStore();
const responseStore = useResponseStore();

// Grab the ID from the URL
const questionId = route.params.id as string;

// Form state for the new answer
const newAnswer = ref('');
const answerError = ref('');

// Authentication computed properties
const isAuthenticated = computed(() => !!authStore.token);
const currentUser = computed(() => authStore.user);

// Fetch the question data when the page loads
onMounted(async () => {
    await questionStore.get_question(questionId);
});

// Reactively grab the question and favorite status from the store
const question = computed(() => questionStore.question);
const isFavorited = computed(() => questionStore.isfavorite);

const toggleFavorite = async () => {
    try {
        await questionStore.toggle_favorite(questionId);
        // Note: It's usually better to let the store handle its own state mutations, 
        // but this works fine if your store allows direct modification!
        questionStore.isfavorite = !questionStore.isfavorite;
    } catch (error) {
        console.error('Failed to toggle favorite', error);
    }
};

const deleteQuestion = async () => {
    if (confirm('Delete this question permanently?')) {
        await questionStore.delete_question(questionId);
        router.push('/questions');
    }
};

const deleteResponse = async (responseId: number) => {
    if (confirm('Delete this answer?')) {
        try {
            await responseStore.delete_response(responseId);
            
            // Optimistic UI update: instantly remove the deleted response from the screen
            if (question.value && question.value.responses) {
                question.value.responses = question.value.responses.filter(
                    (r: any) => r.id !== responseId
                );
            }
        } catch (error) {
            console.error("Failed to delete response:", error);
            alert("Failed to delete answer. Please try again.");
        }
    }
};

const submitAnswer = async () => {
    // Basic frontend validation
    if (newAnswer.value.trim().length < 5) {
        answerError.value = "Your answer must be at least 5 characters.";
        return;
    }
    
    answerError.value = '';
    
    try {
        const credentials = { body: newAnswer.value };
        const response = await responseStore.make_response(questionId, credentials);
        
        // Optimistic UI update: push the new answer to the top of the list
        if (question.value && response.data?.response) {
            if (!question.value.responses) {
                question.value.responses = [];
            }
            question.value.responses.unshift(response.data.response);
        }
        
        newAnswer.value = '';
        alert("Answer posted successfully!");
        
    } catch (error: any) {
        console.error("Failed to post answer:", error);
        
        // Cleaned up error handling logic
        const status = error.response?.status;
        
        if (status === 401) {
            answerError.value = "You must be logged in to post an answer. Please log in first.";
        } else if (status === 422) {
            answerError.value = error.response?.data?.message || "Invalid answer content.";
        } else if (status === 404) {
            answerError.value = "Question not found.";
        } else {
            answerError.value = error.response?.data?.message || "Failed to post answer due to a server error.";
        }
    }
};

// Date formatter
const timeAgo = (dateString: string) => {
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.round((now.getTime() - date.getTime()) / 1000);
    const days = Math.floor(seconds / (3600 * 24));
    
    if (days > 0) return `${days} days ago`;
    return 'Today';
};
</script>

<template>
    <div v-if="question" class="bg-gray-50 min-h-screen py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">

            <div class="flex justify-between items-center mb-6">
                <router-link to="/questions" class="text-indigo-600 hover:text-indigo-800 font-bold flex items-center gap-2 transition">
                    <i class="fa-solid fa-arrow-left"></i> Back to Feed
                </router-link>

                <button v-if="isAuthenticated" @click.prevent="toggleFavorite"
                    :class="[
                        'flex items-center gap-2 px-4 py-2 rounded-xl border transition',
                        isFavorited ? 'bg-red-50 border-red-200 text-red-600' : 'bg-white border-gray-200 text-gray-500 hover:bg-gray-50'
                    ]">
                    <i :class="isFavorited ? 'fa-solid' : 'fa-regular'" class="fa-heart"></i>
                    <span>{{ isFavorited ? 'Saved' : 'Add to Favorites' }}</span>
                </button>
            </div>

            <article class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden mb-8">
                <div class="p-8">
                    <div class="flex justify-between items-start mb-6">
                        <div class="flex items-center gap-4">
                            <div class="h-12 w-12 rounded-full bg-indigo-600 flex items-center justify-center text-white font-bold text-lg uppercase">
                                {{ question.user?.name?.substring(0, 2) || 'QU' }}
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">{{ question.user?.name || 'Unknown User' }}</h4>
                                <p class="text-xs text-gray-400">Asked {{ timeAgo(question.created_at) }}</p>
                            </div>
                        </div>
                        <span v-if="question.location" class="bg-indigo-50 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1">
                            <i class="fa-solid fa-location-dot"></i> {{ question.location }}
                        </span>
                    </div>

                    <h1 class="text-3xl font-black text-gray-900 mb-6 leading-tight">
                        {{ question.title }}
                    </h1>

                    <div class="prose max-w-none text-gray-700 text-lg leading-relaxed mb-8">
                        {{ question.body }}
                    </div>

                    <div v-if="isAuthenticated && (currentUser?.role === 'admin' || currentUser?.id === question.user_id)" 
                         class="flex gap-3 pt-6 border-t border-gray-50">
                        <router-link :to="`/questions/${question.id}/edit`"
                            class="text-sm font-bold text-blue-600 bg-blue-50 px-4 py-2 rounded-lg hover:bg-blue-100 transition">
                            <i class="fa-solid fa-pen mr-1"></i> Edit
                        </router-link>
                        <button @click="deleteQuestion"
                            class="text-sm font-bold text-red-600 bg-red-50 px-4 py-2 rounded-lg hover:bg-red-100 transition">
                            <i class="fa-solid fa-trash-can mr-1"></i> Delete
                        </button>
                    </div>
                </div>
            </article>

            <div class="space-y-6">
                <h3 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-comments text-indigo-500"></i>
                    Answers ({{ question.responses?.length || 0 }})
                </h3>

                <div class="space-y-4">
                    <template v-if="question.responses && question.responses.length > 0">
                        <div v-for="response in question.responses" :key="response.id" class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm relative group">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-gray-900">{{ response.user?.name }}</span>
                                    <span class="text-gray-400 text-xs">{{ timeAgo(response.created_at) }}</span>
                                </div>

                                <button v-if="isAuthenticated && (currentUser?.role === 'admin' || currentUser?.id === response.user_id)" 
                                        @click="deleteResponse(response.id)"
                                        class="text-gray-300 hover:text-red-500 transition opacity-0 group-hover:opacity-100">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                            <p class="text-gray-600 leading-relaxed">{{ response.body }}</p>
                        </div>
                    </template>
                    
                    <div v-else class="bg-white p-10 rounded-2xl text-center border-2 border-dashed border-gray-100">
                        <p class="text-gray-400">No answers yet. Be the first to help out!</p>
                    </div>
                </div>

                <div v-if="isAuthenticated" class="mt-10 bg-white p-8 rounded-3xl border border-indigo-100 shadow-lg shadow-indigo-50">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Your Answer</h3>
                    <form @submit.prevent="submitAnswer">
                        <textarea v-model="newAnswer" rows="4" required placeholder="Type your response here..."
                            :class="['w-full p-4 rounded-2xl border focus:ring-2 focus:ring-indigo-500 outline-none transition bg-gray-50 mb-4', 
                                     answerError ? 'border-red-500' : 'border-gray-200']"></textarea>
                        
                        <p v-if="answerError" class="text-red-500 text-xs mb-4">{{ answerError }}</p>
                        
                        <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                            Post Answer
                        </button>
                    </form>
                </div>

                <div v-else class="mt-10 bg-gray-100 p-6 rounded-2xl text-center">
                    <p class="text-gray-600">Please <router-link to="/login" class="text-indigo-600 font-bold hover:underline">log in</router-link> to post an answer.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div v-else class="min-h-screen flex items-center justify-center">
        <p class="text-gray-500 font-bold">Loading question...</p>
    </div>
</template>