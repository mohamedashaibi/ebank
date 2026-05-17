<template>
  <AppLayout>
    <div class="max-w-3xl space-y-6">
      <h1 class="flex items-center gap-2 text-2xl font-bold text-fcms-black">
        <i class="fas fa-dollar-sign text-fcms-blue"></i>
        شراء دولار أمريكي (USD) من شركات الصرافة
      </h1>
      <p class="flex items-center gap-2 text-fcms-black-muted"><i class="fas fa-sort-amount-down"></i> الشركات مرتبة من الأقل سعراً إلى الأعلى. اختر الشركة ثم أدخل المبلغ بالدولار.</p>
      <div class="grid gap-4">
        <div v-for="co in companies" :key="co.id" class="rounded-xl border border-fcms-gray-border bg-fcms-white p-4 shadow">
          <div class="flex justify-between items-center mb-3">
            <span class="font-semibold text-fcms-black">{{ co.name }}</span>
            <span class="font-bold text-fcms-blue">1 USD = {{ Number(co.exchange_rate).toLocaleString() }} د.ل</span>
          </div>
          <button @click="openOrder(co)" class="flex items-center gap-2 rounded bg-fcms-blue px-3 py-2 text-fcms-white hover:bg-fcms-blue-light"><i class="fas fa-shopping-basket"></i> شراء USD</button>
        </div>
        <p v-if="!companies.length" class="text-fcms-black-muted">لا توجد شركات تبيع USD متاحة اليوم.</p>
      </div>

      <div v-if="showForm" class="rounded-xl border border-fcms-gray-border bg-fcms-white p-6 shadow-xl fixed inset-4 z-10 overflow-auto md:inset-auto md:mx-auto md:mt-10 md:max-w-md">
        <h2 class="mb-4 font-bold text-fcms-black"><i class="fas fa-file-invoice ml-2"></i> طلب شراء USD — {{ selectedCompany?.name }}</h2>
        <form @submit.prevent="submitOrder" class="space-y-4">
          <div>
            <label class="mb-1 block text-sm font-medium text-fcms-black">المبلغ المطلوب شراؤه (دولار أمريكي USD)</label>
            <input v-model.number="form.amount_foreign" type="number" step="0.01" min="0.01" required class="w-full rounded border border-fcms-gray-border px-3 py-2 focus:border-fcms-blue focus:ring-1 focus:ring-fcms-blue" />
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-fcms-black">نوع الخدمة</label>
            <select v-model="form.service_type" class="w-full rounded border border-fcms-gray-border px-3 py-2 focus:border-fcms-blue">
              <option v-for="opt in serviceTypes" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
            </select>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-fcms-black">الرقم الوطني</label>
            <input v-model="form.national_id" type="text" required class="w-full rounded border border-fcms-gray-border px-3 py-2" />
            <p v-if="form.errors.national_id" class="mt-1 text-sm text-red-600">{{ form.errors.national_id }}</p>
          </div>
          <div>
            <label class="mb-1 block text-sm font-medium text-fcms-black">رقم الهاتف</label>
            <input v-model="form.phone" type="text" required class="w-full rounded border border-fcms-gray-border px-3 py-2" />
            <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">{{ form.errors.phone }}</p>
          </div>
          <p class="text-fcms-black-muted">المبلغ الذي ستدفعه بالدينار الليبي (تقريبي): <strong>{{ ((form.amount_foreign || 0) * (selectedCompany?.exchange_rate || 0)).toFixed(2) }} د.ل</strong></p>
          <div class="flex gap-3">
            <button type="submit" class="flex items-center gap-2 rounded bg-fcms-blue px-4 py-2 text-fcms-white hover:bg-fcms-blue-light"><i class="fas fa-check"></i> تأكيد الطلب</button>
            <button type="button" @click="showForm = false" class="rounded border border-fcms-gray-border px-4 py-2 hover:bg-fcms-gray">إلغاء</button>
          </div>
        </form>
      </div>
      <div v-if="showForm" class="fixed inset-0 z-0 bg-fcms-black/40" @click="showForm = false"></div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import { useForm } from '@inertiajs/vue3';

defineProps({ companies: Array, serviceTypes: Array, currency: { type: String, default: 'USD' } });
const showForm = ref(false);
const selectedCompany = ref(null);

const form = useForm({
  exchange_company_id: null,
  amount_foreign: null,
  currency: 'USD',
  service_type: 'cash',
  national_id: '',
  phone: '',
});

const openOrder = (co) => {
  selectedCompany.value = co;
  form.exchange_company_id = co.id;
  form.amount_foreign = null;
  form.currency = co.currency || 'USD';
  form.service_type = 'cash';
  form.national_id = '';
  form.phone = '';
  showForm.value = true;
};

const submitOrder = () => {
  form.post('/citizen/orders');
  showForm.value = false;
};
</script>
