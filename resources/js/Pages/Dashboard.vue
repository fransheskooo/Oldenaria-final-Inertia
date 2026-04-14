<template>
  <MainLayout>
    <Head>
      <title>Dashboard</title>
      <meta name="description" content="Hotel management dashboard with key metrics and statistics">
    </Head>
    
    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
        <h1 class="text-2xl font-semibold text-gray-900">Dashboard</h1>
      </div>
      
      <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8">
        <div class="py-4">
          <div
            v-if="load_error"
            class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800"
          >
            {{ load_error }}
          </div>

          <!-- Stats Cards -->
          <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Total Rooms Card -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
              <div class="p-5">
                <div class="flex items-center">
                  <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                  </div>
                  <div class="ml-5 w-0 flex-1">
                    <dl>
                      <dt class="text-sm font-medium text-gray-500 truncate">Total Rooms</dt>
                      <dd class="text-lg font-medium text-gray-900">{{ stats.total_rooms }}</dd>
                    </dl>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Available Rooms Card -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
              <div class="p-5">
                <div class="flex items-center">
                  <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                  </div>
                  <div class="ml-5 w-0 flex-1">
                    <dl>
                      <dt class="text-sm font-medium text-gray-500 truncate">Available Rooms</dt>
                      <dd class="text-lg font-medium text-gray-900">{{ stats.available_rooms }}</dd>
                    </dl>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Booked Rooms Card -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
              <div class="p-5">
                <div class="flex items-center">
                  <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </div>
                  <div class="ml-5 w-0 flex-1">
                    <dl>
                      <dt class="text-sm font-medium text-gray-500 truncate">Booked Rooms</dt>
                      <dd class="text-lg font-medium text-gray-900">{{ stats.booked_rooms }}</dd>
                    </dl>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Total Guests Card -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
              <div class="p-5">
                <div class="flex items-center">
                  <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                  </div>
                  <div class="ml-5 w-0 flex-1">
                    <dl>
                      <dt class="text-sm font-medium text-gray-500 truncate">Total Guests</dt>
                      <dd class="text-lg font-medium text-gray-900">{{ stats.total_guests }}</dd>
                    </dl>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Today's Overview and Recent Reservations -->
          <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-2">
            <!-- Today's Overview Section -->
            <div class="bg-white shadow rounded-lg p-6">
              <h2 class="text-lg font-medium text-gray-900 mb-4">Today's Overview</h2>
              <div class="space-y-3">
                <div class="flex justify-between items-center py-2 border-b">
                  <span class="text-gray-600">Check-ins Today:</span>
                  <span class="font-semibold text-green-600 text-lg">{{ stats.today_check_ins }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b">
                  <span class="text-gray-600">Check-outs Today:</span>
                  <span class="font-semibold text-blue-600 text-lg">{{ stats.today_check_outs }}</span>
                </div>
                <div class="flex justify-between items-center py-2 border-b">
                  <span class="text-gray-600">Monthly Revenue:</span>
                  <span class="font-semibold text-green-600 text-lg">${{ formatCurrency(stats.monthly_revenue) }}</span>
                </div>
                <div class="flex justify-between items-center py-2">
                  <span class="text-gray-600">Occupancy Rate:</span>
                  <span class="font-semibold text-purple-600 text-lg">{{ occupancyRate }}%</span>
                </div>
              </div>
            </div>
            
            <!-- Recent Reservations Section -->
            <div class="bg-white shadow rounded-lg p-6">
              <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-medium text-gray-900">Recent Reservations</h2>
                <Link :href="route('reservations.index')" class="text-sm text-blue-600 hover:text-blue-800">View All →</Link>
              </div>
              <div class="space-y-3">
                <div v-for="reservation in recent_reservations" :key="reservation.id" 
                     class="flex justify-between items-center py-2 border-b hover:bg-gray-50 p-2 rounded">
                  <div class="flex-1">
                    <p class="font-medium text-gray-900">{{ reservation.guest?.full_name || 'N/A' }}</p>
                    <p class="text-sm text-gray-500">Room {{ reservation.room?.room_number }} • {{ reservation.room?.room_type }}</p>
                    <p class="text-xs text-gray-400">{{ formatDate(reservation.check_in_date) }} to {{ formatDate(reservation.check_out_date) }}</p>
                  </div>
                  <div class="text-right">
                    <span :class="statusColor(reservation.status)" class="px-2 py-1 text-xs rounded-full">
                      {{ formatStatus(reservation.status) }}
                    </span>
                    <p class="text-sm font-semibold text-gray-900 mt-1">${{ reservation.total_price }}</p>
                  </div>
                </div>
                <div v-if="recent_reservations.length === 0" class="text-center py-4 text-gray-500">
                  No recent reservations
                </div>
              </div>
            </div>
          </div>
          
          <!-- Quick Actions Section -->
          <div class="mt-8">
            <div class="bg-white shadow rounded-lg p-6">
              <h2 class="text-lg font-medium text-gray-900 mb-4">Quick Actions</h2>
              <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <Link :href="route('reservations.create')" 
                      class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                  New Reservation
                </Link>
                <Link :href="route('rooms.create')" 
                      class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                  Add New Room
                </Link>
                <Link :href="route('guests.create')" 
                      class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                  Register Guest
                </Link>
                <Link :href="route('rooms.index')" 
                      class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                  View All Rooms
                </Link>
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
import { computed } from 'vue';

// Props received from controller
const props = defineProps({
  stats: {
    type: Object,
    required: true
  },
  recent_reservations: {
    type: Array,
    default: () => []
  },
  load_error: {
    type: String,
    default: null
  }
});

// Computed properties
const occupancyRate = computed(() => {
  if (props.stats.total_rooms === 0) return 0;
  return Math.round((props.stats.booked_rooms / props.stats.total_rooms) * 100);
});

// Helper methods
const formatCurrency = (amount) => {
  return new Intl.NumberFormat('en-US', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  }).format(amount);
};

const formatDate = (date) => {
  if (!date) return 'N/A';
  return new Date(date).toLocaleDateString('en-US', {
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  });
};

const formatStatus = (status) => {
  const statusMap = {
    'pending': 'Pending',
    'confirmed': 'Confirmed',
    'checked_in': 'Checked In',
    'checked_out': 'Checked Out',
    'cancelled': 'Cancelled'
  };
  return statusMap[status] || status;
};

const statusColor = (status) => {
  const colors = {
    'pending': 'bg-yellow-100 text-yellow-800',
    'confirmed': 'bg-blue-100 text-blue-800',
    'checked_in': 'bg-green-100 text-green-800',
    'checked_out': 'bg-gray-100 text-gray-800',
    'cancelled': 'bg-red-100 text-red-800'
  };
  return colors[status] || 'bg-gray-100 text-gray-800';
};
</script>
