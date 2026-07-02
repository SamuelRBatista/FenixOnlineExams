<script setup>
import { ref, watch, defineProps } from 'vue'
import axios from 'axios'

const props = defineProps({ exam: { type: Object, required: true } })
const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:9000/api'
const studentName = ref('')
const studentEmail = ref('')
const answers = ref([])
const result = ref(null)
const error = ref(null)

function initializeAnswers() {
  answers.value = props.exam.questions.map(question => ({
    question_id: question.id,
    option_id: question.options[0]?.id || null,
  }))
}

function setAnswer(questionId, optionId) {
  const answer = answers.value.find(item => item.question_id === questionId)
  if (answer) {
    answer.option_id = optionId
  }
}

watch(() => props.exam, () => {
  result.value = null
  error.value = null
  studentName.value = ''
  studentEmail.value = ''
  initializeAnswers()
}, { immediate: true })

async function submitAttempt() {
  try {
    const response = await axios.post(`${apiUrl}/exams/${props.exam.id}/attempts`, {
      student_name: studentName.value,
      student_email: studentEmail.value,
      answers: answers.value,
    })

    result.value = response.data.attempt
    error.value = null
  } catch (err) {
    error.value = err.response?.data?.message || err.message
  }
}
</script>

<template>
  <div class="exam-attempt panel-card">
    <div class="card-header">
      <h3>Realizar prova</h3>
      <p>{{ exam.title }}</p>
    </div>

    <div class="field">
      <label>
        Nome
        <input v-model="studentName" placeholder="Seu nome completo" />
      </label>
    </div>

    <div class="field">
      <label>
        E-mail
        <input type="email" v-model="studentEmail" placeholder="seu@exemplo.com" />
      </label>
    </div>

    <div class="attempt-questions">
      <div v-for="question in exam.questions" :key="question.id" class="attempt-question">
        <div class="question-header">
          <h4>{{ question.text }}</h4>
          <span>{{ question.points }} ponto(s)</span>
        </div>

        <div class="options-list">
          <label
            v-for="option in question.options"
            :key="option.id"
            class="option-choice"
          >
            <input
              type="radio"
              :name="`question-${question.id}`"
              :value="option.id"
              :checked="answers.find(answer => answer.question_id === question.id)?.option_id === option.id"
              @change="setAnswer(question.id, option.id)"
            />
            <span>{{ option.text }}</span>
          </label>
        </div>
      </div>
    </div>

    <div class="form-actions">
      <button type="button" class="primary" @click="submitAttempt" :disabled="!studentName || !studentEmail">Enviar prova</button>
    </div>

    <div v-if="result" class="result">
      <h4>Resultado</h4>
      <p><strong>Pontuação:</strong> {{ result.score }}</p>
      <p><strong>Percentual:</strong> {{ result.percentage }}%</p>
    </div>

    <p v-if="error" class="error">{{ error }}</p>
  </div>
</template>
