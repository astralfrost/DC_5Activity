<template>
    <Layout>
        <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 1rem;">Add Product</h1>
        
        <form @submit.prevent="store" style="background: white; padding: 1rem; border-radius: 8px;">
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Name</label>
                <input v-model="form.name" type="text" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">SKU</label>
                <input v-model="form.sku" type="text" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Description</label>
                <textarea v-model="form.description" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;"></textarea>
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Price</label>
                <input v-model="form.price" type="number" step="0.01" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Supplier</label>
                <select v-model="form.supplier_id" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="">Select Supplier</option>
                    <option v-for="supplier in suppliers" :value="supplier.id">{{ supplier.name }}</option>
                </select>
            </div>
            
            <button type="submit" style="background: blue; color: white; padding: 0.5rem 1rem; border-radius: 4px;">Save</button>
            <Link href="/products" style="margin-left: 0.5rem; background: gray; color: white; padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none;">Cancel</Link>
        </form>
    </Layout>
</template>

<script setup>
import { router, Link } from '@inertiajs/vue3'
import Layout from '../../Layouts/MainLayout.vue'
import { reactive } from 'vue'

defineProps({
    suppliers: Array
})

const form = reactive({
    name: '',
    sku: '',
    description: '',
    price: '',
    supplier_id: ''
})

const store = () => {
    router.post('/products', form)
}
</script>