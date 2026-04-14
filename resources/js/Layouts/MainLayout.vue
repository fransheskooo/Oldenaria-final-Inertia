<template>
  <div class="relative min-h-screen overflow-hidden text-slate-900">
    <div class="pointer-events-none absolute inset-0">
      <div class="absolute left-[-8rem] top-[-6rem] h-56 w-56 rounded-full bg-amber-300/30 blur-3xl"></div>
      <div class="absolute right-[-6rem] top-16 h-64 w-64 rounded-full bg-teal-300/30 blur-3xl"></div>
      <div class="absolute bottom-[-8rem] left-1/3 h-72 w-72 rounded-full bg-cyan-200/20 blur-3xl"></div>
    </div>

    <nav class="sticky top-0 z-20 border-b border-white/50 bg-white/70 backdrop-blur-xl">
      <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <Link :href="route('dashboard')" class="flex items-center gap-3">
          <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-teal-700 text-lg text-white shadow-lg shadow-teal-900/20">
            H
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-slate-500">StaySync</p>
            <h1 class="text-base font-semibold text-slate-900 sm:text-lg">Hotel Reservation System</h1>
          </div>
        </Link>

        <div class="hidden items-center gap-2 rounded-full border border-slate-200/80 bg-white/80 p-1 shadow-sm md:flex">
          <Link
            v-for="item in navItems"
            :key="item.label"
            :href="item.href"
            class="rounded-full px-4 py-2 text-sm font-medium transition"
            :class="isActive(item.match) ? 'bg-teal-700 text-white shadow-md shadow-teal-900/20' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'"
          >
            {{ item.label }}
          </Link>
        </div>

        <div class="hidden items-center gap-3 lg:flex">
          <div class="rounded-full border border-amber-200 bg-amber-50 px-4 py-2 text-sm font-medium text-amber-700">
            {{ page.props.auth.user ? 'Front Desk Ready' : 'Guest Access' }}
          </div>
          <Link
            v-if="!page.props.auth.user && page.props.authRoutes.login"
            :href="page.props.authRoutes.login"
            class="rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
          >
            Login
          </Link>
          <Link
            v-if="!page.props.auth.user && page.props.authRoutes.register"
            :href="page.props.authRoutes.register"
            class="rounded-full bg-teal-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-teal-800"
          >
            Register
          </Link>
          <Link
            v-if="page.props.auth.user"
            :href="route('logout')"
            method="post"
            as="button"
            class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700"
          >
            Logout
          </Link>
        </div>
      </div>
    </nav>

    <main class="relative z-10">
      <section class="mx-auto max-w-7xl px-4 pb-10 pt-8 sm:px-6 lg:px-8 lg:pt-10">
        <div class="overflow-hidden rounded-[2rem] border border-white/70 bg-white/55 shadow-[0_20px_80px_rgba(15,23,42,0.12)] backdrop-blur-xl">
          <div class="border-b border-slate-200/70 px-6 py-8 sm:px-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
              <div class="max-w-2xl">
                <p class="mb-3 text-xs font-semibold uppercase tracking-[0.4em] text-teal-700">Hospitality Dashboard</p>
                <h2 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                  Manage bookings, guests, and room status from one calm workspace.
                </h2>
                <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">
                  A clearer admin shell for your hotel operations, with better spacing, stronger hierarchy, and a warmer visual style.
                </p>
              </div>

              <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white/80 px-4 py-3">
                  <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Focus</p>
                  <p class="mt-1 text-sm font-semibold text-slate-900">Reservations</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white/80 px-4 py-3">
                  <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Status</p>
                  <p class="mt-1 text-sm font-semibold text-slate-900">Live</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white/80 px-4 py-3 col-span-2 sm:col-span-1">
                  <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Theme</p>
                  <p class="mt-1 text-sm font-semibold text-slate-900">Ocean + Sand</p>
                </div>
              </div>
            </div>
          </div>

          <div class="px-6 py-6 sm:px-8 sm:py-8">
            <div
              v-if="page.props.flash.success"
              class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50/90 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm"
            >
              {{ page.props.flash.success }}
            </div>

            <div
              v-if="page.props.flash.error"
              class="mb-4 rounded-2xl border border-rose-200 bg-rose-50/90 px-4 py-3 text-sm font-medium text-rose-800 shadow-sm"
            >
              {{ page.props.flash.error }}
            </div>

            <slot />
          </div>
        </div>
      </section>
    </main>
  </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();

const navItems = [
  { label: 'Dashboard', href: route('dashboard'), match: '/dashboard' },
  { label: 'Rooms', href: route('rooms.index'), match: '/rooms' },
  { label: 'Reservations', href: route('reservations.index'), match: '/reservations' },
  { label: 'Guests', href: route('guests.index'), match: '/guests' },
];

const isActive = (path) => page.url === path || page.url.startsWith(`${path}/`);
</script>
