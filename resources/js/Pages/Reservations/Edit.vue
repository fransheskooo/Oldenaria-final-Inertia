<template>
  <ReservationForm
    title="Edit Reservation"
    description="Update dates, guest details, room assignment, and reservation status."
    submit-label="Save Reservation"
    submit-route-name="reservations.update"
    method="put"
    :reservation="reservation"
    :rooms="rooms"
    :guests="guests"
  />
</template>

<script setup>
import ReservationForm from './Partials/ReservationForm.vue';

defineProps({
  reservation: {
    type: Object,
    required: true,
  },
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
