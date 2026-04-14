<template>
  <MainLayout>
    <Head>
      <title>Manage Rooms</title>
      <meta name="description" content="View and manage all hotel rooms">
    </Head>
    
    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
        <div class="flex justify-between items-center">
          <h1 class="text-2xl font-semibold text-gray-900">Rooms Management</h1>
          <Link :href="route('rooms.create')" 
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
            Add New Room
          </Link>
        </div>
      </div>
      
      <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
        <div class="py-4">
          <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room #</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price/Night</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Capacity</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="room in rooms" :key="room.id">
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ room.room_number }}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ room.room_type }}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ room.price_per_night }}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ room.capacity }} guests</td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span :class="statusColor(room.status)" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                      {{ formatStatus(room.status) }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <Link :href="route('rooms.edit', room.id)" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</Link>
                    <button @click="deleteRoom(room.id)" class="text-red-600 hover:text-red-900">Delete</button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';

const props = defineProps({
  rooms: Array
});

const formatStatus = (status) => {
  return status.charAt(0).toUpperCase() + status.slice(1);
};

const statusColor = (status) => {
  const colors = {
    'available': 'bg-green-100 text-green-800',
    'booked': 'bg-red-100 text-red-800',
    'maintenance': 'bg-yellow-100 text-yellow-800'
  };
  return colors[status] || 'bg-gray-100 text-gray-800';
};

const deleteRoom = (id) => {
  if (confirm('Are you sure you want to delete this room?')) {
    router.delete(route('rooms.destroy', id));
  }
};
</script>