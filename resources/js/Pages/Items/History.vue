<script setup>
const props = defineProps({
  logs: Array
})
</script>

<template>
  <div class="p-6">
    <h2 class="text-xl font-bold mb-4">Item History</h2>

    <table class="w-full border">
      <thead class="bg-gray-100">
        <tr>
          <th class="border p-2">Date</th>
          <th class="border p-2">Action</th>
          <th class="border p-2">Quantity</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="log in logs" :key="log.id">
          <td class="border p-2">{{ log.created_at }}</td>
          <td class="border p-2">{{ log.type }}</td>
          <td class="border p-2">{{ log.quantity }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
