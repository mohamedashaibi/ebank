<template>
  <AppLayout>
    <div class="max-w-3xl space-y-6">
      <h1 class="flex items-center gap-2 text-2xl font-bold text-fcms-black">
        <i class="fas fa-coins text-fcms-blue"></i>
        أسعار الصرف الرسمية (CBL)
      </h1>
      <div class="rounded-xl border border-fcms-gray-border bg-fcms-white p-4 shadow">
        <h2 class="mb-3 flex items-center gap-2 font-semibold text-fcms-black"><i class="fas fa-plus-circle"></i> إضافة/تحديث سعر</h2>
        <form @submit.prevent="submitRate" class="flex flex-wrap items-end gap-4">
          <div>
            <label class="mb-1 block text-sm font-medium text-fcms-black">العملة</label>
            <input v-model="form.currency" type="text" maxlength="3" placeholder="USD" class="w-20 rounded border border-fcms-gray-border px-3 py-2 focus:border-fcms-blue" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-fcms-black">السعر (د.ل للوحدة)</label>
            <input v-model.number="form.rate" type="number" step="0.000001" min="0.01" class="w-32 rounded border border-fcms-gray-border px-3 py-2 focus:border-fcms-blue" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-fcms-black">تاريخ السريان</label>
            <input v-model="form.effective_date" type="date" class="rounded border border-fcms-gray-border px-3 py-2" />
          </div>
          <button type="submit" class="flex items-center gap-2 rounded bg-fcms-blue px-4 py-2 text-fcms-white hover:bg-fcms-blue-light"><i class="fas fa-save"></i> حفظ</button>
        </form>
        <p v-if="form.errors.currency" class="mt-1 text-sm text-red-600">{{ form.errors.currency }}</p>
      </div>
      <div class="overflow-x-auto rounded-xl border border-fcms-gray-border bg-fcms-white shadow">
        <table class="w-full">
          <thead class="bg-fcms-gray">
            <tr>
              <th class="px-4 py-2 text-right">العملة</th>
              <th class="px-4 py-2 text-right">السعر</th>
              <th class="px-4 py-2 text-right">تاريخ السريان</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="r in rates.data" :key="r.id" class="border-t border-fcms-gray-border">
              <td class="px-4 py-2">{{ r.currency }}</td>
              <td class="px-4 py-2">{{ Number(r.rate).toLocaleString() }}</td>
              <td class="px-4 py-2">{{ r.effective_date }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from '../../../Layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3';

defineProps({ rates: Object });
const form = useForm({
  currency: 'USD',
  rate: null,
  effective_date: new Date().toISOString().slice(0, 10),
});
const submitRate = () => form.post('/cbl/rates');
</script>
