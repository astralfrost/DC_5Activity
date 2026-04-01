<template>
    <Layout>
        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
            <h1 style="font-size: 24px; font-weight: bold;">Suppliers</h1>
            <Link href="/suppliers/create" style="background: blue; color: white; padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none;">
                Add Supplier
            </Link>
        </div>
        
        <table style="width: 100%; background: white; border-collapse: collapse;">
            <thead>
                <tr style="background: #f3f4f6;">
                    <th style="padding: 0.75rem; text-align: left;">Name</th>
                    <th style="padding: 0.75rem; text-align: left;">Contact Person</th>
                    <th style="padding: 0.75rem; text-align: left;">Email</th>
                    <th style="padding: 0.75rem; text-align: left;">Phone</th>
                    <th style="padding: 0.75rem; text-align: left;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="supplier in suppliers" :key="supplier.id" style="border-top: 1px solid #e5e7eb;">
                    <td style="padding: 0.75rem;">{{ supplier.name }}</td>
                    <td style="padding: 0.75rem;">{{ supplier.contact_person }}</td>
                    <td style="padding: 0.75rem;">{{ supplier.email }}</td>
                    <td style="padding: 0.75rem;">{{ supplier.phone }}</td>
                    <td style="padding: 0.75rem;">
                        <Link :href="`/suppliers/${supplier.id}/edit`" style="color: blue; margin-right: 0.5rem;">Edit</Link>
                        <button @click="destroy(supplier.id)" style="color: red; background: none; border: none; cursor: pointer;">Delete</button>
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
    suppliers: Array
})

const destroy = (id) => {
    if (confirm('Are you sure?')) {
        router.delete(`/suppliers/${id}`)
    }
}
</script>