<script setup>
import { ref } from 'vue'
import axios from 'axios'

const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:9000/api'
const emit = defineEmits(['exam-created'])
const form = ref({
  title: '',
  description: '',
  questions: [
    { text: '', points: 1, correctOption: 0, options: [
      { text: '' },
      { text: '' },
    ] },
  ],
})
const error = ref(null)

function addQuestion() {
  form.value.questions.push({
    text: '',
    points: 1,
    correctOption: 0,
    options: [
      { text: '' },
      { text: '' },
    ],
  })
}

function addOption(question) {
  question.options.push({ text: '' })
}

function createDefaultForm() {
  return {
    title: '',
    description: '',
    questions: [
      { text: '', points: 1, correctOption: 0, options: [
        { text: '' },
        { text: '' },
      ] },
    ],
  }
}

async function submit() {
  try {
    const payload = {
      title: form.value.title,
      description: form.value.description,
      questions: form.value.questions.map(question => ({
        text: question.text,
        points: question.points,
        options: question.options.map((option, index) => ({
          text: option.text,
          is_correct: index === question.correctOption,
        })),
      })),
    }

    await axios.post(`${apiUrl}/exams`, payload)
    error.value = null
    form.value = createDefaultForm()
    emit('exam-created')
  } catch (err) {
    error.value = err.response?.data?.message || err.message
  }
}
</script>

<template>
  <div class="exam-form panel-card">
    <div class="card-header">
      <h3>Cadastrar prova</h3>
      <p>Use este formulário para criar novas avaliações e adicionar questões com alternativas.</p>
    </div>

    <label class="field">
      <span>Título</span>
      <input v-model="form.title" placeholder="Ex: Matemática - 1º Bimestre" />
    </label>

    <label class="field">
      <span>Descrição</span>
      <textarea v-model="form.description" placeholder="Descrição da prova"></textarea>
    </label>

    <div v-for="(question, qIndex) in form.questions" :key="qIndex" class="question-block">
      <div class="question-header">
        <h4>Questão {{ qIndex + 1 }}</h4>
        <span>{{ question.points }} ponto(s)</span>
      </div>

      <label class="field">
        <span>Enunciado</span>
        <input v-model="question.text" placeholder="Digite o texto da questão" />
      </label>

      <label class="field small">
        <span>Pontos</span>
        <input type="number" v-model.number="question.points" min="1" />
      </label>

      <div class="options-list">
        <p class="section-label">Alternativas</p>
        <div v-for="(option, oIndex) in question.options" :key="oIndex" class="option-block">
          <label>
            <span>Alternativa {{ oIndex + 1 }}</span>
            <input v-model="option.text" placeholder="Texto da alternativa" />
          </label>
          <label class="radio-label">
            <input
              type="radio"
              :name="`correct-${qIndex}`"
              :value="oIndex"
              v-model="question.correctOption"
            />
            Correta
          </label>
        </div>
      </div>

      <button type="button" class="ghost" @click="addOption(question)">Adicionar alternativa</button>
    </div>

    <div class="form-actions">
      <button type="button" class="secondary" @click="addQuestion">Adicionar questão</button>
      <button type="button" class="primary" @click="submit">Salvar prova</button>
    </div>

    <p v-if="error" class="error">{{ error }}</p>
  </div>
</template>
