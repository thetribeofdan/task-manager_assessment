<template>
  <div>
    <!-- Tasks Grid -->
    <div v-if="tasks.length > 0">
      <draggable
        v-model="localTasks"
        item-key="id"
        @end="handleReorder"
        :disabled="!allowReorder"
        class="grid gap-4 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
        :animation="200"
        ghost-class="ghost-task"
        chosen-class="chosen-task"
        drag-class="drag-task"
      >
        <template #item="{ element: task, index }">
          <TaskCard
            :task="{ ...task, priority: index + 1 }"
            :allow-drag="allowReorder"
            :show-edit-button="true"
            @delete="handleDelete"
            @edit="handleEdit"
          />
        </template>
      </draggable>

      <!-- Reorder Warning -->
      <div v-if="!allowReorder" class="mt-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
        <p class="text-yellow-800 dark:text-yellow-200 text-sm flex items-center">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>
          </svg>
          Drag and drop is disabled in "All Tasks" view. Select a specific project to reorder tasks.
        </p>
      </div>
    </div>

    <!-- Empty State -->
    <EmptyState v-else :view-type="viewType" :project-name="projectName" />
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'
import draggable from 'vuedraggable'
import TaskCard from './TaskCard.vue'
import EmptyState from './EmptyState.vue'

const props = defineProps({
  tasks: {
    type: Array,
    required: true
  },
  selectedProject: {
    type: [String, Number],
    required: true
  },
  allowReorder: {
    type: Boolean,
    default: true
  }
})

const emit = defineEmits(['tasks-reordered', 'task-deleted', 'task-edited'])

// Local tasks state for drag and drop
const localTasks = ref([])

// Initialize local tasks
const initializeTasks = () => {
  localTasks.value = [...props.tasks].sort((a, b) => a.priority - b.priority)
}

// Watch for external tasks changes
watch(() => props.tasks, (newTasks) => {
  localTasks.value = [...newTasks].sort((a, b) => a.priority - b.priority)
}, { deep: true, immediate: true })

// Computed properties
const viewType = computed(() => {
  return props.selectedProject === 'all' ? 'all' : 'project'
})

const projectName = computed(() => {
  if (props.selectedProject === 'all' || !props.tasks.length) return ''
  return props.tasks[0]?.project?.name || ''
})

// Methods
const handleReorder = (evt) => {
  if (!props.allowReorder) {
    console.warn('Reordering is not allowed in this view')
    return
  }

  // Update local priorities immediately for instant UI feedback
  localTasks.value.forEach((task, index) => {
    task.priority = index + 1
  })

  // Emit the reordered tasks to parent
  emit('tasks-reordered', [...localTasks.value])
}

const handleDelete = (taskId) => {
  emit('task-deleted', taskId)
}

const handleEdit = (task) => {
  emit('task-edited', task)
}

// Initialize on mount
initializeTasks()
</script>

<style scoped>
.ghost-task {
  opacity: 0.5;
  background: #f3f4f6;
  transform: rotate(2deg);
}

.chosen-task {
  transform: scale(1.02);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
  z-index: 999;
}

.drag-task {
  transform: rotate(2deg);
  opacity: 0.9;
}

/* Smooth transitions for grid items */
.grid > * {
  transition: all 0.2s ease;
}
</style>
