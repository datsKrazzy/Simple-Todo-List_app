<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

// Breadcrumbs
const breadcrumbs = [
    { title: 'Dashboard', href: '/dashboard' },
];

//  Props passed from Controller
defineProps<{
    items: { id: string; title: string; description: string; is_completed: boolean }[]
}>();

//  Add form (no is_completed, always false by default)
const form = useForm({
    title: '',
    description: '',
});

// Add new todo
function addTask() {
    form.post(route('tasks.store'), {
        onSuccess: () => form.reset(),
    });
}

//  Edit form state
const editingId = ref<string | null>(null);
const editForm = useForm({
    title: '',
    description: '',
    is_completed: false,
});

// Start editing
function startEdit(todo: any) {
    editingId.value = todo.id;
    editForm.title = todo.title;
    editForm.description = todo.description;
    editForm.is_completed = todo.is_completed;
}

// Update task
function updateTask(todo: any) {
    editForm.put(route('tasks.update', todo.id), {
        onSuccess: () => {
            editingId.value = null;
            editForm.reset();
        },
    });
}

// Cancel edit
function cancelEdit() {
    editingId.value = null;
    editForm.reset();
}

// Delete task
function deleteTask(id: string) {
    if (confirm('Are you sure you want to delete this task?')) {
        router.delete(route('tasks.destroy', id));
    }
}

//  Toggle completed directly
function toggleCompleted(todo: any) {
    router.put(route('tasks.update', todo.id), {
        ...todo,
        is_completed: !todo.is_completed,
    });
}
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-6 p-6">
            <!--  Add Task -->
            <form @submit.prevent="addTask" class="flex flex-col gap-3 rounded-lg border p-4">
                <h2 class="mb-2 text-lg font-semibold">Add New Task</h2>

                <div class="flex flex-col">
                    <label for="title" class="text-sm font-medium">Title</label>
                    <input
                        id="title"
                        v-model="form.title"
                        type="text"
                        placeholder="Task title..."
                        class="rounded-lg border px-3 py-2"
                    />
                </div>

                <div class="flex flex-col">
                    <label for="description" class="text-sm font-medium">Description</label>
                    <input
                        id="description"
                        v-model="form.description"
                        type="text"
                        placeholder="Task description..."
                        class="rounded-lg border px-3 py-2"
                    />
                </div>

                <button
                    type="submit"
                    class="w-fit rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
                    :disabled="form.processing"
                >
                    Add
                </button>
            </form>

            <!--  Todo List -->
            <div class="rounded-lg border p-4">
                <h2 class="mb-4 text-lg font-semibold">My Tasks</h2>

                <ul class="space-y-3">
                    <li
                        v-for="todo in items"
                        :key="todo.id"
                        class="flex flex-col gap-2 rounded-lg border p-3"
                    >
                        <!-- Editing -->
                        <div v-if="editingId === todo.id" class="flex flex-col gap-3">
                            <div class="flex flex-col">
                                <label class="text-sm font-medium">Title</label>
                                <input
                                    v-model="editForm.title"
                                    type="text"
                                    class="rounded-lg border px-2 py-1"
                                />
                            </div>

                            <div class="flex flex-col">
                                <label class="text-sm font-medium">Description</label>
                                <input
                                    v-model="editForm.description"
                                    type="text"
                                    class="rounded-lg border px-2 py-1"
                                />
                            </div>

                            <div class="flex items-center gap-2">
                                <input id="edit-completed" v-model="editForm.is_completed" type="checkbox" />
                                <label for="edit-completed" class="text-sm font-medium">Mark as Done</label>
                            </div>

                            <div class="flex gap-2">
                                <button
                                    @click="updateTask(todo)"
                                    class="rounded-lg bg-green-600 px-3 py-1 text-white hover:bg-green-700"
                                >
                                    Save
                                </button>
                                <button
                                    @click="cancelEdit"
                                    class="rounded-lg bg-gray-500 px-3 py-1 text-white hover:bg-gray-600"
                                >
                                    Cancel
                                </button>
                            </div>
                        </div>

                        <!-- Normal display -->
                        <div v-else class="flex flex-col gap-2">
                            <div class="flex items-center gap-2">
                                <input
                                    type="checkbox"
                                    :checked="todo.is_completed"
                                    @change="toggleCompleted(todo)"
                                />
                                <span
                                    :class="['font-semibold', todo.is_completed ? 'line-through text-gray-500' : '']"
                                >
                                    {{ todo.title }}
                                </span>
                            </div>
                            <span class="text-sm text-gray-600 ml-6">{{ todo.description }}</span>

                            <div class="mt-2 flex gap-2 ml-6">
                                <button
                                    @click="startEdit(todo)"
                                    class="rounded-lg bg-yellow-500 px-3 py-1 text-white hover:bg-yellow-600"
                                >
                                    Edit
                                </button>
                                <button
                                    @click="deleteTask(todo.id)"
                                    class="rounded-lg bg-red-600 px-3 py-1 text-white hover:bg-red-700"
                                >
                                    Delete
                                </button>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </AppLayout>
</template>
