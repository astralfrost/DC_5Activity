<template>
    <Layout>
        <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 1rem;">Inventory</h1>
        
        <table style="width: 100%; background: white; border-collapse: collapse;">
            <thead>
                <tr style="background: #f3f4f6;">
                    <th style="padding: 0.75rem; text-align: left;">Product</th>
                    <th style="padding: 0.75rem; text-align: left;">Quantity</th>
                    <th style="padding: 0.75rem; text-align: left;">Min Stock</th>
                    <th style="padding: 0.75rem; text-align: left;">Max Stock</th>
                    <th style="padding: 0.75rem; text-align: left;">Location</th>
                    <th style="padding: 0.75rem; text-align: left;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="inventory in inventories" :key="inventory.id" style="border-top: 1px solid #e5e7eb;">
                    <td style="padding: 0.75rem;">{{ inventory.product?.name }}</td>
                    <td style="padding: 0.75rem;">{{ inventory.quantity }}</td>
                    <td style="padding: 0.75rem;">{{ inventory.minimum_stock }}</td>
                    <td style="padding: 0.75rem;">{{ inventory.maximum_stock }}</td>
                    <td style="padding: 0.75rem;">{{ inventory.location }}</td>
                    <td style="padding: 0.75rem;">
                        <Link :href="`/inventories/${inventory.id}/edit`" style="color: blue;">Edit</Link>
                    </td>
                </tr>
            </tbody>
        </table>
    </Layout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import Layout from '../../Layouts/MainLayout.vue'

defineProps({
    inventories: Array
})
</script>