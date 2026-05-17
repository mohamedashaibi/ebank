<template>
  <AppLayout>
    <div class="space-y-6">
      <h1 class="flex items-center gap-2 text-2xl font-bold text-fcms-black">
        <i class="fas fa-exchange-alt text-fcms-blue"></i>
        لوحة شركة الصرافة
      </h1>
      <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-5">
        <div class="rounded-xl border border-fcms-gray-border bg-fcms-white p-4 shadow">
          <p class="flex items-center gap-2 text-sm text-fcms-black-muted"><i class="fas fa-wallet text-fcms-blue"></i> الرصيد المتاح (د.ل)</p>
          <p class="text-2xl font-bold text-fcms-blue">{{ formatNumber(availableBalanceLyd) }}</p>
        </div>
        <div class="rounded-xl border border-fcms-gray-border bg-fcms-white p-4 shadow">
          <p class="flex items-center gap-2 text-sm text-fcms-black-muted"><i class="fas fa-file-contract text-fcms-blue"></i> إجمالي عقود اليوم (د.ل)</p>
          <p class="text-2xl font-bold text-fcms-black">{{ formatNumber(totalLydToday) }}</p>
        </div>
        <div class="rounded-xl border border-fcms-gray-border bg-fcms-white p-4 shadow">
          <p class="flex items-center gap-2 text-sm text-fcms-black-muted"><i class="fas fa-lock text-fcms-blue"></i> الرصيد المحجوز</p>
          <p class="text-2xl font-bold text-fcms-blue-light">{{ formatNumber(company.reserved_lyd) }}</p>
        </div>
        <div class="rounded-xl border border-fcms-gray-border bg-emerald-50 p-4 shadow">
          <p class="flex items-center gap-2 text-sm text-fcms-black-muted"><i class="fas fa-chart-line text-emerald-600"></i> مبيعات اليوم (مواطنون)</p>
          <p class="text-xl font-bold text-emerald-700">{{ formatNumber(salesToday?.amount_foreign) }} USD</p>
          <p class="text-sm text-fcms-black-muted">{{ formatNumber(salesToday?.amount_lyd) }} د.ل — {{ salesToday?.orders_count ?? 0 }} طلب مكتمل</p>
        </div>
        <div class="rounded-xl border border-fcms-gray-border bg-fcms-white p-4 shadow">
          <p class="flex items-center gap-2 text-sm text-fcms-black-muted"><i class="fas fa-users text-fcms-blue"></i> طلبات قيد الانتظار</p>
          <p class="text-2xl font-bold text-fcms-black">{{ pendingOrdersCount ?? 0 }}</p>
          <Link href="/exchange/orders" class="mt-2 inline-flex items-center gap-1 text-sm text-fcms-blue hover:underline"><i class="fas fa-list"></i> عرض الطلبات</Link>
        </div>
      </div>
      <div class="rounded-xl border border-fcms-gray-border bg-fcms-white shadow">
        <div class="flex justify-between items-center border-b border-fcms-gray-border px-4 py-3">
          <h2 class="font-semibold text-fcms-black"><i class="fas fa-list ml-2"></i> عقود اليوم</h2>
          <Link href="/exchange/contracts/create" class="flex items-center gap-2 rounded bg-fcms-blue px-3 py-2 text-fcms-white hover:bg-fcms-blue-light"><i class="fas fa-plus"></i> عقد جديد</Link>
        </div>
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
            <tr v-for="c in contractsToday" :key="c.id" class="border-t">
              <td class="px-4 py-2">{{ c.contract_date }}</td>
              <td class="px-4 py-2">{{ c.currency }}</td>
              <td class="px-4 py-2">{{ formatNumber(c.amount_foreign) }}</td>
              <td class="px-4 py-2">{{ c.exchange_rate }}</td>
              <td class="px-4 py-2">{{ formatNumber(c.amount_lyd) }}</td>
              <td class="px-4 py-2"><span :class="statusClass(c.status)">{{ statusLabel(c.status) }}</span></td>
              <td class="px-4 py-2">
                <Link v-if="c.status === 'draft'" :href="`/exchange/contracts/${c.id}/submit`" method="post" as="button" class="flex items-center gap-1 text-fcms-blue hover:underline"><i class="fas fa-paper-plane"></i> تقديم</Link>
              </td>
            </tr>
            <tr v-if="!contractsToday.length">
              <td colspan="7" class="px-4 py-6 text-center text-fcms-black-muted">لا توجد عقود اليوم</td>
            </tr>
          </tbody>
        </table>
      </div>
      <p><Link href="/exchange/contracts" class="flex items-center gap-2 text-fcms-blue hover:underline"><i class="fas fa-arrow-left"></i> عرض كل العقود</Link></p>
      <p><Link href="/exchange/orders" class="flex items-center gap-2 text-fcms-blue hover:underline"><i class="fas fa-shopping-basket"></i> طلبات العملاء (تنفيذ / رفض)</Link></p>
      <p><Link href="/exchange/api-keys" class="flex items-center gap-2 text-fcms-blue hover:underline"><i class="fas fa-key"></i> مفاتيح الربط API</Link></p>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '../../Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
  company: Object,
  contractsToday: Array,
  totalLydToday: Number,
  availableBalanceLyd: Number,
  pendingOrdersCount: Number,
  salesToday: Object,
});

const formatNumber = (n) => (n != null ? Number(n).toLocaleString('ar-LY', { minimumFractionDigits: 2 }) : '0.00');
const statusLabel = (s) => ({ draft: 'مسودة', submitted: 'مقدم', frozen: 'مجمد', approved: 'موافق عليه', rejected: 'مرفوض' }[s] || s);
const statusClass = (s) => ({
  draft: 'rounded bg-fcms-gray px-2 py-0.5 text-fcms-black-muted',
  submitted: 'rounded bg-fcms-blue/20 px-2 py-0.5 text-fcms-blue',
  frozen: 'rounded bg-fcms-blue-bright/20 px-2 py-0.5 text-fcms-blue',
  approved: 'rounded bg-fcms-blue/20 px-2 py-0.5 text-fcms-blue font-medium',
  rejected: 'rounded bg-red-100 px-2 py-0.5 text-red-700',
}[s] || '');
</script>
