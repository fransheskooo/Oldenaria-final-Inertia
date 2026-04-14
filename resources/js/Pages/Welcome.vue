<template>
  <Head>
    <title>Welcome - Hotel Reservation System</title>
    <meta name="description" content="Luxury hotel reservation system with easy booking and check-in/out management">
    <meta name="keywords" content="hotel, reservation, booking, rooms, luxury hotel">
  </Head>
  
  <div class="relative bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto">
      <div class="relative z-10 pb-8 bg-white sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32">
        <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
          <div class="sm:text-center lg:text-left">
            <div class="mb-6 flex flex-wrap items-center gap-3 sm:justify-center lg:justify-start">
              <Link
                v-if="$page.props.authRoutes.login"
                :href="$page.props.authRoutes.login"
                class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-50"
              >
                Login
              </Link>
              <Link
                v-if="$page.props.authRoutes.register"
                :href="$page.props.authRoutes.register"
                class="inline-flex items-center justify-center rounded-full bg-teal-700 px-5 py-2 text-sm font-semibold text-white transition hover:bg-teal-800"
              >
                Register
              </Link>
              <p
                v-if="!$page.props.authRoutes.login && !$page.props.authRoutes.register"
                class="rounded-full border border-amber-200 bg-amber-50 px-4 py-2 text-sm text-amber-800"
              >
                Login and register routes are not set up yet.
              </p>
            </div>

            <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
              <span class="block">Welcome to</span>
              <span class="block text-blue-600">Luxury Hotel</span>
            </h1>
            <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
              Experience unparalleled comfort and luxury. Book your stay with us and enjoy world-class amenities, exceptional service, and unforgettable memories.
            </p>
            <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
              <div class="rounded-md shadow">
                <Link :href="route('dashboard')" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 md:py-4 md:text-lg md:px-10">
                  {{ $page.props.auth.user ? 'Open Dashboard' : 'Explore Dashboard' }}
                </Link>
              </div>
            </div>
          </div>
        </main>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>
