<template>
    <Layout>
        <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 1rem;">Edit Inventory</h1>
        
        <form @submit.prevent="update" style="background: white; padding: 1rem; border-radius: 8px;">
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Product</label>
                <input :value="inventory.product?.name" disabled style="width: 100%; padding: 0.5rem; background: #f3f4f6; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Quantity</label>
                <input v-model="form.quantity" type="number" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Minimum Stock</label>
                <input v-model="form.minimum_stock" type="number" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Maximum Stock</label>
                <input v-model="form.maximum_stock" type="number" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Location</label>
                <input v-model="form.location" type="text" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <button type="submit" style="background: blue; color: white; padding: 0.5rem 1rem; border-radius: 4px;">Update</button>
            <Link href="/inventories" style="margin-left: 0.5rem; background: gray; color: white; padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none;">Cancel</Link>
        </form>
    </Layout>
</template>

<script setup>
import { router, Link } from '@inertiajs/vue3'
import Layout from '../../Layouts/MainLayout.vue'
import { reactive } from 'vue'

const props = defineProps({
    inventory: Object
})

const form = reactive({ ...props.inventory })

const update = () => {
    router.put(`/inventories/${props.inventory.id}`, form)
}
</script>