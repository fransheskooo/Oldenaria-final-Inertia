<template>
  <MainLayout>
    <Head>
      <title>Edit Guest</title>
      <meta name="description" content="Update guest identity, contact details, and supporting information." />
      <meta name="keywords" content="edit guest, guest management, hotel guest profile" />
    </Head>

    <div class="mx-auto max-w-4xl">
      <div class="mb-6">
        <h1 class="text-3xl font-semibold text-slate-900">Edit Guest</h1>
        <p class="mt-2 text-sm text-slate-600">Keep guest records accurate for reservations and front-desk operations.</p>
      </div>

      <form class="grid gap-5 rounded-[1.75rem] border border-slate-200 bg-white/80 p-6 shadow-sm" @submit.prevent="submit">
        <div class="grid gap-5 md:grid-cols-2">
          <div>
            <label class="block text-sm font-medium text-slate-700">First Name</label>
            <input v-model="form.first_name" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600" />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Last Name</label>
            <input v-model="form.last_name" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600" />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Email</label>
            <input v-model="form.email" type="email" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600" />
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">Phone</label>
            <input v-model="form.phone" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600" />
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700">Address</label>
            <textarea v-model="form.address" rows="3" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600"></textarea>
          </div>
          <div>
            <label class="block text-sm font-medium text-slate-700">ID Card Number</label>
            <input v-model="form.id_card_number" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 outline-none focus:border-teal-600" />
          </div>
        </div>

        <div class="flex flex-wrap justify-end gap-3">
          <Link :href="route('guests.index')" class="rounded-2xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</Link>
          <button type="submit" :disabled="form.processing" class="rounded-2xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-teal-800 disabled:opacity-70">Update Guest</button>
        </div>
      </form>
    </div>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
  guest: {
    type: Object,
    required: true,
  },
});

const form = useForm({
  first_name: props.guest.first_name,
  last_name: props.guest.last_name,
  email: props.guest.email,
  phone: props.guest.phone,
  address: props.guest.address ?? '',
  id_card_number: props.guest.id_card_number ?? '',
});

const submit = () => {
  form.put(route('guests.update', props.guest.id));
};
</script>
