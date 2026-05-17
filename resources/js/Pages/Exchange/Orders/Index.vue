<template>
  <AppLayout>
    <div class="space-y-6">
      <h1 class="flex items-center gap-2 text-2xl font-bold text-fcms-black">
        <i class="fas fa-shopping-basket text-fcms-blue"></i>
        طلبات العملاء (شراء USD)
      </h1>
      <div class="flex flex-wrap gap-2">
        <Link :href="urlForStatus('pending')" :class="statusFilter === 'pending' ? 'bg-fcms-blue text-fcms-white' : 'bg-fcms-gray text-fcms-black'" class="rounded px-3 py-2 text-sm font-medium">
          قيد الانتظار ({{ counts.pending }})
        </Link>
        <Link :href="urlForStatus('completed')" :class="statusFilter === 'completed' ? 'bg-fcms-blue text-fcms-white' : 'bg-fcms-gray text-fcms-black'" class="rounded px-3 py-2 text-sm font-medium">
          مكتمل ({{ counts.completed }})
        </Link>
        <Link :href="urlForStatus('rejected')" :class="statusFilter === 'rejected' ? 'bg-fcms-blue text-fcms-white' : 'bg-fcms-gray text-fcms-black'" class="rounded px-3 py-2 text-sm font-medium">
          مرفوض ({{ counts.rejected }})
        </Link>
      </div>
      <div class="overflow-x-auto rounded-xl border border-fcms-gray-border bg-fcms-white shadow">
        <table class="w-full">
          <thead class="bg-fcms-gray">
            <tr>
              <th class="px-4 py-2 text-right">التاريخ</th>
              <th class="px-4 py-2 text-right">العميل</th>
              <th class="px-4 py-2 text-right">المبلغ USD</th>
              <th class="px-4 py-2 text-right">المبلغ د.ل</th>
              <th class="px-4 py-2 text-right">نوع الخدمة</th>
              <th class="px-4 py-2 text-right">الهاتف</th>
              <th class="px-4 py-2 text-right">الحالة</th>
              <th v-if="statusFilter === 'pending'" class="px-4 py-2 text-right">إجراء</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="o in orders.data" :key="o.id" class="border-t border-fcms-gray-border">
              <td class="px-4 py-2">{{ o.created_at }}</td>
              <td class="px-4 py-2">{{ o.user?.name ?? '—' }}</td>
              <td class="px-4 py-2">{{ Number(o.amount_foreign).toLocaleString() }} {{ o.currency }}</td>
              <td class="px-4 py-2">{{ Number(o.amount_lyd).toLocaleString() }} د.ل</td>
              <td class="px-4 py-2">{{ serviceLabel(o.service_type) }}</td>
              <td class="px-4 py-2">{{ o.phone }}</td>
              <td class="px-4 py-2"><span :class="statusClass(o.status)">{{ statusLabel(o.status) }}</span></td>
              <td v-if="statusFilter === 'pending'" class="px-4 py-2">
                <Link :href="`/exchange/orders/${o.id}/complete`" method="post" as="button" class="ml-2 text-fcms-blue hover:underline"><i class="fas fa-check-circle"></i> تنفيذ</Link>
                <Link :href="`/exchange/orders/${o.id}/reject`" method="post" as="button" class="text-red-600 hover:underline"><i class="fas fa-times-circle"></i> رفض</Link>
              </td>
            </tr>
            <tr v-if="!orders.data?.length">
              <td :colspan="statusFilter === 'pending' ? 8 : 7" class="px-4 py-6 text-center text-fcms-black-muted">لا توجد طلبات</td>
            </tr>
          </tbody>
        </table>
        <div v-if="orders.next_page_url || orders.prev_page_url" class="flex justify-between border-t border-fcms-gray-border p-4">
          <Link v-if="orders.prev_page_url" :href="orders.prev_page_url" class="text-fcms-blue hover:underline">← السابق</Link>
          <span v-else></span>
          <Link v-if="orders.next_page_url" :href="orders.next_page_url" class="text-fcms-blue hover:underline">التالي →</Link>
        </div>
      </div>
      <p><Link href="/exchange/dashboard" class="flex items-center gap-2 text-fcms-blue hover:underline"><i class="fas fa-arrow-right"></i> العودة للوحة التحكم</Link></p>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({ orders: Object, counts: Object, statusFilter: String });

const urlForStatus = (s) => `/exchange/orders?status=${s}`;
const serviceLabel = (s) => ({ cash: 'نقداً', fast_transfer: 'حوالات سريعة', card_load: 'شحن بطاقات' }[s] || s);
const statusLabel = (s) => ({ pending: 'قيد الانتظار', completed: 'مكتمل', rejected: 'مرفوض' }[s] || s);
const statusClass = (s) => ({
  pending: 'rounded bg-amber-100 px-2 py-0.5 text-amber-800',
  completed: 'rounded bg-fcms-blue/20 px-2 py-0.5 text-fcms-blue',
  rejected: 'rounded bg-red-100 px-2 py-0.5 text-red-700',
}[s] || '');
</script>
