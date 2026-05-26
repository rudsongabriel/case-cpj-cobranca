<template>
  <div v-if="message" class="alert" :class="type">
    {{ message }}
  </div>
</template>

<script setup>
defineProps({
  message: String,
  type: {
    type: String,
    default: 'success'
  }
})
</script>
