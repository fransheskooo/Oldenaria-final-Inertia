<template>
  <ReservationForm
    title="Create Reservation"
    description="Assign a guest, choose travel dates, and confirm room availability before booking."
    submit-label="Create Reservation"
    submit-route-name="reservations.store"
    :rooms="rooms"
    :guests="guests"
  />
</template>

<script setup>
import ReservationForm from './Partials/ReservationForm.vue';

defineProps({
  rooms: {
    type: Array,
    default: () => [],
  },
  guests: {
    type: Array,
    default: () => [],
  },
});
</script>
