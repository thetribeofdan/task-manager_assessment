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
        <div class="flex items-center mb-6">
          <div class="flex items-center justify-center w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-full mr-4">
            <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
          </div>
          <div>
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Delete Project</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">This action cannot be undone</p>
          </div>
        </div>

        <!-- Content -->
        <div class="mb-6">
          <p class="text-gray-700 dark:text-gray-300 mb-4">
            Are you sure you want to delete the project
            <span class="font-semibold text-gray-900 dark:text-white">"{{ projectName }}"</span>?
          </p>

          <!-- Warning for projects with tasks -->
          <div v-if="taskCount > 0" class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4 mb-4">
            <div class="flex items-start">
              <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>
              </svg>
              <div>
                <p class="text-yellow-800 dark:text-yellow-200 font-medium text-sm">Cannot delete project</p>
                <p class="text-yellow-700 dark:text-yellow-300 text-sm mt-1">
                  This project contains {{ taskCount }} task{{ taskCount === 1 ? '' : 's' }}.
                  You must delete all tasks before deleting this project.
                </p>
              </div>
            </div>
          </div>

          <p v-else class="text-sm text-gray-600 dark:text-gray-400">
            This project is empty and can be safely deleted.
          </p>
        </div>

        <!-- Form Actions -->
        <div class="flex space-x-3">
          <button
            @click="handleCancel"
            class="flex-1 px-4 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors font-medium"
          >
            Cancel
          </button>

          <button
            v-if="taskCount === 0"
            @click="handleConfirm"
            :disabled="isDeleting"
            class="flex-1 bg-red-500 hover:bg-red-600 disabled:opacity-50 disabled:cursor-not-allowed text-white px-4 py-3 rounded-xl font-medium transition-all duration-200"
          >
            <span v-if="isDeleting" class="flex items-center justify-center">
              <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              Deleting...
            </span>
            <span v-else>Delete Project</span>
          </button>

          <button
            v-else
            @click="handleCancel"
            class="flex-1 bg-gray-500 hover:bg-gray-600 text-white px-4 py-3 rounded-xl font-medium transition-colors"
          >
            Got it
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false
  },
  projectName: {
    type: String,
    default: ''
  },
  taskCount: {
    type: Number,
    default: 0
  },
  isDeleting: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['close', 'confirm'])

// Methods
const handleConfirm = () => {
  if (props.taskCount === 0) {
    emit('confirm')
  }
}

const handleCancel = () => {
  emit('close')
}
</script>
