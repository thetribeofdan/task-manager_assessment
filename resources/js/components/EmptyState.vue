<template>
  <div class="text-center py-12">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-8 border border-gray-200 dark:border-gray-700">
      <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
        <svg v-if="viewType === 'all'" class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
        </svg>
        <svg v-else class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
      </div>

      <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
        {{ title }}
      </h3>

      <p class="text-gray-600 dark:text-gray-400 mb-4">
        {{ description }}
      </p>

      <div v-if="showSuggestions" class="text-sm text-gray-500 dark:text-gray-400">
        <p class="mb-2">{{ suggestion }}</p>
        <ul class="inline-flex flex-wrap gap-2">
          <li v-for="tip in tips" :key="tip" class="bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded text-xs">
            {{ tip }}
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  viewType: {
    type: String,
    default: 'project' // 'project' | 'all'
  },
  projectName: {
    type: String,
    default: ''
  }
})

// Computed properties for dynamic content

const title = computed(() => {
  if (props.viewType === 'all') {
    return 'No tasks found'
  }
  return `No tasks in ${props.projectName || 'this project'}`
})

const description = computed(() => {
  if (props.viewType === 'all') {
    return 'Get started by creating your first task in any project!'
  }
  const projectDisplay = props.projectName ? `"${props.projectName}"` : 'this project'
  return `The ${projectDisplay} project is empty. Add your first task to get organized!`
})

const suggestion = computed(() => {
  return 'Here are some ideas to get you started:'
})

const tips = computed(() => {
  if (props.viewType === 'all') {
    return [
      'Create a new project',
      'Add a daily task',
      'Set up a routine',
      'Plan your week'
    ]
  }

  // Project-specific tips based on common project types
  const projectSpecificTips = {
    'Personal': ['Plan weekend activities', 'Set personal goals', 'Schedule self-care', 'Organize home'],
    'Work': ['Review weekly goals', 'Schedule meetings', 'Plan project milestones', 'Update documentation'],
    'Health': ['Plan workouts', 'Schedule checkups', 'Track habits', 'Plan meals'],
    'Finance': ['Review budget', 'Pay bills', 'Track expenses', 'Set savings goals']
  }

  return projectSpecificTips[props.projectName] || [
    'Add your first task',
    'Set priorities',
    'Break down big goals',
    'Stay organized'
  ]
})

const showSuggestions = computed(() => true)

</script>
