<template>
    <Layout>
        <h1 style="font-size: 24px; font-weight: bold; margin-bottom: 1rem;">Dashboard</h1>
        
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
            <div style="background: white; padding: 1rem; border-radius: 8px;">
                <h3 style="font-weight: bold;">Total Products</h3>
                <p style="font-size: 32px;">{{ stats.products }}</p>
            </div>
            
            <div style="background: white; padding: 1rem; border-radius: 8px;">
                <h3 style="font-weight: bold;">Total Suppliers</h3>
                <p style="font-size: 32px;">{{ stats.suppliers }}</p>
            </div>
            
            <div style="background: white; padding: 1rem; border-radius: 8px;">
                <h3 style="font-weight: bold;">Low Stock Items</h3>
                <p style="font-size: 32px;">{{ stats.low_stock }}</p>
            </div>
        </div>
    </Layout>
</template>

<script setup>
import Layout from '../Layouts/MainLayout.vue'

defineProps({
    stats: Object
})
</script>