<template>
  <AppLayout>
    <div class="mb-6 flex items-center justify-between">
      <h1 class="flex items-center gap-2 text-2xl font-bold text-fcms-black"><i class="fas fa-file-contract text-fcms-blue"></i> عقود الصرف اليومية</h1>
      <Link href="/exchange/contracts/create" class="flex items-center gap-2 rounded bg-fcms-blue px-4 py-2 text-fcms-white hover:bg-fcms-blue-light"><i class="fas fa-plus"></i> عقد جديد</Link>
    </div>
    <div class="overflow-x-auto rounded-xl border border-fcms-gray-border bg-fcms-white shadow">
      <table class="w-full">
        <thead class="bg-fcms-gray">
          <tr>
            <th class="px-4 py-2 text-right">التاريخ</th>
            <th class="px-4 py-2 text-right">العملة</th>
            <th class="px-4 py-2 text-right">المبلغ أجنبي</th>
            <th class="px-4 py-2 text-right">السعر</th>
            <th class="px-4 py-2 text-right">المبلغ د.ل</th>
            <th class="px-4 py-2 text-right">الحالة</th>
            <th class="px-4 py-2"></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="c in contracts.data" :key="c.id" class="border-t">
            <td class="px-4 py-2">{{ c.contract_date }}</td>
            <td class="px-4 py-2">{{ c.currency }}</td>
            <td class="px-4 py-2">{{ Number(c.amount_foreign).toLocaleString() }}</td>
            <td class="px-4 py-2">{{ c.exchange_rate }}</td>
            <td class="px-4 py-2">{{ Number(c.amount_lyd).toLocaleString() }}</td>
            <td class="px-4 py-2"><span :class="statusClass(c.status)">{{ statusLabel(c.status) }}</span></td>
            <td class="px-4 py-2">
              <Link v-if="c.status === 'draft'" :href="`/exchange/contracts/${c.id}/submit`" method="post" as="button" class="flex items-center gap-1 text-fcms-blue hover:underline"><i class="fas fa-paper-plane"></i> تقديم</Link>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="contracts.next_page_url" class="border-t border-fcms-gray-border p-4">
        <Link :href="contracts.next_page_url" class="flex items-center gap-2 text-fcms-blue hover:underline"><i class="fas fa-arrow-left"></i> الصفحة التالية</Link>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({ contracts: Object });

const statusLabel = (s) => ({ draft: 'مسودة', submitted: 'مقدم', frozen: 'مجمد', approved: 'موافق عليه', rejected: 'مرفوض' }[s] || s);
const statusClass = (s) => ({
  draft: 'rounded bg-fcms-gray px-2 py-0.5 text-fcms-black-muted', submitted: 'rounded bg-fcms-blue/20 px-2 py-0.5 text-fcms-blue', frozen: 'rounded bg-fcms-blue-bright/20 px-2 py-0.5 text-fcms-blue',
  approved: 'rounded bg-fcms-blue/20 px-2 py-0.5 text-fcms-blue font-medium', rejected: 'rounded bg-red-100 px-2 py-0.5 text-red-700',
}[s] || '');
</script>
