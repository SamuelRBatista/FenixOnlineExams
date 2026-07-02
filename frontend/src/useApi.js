import { ref } from 'vue'
import axios from 'axios'

const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:9000/api'

export function useApi() {
  const exams = ref([])
  const apiError = ref(null)

  async function loadExams() {
    try {
      const response = await axios.get(`${apiUrl}/exams`)
      exams.value = response.data
      apiError.value = null
    } catch (error) {
      apiError.value = error.message
    }
  }

  async function deleteExam(id) {
    try {
      await axios.delete(`${apiUrl}/exams/${id}`)
      apiError.value = null
    } catch (error) {
      apiError.value = error.message
      throw error
    }
  }

  async function updateExam(id, payload) {
    try {
      const response = await axios.put(`${apiUrl}/exams/${id}`, payload)
      apiError.value = null
      return response.data
    } catch (error) {
      apiError.value = error.response?.data?.message || error.message
      throw error
    }
  }

  return {
    exams,
    apiError,
    loadExams,
    deleteExam,
    updateExam,
  }
}
