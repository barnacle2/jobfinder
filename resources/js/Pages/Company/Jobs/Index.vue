<template>
    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manage Jobs
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <!-- Success Message -->
                    <div v-if="$page.props.flash && $page.props.flash.success" 
                         class="mb-8 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                        {{ $page.props.flash.success }}
                    </div>

                    <!-- Error Message -->
                    <div v-if="$page.props.flash && $page.props.flash.error" 
                         class="mb-8 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        {{ $page.props.flash.error }}
                    </div>

                    <!-- Header with Add Button -->
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Your Job Postings</h3>
                        <Link
                            :href="route('company.jobs.create')"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                        >
                            Post New Job
                        </Link>
                    </div>

                    <!-- Job Listings -->
                    <div v-if="jobs && jobs.length > 0">
                        <div class="space-y-6">
                            <div v-for="job in jobs" :key="job.id" class="bg-white border rounded-lg shadow-sm p-6">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="text-lg font-medium text-gray-900">{{ job.title }}</h4>
                                        <div class="mt-1 text-sm text-gray-600">
                                            <p>Location: {{ job.location }}</p>
                                            <p>Type: {{ job.type }}</p>
                                            <p>Experience Level: {{ job.experience_level }}</p>
                                            <p>Salary Range: ${{ job.salary_min }} - ${{ job.salary_max }}</p>
                                        </div>
                                        <div class="mt-2">
                                            <div class="text-sm font-medium text-gray-500">Required Skills:</div>
                                            <div class="mt-1 flex flex-wrap gap-2">
                                                <span
                                                    v-for="(skill, index) in (job.required_skills || [])"
                                                    :key="index"
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
                                                >
                                                    {{ skill }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex space-x-3">
                                        <Link
                                            :href="route('company.jobs.edit', job.id)"
                                            class="text-indigo-600 hover:text-indigo-900"
                                        >
                                            Edit
                                        </Link>
                                        <button
                                            @click="confirmDelete(job.id)"
                                            class="text-red-600 hover:text-red-900"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="text-center py-12">
                        <p class="text-gray-500">No jobs posted yet.</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    jobs: {
        type: Array,
        default: () => []
    }
});

const confirmDelete = (jobId) => {
    if (confirm('Are you sure you want to delete this job posting?')) {
        router.delete(route('company.jobs.destroy', jobId));
    }
};
</script>
