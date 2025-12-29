<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { ShoppingCart } from 'lucide-vue-next';

interface Product {
    id: number;
    name: string;
    price: string;
    stock_quantity: number;
}

const props = defineProps<{
    products: Product[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Products',
        href: '/products',
    },
];

const addToCart = (productId: number) => {
    const form = useForm({
        product_id: productId,
        quantity: 1,
    });

    form.post('/cart', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
};

const goToCart = () => {
    router.visit('/cart');
};
</script>

<template>
    <Head title="Products" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold">Products</h1>
                <Button @click="goToCart" variant="outline">
                    <ShoppingCart class="mr-2 h-4 w-4" />
                    View Cart
                </Button>
            </div>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <Card v-for="product in products" :key="product.id" class="flex flex-col">
                    <CardHeader>
                        <CardTitle>{{ product.name }}</CardTitle>
                        <CardDescription>
                            Stock: {{ product.stock_quantity }} available
                        </CardDescription>
                    </CardHeader>
                    <CardContent class="flex-1">
                        <p class="text-2xl font-bold">${{ product.price }}</p>
                    </CardContent>
                    <CardFooter>
                        <Button
                            @click="addToCart(product.id)"
                            class="w-full"
                            :disabled="product.stock_quantity === 0"
                        >
                            {{ product.stock_quantity === 0 ? 'Out of Stock' : 'Add to Cart' }}
                        </Button>
                    </CardFooter>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
