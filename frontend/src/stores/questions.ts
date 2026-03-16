import { defineStore } from "pinia";
import { ref } from "vue";
import api from "../api/axios";
import type { Question } from "../types/Question";

export const useQuestionStore = defineStore("questions", () => {
  const questions = ref<Question[]>([]);
  const question = ref<Question | null>(null);
  const isfavorite = ref(false);
  const favorite_questions = ref<Question[]>([]);

  const get_all_favorites = async () => {
    try {
      const response = await api.get("/favorites");
      favorite_questions.value = response.data.favorites;
    } catch (error) {
      console.error("Failed to fetch favorites: ", error);
      throw error;
    }
  };

  const get_all_questions = async () => {
    try {
      const response = await api.get("/questions");
      questions.value = response.data.questions;
    } catch (error) {
      console.error("Failed to fetch questions: ", error);
      throw error;
    }
  };

  const add_question = async (questionData: object) => {
    try {
      const response = await api.post("/questions/store", questionData);

      if (response.data.question) {
        questions.value.unshift(response.data.question);
      }
    } catch (error) {
      console.error("Adding question failed", error);
      throw error;
    }
  };

  const get_question = async (id: string | number) => {
    try {
      const response = await api.get(`/questions/${id}`);
      question.value = response.data.question;
      isfavorite.value = response.data.isfavorite;
    } catch (error) {
      console.error("Failed to get the question", error);
      throw error;
    }
  };

  const update_question = async (id: string | number, questionData: object) => {
    try {
      const response = await api.post(`/questions/${id}/update`, questionData);
      return response.data;
    } catch (error) {
      console.error("Failed to update the question", error);
      throw error;
    }
  };

  const delete_question = async (id: string | number) => {
    try {
      await api.post(`/questions/${id}/delete`);

      questions.value = questions.value.filter((q) => q.id !== id);
    } catch (error) {
      console.error("Failed to delete the question", error);
      throw error;
    }
  };

  const toggle_favorite = async (id: string | number) => {
    try {
      await api.post(`/favorites/${id}/toggle`);
    } catch (error) {
      console.error("Failed to favorite the question", error);
      throw error;
    }
  };

  return {
    question,
    questions,
    isfavorite,
    favorite_questions,
    get_all_questions,
    add_question,
    get_question,
    update_question,
    delete_question,
    toggle_favorite,
    get_all_favorites,
  };
});
