<template>
  <AppLayout>
    <div class="space-y-6">
      <h1 class="flex items-center gap-2 text-2xl font-bold text-fcms-black">
        <i class="fas fa-building-columns text-fcms-blue"></i>
        لوحة المصرف التجاري - FCMS Banks
      </h1>
      <p class="flex items-center gap-2 text-fcms-black-muted"><i class="fas fa-info-circle"></i> {{ bank?.name }} — رمز: {{ bank?.code }}</p>

      <section class="rounded-xl border-2 border-fcms-blue/30 bg-fcms-blue/5 p-4 shadow">
        <h2 class="mb-3 flex items-center gap-2 text-lg font-semibold text-fcms-black"><i class="fas fa-chart-bar text-fcms-blue"></i> التقارير</h2>
        <Link href="/bank/sales-report" class="inline-flex items-center gap-2 rounded-lg bg-fcms-blue px-4 py-3 text-fcms-white shadow hover:bg-fcms-blue-light">
          <i class="fas fa-file-invoice-dollar"></i>
          تقرير مبيعات شركات الصرافة
        </Link>
        <p class="mt-2 text-sm text-fcms-black-muted">مبيعات المواطنين (طلبات مكتملة) حسب كل شركة صرافة — مع إمكانية اختيار التاريخ.</p>
      </section>

      <section class="rounded-xl border border-fcms-gray-border bg-fcms-white shadow">
        <h2 class="flex items-center gap-2 border-b border-fcms-gray-border px-4 py-3 font-semibold text-fcms-black"><i class="fas fa-clock"></i> عقود مقدمة (بانتظار الحجز)</h2>
        <form @submit.prevent="freezeSelected" class="p-4">
          <table class="w-full">
            <thead class="bg-fcms-gray">
              <tr>
                <th class="px-4 py-2 text-right"><input type="checkbox" v-model="selectAllSubmitted" @change="toggleAllSubmitted" /></th>
                <th class="px-4 py-2 text-right">الشركة</th>
                <th class="px-4 py-2 text-right">التاريخ</th>
                <th class="px-4 py-2 text-right">المبلغ أجنبي</th>
                <th class="px-4 py-2 text-right">المبلغ د.ل</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="c in submittedContracts" :key="c.id" class="border-t">
                <td class="px-4 py-2"><input type="checkbox" :value="c.id" v-model="selectedIds" /></td>
                <td class="px-4 py-2">{{ c.exchange_company?.name }}</td>
                <td class="px-4 py-2">{{ c.contract_date }}</td>
                <td class="px-4 py-2">{{ Number(c.amount_foreign).toLocaleString() }} {{ c.currency }}</td>
                <td class="px-4 py-2">{{ Number(c.amount_lyd).toLocaleString() }}</td>
              </tr>
              <tr v-if="!submittedContracts.length">
                <td colspan="5" class="px-4 py-6 text-center text-fcms-black-muted">لا توجد عقود مقدمة</td>
              </tr>
            </tbody>
          </table>
          <button v-if="submittedContracts.length && selectedIds.length" type="submit" class="mt-4 flex items-center gap-2 rounded bg-fcms-blue px-4 py-2 text-fcms-white hover:bg-fcms-blue-light">
            <i class="fas fa-lock"></i> حجز المحدد وإشعار المركزي
          </button>
        </form>
      </section>

      <section class="rounded-xl border border-fcms-gray-border bg-fcms-white shadow">
        <h2 class="flex items-center gap-2 border-b border-fcms-gray-border px-4 py-3 font-semibold text-fcms-black"><i class="fas fa-snowflake"></i> عقود مجمدة (تم إشعار CBL)</h2>
        <table class="w-full">
          <thead class="bg-fcms-gray">
            <tr>
              <th class="px-4 py-2 text-right">الشركة</th>
              <th class="px-4 py-2 text-right">التاريخ</th>
              <th class="px-4 py-2 text-right">المبلغ د.ل</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="c in frozenContracts" :key="c.id" class="border-t">
              <td class="px-4 py-2">{{ c.exchange_company?.name }}</td>
              <td class="px-4 py-2">{{ c.contract_date }}</td>
              <td class="px-4 py-2">{{ Number(c.amount_lyd).toLocaleString() }}</td>
            </tr>
            <tr v-if="!frozenContracts.length">
              <td colspan="3" class="px-4 py-6 text-center text-fcms-black-muted">لا توجد عقود مجمدة</td>
            </tr>
          </tbody>
        </table>
      </section>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
  bank: Object,
  submittedContracts: Array,
  frozenContracts: Array,
});

const selectedIds = ref([]);
const selectAllSubmitted = ref(false);

const toggleAllSubmitted = () => {
  selectedIds.value = selectAllSubmitted.value ? props.submittedContracts.map((c) => c.id) : [];
};

watch(() => props.submittedContracts, () => { selectedIds.value = []; selectAllSubmitted.value = false; }, { deep: true });

const form = useForm({ contract_ids: [] });
const freezeSelected = () => {
  form.contract_ids = selectedIds.value;
  form.post('/bank/freeze', { preserveScroll: true });
};
</script>
