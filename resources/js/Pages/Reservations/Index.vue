<template>
  <MainLayout>
    <Head>
      <title>Manage Reservations</title>
      <meta name="description" content="View, update, and manage all hotel reservations." />
      <meta name="keywords" content="reservations, bookings, hotel check-in, hotel check-out" />
    </Head>
    
    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
        <div class="flex justify-between items-center">
          <h1 class="text-2xl font-semibold text-gray-900">Reservations</h1>
          <Link :href="route('reservations.create')" 
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
            New Reservation
          </Link>
        </div>
      </div>
      
      <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
        <div class="py-4">
          <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Guest</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Room</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check In</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Check Out</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="reservation in reservations" :key="reservation.id">
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ reservation.guest?.first_name }} {{ reservation.guest?.last_name }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    Room {{ reservation.room?.room_number }} ({{ reservation.room?.room_type }})
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ formatDate(reservation.check_in_date) }}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ formatDate(reservation.check_out_date) }}</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${{ reservation.total_price }}</td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span :class="statusColor(reservation.status)" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                      {{ formatStatus(reservation.status) }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <Link :href="route('reservations.edit', reservation.id)" class="mr-2 text-indigo-600 hover:text-indigo-900">Edit</Link>
                    <button v-if="reservation.status === 'confirmed'" 
                            @click="checkIn(reservation.id)" 
                            class="text-green-600 hover:text-green-900 mr-2">Check In</button>
                    <button v-if="reservation.status === 'checked_in'" 
                            @click="checkOut(reservation.id)" 
                            class="text-blue-600 hover:text-blue-900 mr-2">Check Out</button>
                    <button @click="updateStatus(reservation.id, 'cancelled')" 
                            v-if="reservation.status !== 'checked_out' && reservation.status !== 'cancelled'"
                            class="mr-2 text-red-600 hover:text-red-900">Cancel</button>
                    <button @click="deleteReservation(reservation.id)" class="text-slate-600 hover:text-slate-900">Delete</button>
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
  reservations: Array
});

const formatDate = (date) => new Date(date).toLocaleDateString();
const formatStatus = (status) => status.replace('_', ' ').toUpperCase();
const statusColor = (status) => {
  const colors = {
    'pending': 'bg-yellow-100 text-yellow-800',
    'confirmed': 'bg-blue-100 text-blue-800',
    'checked_in': 'bg-green-100 text-green-800',
    'checked_out': 'bg-gray-100 text-gray-800',
    'cancelled': 'bg-red-100 text-red-800'
  };
  return colors[status];
};

const checkIn = (id) => {
  router.post(route('reservations.check-in', id));
};

const checkOut = (id) => {
  router.post(route('reservations.check-out', id));
};

const updateStatus = (id, status) => {
  if (confirm('Are you sure?')) {
    router.patch(route('reservations.update-status', id), { status });
  }
};

const deleteReservation = (id) => {
  if (confirm('Delete this reservation record?')) {
    router.delete(route('reservations.destroy', id));
  }
};
</script>
