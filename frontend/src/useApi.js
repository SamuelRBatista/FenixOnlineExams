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

  return {
    exams,
    apiError,
    loadExams,
  }
}
