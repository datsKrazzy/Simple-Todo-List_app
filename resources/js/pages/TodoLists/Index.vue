<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';

const props = defineProps({
    items: { type: Array, default: () => [] },
});

const BASE_PATH = '/tasks';

// add form
const form = useForm({
    title: '',
    description: '',
    is_completed: false,
});

const submit = () => {
    form.post(BASE_PATH, {
        onSuccess: () => form.reset('title', 'description'),
    });
};

// quick toggle complete from the list
const toggleComplete = (todo) => {
    router.put(
        `${BASE_PATH}/${todo.id}`,
        {
            title: todo.title,
            description: todo.description,
            is_completed: !todo.is_completed,
        },
        { preserveScroll: true },
    );
};

// delete item
const destroyItem = (id) => {
    if (!confirm('Delete this task?')) return;
    router.delete(`${BASE_PATH}/${id}`, { preserveScroll: true });
};

// counters
const total = () => props.items.length;
const completed = () => props.items.filter((t) => t.is_completed).length;
const pending = () => total() - completed();
</script>

<template>
    <Head title="Todos" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold">Todos</h2>
        </template>

        <div class="space-y-6">
            <!-- Stats -->
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                <div class="rounded-2xl bg-card p-4 shadow">
                    <div class="text-sm opacity-70">Total</div>
                    <div class="text-2xl font-semibold">{{ total() }}</div>
                </div>
                <div class="rounded-2xl bg-card p-4 shadow">
                    <div class="text-sm opacity-70">Pending</div>
                    <div class="text-2xl font-semibold">{{ pending() }}</div>
                </div>
                <div class="rounded-2xl bg-card p-4 shadow">
                    <div class="text-sm opacity-70">Completed</div>
                    <div class="text-2xl font-semibold">{{ completed() }}</div>
                </div>
            </div>

            <!-- Add form -->
            <form @submit.prevent="submit" class="space-y-3 rounded-2xl bg-card p-4 shadow">
                <div>
                    <label class="text-sm opacity-70">Title</label>
                    <input v-model="form.title" type="text" class="mt-1 w-full rounded-xl border px-3 py-2" placeholder="What needs to be done?" />
                    <div v-if="form.errors.title" class="mt-1 text-sm text-red-500">{{ form.errors.title }}</div>
                </div>

                <div>
                    <label class="text-sm opacity-70">Description</label>
                    <textarea
                        v-model="form.description"
                        rows="3"
                        class="mt-1 w-full rounded-xl border px-3 py-2"
                        placeholder="Add details..."
                    ></textarea>
                    <div v-if="form.errors.description" class="mt-1 text-sm text-red-500">{{ form.errors.description }}</div>
                </div>

                <div class="flex items-center justify-end">
                    <button :disabled="form.processing" class="rounded-xl bg-primary px-4 py-2 text-primary-foreground">Add Todo</button>
                </div>
            </form>

            <!-- List -->
            <div class="space-y-3">
                <div v-if="!items.length" class="opacity-70">No tasks yet. Add your first one above.</div>

                <div v-for="todo in items" :key="todo.id" class="rounded-2xl bg-card p-4 shadow">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <input type="checkbox" :checked="todo.is_completed" @change="toggleComplete(todo)" class="mt-1 h-5 w-5" />
                            <div>
                                <div class="font-semibold" :class="{ 'line-through opacity-70': todo.is_completed }">
                                    {{ todo.title }}
                                </div>
                                <div class="text-sm whitespace-pre-line opacity-80" v-if="todo.description">
                                    {{ todo.description }}
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <Link :href="`${BASE_PATH}/${todo.id}/edit`" class="rounded-lg border px-3 py-1">Edit</Link>
                            <button @click="destroyItem(todo.id)" class="rounded-lg border border-red-500 px-3 py-1 text-red-500">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.bg-card {
    background-color: rgba(255, 255, 255, 0.03);
}
</style>
