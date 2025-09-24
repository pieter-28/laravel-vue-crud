<script setup lang="ts">
import { Button } from '@/components/ui/button';
import {
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle
} from '@/components/ui/dialog';
import {
    FormControl,
    FormField,
    FormItem,
    FormLabel,
    FormMessage
} from '@/components/ui/form';
import {
    Select,
    SelectContent,
    SelectGroup,
    SelectTrigger,
    SelectValue,
    SelectItem
} from '@/components/ui/select';
import { reactive } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { Input } from '@/components/ui/input';

// ambil data user
defineProps<{
    users: Array<{ id: number; name: string }>;
}>();

const form = reactive({
    id_user: '',
    id_card_number: '',
    id_card_file: null as File | null,
    date_of_birth: '',
    gender: ''
});

const page = usePage();
const errors = page.props.errors as Record<string, string>;
import { defineEmits } from 'vue';
const emit = defineEmits(['success']);

function handleFileChange(e: Event) {
    const target = e.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        form.id_card_file = target.files[0];
    }
}

function submit() {
    console.log('submit dipanggil'); // 👈 debug log
    const formData = new FormData();
    formData.append('id_user', form.id_user);
    formData.append('id_card_number', form.id_card_number);
    formData.append('date_of_birth', form.date_of_birth);
    formData.append('gender', form.gender);
    console.log(formData);

    if (form.id_card_file) {
        formData.append('id_card_file', form.id_card_file);
    }

    console.log('Submitting form:', Object.fromEntries(formData.entries()));

    router.post('/customer', formData, {
        forceFormData: true,
        onSuccess: () => {
            alert('Data Berhasil disimpan');
            // Optionally reset form
            form.id_user = '';
            form.id_card_number = '';
            form.id_card_file = null;
            form.date_of_birth = '';
            form.gender = '';

            emit('success');
        },
        onError: (errors) => {
            console.error('Validation Errors:', errors);
        },
        onFinish: () => {
            console.log('Finished submission');
        }
    });
}
</script>

<template>
    <form @submit.prevent="submit" id="dialogForm">
        <DialogContent class="sm:max-w-[425px]">
            <DialogHeader>
                <DialogTitle>Create a Customer</DialogTitle>
                <DialogDescription>
                    Please create a new Customer here!
                </DialogDescription>
            </DialogHeader>

            <!-- User -->
            <FormField name="id_user">
                <FormItem>
                    <FormLabel>User</FormLabel>
                    <FormControl>
                        <Select v-model="form.id_user">
                            <SelectTrigger class="w-full">
                                <SelectValue placeholder="Select a User" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectItem
                                        v-for="user in users"
                                        :key="user.id"
                                        :value="String(user.id)"
                                    >
                                        {{ user.name }}
                                    </SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                    </FormControl>
                    <FormMessage v-if="errors.id_user">{{ errors.id_user }}</FormMessage>
                </FormItem>
            </FormField>

            <!-- ID Card Number -->
            <FormField name="id_card_number">
                <FormItem>
                    <FormLabel>ID Card Number</FormLabel>
                    <FormControl>
                        <Input v-model="form.id_card_number" type="number" />
                    </FormControl>
                    <FormMessage v-if="errors.id_card_number">{{ errors.id_card_number }}</FormMessage>
                </FormItem>
            </FormField>

            <!-- ID Card File -->
            <FormField name="id_card_file">
                <FormItem>
                    <FormLabel>ID Card File</FormLabel>
                    <FormControl>
                        <Input type="file" @change="handleFileChange" />
                    </FormControl>
                    <FormMessage v-if="errors.id_card_file">{{ errors.id_card_file }}</FormMessage>
                </FormItem>
            </FormField>

            <!-- Date of Birth -->
            <FormField name="date_of_birth">
                <FormItem>
                    <FormLabel>Date of Birth</FormLabel>
                    <FormControl>
                        <Input v-model="form.date_of_birth" type="date" />
                    </FormControl>
                    <FormMessage v-if="errors.date_of_birth">{{ errors.date_of_birth }}</FormMessage>
                </FormItem>
            </FormField>

            <!-- Gender -->
            <FormField name="gender">
                <FormItem>
                    <FormLabel>Gender</FormLabel>
                    <FormControl>
                        <Select v-model="form.gender">
                            <SelectTrigger class="w-full">
                                <SelectValue placeholder="Select Gender" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectItem value="Male">Male</SelectItem>
                                    <SelectItem value="Female">Female</SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                    </FormControl>
                    <FormMessage v-if="errors.gender">{{ errors.gender }}</FormMessage>
                </FormItem>
            </FormField>

            <DialogFooter>
                <Button type="button" @click="submit">Save changes</Button>
            </DialogFooter>
        </DialogContent>
    </form>
</template>
