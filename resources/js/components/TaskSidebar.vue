<template>
  <div class="w-64 bg-white dark:bg-gray-800 shadow-lg border-r border-gray-200 dark:border-gray-700 flex flex-col">
    <!-- Header -->
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
        <div class="w-8 h-8 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-lg mr-3 flex items-center justify-center">
          <span class="text-white font-bold text-sm">T</span>
        </div>
        TaskManager
      </h1>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4">
      <div class="mb-4">
        <button
          @click="$emit('create-project')"
          class="w-full flex items-center px-4 py-3 rounded-lg text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors border border-blue-200 dark:border-blue-800"
        >
          <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          <span>Create Project</span>
        </button>
      </div>

      <ul class="space-y-2">
        <!-- All Tasks Option -->
        <li>
          <button
            @click="$emit('project-selected', 'all')"
            :class="[
              'w-full flex items-center px-4 py-3 rounded-lg text-left transition-colors',
              selectedProject === 'all'
                ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200 border-r-2 border-yellow-400'
                : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'
            ]"
          >
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
            </svg>
            <span class="flex-1">All Tasks</span>
            <span class="bg-gray-200 dark:bg-gray-600 text-gray-600 dark:text-gray-300 text-xs rounded-full px-2 py-1 min-w-[1.5rem] text-center">
              {{ totalTasksCount }}
            </span>
          </button>
        </li>

        <!-- Project Items -->
        <li v-for="project in projects" :key="project.id" class="group relative">
          <div class="flex items-stretch">
            <button
              @click="$emit('project-selected', project.id)"
              :class="[
                'flex-1 flex items-center px-4 py-3 rounded-l-lg text-left transition-colors',
                selectedProject === project.id
                  ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200'
                  : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700'
              ]"
            >
              <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2v16a2 2 0 002 2z"></path>
              </svg>
              <span class="flex-1 truncate mr-2">{{ project.name }}</span>
              <span class="bg-gray-200 dark:bg-gray-600 text-gray-600 dark:text-gray-300 text-xs rounded-full px-2 py-1 min-w-[1.5rem] text-center flex-shrink-0">
                {{ project.tasks?.length || 0 }}
              </span>
            </button>

            <!-- Project Delete Button -->
            <button
              @click.stop="$emit('project-delete-clicked', project)"
              :class="[
                'px-3 py-3 text-gray-400 hover:text-red-500 transition-all rounded-r-lg',
                'opacity-0 group-hover:opacity-100 hover:bg-red-50 dark:hover:bg-red-900/20',
                selectedProject === project.id
                  ? 'hover:bg-red-100 dark:hover:bg-red-800/30'
                  : ''
              ]"
              title="Delete project"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1-1H9a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </button>
          </div>

          <!-- Selected Project Indicator -->
          <div
            v-if="selectedProject === project.id"
            class="absolute right-0 top-0 bottom-0 w-1 bg-yellow-400 rounded-l-sm"
          ></div>
        </li>
      </ul>
    </nav>

    <!-- Footer -->
    <div class="p-4 border-t border-gray-200 dark:border-gray-700">
      <!-- <button
        @click="$emit('settings-clicked')"
        class="w-full flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
      >
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        Settings
      </button> -->
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  projects: {
    type: Array,
    required: true
  },
  selectedProject: {
    type: [String, Number],
    required: true
  }
})

// Define emits for parent communication
const emit = defineEmits(['project-selected', 'settings-clicked', 'create-project', 'project-delete-clicked'])

// Computed properties
const totalTasksCount = computed(() =>
  props.projects.reduce((total, project) => total + (project.tasks?.length || 0), 0)
)
</script>
