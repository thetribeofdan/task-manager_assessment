<!-- resources/js/components/AddTaskForm.vue -->
<template>
  <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 mb-8 border border-gray-200 dark:border-gray-700">
    <div class="flex items-center mb-4">
      <svg class="w-6 h-6 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
      </svg>
      <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Add New Task</h3>
    </div>

    <form @submit.prevent="handleSubmit" class="grid gap-4">
      <div class="grid md:grid-cols-2 gap-4">
        <!-- Task Name Input -->
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Task Name *
          </label>
          <input
            v-model="localForm.name"
            type="text"
            placeholder="Enter task name"
            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 transition-colors"
            :class="{ 'border-red-500 focus:ring-red-500': errors.name }"
            required
          />
          <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name }}</p>
        </div>

        <!-- Project Selection -->
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Project *
          </label>
          <select
            v-model="localForm.project_id"
            class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white transition-colors"
            :class="{ 'border-red-500 focus:ring-red-500': errors.project_id }"
            required
          >
            <option value="" disabled>Select a project</option>
            <option v-for="project in projects" :key="project.id" :value="project.id">
              {{ project.name }}
            </option>
          </select>
          <p v-if="errors.project_id" class="text-red-500 text-sm mt-1">{{ errors.project_id }}</p>
        </div>
      </div>

      <!-- Description Input -->
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
          Description (Optional)
        </label>
        <textarea
          v-model="localForm.description"
          placeholder="Task description"
          rows="3"
          class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 resize-none transition-colors"
          :class="{ 'border-red-500 focus:ring-red-500': errors.description }"
        ></textarea>
        <p v-if="errors.description" class="text-red-500 text-sm mt-1">{{ errors.description }}</p>
      </div>

      <!-- Submit Button -->
      <button
        type="submit"
        :disabled="isSubmitting || !isFormValid"
        class="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 disabled:opacity-50 disabled:cursor-not-allowed text-white px-6 py-3 rounded-xl font-semibold transition-all duration-200 transform hover:scale-105 shadow-lg disabled:hover:scale-100"
      >
        <span v-if="isSubmitting" class="flex items-center justify-center">
          <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          Adding...
        </span>
        <span v-else>Add Task</span>
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  projects: {
    type: Array,
    required: true
  },
  selectedProject: {
    type: [String, Number],
    default: null
  },
  form: {
    type: Object,
    required: true
  },
  errors: {
    type: Object,
    default: () => ({})
  },
  isSubmitting: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['submit', 'form-updated'])

// Local form state to handle immediate UI updates
const localForm = ref({
  name: props.form.name || '',
  description: props.form.description || '',
  project_id: props.form.project_id || props.selectedProject || ''
})

// Watch for external form changes (e.g., after successful submission)
watch(() => props.form, (newForm) => {
  localForm.value.name = newForm.name || ''
  localForm.value.description = newForm.description || ''
  localForm.value.project_id = newForm.project_id || props.selectedProject || ''
}, { deep: true })

// Watch for selected project changes
watch(() => props.selectedProject, (newProject) => {
  if (newProject && newProject !== 'all') {
    localForm.value.project_id = newProject
  }
})

// Watch local form changes and emit to parent
watch(localForm, (newForm) => {
  emit('form-updated', newForm)
}, { deep: true })

// Computed properties
const isFormValid = computed(() => {
  return localForm.value.name.trim().length > 0 &&
         localForm.value.project_id !== '' &&
         localForm.value.project_id !== null
})

// Methods
const handleSubmit = () => {
  if (isFormValid.value) {
    emit('submit', localForm.value)
  }
}

// Reset form method (can be called from parent)
const resetForm = () => {
  localForm.value.name = ''
  localForm.value.description = ''
  localForm.value.project_id = props.selectedProject && props.selectedProject !== 'all' ? props.selectedProject : ''
}

// Expose methods to parent component
defineExpose({
  resetForm
})
</script>
