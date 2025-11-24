<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import Label from '@/components/ui/label/Label.vue'
import Input from '@/components/ui/input/Input.vue'
import Button from '@/components/ui/button/Button.vue'
import { useForm } from '@inertiajs/vue3'

interface Project {
    id: number,
    projectName: string,
    projectDate: Date,
    projectDesc: string,
}

const props = defineProps<{project: Project}>();

const handleSubmit = () => {
    form.put(`/project/${props.project.id}`)
}

const form = useForm({
    projectName: props.project.projectName,
    projectDate: props.project.projectDate,
    projectDesc: props.project.projectDesc,
})
</script>

<template>
    <Head title="Edit" />

    <AppLayout :breadcrumbs="[
    {
        title: 'Edit',
        href: `/project/${props.project.id}/edit`,
    },
    ]">
        <div class="p-4">
           <form @submit.prevent="handleSubmit" class="w-8/12 space-y-4">
            <div class="space-y-2">
                <Label for="projectName">Name</Label>
                <Input v-model="form.projectName" type="text" placeholder="Input Name"></Input>
                <div class="text-sm text-red-600" v-if="form.errors.projectName">{{ form.errors.projectName }}</div>
            </div>       

            <div class="space-y-2">
                <Label for="projectDate">Date</Label>
                <Input v-model="form.projectDate" type="date" placeholder="Input Date"></Input>
                <div class="text-sm text-red-600" v-if="form.errors.projectDate">{{ form.errors.projectDate }}</div>
            </div>          

            <div class="space-y-2">
                <Label for="projectDesc">Description</Label>
                <Input v-model="form.projectDesc" type="text" placeholder="Input Desc"></Input>
                <div class="text-sm text-red-600" v-if="form.errors.projectDesc">{{ form.errors.projectDesc }}</div>
            </div>  
            
            <Button type="submit" :disabled="form.processing">Edit a Project</Button>
           </form>
        </div>
    </AppLayout>
</template>