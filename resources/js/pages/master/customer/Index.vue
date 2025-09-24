<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, usePage  } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Dialog, DialogTrigger } from '@/components/ui/dialog';
import  ModalCustomer from '@/pages/master/customer/ModalCustomer.vue'

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Customers',
        href: '/customer',
    },
];

const page = usePage();
const users = page.props.users as Array<{ id: number, name: string }>;
</script>

<template>
    <Head title="Customers" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <Dialog>
                <DialogTrigger as-child>
                    <Button> Create a Customer </Button>
                </DialogTrigger>
                <ModalCustomer :users="users"/>
            </Dialog>
        </div>
    </AppLayout>
</template>
