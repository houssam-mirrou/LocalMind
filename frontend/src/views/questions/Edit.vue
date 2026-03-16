<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useQuestionStore } from '../../stores/questions'; // Adjust path if needed

const route = useRoute();
const router = useRouter();
const questionStore = useQuestionStore();

const questionId = route.params.id as string;
const isLoading = ref(true);

const formData = ref({
    title: '',
    body: ''
});

const errors = ref({
    title: '',
    body: ''
});

// Fetch the existing question data when the component mounts
onMounted(async () => {
    try {
        await questionStore.get_question(questionId);
        
        if (questionStore.question) {
            formData.value.title = questionStore.question.title;
            formData.value.body = questionStore.question.body;
        }
    } catch (error) {
        console.error('Failed to load question for editing', error);
        alert('Question not found or you do not have permission.');
        router.push('/questions');
    } finally {
        isLoading.value = false;
    }
});

const handleSubmit = async () => {
    errors.value = { title: '', body: '' };

    try {
        await questionStore.update_question(questionId, formData.value);
        
        router.push(`/questions/${questionId}`);
        
    } catch (error: any) {
        if (error.response && error.response.status === 422) {
            const backendErrors = error.response.data.errors;
            if (backendErrors.title) errors.value.title = backendErrors.title[0];
            if (backendErrors.body) errors.value.body = backendErrors.body[0];
        } else {
            console.error("An unexpected error occurred while updating", error);
            alert("Failed to update the question.");
        }
    }
};
</script>

<template>
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-8">
                <router-link :to="`/questions/${questionId}`"
                    class="text-indigo-600 font-medium hover:underline flex items-center gap-2 mb-2">
                    <i class="fa-solid fa-arrow-left"></i> Back to Question
                </router-link>
                <h1 class="text-3xl font-extrabold text-gray-900">Edit Your Question</h1>
                <p class="text-gray-500">Update the details of your discussion.</p>
            </div>

            <div v-if="isLoading" class="flex justify-center py-12">
                <p class="text-gray-500 font-bold">Loading question data...</p>
            </div>

            <div v-else class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <form @submit.prevent="handleSubmit">
                    
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-bold text-gray-700 mb-2">Title</label>
                        <input type="text" id="title" v-model="formData.title"
                            :class="[
                                'w-full px-4 py-3 rounded-xl border focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition',
                                errors.title ? 'border-red-500' : 'border-gray-200'
                            ]"
                            placeholder="e.g. Best pizza places in downtown?">
                        
                        <p v-if="errors.title" class="text-red-500 text-xs mt-1">{{ errors.title }}</p>
                    </div>

                    <div class="mb-8">
                        <label for="content" class="block text-sm font-bold text-gray-700 mb-2">Details</label>
                        <textarea id="content" v-model="formData.body" rows="8"
                            :class="[
                                'w-full px-4 py-3 rounded-xl border focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition',
                                errors.body ? 'border-red-500' : 'border-gray-200'
                            ]"
                            placeholder="Provide more context..."></textarea>
                            
                        <p v-if="errors.body" class="text-red-500 text-xs mt-1">{{ errors.body }}</p>
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-100">
                        <router-link :to="`/questions/${questionId}`"
                            class="px-6 py-2.5 rounded-xl font-bold text-gray-600 hover:bg-gray-100 transition">
                            Cancel
                        </router-link>
                        <button type="submit"
                            class="px-8 py-2.5 rounded-xl font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition">
                            Save Changes
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</template>