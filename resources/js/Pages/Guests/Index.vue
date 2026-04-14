<template>
  <MainLayout>
    <Head>
      <title>Manage Guests</title>
    </Head>
    
    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
        <div class="flex justify-between items-center">
          <h1 class="text-2xl font-semibold text-gray-900">Guests Management</h1>
          <Link :href="route('guests.create')" 
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
            Add New Guest
          </Link>
        </div>
      </div>
      
      <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
        <div class="py-4">
          <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <div class="grid grid-cols-1 gap-4 p-4">
              <div v-for="guest in guests" :key="guest.id" 
                   class="border rounded-lg p-4 hover:shadow-lg transition">
                <div class="flex justify-between items-start">
                  <div>
                    <h3 class="text-lg font-semibold">{{ guest.first_name }} {{ guest.last_name }}</h3>
                    <p class="text-gray-600">Email: {{ guest.email }}</p>
                    <p class="text-gray-600">Phone: {{ guest.phone }}</p>
                    <p class="text-gray-600">Address: {{ guest.address || 'N/A' }}</p>
                    <p class="text-sm text-gray-500 mt-1">Total Reservations: {{ guest.reservations_count || 0 }}</p>
                  </div>
                  <div>
                    <Link :href="route('guests.edit', guest.id)" 
                          class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</Link>
                    <button @click="deleteGuest(guest.id)" 
                            class="text-red-600 hover:text-red-900">Delete</button>
                  </div>
                </div>
              </div>
            </div>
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
  guests: Array
});

const deleteGuest = (id) => {
  if (confirm('Are you sure you want to delete this guest?')) {
    router.delete(route('guests.destroy', id));
  }
};
</script>