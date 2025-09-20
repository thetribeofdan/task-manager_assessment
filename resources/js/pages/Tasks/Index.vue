<!--  -->
<template>
  <div class="min-h-screen bg-gray-100 dark:bg-gray-900 flex">
    <!-- Sidebar Component -->
    <TaskSidebar
      :projects="projects"
      :selected-project="selectedProject"
      @project-selected="handleProjectSelection"
      @settings-clicked="handleSettingsClick"
      @create-project="handleCreateProject"
      @project-delete-clicked="handleProjectDelete"
    />

    <!-- Main Content -->
    <div class="flex-1 p-6">
      <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
          <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
            {{ pageTitle }}
          </h2>
          <p class="text-gray-600 dark:text-gray-400">
            {{ pageDescription }}
          </p>
        </div>

        <!-- Add Task Form Component -->
        <AddTaskForm
          ref="addTaskFormRef"
          :projects="projects"
          :selected-project="selectedProject"
          :form="form"
          :errors="form.errors"
          :is-submitting="form.processing"
          @submit="handleTaskSubmit"
          @form-updated="handleFormUpdate"
        />

        <!-- Tasks Grid Component -->
        <TasksGrid
          :tasks="currentTasks"
          :selected-project="selectedProject"
          :allow-reorder="allowReorder"
          @tasks-reordered="handleTasksReorder"
          @task-deleted="handleTaskDelete"
          @task-edited="handleTaskEdit"
        />
      </div>
    </div>

    <!-- Edit Task Modal -->
    <EditTaskModal
      :is-open="showEditModal"
      :task="editingTask"
      :projects="projects"
      :errors="editForm.errors"
      :is-submitting="editForm.processing"
      @submit="handleEditSubmit"
      @close="handleEditCancel"
    />

    <!-- Create Project Modal -->
    <CreateProjectModal
      :is-open="showCreateProjectModal"
      :errors="projectForm.errors"
      :is-submitting="projectForm.processing"
      @submit="handleProjectSubmit"
      @close="handleCreateProjectCancel"
    />

    <!-- Delete Project Confirmation Modal -->
    <ConfirmDeleteModal
      :is-open="showDeleteProjectModal"
      :project-name="projectToDelete?.name || ''"
      :task-count="projectToDelete?.tasks?.length || 0"
      :is-deleting="deleteForm.processing"
      @confirm="handleConfirmDelete"
      @close="handleCancelDelete"
    />
  </div>
</template>

<script setup>
import { ref, computed, watch } from "vue"
import { useForm } from "@inertiajs/vue3"
import axios from "axios"
import TaskSidebar from "@/Components/TaskSidebar.vue"
import AddTaskForm from "@/Components/AddTaskForm.vue"
import TasksGrid from "@/Components/TasksGrid.vue"
import EditTaskModal from "@/Components/EditTaskModal.vue"
import CreateProjectModal from "@/Components/CreateProjectModal.vue"
import ConfirmDeleteModal from "@/Components/ConfirmDeleteModal.vue"

// Props from Laravel controller
const props = defineProps({
  projects: {
    type: Array,
    required: true
  }
})

// Reactive state
const selectedProject = ref(props.projects[0]?.id || 'all')
const addTaskFormRef = ref(null)

// Edit task state
const showEditModal = ref(false)
const editingTask = ref(null)

// Create project state
const showCreateProjectModal = ref(false)

// Delete project state
const showDeleteProjectModal = ref(false)
const projectToDelete = ref(null)

// Inertia form
const form = useForm({
  name: "",
  description: "",
  project_id: selectedProject.value === 'all' ? props.projects[0]?.id : selectedProject.value,
})

// Edit form
const editForm = useForm({
  name: "",
  description: "",
  project_id: null,
  priority: 1
})

// Project form
const projectForm = useForm({
  name: "",
  description: "",
})

// Delete form
const deleteForm = useForm({})

// Computed properties
const currentProject = computed(() =>
  selectedProject.value === 'all'
    ? null
    : props.projects.find(p => p.id === selectedProject.value)
)

const currentTasks = computed(() => {
  if (selectedProject.value === 'all') {
    // Flatten all tasks from all projects
    return props.projects.flatMap(project =>
      (project.tasks || []).map(task => ({
        ...task,
        project: { id: project.id, name: project.name }
      }))
    ).sort((a, b) => a.priority - b.priority)
  }

  // For specific project view, also add project info to tasks
  if (currentProject.value?.tasks) {
    return currentProject.value.tasks.map(task => ({
      ...task,
      project: {
        id: currentProject.value.id,
        name: currentProject.value.name
      }
    }))
  }

  return []
})

const totalTasksCount = computed(() =>
  props.projects.reduce((total, project) => total + (project.tasks?.length || 0), 0)
)

