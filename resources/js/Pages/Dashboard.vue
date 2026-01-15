<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps({
  items: Array
})

const search = ref('')

const filteredItems = computed(() => {
  return props.items.filter(item =>
    item.name.toLowerCase().includes(search.value.toLowerCase())
  )
})
</script>

<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Inventory Dashboard</h1>

    <!-- Search Bar -->
    <input
      v-model="search"
      type="text"
      placeholder="Search items..."
      class="border p-2 mb-4 w-full"
    />

    <!-- Items Table -->
    <table class="w-full border">
      <thead class="bg-gray-100">
        <tr>
          <th class="border p-2">Item</th>
          <th class="border p-2">Quantity</th>
          <th class="border p-2">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in filteredItems" :key="item.id">
          <td class="border p-2">{{ item.name }}</td>
          <td class="border p-2">{{ item.quantity }}</td>
          <td class="border p-2 space-x-2">
            <button class="text-blue-600">Add</button>
            <button class="text-red-600">Deduct</button>
            <button class="text-gray-600">History</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
