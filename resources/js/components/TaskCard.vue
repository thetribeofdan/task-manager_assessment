<!-- resources/js/components/TaskCard.vue -->
<template>
  <div
    :class="[
      'bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border-l-4 hover:shadow-xl transition-all duration-200 transform hover:-translate-y-1 border border-gray-200 dark:border-gray-700',
      taskColorClass,
      allowDrag ? 'cursor-move' : 'cursor-default'
    ]"
  >
    <!-- Card Header -->
    <div class="flex items-start justify-between mb-4">
      <div class="flex items-center">
        <!-- Drag Handle -->
        <svg
          v-if="allowDrag"
          class="w-5 h-5 text-gray-400 mr-2 cursor-grab"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path>
        </svg>

        <!-- Priority Badge -->
        <span class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs px-2 py-1 rounded-full font-medium">
          #{{ task.priority }}
        </span>
      </div>

      <!-- Action Buttons -->
      <div class="flex items-center space-x-2">
        <!-- Edit Button (optional - for future use) -->
        <button
          v-if="showEditButton && !isEditing"
          @click="handleEdit"
          class="text-gray-400 hover:text-blue-500 transition-colors"
          title="Edit task"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
          </svg>
        </button>

        <!-- Delete Button -->
        <button
          @click="handleDelete"
          class="text-gray-400 hover:text-red-500 transition-colors"
          title="Delete task"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
    </div>

    <!-- Task Content -->
    <div class="mb-4">
      <h3 class="font-semibold text-lg text-gray-900 dark:text-white mb-2 break-words">
        {{ task.name }}
      </h3>

      <p
        v-if="task.description"
        class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed break-words"
        :class="{ 'line-clamp-3': !showFullDescription }"
      >
        {{ task.description }}
      </p>

      <!-- Show more/less for long descriptions -->
      <button
        v-if="task.description && task.description.length > 150"
        @click="showFullDescription = !showFullDescription"
        class="text-blue-500 hover:text-blue-600 text-xs mt-1 transition-colors"
      >
        {{ showFullDescription ? 'Show less' : 'Show more' }}
      </button>
    </div>

    <!-- Card Footer -->
    <div class="flex items-center justify-between mt-auto">
      <span class="bg-gradient-to-r from-blue-100 to-purple-100 dark:from-blue-900/30 dark:to-purple-900/30 text-blue-800 dark:text-blue-200 text-xs px-3 py-1 rounded-full font-medium">
        {{ task.project?.name || 'No Project' }}
      </span>

      <div class="flex items-center space-x-2 text-xs text-gray-500 dark:text-gray-400">
        <!-- Created Date (if available) -->
        <span v-if="task.created_at" :title="formatFullDate(task.created_at)">
          {{ formatDate(task.created_at) }}
        </span>

        <!-- Priority -->
        <span>Priority {{ task.priority }}</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  task: {
    type: Object,
    required: true
  },
  allowDrag: {
    type: Boolean,
    default: true
  },
  showEditButton: {
    type: Boolean,
    default: true // Changed to true by default
  },
  isEditing: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['delete', 'edit'])

// Local state
const showFullDescription = ref(false)

// Computed properties
const taskColorClass = computed(() => {
  const colors = {
    'Personal': 'border-l-blue-400 bg-blue-50 dark:bg-blue-900/20',
    'Work': 'border-l-green-400 bg-green-50 dark:bg-green-900/20',
    'Health': 'border-l-purple-400 bg-purple-50 dark:bg-purple-900/20',
    'Finance': 'border-l-yellow-400 bg-yellow-50 dark:bg-yellow-900/20'
  }
  return colors[props.task.project?.name] || 'border-l-gray-400 bg-gray-50 dark:bg-gray-800'
})

// Methods
const handleDelete = () => {
  if (confirm(`Are you sure you want to delete "${props.task.name}"?`)) {
    emit('delete', props.task.id)
  }
}

const handleEdit = () => {
  emit('edit', props.task)
}

const formatDate = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  const now = new Date()
  const diffTime = Math.abs(now - date)
  const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24))

  if (diffDays === 1) {
    return 'Today'
  } else if (diffDays === 2) {
    return 'Yesterday'
  } else if (diffDays <= 7) {
    return `${diffDays - 1} days ago`
  } else {
    return date.toLocaleDateString()
  }
}

const formatFullDate = (dateString) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleString()
}
</script>

<style scoped>
.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
