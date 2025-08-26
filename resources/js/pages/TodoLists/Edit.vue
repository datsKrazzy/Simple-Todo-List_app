<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

const props = defineProps({
  todo: { type: Object, required: true }
})


const BASE_PATH = '/tasks'

const form = useForm({
  title: props.todo.title ?? '',
  description: props.todo.description ?? '',
  is_completed: !!props.todo.is_completed,
})

const submit = () => {
  form.put(`${BASE_PATH}/${props.todo.id}`, {
    preserveScroll: true,
  })
}

const destroyItem = () => {
  if (!confirm('Delete this task?')) return
  router.delete(`${BASE_PATH}/${props.todo.id}`)
}
</script>

<template>
  <Head title="Edit Todo" />
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl">Edit Todo</h2>
    </template>

    <div class="space-y-6">
      <form @submit.prevent="submit" class="p-4 rounded-2xl shadow bg-card space-y-3">
        <div>
          <label class="text-sm opacity-70">Title</label>
          <input v-model="form.title" type="text" class="mt-1 w-full rounded-xl border px-3 py-2" />
          <div v-if="form.errors.title" class="text-red-500 text-sm mt-1">{{ form.errors.title }}</div>
        </div>

        <div>
          <label class="text-sm opacity-70">Description</label>
          <textarea v-model="form.description" rows="3" class="mt-1 w-full rounded-xl border px-3 py-2"></textarea>
          <div v-if="form.errors.description" class="text-red-500 text-sm mt-1">{{ form.errors.description }}</div>
        </div>

        <label class="flex items-center gap-2">
          <input type="checkbox" v-model="form.is_completed" />
          <span>Completed</span>
        </label>

        <div class="flex items-center justify-between">
          <Link :href="BASE_PATH" class="px-4 py-2 rounded-xl border">Back</Link>
          <div class="flex items-center gap-2">
            <button type="button" @click="destroyItem" class="px-4 py-2 rounded-xl border border-red-500 text-red-500">
              Delete
            </button>
            <button :disabled="form.processing" class="px-4 py-2 rounded-xl bg-primary text-primary-foreground">
              Save Changes
            </button>
          </div>
        </div>
      </form>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
.bg-card { background-color: rgba(255,255,255,0.03); }
</style>
