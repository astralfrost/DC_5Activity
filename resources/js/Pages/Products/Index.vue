<template>
    <Layout>
        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
            <h1 style="font-size: 24px; font-weight: bold;">Products</h1>
            <Link href="/products/create" style="background: blue; color: white; padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none;">
                Add Product
            </Link>
        </div>
        
        <table style="width: 100%; background: white; border-collapse: collapse;">
            <thead>
                <tr style="background: #f3f4f6;">
                    <th style="padding: 0.75rem; text-align: left;">Name</th>
                    <th style="padding: 0.75rem; text-align: left;">SKU</th>
                    <th style="padding: 0.75rem; text-align: left;">Price</th>
                    <th style="padding: 0.75rem; text-align: left;">Supplier</th>
                    <th style="padding: 0.75rem; text-align: left;">Stock</th>
                    <th style="padding: 0.75rem; text-align: left;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="product in products" :key="product.id" style="border-top: 1px solid #e5e7eb;">
                    <td style="padding: 0.75rem;">{{ product.name }}</td>
                    <td style="padding: 0.75rem;">{{ product.sku }}</td>
                    <td style="padding: 0.75rem;">${{ product.price }}</td>
                    <td style="padding: 0.75rem;">{{ product.supplier?.name }}</td>
                    <td style="padding: 0.75rem;">{{ product.inventory?.quantity || 0 }}</td>
                    <td style="padding: 0.75rem;">
                        <Link :href="`/products/${product.id}/edit`" style="color: blue; margin-right: 0.5rem;">Edit</Link>
                        <button @click="destroy(product.id)" style="color: red; background: none; border: none; cursor: pointer;">Delete</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </Layout>
</template>

<script setup>
import { router, Link } from '@inertiajs/vue3'
import Layout from '../../Layouts/MainLayout.vue'

defineProps({
    products: Array
})

const destroy = (id) => {
    if (confirm('Are you sure?')) {
        router.delete(`/products/${id}`)
    }
}
</script>