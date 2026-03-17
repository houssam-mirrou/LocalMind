import { defineStore } from "pinia";
import { ref } from "vue";
import api from "../api/axios";
import type { Response } from "../types/Response";

export const useResponseStore = defineStore("responses", () => {
  const response = ref<Response | null>(null);
  const make_response = async (id:number|string,credentials:object) => {
    try {
      const response = api.post(`/questions/${id}/response`,credentials);
      return response;
    } catch (error) {
      console.error("Failed to fetch favorites: ", error);
      throw error;
    }
  };
  const delete_response = async (id: string | number) => {
    try {
      const response = api.delete(`/response/${id}`);
    } catch (error) {
      console.error("Failed to fetch favorites: ", error);
      throw error;
    }
  };
  return { make_response, delete_response };
});
