<template>
  <AppLayout>
    <div class="space-y-6">
      <h1 class="flex items-center gap-2 text-2xl font-bold text-fcms-black">
        <i class="fas fa-chart-bar text-fcms-blue"></i>
        تقرير مبيعات شركات الصرافة (المركزي)
      </h1>
      <p class="text-fcms-black-muted">مبيعات المواطنين (طلبات مكتملة) لكل شركات الصرافة — حسب التاريخ.</p>
      <form @submit.prevent="applyDate" class="flex flex-wrap items-end gap-4">
        <div>
          <label class="mb-1 block text-sm font-medium text-fcms-black">التاريخ</label>
          <input v-model="dateInput" type="date" class="rounded border border-fcms-gray-border px-3 py-2" />
        </div>
        <button type="submit" class="rounded bg-fcms-blue px-4 py-2 text-fcms-white hover:bg-fcms-blue-light">عرض</button>
      </form>
      <div class="overflow-x-auto rounded-xl border border-fcms-gray-border bg-fcms-white shadow">
        <table class="w-full">
          <thead class="bg-fcms-gray">
            <tr>
              <th class="px-4 py-2 text-right">شركة الصرافة</th>
              <th class="px-4 py-2 text-right">المصرف التابع</th>
              <th class="px-4 py-2 text-right">المبلغ المباع (USD)</th>
              <th class="px-4 py-2 text-right">المبلغ (د.ل)</th>
              <th class="px-4 py-2 text-right">عدد الطلبات</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="row in report" :key="row.exchange_company_id" class="border-t border-fcms-gray-border">
              <td class="px-4 py-2 font-medium">{{ row.exchange_company_name }}</td>
              <td class="px-4 py-2">{{ row.bank_name }}</td>
              <td class="px-4 py-2">{{ formatNumber(row.amount_foreign) }} USD</td>
              <td class="px-4 py-2">{{ formatNumber(row.amount_lyd) }} د.ل</td>
              <td class="px-4 py-2">{{ row.orders_count }}</td>
            </tr>
            <tr v-if="!report.length">
              <td colspan="5" class="px-4 py-6 text-center text-fcms-black-muted">لا توجد مبيعات مكتملة في هذا التاريخ</td>
            </tr>
            <tr v-else class="border-t-2 border-fcms-black bg-fcms-gray font-bold">
              <td class="px-4 py-2" colspan="2">الإجمالي</td>
              <td class="px-4 py-2">{{ formatNumber(totals?.amount_foreign) }} USD</td>
              <td class="px-4 py-2">{{ formatNumber(totals?.amount_lyd) }} د.ل</td>
              <td class="px-4 py-2">{{ totals?.orders_count ?? 0 }}</td>
            </tr>
          </tbody>
        </table>
      </div>
      <p class="text-sm text-fcms-black-muted">التاريخ: {{ reportDate }}</p>
      <p><Link href="/cbl/dashboard" class="flex items-center gap-2 text-fcms-blue hover:underline"><i class="fas fa-arrow-right"></i> العودة للوحة المركزي</Link></p>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
  reportDate: String,
  report: Array,
  totals: Object,
});

const dateInput = ref(props.reportDate);

const applyDate = () => {
  router.get('/cbl/sales-report', { date: dateInput.value });
};

const formatNumber = (n) => (n != null ? Number(n).toLocaleString('ar-LY', { minimumFractionDigits: 2 }) : '0.00');
</script>
