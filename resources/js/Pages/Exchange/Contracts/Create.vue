<template>
  <AppLayout>
    <div class="max-w-2xl">
      <h1 class="mb-4 flex items-center gap-2 text-2xl font-bold text-fcms-black">
        <i class="fas fa-file-contract text-fcms-blue"></i>
        عقد صرف يومي جديد
      </h1>
      <p class="mb-4 flex items-center gap-2 text-fcms-black-muted"><i class="fas fa-wallet text-fcms-blue"></i> الرصيد المتاح: <strong class="text-fcms-blue">{{ Number(availableLyd).toLocaleString('ar-LY', { minimumFractionDigits: 2 }) }} د.ل</strong></p>
      <form @submit.prevent="submit" class="space-y-4 rounded-xl border border-fcms-gray-border bg-fcms-white p-6 shadow">
        <div>
          <label class="mb-1 block text-sm font-medium text-fcms-black">تاريخ العقد</label>
          <input v-model="form.contract_date" type="date" required class="w-full rounded border border-fcms-gray-border px-3 py-2 focus:border-fcms-blue focus:ring-1 focus:ring-fcms-blue" />
          <p v-if="form.errors.contract_date" class="mt-1 text-sm text-red-600">{{ form.errors.contract_date }}</p>
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-fcms-black">العملة</label>
          <select v-model="form.currency" class="w-full rounded border border-fcms-gray-border px-3 py-2 focus:border-fcms-blue">
            <option value="USD">USD</option>
            <option value="EUR">EUR</option>
          </select>
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-fcms-black">المبلغ بالعملة الأجنبية</label>
          <input v-model.number="form.amount_foreign" type="number" step="0.01" min="0.01" required class="w-full rounded border border-fcms-gray-border px-3 py-2 focus:border-fcms-blue focus:ring-1 focus:ring-fcms-blue" />
          <p v-if="form.errors.amount_foreign" class="mt-1 text-sm text-red-600">{{ form.errors.amount_foreign }}</p>
        </div>
        <div>
          <label class="mb-1 block text-sm font-medium text-fcms-black">سعر الصرف (وحدة واحدة = د.ل)</label>
          <input v-model.number="form.exchange_rate" type="number" step="0.000001" min="0.01" required class="w-full rounded border border-fcms-gray-border px-3 py-2 focus:border-fcms-blue focus:ring-1 focus:ring-fcms-blue" />
          <p class="mt-1 text-sm text-fcms-black-muted">المبلغ بالدينار: {{ (form.amount_foreign * form.exchange_rate).toFixed(2) }} د.ل</p>
        </div>
        <div class="flex gap-3">
          <button type="submit" class="flex items-center gap-2 rounded bg-fcms-blue px-4 py-2 text-fcms-white hover:bg-fcms-blue-light"><i class="fas fa-save"></i> إنشاء العقد</button>
          <Link href="/exchange/contracts" class="rounded border border-fcms-gray-border px-4 py-2 hover:bg-fcms-gray">إلغاء</Link>
        </div>
      </form>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({ company: Object, defaultRate: [Number, String], availableLyd: Number });

const form = useForm({
  contract_date: new Date().toISOString().slice(0, 10),
  currency: 'USD',
  amount_foreign: null,
  exchange_rate: props.defaultRate || 0,
});
const submit = () => form.post('/exchange/contracts');
</script>
