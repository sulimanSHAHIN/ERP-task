<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { Head, router, useForm } from '@inertiajs/vue3';

const props = defineProps({
    orders: Array,
    products: Array,
});

const orderForm = useForm({
    items: [{ product_id: '', quantity: 1 }]
});

const addNewItem = () => orderForm.items.push({ product_id: '', quantity: 1 });
const removeItem = (index) => orderForm.items.length > 1 && orderForm.items.splice(index, 1);

const createOrder = () => {
    orderForm.post(route('orders.store'), {
        onSuccess: () => {
            orderForm.reset();
            orderForm.items = [{ product_id: '', quantity: 1 }];
        },
    });
};

const reserveOrder = (orderId) => {
    router.post(route('orders.reserve', orderId), {}, {
        onSuccess: () => alert('Inventory Processed Successfully!'),
    });
};
</script>

<template>
    <Head title="Orders" />

    <AuthenticatedLayout>
        <div class="py-8 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="text-lg font-bold text-gray-800">Create New Sales Order</h3>
                    </div>
                    <div class="p-6">
                        <form @submit.prevent="createOrder" class="space-y-4">
                            <div v-for="(item, index) in orderForm.items" :key="index"
                                 class="flex flex-wrap md:flex-nowrap items-center gap-4 p-3 bg-gray-50 rounded-lg transition-all animate-in fade-in duration-300">

                                <div class="flex-1 min-w-[250px]">
                                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Product</label>
                                    <select v-model="item.product_id"
                                            class="w-full rounded-lg border-gray-200 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                        <option value="" disabled>Choose a product...</option>
                                        <option v-for="product in products" :key="product.id" :value="product.id">
                                            {{ product.name }} ({{ product.sku }})
                                        </option>
                                    </select>
                                </div>

                                <div class="w-32">
                                    <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Quantity</label>
                                    <input type="number" v-model="item.quantity" min="1"
                                           class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                </div>

                                <button type="button" @click="removeItem(index)" v-if="orderForm.items.length > 1"
                                        class="mt-5 text-gray-400 hover:text-red-500 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>

                            <div class="flex items-center justify-between pt-4">
                                <button type="button" @click="addNewItem" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                    + Add Item Line
                                </button>
                                <PrimaryButton class="px-8 shadow-indigo-200 shadow-lg" :disabled="orderForm.processing">
                                    Confirm Order
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Order ID</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Items</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">Qty</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">Reserved</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="order in orders" :key="order.id" class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4 font-mono text-sm font-bold text-gray-900">{{ order.order_number }}</td>
                                <td class="px-6 py-4">
                                    <div v-for="line in order.lines" :key="line.id" class="text-sm text-gray-600 mb-1 last:mb-0">
                                        {{ line.product?.name }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center text-sm font-medium">{{ order.lines.reduce((sum, l) => sum + l.quantity, 0) }}</td>
                                <td class="px-6 py-4 text-center text-sm font-bold text-indigo-600">{{ order.lines.reduce((sum, l) => sum + l.reserved_quantity, 0) }}</td>
                                <td class="px-6 py-4">
                                    <span :class="{
                                        'bg-green-100 text-green-700': order.status === 'confirmed',
                                        'bg-amber-100 text-amber-700': order.status === 'backorder',
                                        'bg-gray-100 text-gray-600': order.status === 'draft'
                                    }" class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">
                                        {{ order.status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <PrimaryButton v-if="order.status === 'draft'" @click="reserveOrder(order.id)" class="text-[10px] py-1 px-3">
                                        Reserve
                                    </PrimaryButton>
                                    <span v-else class="text-xs text-gray-400 italic font-medium">Locked</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
