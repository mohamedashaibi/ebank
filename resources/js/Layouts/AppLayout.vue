<template>
  <div class="min-h-screen bg-fcms-gray font-tajawal">
    <nav class="bg-fcms-black text-fcms-white shadow-lg">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-14 items-center justify-between">
          <div class="flex items-center gap-6">
            <Link :href="dashboardRoute" class="flex items-center gap-2 text-lg font-bold text-fcms-white hover:text-fcms-blue-bright transition-colors">
              <i class="fas fa-landmark"></i>
              FCMS - منصة الصرافة
            </Link>
            <template v-if="auth.user">
              <Link v-if="auth.user.role === 'cbl_admin'" href="/cbl/dashboard" class="flex items-center gap-2 rounded px-3 py-2 hover:bg-fcms-blue transition-colors">
                <i class="fas fa-university"></i>
                <span>لوحة المركزي</span>
              </Link>
              <Link v-if="auth.user.role === 'bank'" href="/bank/dashboard" class="flex items-center gap-2 rounded px-3 py-2 hover:bg-fcms-blue transition-colors">
                <i class="fas fa-building-columns"></i>
                <span>لوحة المصرف</span>
              </Link>
              <Link v-if="auth.user.role === 'exchange_company'" href="/exchange/dashboard" class="flex items-center gap-2 rounded px-3 py-2 hover:bg-fcms-blue transition-colors">
                <i class="fas fa-exchange-alt"></i>
                <span>لوحة الشركة</span>
              </Link>
              <Link v-if="auth.user.role === 'citizen'" href="/citizen/dashboard" class="flex items-center gap-2 rounded px-3 py-2 hover:bg-fcms-blue transition-colors">
                <i class="fas fa-user"></i>
                <span>لوحتي</span>
              </Link>
              <Link v-if="auth.user.role === 'citizen'" href="/citizen/browse" class="flex items-center gap-2 rounded px-3 py-2 hover:bg-fcms-blue transition-colors">
                <i class="fas fa-dollar-sign"></i>
                <span>شراء USD</span>
              </Link>
            </template>
          </div>
          <div class="flex items-center gap-4">
            <span v-if="auth.user" class="flex items-center gap-2 text-sm">
              <i class="fas fa-user-circle"></i>
              {{ auth.user.name }}
            </span>
            <Link v-if="auth.user" href="/logout" method="post" as="button" class="flex items-center gap-2 rounded bg-fcms-blue px-3 py-2 text-sm font-medium text-fcms-white hover:bg-fcms-blue-light transition-colors">
              <i class="fas fa-sign-out-alt"></i>
              تسجيل الخروج
            </Link>
          </div>
        </div>
      </div>
    </nav>
    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
      <div v-if="flash?.success" class="mb-4 flex items-center gap-2 rounded-lg border border-fcms-blue/30 bg-fcms-blue/10 p-3 text-fcms-blue">
        <i class="fas fa-check-circle"></i>
        {{ flash.success }}
      </div>
      <div v-if="flash?.error" class="mb-4 flex items-center gap-2 rounded-lg border border-red-300 bg-red-50 p-3 text-red-800">
        <i class="fas fa-exclamation-circle"></i>
        {{ flash.error }}
      </div>
      <div v-if="flash?.errors && Object.keys(flash.errors).length" class="mb-4 rounded-lg border border-red-300 bg-red-50 p-3 text-red-800">
        <ul class="flex list-inside list-disc flex-col gap-1">
          <li v-for="(msgs, key) in flash.errors" :key="key">
            {{ Array.isArray(msgs) ? msgs[0] : msgs }}
          </li>
        </ul>
      </div>
      <slot />
    </main>
  </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const auth = computed(() => page.props.auth);
const flash = computed(() => page.props.flash);

const dashboardRoute = computed(() => {
  const role = auth.value?.user?.role;
  if (!role) return '/login';
  const map = { cbl_admin: '/cbl/dashboard', bank: '/bank/dashboard', exchange_company: '/exchange/dashboard', citizen: '/citizen/dashboard' };
  return map[role] || '/dashboard';
});
</script>
