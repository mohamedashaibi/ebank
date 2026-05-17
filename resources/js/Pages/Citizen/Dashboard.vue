<template>
  <AppLayout>
    <div class="space-y-6">
      <h1 class="flex items-center gap-2 text-2xl font-bold text-fcms-black">
        <i class="fas fa-user text-fcms-blue"></i>
        لوحتي
      </h1>
      <Link href="/citizen/browse" class="inline-flex items-center gap-2 rounded bg-fcms-blue px-4 py-2 text-fcms-white hover:bg-fcms-blue-light">
        <i class="fas fa-dollar-sign"></i>
        شراء دولار (USD) من شركة صرافة
      </Link>
      <div class="rounded-xl border border-fcms-gray-border bg-fcms-white shadow">
        <h2 class="flex items-center gap-2 border-b border-fcms-gray-border px-4 py-3 font-semibold text-fcms-black"><i class="fas fa-history"></i> آخر طلبات شراء USD</h2>
        <table class="w-full">
          <thead class="bg-fcms-gray">
            <tr>
              <th class="px-4 py-2 text-right">الشركة</th>
              <th class="px-4 py-2 text-right">المبلغ</th>
              <th class="px-4 py-2 text-right">نوع الخدمة</th>
              <th class="px-4 py-2 text-right">الحالة</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="o in orders" :key="o.id" class="border-t border-fcms-gray-border">
              <td class="px-4 py-2">{{ o.exchange_company?.name }}</td>
              <td class="px-4 py-2">{{ Number(o.amount_foreign).toLocaleString() }} {{ o.currency }} = {{ Number(o.amount_lyd).toLocaleString() }} د.ل</td>
              <td class="px-4 py-2">{{ serviceLabel(o.service_type) }}</td>
              <td class="px-4 py-2">{{ o.status === 'pending' ? 'قيد المعالجة' : o.status === 'completed' ? 'مكتمل' : 'مرفوض' }}</td>
            </tr>
            <tr v-if="!orders.length">
              <td colspan="4" class="px-4 py-6 text-center text-fcms-black-muted">لا توجد طلبات</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '../../Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';

defineProps({ orders: Array });
const serviceLabel = (s) => ({ cash: 'نقداً', fast_transfer: 'حوالات سريعة', card_load: 'شحن بطاقات' }[s] || s);
</script>
