<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
  item_id: '',
  quantity: ''
})

const submit = () => {
  form.post('/items/add')
}
</script>

<template>
  <div class="p-6">
    <h2 class="text-xl font-bold mb-4">Add Items</h2>

    <form @submit.prevent="submit" class="space-y-4">
      <input v-model="form.item_id" placeholder="Item ID" class="border p-2 w-full" />
      <input v-model="form.quantity" type="number" placeholder="Quantity" class="border p-2 w-full" />

      <button class="bg-green-600 text-white px-4 py-2 rounded">
        Add
      </button>
    </form>
  </div>
</template>
