<template>
  <div class="flex min-h-screen items-center justify-center bg-fcms-gray px-4 font-tajawal">
    <div class="max-w-md rounded-xl border border-fcms-gray-border bg-fcms-white p-8 text-center shadow-xl">
      <div class="mb-4 flex justify-center">
        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-2xl text-red-600">
          <i class="fas fa-exclamation-triangle"></i>
        </span>
      </div>
      <h1 class="mb-2 text-xl font-bold text-fcms-black">خطأ</h1>
      <p class="text-fcms-black-muted">{{ message }}</p>
      <Link href="/dashboard" class="mt-4 inline-flex items-center gap-2 rounded bg-fcms-blue px-4 py-2 text-fcms-white hover:bg-fcms-blue-light">
        <i class="fas fa-arrow-right"></i>
        العودة
      </Link>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
defineProps({ message: String });
</script>
