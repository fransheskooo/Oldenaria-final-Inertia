<template>
  <MainLayout>
    <Head>
      <title>{{ title }}</title>
      <meta name="description" :content="description" />
      <meta name="keywords" content="reservation form, hotel booking, room availability, guest booking" />
    </Head>

    <div class="mx-auto max-w-5xl">
      <div class="mb-6">
        <h1 class="text-3xl font-semibold text-slate-900">{{ title }}</h1>
        <p class="mt-2 text-sm text-slate-600">{{ description }}</p>
      </div>

      <form class="grid gap-5 rounded-[1.75rem] border border-slate-200 bg-white/80 p-6 shadow-sm" @submit.prevent="submit">
        <div class="grid gap-5 md:grid-cols-2">
          <div>
            <label class="block text-sm font-medium text-slate-700">Guest</label>
            <select v-model="form.guest_id" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600">
              <option value="">Select guest</option>
              <option v-for="guest in guests" :key="guest.id" :value="guest.id">
                {{ guest.full_name ?? `${guest.first_name} ${guest.last_name}` }}
              </option>
            </select>
            <p v-if="form.errors.guest_id" class="mt-2 text-sm text-rose-600">{{ form.errors.guest_id }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700">Reservation Status</label>
            <select v-model="form.status" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600">
              <option value="pending">Pending</option>
              <option value="confirmed">Confirmed</option>
              <option value="checked_in">Checked In</option>
              <option value="checked_out">Checked Out</option>
              <option value="cancelled">Cancelled</option>
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700">Check-in Date</label>
            <input v-model="form.check_in_date" type="date" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600" />
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700">Check-out Date</label>
            <input v-model="form.check_out_date" type="date" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600" />
          </div>

          <div class="md:col-span-2 rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
              <div>
                <p class="text-sm font-semibold text-slate-900">Available Rooms</p>
                <p class="mt-1 text-sm text-slate-600">This section uses Axios to call the availability API.</p>
              </div>
              <button
                type="button"
                @click="fetchAvailableRooms"
                class="rounded-2xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-white"
              >
                Check Availability
              </button>
            </div>
            <p v-if="availabilityMessage" class="mt-3 text-sm text-slate-600">{{ availabilityMessage }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700">Room</label>
            <select v-model="form.room_id" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600">
              <option value="">Select room</option>
              <option v-for="room in filteredRooms" :key="room.id" :value="room.id">
                Room {{ room.room_number }} • {{ room.room_type }} • ${{ room.price_per_night }}
              </option>
            </select>
            <p v-if="form.errors.room_id" class="mt-2 text-sm text-rose-600">{{ form.errors.room_id }}</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-slate-700">Number of Guests</label>
            <input v-model="form.number_of_guests" type="number" min="1" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600" />
          </div>

          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700">Special Requests</label>
            <textarea v-model="form.special_requests" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600"></textarea>
          </div>
        </div>

        <div class="flex flex-wrap justify-end gap-3">
          <Link :href="route('reservations.index')" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</Link>
          <button type="submit" :disabled="form.processing" class="rounded-2xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-teal-800 disabled:opacity-70">
            {{ submitLabel }}
          </button>
        </div>
      </form>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

const props = defineProps({
  title: {
    type: String,
    required: true,
  },
  description: {
    type: String,
    required: true,
  },
  submitLabel: {
    type: String,
    required: true,
  },
  submitRouteName: {
    type: String,
    required: true,
  },
  method: {
    type: String,
    default: 'post',
  },
  rooms: {
    type: Array,
    default: () => [],
  },
  guests: {
    type: Array,
    default: () => [],
  },
  reservation: {
    type: Object,
    default: null,
  },
});

const availableRooms = ref([]);
const availabilityMessage = ref('');
const normalizeDate = (value) => (value ? String(value).slice(0, 10) : '');

const form = useForm({
  room_id: props.reservation?.room_id ?? '',
  guest_id: props.reservation?.guest_id ?? '',
  check_in_date: normalizeDate(props.reservation?.check_in_date),
  check_out_date: normalizeDate(props.reservation?.check_out_date),
  number_of_guests: props.reservation?.number_of_guests ?? 1,
  special_requests: props.reservation?.special_requests ?? '',
  status: props.reservation?.status ?? 'confirmed',
});

const filteredRooms = computed(() => {
  if (availableRooms.value.length === 0) {
    return props.rooms;
  }

  return props.rooms.filter((room) => {
    if (props.reservation?.room_id === room.id) {
      return true;
    }

    return availableRooms.value.some((availableRoom) => availableRoom.id === room.id);
  });
});

const fetchAvailableRooms = async () => {
  if (!form.check_in_date || !form.check_out_date) {
    availabilityMessage.value = 'Choose both dates first.';
    return;
  }

  try {
    const response = await window.axios.get('/api/check-availability', {
      params: {
        check_in: form.check_in_date,
        check_out: form.check_out_date,
      },
    });

    availableRooms.value = response.data.available_rooms ?? [];
    availabilityMessage.value = `${availableRooms.value.length} room(s) available for the selected dates.`;
  } catch (error) {
    availabilityMessage.value = 'Unable to load room availability right now.';
  }
};

watch(() => [form.check_in_date, form.check_out_date], ([checkIn, checkOut]) => {
  if (checkIn && checkOut) {
    fetchAvailableRooms();
  }
});

const submit = () => {
  if (props.method === 'put' && props.reservation) {
    form.put(route(props.submitRouteName, props.reservation.id));
    return;
  }

  form.post(route(props.submitRouteName));
};
</script>