const pageTitle = computed(() => {
  return selectedProject.value === 'all' ? 'All Tasks' : currentProject.value?.name || 'Tasks'
})

const pageDescription = computed(() => {
  const taskCount = currentTasks.value.length
  const viewType = selectedProject.value === 'all' ? 'view' : 'project'
  return `${taskCount} task${taskCount !== 1 ? 's' : ''} in this ${viewType}`
})

const allowReorder = computed(() => {
  // Only allow reordering when viewing a specific project
  return selectedProject.value !== 'all'
})

// Watchers
watch(selectedProject, (newProjectId) => {
  // Update form project when switching projects (but not for 'all' view)
  if (newProjectId !== 'all') {
    form.project_id = newProjectId
  } else if (props.projects.length > 0) {
    // Default to first project when in 'all' view
    form.project_id = props.projects[0].id
  }
})

// Event handlers
const handleProjectSelection = (projectId) => {
  selectedProject.value = projectId
}

const handleSettingsClick = () => {
  // Handle settings click
  console.log('Settings clicked')
}

const handleTaskSubmit = (formData) => {
  // Update the main form with the data from the child component
  Object.assign(form, formData)

  form.post(route("tasks.store"), {
    onSuccess: () => {
      // Reset form and child component
      form.reset("name", "description")
      addTaskFormRef.value?.resetForm()
    },
    onError: (errors) => {
      console.error('Task creation failed:', errors)
    }
  })
}

const handleFormUpdate = (formData) => {
  // Keep the main form in sync with the child form
  Object.assign(form, formData)
}

const handleTasksReorder = (reorderedTasks) => {
  if (!allowReorder.value) {
    console.warn('Reordering is not allowed in "All Tasks" view')
    return
  }

  // Store original tasks for rollback if needed
  const originalTasks = [...currentTasks.value]

  // Optimistically update the UI (tasks already updated in TasksGrid)
  console.log('Reordering tasks:', reorderedTasks.map(t => `${t.name} (Priority: ${t.priority})`))

  // Send reorder request to backend
  axios.post(route("tasks.reorder"), {
    tasks: reorderedTasks.map((task) => task.id),
  })
  .then((response) => {
    console.log('Tasks reordered successfully:', response.data.message)
    // Optionally show success toast/notification
  })
  .catch((error) => {
    console.error('Task reordering failed:', error)
    //  let the next page refresh fix it

    // show error message to user
    alert('Failed to reorder tasks. Please refresh the page.')
  })
}

const handleTaskDelete = (taskId) => {
  form.delete(route("tasks.destroy", taskId), {
    onError: (errors) => {
      console.error('Task deletion failed:', errors)
    }
  })
}

const handleTaskEdit = (task) => {
  editingTask.value = task
  editForm.name = task.name
  editForm.description = task.description || ''
  editForm.project_id = task.project_id || task.project?.id
  editForm.priority = task.priority
  showEditModal.value = true
}

const handleEditSubmit = (taskData) => {
  Object.assign(editForm, taskData)

  editForm.put(route("tasks.update", taskData.id), {
    onSuccess: () => {
      showEditModal.value = false
      editingTask.value = null
      editForm.reset()
    },
    onError: (errors) => {
      console.error('Task update failed:', errors)
    }
  })
}

const handleEditCancel = () => {
  showEditModal.value = false
  editingTask.value = null
  editForm.reset()
  editForm.clearErrors()
}

// Project creation handlers
const handleCreateProject = () => {
  showCreateProjectModal.value = true
}

const handleProjectSubmit = (projectData) => {
  Object.assign(projectForm, projectData)

  projectForm.post(route("projects.store"), {
    onSuccess: () => {
      showCreateProjectModal.value = false
      projectForm.reset()
      // Optionally switch to the newly created project
    },
    onError: (errors) => {
      console.error('Project creation failed:', errors)
    }
  })
}

const handleCreateProjectCancel = () => {
  showCreateProjectModal.value = false
  projectForm.reset()
  projectForm.clearErrors()
}

const handleProjectDelete = (project) => {
  projectToDelete.value = project
  showDeleteProjectModal.value = true
}

const handleConfirmDelete = () => {
  if (!projectToDelete.value) return

  deleteForm.delete(route("projects.destroy", projectToDelete.value.id), {
    onSuccess: () => {
      // If we were viewing the deleted project, switch to "All Tasks"
      if (selectedProject.value === projectToDelete.value.id) {
        selectedProject.value = 'all'
      }

      showDeleteProjectModal.value = false
      projectToDelete.value = null
    },
    onError: (errors) => {
      console.error('Project deletion failed:', errors)
      // Keep modal open to show error
    }
  })
}

const handleCancelDelete = () => {
  showDeleteProjectModal.value = false
  projectToDelete.value = null
  deleteForm.clearErrors()
}
</script>
