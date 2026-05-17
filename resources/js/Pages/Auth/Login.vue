<template>
  <div class="flex min-h-screen items-center justify-center bg-fcms-gray px-4 font-tajawal">
    <div class="w-full max-w-md rounded-2xl border border-fcms-gray-border bg-fcms-white p-8 shadow-xl">
      <div class="mb-6 flex justify-center">
        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-fcms-blue text-2xl text-fcms-white">
          <i class="fas fa-landmark"></i>
        </span>
      </div>
      <h1 class="mb-6 text-center text-2xl font-bold text-fcms-black">تسجيل الدخول - FCMS</h1>
      <form @submit.prevent="submit" class="space-y-4">
        <div>
          <label class="mb-1 flex items-center gap-2 text-sm font-medium text-fcms-black">
            <i class="fas fa-envelope text-fcms-blue"></i>
            البريد الإلكتروني
          </label>
          <input v-model="form.email" type="email" required class="w-full rounded-lg border border-fcms-gray-border bg-fcms-white px-3 py-2 text-fcms-black focus:border-fcms-blue focus:ring-1 focus:ring-fcms-blue" />
          <p v-if="form.errors.email" class="mt-1 flex items-center gap-1 text-sm text-red-600">
            <i class="fas fa-exclamation-circle"></i>
            {{ form.errors.email }}
          </p>
        </div>
        <div>
          <label class="mb-1 flex items-center gap-2 text-sm font-medium text-fcms-black">
            <i class="fas fa-lock text-fcms-blue"></i>
            كلمة المرور
          </label>
          <input v-model="form.password" type="password" required class="w-full rounded-lg border border-fcms-gray-border bg-fcms-white px-3 py-2 text-fcms-black focus:border-fcms-blue focus:ring-1 focus:ring-fcms-blue" />
        </div>
        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg bg-fcms-blue py-2.5 font-bold text-fcms-white transition-colors hover:bg-fcms-blue-light">
          <i class="fas fa-sign-in-alt"></i>
          دخول
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({ email: '', password: '' });
const submit = () => form.post('/login');
</script>
