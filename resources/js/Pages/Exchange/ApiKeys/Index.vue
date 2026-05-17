<template>
  <AppLayout>
    <div class="max-w-3xl">
      <h1 class="mb-4 flex items-center gap-2 text-2xl font-bold text-fcms-black">
        <i class="fas fa-key text-fcms-blue"></i>
        مفاتيح الربط (API Keys)
      </h1>
      <p class="mb-4 text-fcms-black-muted">استخدم المفتاح في ترويسة <code class="rounded bg-fcms-gray px-1 font-mono text-fcms-blue">X-API-Key</code> للربط من أنظمتك الداخلية.</p>
      <div v-if="flash?.new_key_value" class="mb-4 rounded-lg border border-fcms-blue/40 bg-fcms-blue/10 p-4">
        <p class="flex items-center gap-2 font-medium text-fcms-blue"><i class="fas fa-exclamation-triangle"></i> احفظ هذا المفتاح الآن — لن يظهر مرة أخرى:</p>
        <code class="mt-2 block break-all text-sm text-fcms-black">{{ flash.new_key_value }}</code>
      </div>
      <div class="rounded-xl border border-fcms-gray-border bg-fcms-white shadow">
        <div class="flex justify-between items-center border-b border-fcms-gray-border px-4 py-3">
          <h2 class="font-semibold text-fcms-black"><i class="fas fa-list ml-2"></i> المفاتيح</h2>
          <Link href="/exchange/api-keys" method="post" as="button" class="flex items-center gap-2 rounded bg-fcms-blue px-3 py-2 text-fcms-white hover:bg-fcms-blue-light"><i class="fas fa-plus"></i> إنشاء مفتاح</Link>
        </div>
        <ul class="divide-y divide-fcms-gray-border">
          <li v-for="k in apiKeys" :key="k.id" class="flex items-center justify-between px-4 py-3">
            <div>
              <span class="font-medium text-fcms-black">{{ k.name || 'API Key' }}</span>
              <code class="mr-2 text-sm text-fcms-black-muted">{{ k.key_preview }}</code>
              <span v-if="k.last_used_at" class="mt-1 block text-xs text-fcms-black-muted"><i class="fas fa-clock ml-1"></i> آخر استخدام: {{ k.last_used_at }}</span>
            </div>
            <Link :href="`/exchange/api-keys/${k.id}`" method="delete" as="button" class="text-red-600 hover:underline text-sm"><i class="fas fa-trash-alt ml-1"></i> حذف</Link>
          </li>
          <li v-if="!apiKeys.length" class="px-4 py-6 text-center text-fcms-black-muted">لا توجد مفاتيح. أنشئ مفتاحاً للربط.</li>
        </ul>
      </div>
      <div class="mt-6 rounded-lg border border-fcms-gray-border bg-fcms-gray p-4 text-sm">
        <p class="mb-2 font-medium text-fcms-black"><i class="fas fa-code ml-2"></i> مثال طلب API:</p>
        <pre class="overflow-x-auto rounded bg-fcms-black p-3 text-xs text-fcms-white">GET /api/v1/contracts?date=2024-02-08
X-API-Key: fcms_xxxxxxxxxxxx...</pre>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Link, usePage } from '@inertiajs/vue3';

defineProps({ apiKeys: Array });
const page = usePage();
const flash = computed(() => page.props.flash);
</script>
