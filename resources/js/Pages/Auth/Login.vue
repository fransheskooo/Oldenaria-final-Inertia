<template>
  <Head>
    <title>Login</title>
    <meta name="description" content="Login to manage rooms, reservations, and guest records." />
    <meta name="keywords" content="hotel login, reservation admin login, hospitality system" />
  </Head>

  <div class="mx-auto max-w-md px-4 py-12">
    <div class="rounded-[2rem] border border-white/70 bg-white/80 p-8 shadow-[0_20px_60px_rgba(15,23,42,0.12)] backdrop-blur-xl">
      <p class="text-xs font-semibold uppercase tracking-[0.35em] text-teal-700">Account Access</p>
      <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">Login to your dashboard</h1>
      <p class="mt-3 text-sm leading-6 text-slate-600">
        Use your administrator account to access reservations, guests, and room operations.
      </p>

      <form class="mt-8 space-y-5" @submit.prevent="submit">
        <div>
          <label class="block text-sm font-medium text-slate-700">Email address</label>
          <input
            v-model="form.email"
            type="email"
            autocomplete="email"
            class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-teal-600"
          />
          <p v-if="form.errors.email" class="mt-2 text-sm text-rose-600">{{ form.errors.email }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700">Password</label>
          <input
            v-model="form.password"
            type="password"
            autocomplete="current-password"
            class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-teal-600"
          />
          <p v-if="form.errors.password" class="mt-2 text-sm text-rose-600">{{ form.errors.password }}</p>
        </div>

        <label class="flex items-center gap-3 text-sm text-slate-600">
          <input v-model="form.remember" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-teal-700 focus:ring-teal-600" />
          Keep me signed in
        </label>

        <button
          type="submit"
          :disabled="form.processing"
          class="w-full rounded-2xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-teal-800 disabled:cursor-not-allowed disabled:opacity-70"
        >
          Login
        </button>
      </form>

      <p class="mt-6 text-sm text-slate-600">
        Need an account?
        <Link :href="route('register')" class="font-semibold text-teal-700 hover:text-teal-800">Register</Link>
      </p>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
  email: '',
  password: '',
  remember: false,
});

const submit = () => {
  form.post(route('login.store'));
};
</script>
