<template>
  <MainLayout>
    <Head>
      <title>Edit Room</title>
      <meta name="description" content="Edit room details, pricing, capacity, and status." />
      <meta name="keywords" content="edit room, hotel room management, room inventory" />
    </Head>

    <div class="mx-auto max-w-4xl">
      <div class="mb-6">
        <h1 class="text-3xl font-semibold text-slate-900">Edit Room {{ room.room_number }}</h1>
        <p class="mt-2 text-sm text-slate-600">Update the room profile, nightly rate, and operational status.</p>
      </div>

      <form class="grid gap-5 rounded-[1.75rem] border border-slate-200 bg-white/80 p-6 shadow-sm" @submit.prevent="submit">
        <div class="grid gap-5 md:grid-cols-2">
          <div>
            <label class="block text-sm font-medium text-slate-700">Room Number</label>
            <input v-model="form.room_number" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600" />
            <p v-if="form.errors.room_number" class="mt-2 text-sm text-rose-600">{{ form.errors.room_number }}</p>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Room Type</label>
            <select v-model="form.room_type" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600">
              <option v-for="option in roomTypes" :key="option" :value="option">{{ option }}</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Price per Night</label>
            <input v-model="form.price_per_night" type="number" min="0" step="0.01" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600" />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Capacity</label>
            <input v-model="form.capacity" type="number" min="1" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600" />
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700">Description</label>
            <textarea v-model="form.description" rows="4" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600"></textarea>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Status</label>
            <select v-model="form.status" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600">
              <option value="available">Available</option>
              <option value="booked">Booked</option>
              <option value="maintenance">Maintenance</option>
            </select>
          </div>
        </div>

        <div class="flex flex-wrap justify-end gap-3">
          <Link :href="route('rooms.index')" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</Link>
          <button type="submit" :disabled="form.processing" class="rounded-2xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-teal-800 disabled:opacity-70">Save Changes</button>
        </div>
      </form>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
  room: {
    type: Object,
    required: true,
  },
});

const roomTypes = ['Standard Single', 'Standard Double', 'Deluxe King', 'Family Suite', 'Presidential'];

const form = useForm({
  room_number: props.room.room_number,
  room_type: props.room.room_type,
  price_per_night: props.room.price_per_night,
  capacity: props.room.capacity,
  description: props.room.description ?? '',
  status: props.room.status,
});

const submit = () => {
  form.put(route('rooms.update', props.room.id));
};
</script>
