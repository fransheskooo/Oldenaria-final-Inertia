<template>
  <Head>
    <title>Register</title>
    <meta name="description" content="Create an administrator account for the hotel reservation system." />
    <meta name="keywords" content="hotel register, admin register, reservation system signup" />
  </Head>

  <div class="mx-auto max-w-md px-4 py-12">
    <div class="rounded-[2rem] border border-white/70 bg-white/80 p-8 shadow-[0_20px_60px_rgba(15,23,42,0.12)] backdrop-blur-xl">
      <p class="text-xs font-semibold uppercase tracking-[0.35em] text-teal-700">Create Account</p>
      <h1 class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">Register an admin user</h1>

      <form class="mt-8 space-y-5" @submit.prevent="submit">
        <div>
          <label class="block text-sm font-medium text-slate-700">Full name</label>
          <input v-model="form.name" type="text" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-600" />
          <p v-if="form.errors.name" class="mt-2 text-sm text-rose-600">{{ form.errors.name }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700">Email address</label>
          <input v-model="form.email" type="email" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-600" />
          <p v-if="form.errors.email" class="mt-2 text-sm text-rose-600">{{ form.errors.email }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700">Password</label>
          <input v-model="form.password" type="password" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-600" />
          <p v-if="form.errors.password" class="mt-2 text-sm text-rose-600">{{ form.errors.password }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-slate-700">Confirm password</label>
          <input v-model="form.password_confirmation" type="password" class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 outline-none transition focus:border-teal-600" />
        </div>

        <button
          type="submit"
          :disabled="form.processing"
          class="w-full rounded-2xl bg-teal-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-teal-800 disabled:cursor-not-allowed disabled:opacity-70"
        >
          Create account
        </button>
      </form>

      <p class="mt-6 text-sm text-slate-600">
        Already registered?
        <Link :href="route('login')" class="font-semibold text-teal-700 hover:text-teal-800">Login</Link>
      </p>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
});

const submit = () => {
  form.post(route('register.store'));
};
</script>
