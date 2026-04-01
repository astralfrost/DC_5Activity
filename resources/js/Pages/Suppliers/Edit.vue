<template>
    <Layout>
        <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 1rem;">Edit Supplier</h1>
        
        <form @submit.prevent="update" style="background: white; padding: 1rem; border-radius: 8px;">
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Name</label>
                <input v-model="form.name" type="text" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Contact Person</label>
                <input v-model="form.contact_person" type="text" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Email</label>
                <input v-model="form.email" type="email" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Phone</label>
                <input v-model="form.phone" type="text" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;">
            </div>
            
            <div style="margin-bottom: 1rem;">
                <label style="display: block; margin-bottom: 0.5rem;">Address</label>
                <textarea v-model="form.address" required style="width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px;"></textarea>
            </div>
            
            <button type="submit" style="background: blue; color: white; padding: 0.5rem 1rem; border-radius: 4px;">Update</button>
            <Link href="/suppliers" style="margin-left: 0.5rem; background: gray; color: white; padding: 0.5rem 1rem; border-radius: 4px; text-decoration: none;">Cancel</Link>
        </form>
    </Layout>
</template>

<script setup>
import { router, Link } from '@inertiajs/vue3'
import Layout from '../../Layouts/MainLayout.vue'
import { reactive } from 'vue'

const props = defineProps({
    supplier: Object
})

const form = reactive({ ...props.supplier })

const update = () => {
    router.put(`/suppliers/${props.supplier.id}`, form)
}
</script>