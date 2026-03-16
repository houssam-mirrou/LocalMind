<script setup lang="ts">
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useQuestionStore } from '../../stores/questions';

const router = useRouter();
const questionStore = useQuestionStore();

// Form state
const formData = ref({
    title: '',
    body: ''
});

// Validation errors state
const errors = ref({
    title: '',
    body: ''
});

// Reactively track character count
const charCount = computed(() => formData.value.body.length);
const isNearLimit = computed(() => charCount.value > 900);

const handleSubmit = async () => {
    // Reset errors before submission
    errors.value = { title: '', body: '' };

    try {
        await questionStore.add_question(formData.value);
        
        // On success, redirect to the feed
        router.push('/questions');
        
    } catch (error: any) {
        // Catch Laravel's 422 Unprocessable Entity validation errors
        if (error.response && error.response.status === 422) {
            const backendErrors = error.response.data.errors;
            if (backendErrors.title) errors.value.title = backendErrors.title[0];
            if (backendErrors.body) errors.value.body = backendErrors.body[0];
        } else {
            console.error("An unexpected error occurred", error);
            alert("Failed to publish the question.");
        }
    }
};
</script>

<template>
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <nav class="flex mb-8 text-sm text-gray-500">
                <router-link to="/questions" class="hover:text-indigo-600 transition">Questions</router-link>
                <span class="mx-2">/</span>
                <span class="text-gray-900 font-medium">New Question</span>
            </nav>

            <div class="bg-white rounded-3xl shadow-xl shadow-indigo-100/50 border border-gray-100 overflow-hidden">
                <div class="bg-indigo-600 p-8 text-white">
                    <h1 class="text-2xl font-bold">Ask the Community</h1>
                    <p class="text-indigo-100 text-sm mt-1">Get answers from people living in your area.</p>
                </div>

                <form @submit.prevent="handleSubmit" class="p-8 space-y-6">
                    
                    <div>
                        <label for="title" class="block text-sm font-bold text-gray-700 mb-2">Question Title</label>
                        <input type="text" id="title" v-model="formData.title" required
                            :class="[
                                'w-full px-4 py-3 rounded-xl border focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition',
                                errors.title ? 'border-red-500' : 'border-gray-200'
                            ]"
                            placeholder="e.g., Where is the best place to find fresh organic vegetables?">
                        
                        <p v-if="errors.title" class="text-red-500 text-xs mt-1">{{ errors.title }}</p>
                    </div>

                    <div>
                        <label for="content" class="block text-sm font-bold text-gray-700 mb-2">Details</label>
                        <textarea id="content" v-model="formData.body" rows="6" required maxlength="1000"
                            :class="[
                                'w-full px-4 py-3 rounded-xl border focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition',
                                errors.body ? 'border-red-500' : 'border-gray-200'
                            ]"
                            placeholder="Provide more context here. The more details, the better the answers!"></textarea>
                        
                        <div class="flex justify-between mt-1">
                            <p v-if="errors.body" class="text-red-500 text-xs">{{ errors.body }}</p>
                            <span v-else></span> <p :class="['text-xs ml-auto transition-colors', isNearLimit ? 'text-amber-600 font-bold' : 'text-gray-400']">
                                {{ charCount }} / 1000 characters
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 pt-4">
                        <button type="submit"
                            class="flex-grow bg-indigo-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-indigo-700 transition shadow-lg shadow-indigo-200 active:scale-[0.98]">
                            Publish Question
                        </button>
                        <router-link to="/questions" class="px-8 py-4 text-gray-500 font-bold hover:text-gray-700 transition">
                            Cancel
                        </router-link>
                    </div>
                </form>
            </div>

            <div class="mt-8 bg-amber-50 rounded-2xl p-6 border border-amber-100">
                <h3 class="flex items-center gap-2 text-amber-800 font-bold mb-2">
                    <i class="fa-solid fa-lightbulb"></i>
                    Quick Tips for a Great Question
                </h3>
                <ul class="text-amber-700 text-sm space-y-2 list-disc ml-5">
                    <li>Check for similar questions before posting.</li>
                    <li>Use a clear, descriptive title.</li>
                    <li>Be polite and respect the community guidelines.</li>
                </ul>
            </div>
        </div>
    </div>
</template>