<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import Button from '@/components/ui/button/Button.vue';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { BellRing } from 'lucide-vue-next';
import {
  Table,
  TableBody,
  TableCaption,
  TableCell,
  TableFooter,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'

interface Product {
    id: number,
    projectName: string,
    projectDate: Date,
    projectDesc: string
}

interface Props {
    project: Project[];
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Project',
        href: '/project',
    },
];

const page = usePage()

const handleDelete = (id: number) => {
    if(confirm('Do you want to delete this project?')){
        router.delete(`/project/${id}`);
    }
}

</script>

<template>
    <Head title="Project" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <div v-if="page.props.flash.message" class="mb-2">
                <Alert class="bg-red-700">
                    <BellRing />
                    <AlertTitle>Heads up!</AlertTitle>
                    <AlertDescription>
                    {{ page.props.flash.message }}
                    </AlertDescription>
                </Alert>
            </div>
            <Link href="/project/create">
                <Button>Create Project</Button>
            </Link>
        </div>

        <div>
            <Table>
                <TableCaption>A list of your recent invoices.</TableCaption>
                <TableHeader>
                <TableRow>
                    <TableHead class="w-[100px]">
                    ID
                    </TableHead>
                    <TableHead>Name</TableHead>
                    <TableHead>Date</TableHead>
                    <TableHead>Description</TableHead>
                    <TableHead class="text-center">
                    Action
                    </TableHead>
                </TableRow>
                </TableHeader>
                <TableBody>
                <TableRow v-for="project in props.project" :key="project.id">
                    <TableCell>{{ project.id }}</TableCell>
                    <TableCell>{{ project.projectName }}</TableCell>
                    <TableCell>{{ project.projectDate }}</TableCell>
                    <TableCell>{{ project.projectDesc }}</TableCell>
                    <TableCell class="text-center space-x-2">
                        <Link :href="`/project/${project.id}/edit`">
                            <Button>Edit</Button>
                        </Link>
                        <Button class="bg-red-500 text-white" @click="handleDelete(project.id)">Delete</Button>
                    </TableCell>
                </TableRow>
                </TableBody>
            </Table>
        </div>
    </AppLayout>
</template>