<template>
  <!-- Modal Overlay -->
  <div
    v-if="isOpen"
    class="fixed inset-0 z-50 overflow-y-auto"
    @click.self="handleCancel"
  >
    <!-- Background Overlay -->
    <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"></div>

    <!-- Modal Content -->
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
      <div class="inline-block w-full max-w-md p-6 my-8 text-left align-middle transition-all transform bg-white dark:bg-gray-800 shadow-xl rounded-2xl border border-gray-200 dark:border-gray-700">
        <!-- Modal Header -->
        <div class="flex items-center justify-between mb-6">
          <div class="flex items-center">
            <svg class="w-6 h-6 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Create New Project</h3>
          </div>

          <button
            @click="handleCancel"
            class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>

        <!-- Create Form -->
        <form @submit.prevent="handleSubmit" class="space-y-4">
          <!-- Project Name -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Project Name *
            </label>
            <input
              v-model="projectForm.name"
              type="text"
              placeholder="Enter project name"
              class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 transition-colors"
              :class="{ 'border-red-500 focus:ring-red-500': errors.name }"
              required
              autofocus
            />
            <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name }}</p>
          </div>

          <!-- Project Description -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Description (Optional)
            </label>
            <textarea
              v-model="projectForm.description"
              placeholder="Brief description of the project"
              rows="3"
              class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 resize-none transition-colors"
              :class="{ 'border-red-500 focus:ring-red-500': errors.description }"
            ></textarea>
            <p v-if="errors.description" class="text-red-500 text-sm mt-1">{{ errors.description }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ projectForm.description.length }}/500 characters</p>
          </div>

          <!-- Project Color/Category (Future Enhancement) -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Project Color
            </label>
            <div class="flex space-x-2">
              <button
                v-for="color in projectColors"
                :key="color.name"
                type="button"
                @click="projectForm.color = color.name"
                :class="[
                  'w-8 h-8 rounded-full border-2 transition-all',
                  projectForm.color === color.name
                    ? 'border-gray-400 dark:border-gray-300 scale-110'
                    : 'border-gray-200 dark:border-gray-600 hover:scale-105',
                  color.class
                ]"
                :title="color.name"
              ></button>
            </div>
          </div>

          <!-- Form Actions -->
          <div class="flex space-x-3 pt-4">
            <button
              type="button"
              @click="handleCancel"
              class="flex-1 px-4 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors font-medium"
            >
              Cancel
            </button>

            <button
              type="submit"
              :disabled="isSubmitting || !isFormValid"
              class="flex-1 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed text-white px-4 py-3 rounded-xl font-medium transition-all duration-200 transform hover:scale-105 shadow-lg disabled:hover:scale-100"
            >
              <span v-if="isSubmitting" class="flex items-center justify-center">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Creating...
              </span>
              <span v-else>Create Project</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, nextTick } from 'vue'

const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false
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

const emit = defineEmits(['close', 'submit'])

// Form data
const projectForm = ref({
  name: '',
  description: '',
  color: 'blue'
})

// Project colors for visual categorization
const projectColors = [
  { name: 'blue', class: 'bg-blue-500' },
  { name: 'green', class: 'bg-green-500' },
  { name: 'purple', class: 'bg-purple-500' },
  { name: 'yellow', class: 'bg-yellow-500' },
  { name: 'red', class: 'bg-red-500' },
  { name: 'indigo', class: 'bg-indigo-500' },
  { name: 'pink', class: 'bg-pink-500' },
  { name: 'gray', class: 'bg-gray-500' }
]

// Computed properties
const isFormValid = computed(() => {
  return projectForm.value.name.trim().length > 0 &&
         projectForm.value.name.trim().length <= 255 &&
         projectForm.value.description.length <= 500
})

// Watchers
watch(() => props.isOpen, (isOpen) => {
  if (isOpen) {
    nextTick(() => {
      // Reset form when modal opens
      projectForm.value = {
        name: '',
        description: '',
        color: 'blue'
      }
    })
  }
})

// Methods
const handleSubmit = () => {
  if (isFormValid.value) {
    emit('submit', { ...projectForm.value })
  }
}

const handleCancel = () => {
  emit('close')
}

// Expose methods to parent
defineExpose({
  resetForm: () => {
    projectForm.value = {
      name: '',
      description: '',
      color: 'blue'
    }
  }
})
</script>
