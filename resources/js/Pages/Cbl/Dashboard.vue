<template>
  <AppLayout>
    <div class="space-y-6">
      <h1 class="flex items-center gap-2 text-2xl font-bold text-fcms-black">
        <i class="fas fa-university text-fcms-blue"></i>
        لوحة مصرف ليبيا المركزي (CBL)
      </h1>

      <section class="rounded-xl border-2 border-fcms-blue/30 bg-fcms-blue/5 p-4 shadow">
        <h2 class="mb-3 flex items-center gap-2 text-lg font-semibold text-fcms-black"><i class="fas fa-chart-bar text-fcms-blue"></i> التقارير</h2>
        <Link href="/cbl/sales-report" class="inline-flex items-center gap-2 rounded-lg bg-fcms-blue px-4 py-3 text-fcms-white shadow hover:bg-fcms-blue-light">
          <i class="fas fa-file-invoice-dollar"></i>
          تقرير مبيعات شركات الصرافة
        </Link>
        <p class="mt-2 text-sm text-fcms-black-muted">مبيعات المواطنين (طلبات مكتملة) لكل الشركات — مع إمكانية اختيار التاريخ.</p>
      </section>

      <section class="rounded-xl border border-fcms-gray-border bg-fcms-white shadow">
        <h2 class="flex items-center gap-2 border-b border-fcms-gray-border px-4 py-3 font-semibold text-fcms-black"><i class="fas fa-snowflake"></i> عقود مجمدة (بانتظار الموافقة)</h2>
        <form @submit.prevent="approveBatch" class="p-4">
          <table class="w-full">
            <thead class="bg-fcms-gray">
              <tr>
                <th class="px-4 py-2 text-right"><input type="checkbox" v-model="selectAllFrozen" @change="toggleAllFrozen" /></th>
                <th class="px-4 py-2 text-right">الشركة</th>
                <th class="px-4 py-2 text-right">المصرف</th>
                <th class="px-4 py-2 text-right">التاريخ</th>
                <th class="px-4 py-2 text-right">المبلغ د.ل</th>
                <th class="px-4 py-2 text-right">إجراء</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="c in frozenContracts" :key="c.id" class="border-t border-fcms-gray-border">
                <td class="px-4 py-2"><input type="checkbox" :value="c.id" v-model="selectedIds" /></td>
                <td class="px-4 py-2">{{ c.exchange_company?.name }}</td>
                <td class="px-4 py-2">{{ c.frozen_by_bank?.name }}</td>
                <td class="px-4 py-2">{{ c.contract_date }}</td>
                <td class="px-4 py-2">{{ Number(c.amount_lyd).toLocaleString() }}</td>
                <td class="px-4 py-2">
                  <Link :href="`/cbl/contracts/${c.id}/approve`" method="post" as="button" class="ml-2 flex items-center gap-1 text-fcms-blue hover:underline"><i class="fas fa-check-circle"></i> موافقة</Link>
                  <button type="button" @click="openReject(c)" class="flex items-center gap-1 text-red-600 hover:underline"><i class="fas fa-times-circle"></i> رفض</button>
                </td>
              </tr>
              <tr v-if="!frozenContracts.length">
                <td colspan="6" class="px-4 py-6 text-center text-fcms-black-muted">لا توجد عقود مجمدة</td>
              </tr>
            </tbody>
          </table>
          <button v-if="frozenContracts.length && selectedIds.length" type="submit" class="mt-4 flex items-center gap-2 rounded bg-fcms-blue px-4 py-2 text-fcms-white hover:bg-fcms-blue-light">
            <i class="fas fa-check-double"></i> الموافقة على المحدد
          </button>
        </form>
      </section>

      <section class="rounded-xl border border-fcms-gray-border bg-fcms-white shadow">
        <h2 class="flex items-center gap-2 border-b border-fcms-gray-border px-4 py-3 font-semibold text-fcms-black"><i class="fas fa-clipboard-check"></i> عقود تمت الموافقة عليها</h2>
        <table class="w-full">
          <thead class="bg-fcms-gray">
            <tr>
              <th class="px-4 py-2 text-right">الشركة</th>
              <th class="px-4 py-2 text-right">التاريخ</th>
              <th class="px-4 py-2 text-right">المبلغ د.ل</th>
              <th class="px-4 py-2 text-right">تاريخ الموافقة</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="c in approvedContracts" :key="c.id" class="border-t border-fcms-gray-border">
              <td class="px-4 py-2">{{ c.exchange_company?.name }}</td>
              <td class="px-4 py-2">{{ c.contract_date }}</td>
              <td class="px-4 py-2">{{ Number(c.amount_lyd).toLocaleString() }}</td>
              <td class="px-4 py-2">{{ c.cbl_approved_at }}</td>
            </tr>
          </tbody>
        </table>
      </section>

      <p><Link href="/cbl/rates" class="flex items-center gap-2 text-fcms-blue hover:underline"><i class="fas fa-coins"></i> أسعار الصرف الرسمية</Link></p>

      <div v-if="rejectingContract" class="fixed inset-0 z-10 flex items-center justify-center bg-fcms-black/40">
        <div class="mx-4 w-full max-w-md rounded-xl border border-fcms-gray-border bg-fcms-white p-6">
          <h3 class="mb-2 font-bold text-fcms-black"><i class="fas fa-ban ml-2 text-red-600"></i> رفض العقد</h3>
          <form @submit.prevent="submitReject" class="space-y-3">
            <input v-model="rejectForm.contract_id" type="hidden" />
            <div>
              <label class="block text-sm font-medium text-fcms-black">سبب الرفض</label>
              <textarea v-model="rejectForm.reason" required class="w-full rounded border border-fcms-gray-border px-3 py-2" rows="3"></textarea>
            </div>
            <div class="flex gap-2">
              <button type="submit" class="rounded bg-red-600 px-4 py-2 text-white hover:bg-red-500"><i class="fas fa-times ml-1"></i> رفض</button>
              <button type="button" @click="rejectingContract = null" class="rounded border border-fcms-gray-border px-4 py-2 hover:bg-fcms-gray">إلغاء</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ frozenContracts: Array, approvedContracts: Array });
const selectedIds = ref([]);
const selectAllFrozen = ref(false);
const rejectingContract = ref(null);

const toggleAllFrozen = () => {
  selectedIds.value = selectAllFrozen.value ? props.frozenContracts.map((c) => c.id) : [];
};
watch(() => props.frozenContracts, () => { selectedIds.value = []; selectAllFrozen.value = false; }, { deep: true });

const form = useForm({ contract_ids: [] });
const approveBatch = () => {
  form.contract_ids = selectedIds.value;
  form.post('/cbl/contracts/approve-batch', { preserveScroll: true });
};

const rejectForm = useForm({ contract_id: null, reason: '' });
const openReject = (c) => {
  rejectingContract.value = c;
  rejectForm.contract_id = c.id;
  rejectForm.reason = '';
};
const submitReject = () => {
  rejectForm.post('/cbl/contracts/reject');
  rejectingContract.value = null;
};
</script>
