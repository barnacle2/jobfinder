<template>
  <AppLayout>
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="md:flex md:items-center md:justify-between mb-6">
          <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
              Job Applications
            </h2>
          </div>
        </div>

        <!-- Filters -->
        <div class="bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6 mb-6">
          <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <!-- Search -->
            <div>
              <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
              <div class="mt-1">
                <input
                  type="text"
                  name="search"
                  id="search"
                  v-model="search"
                  @input="debouncedSearch"
                  class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
                  placeholder="Search by applicant or job..."
                >
              </div>
            </div>

            <!-- Status Filter -->
            <div>
              <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
              <select
                id="status"
                v-model="status"
                @change="filterApplications"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
              >
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="reviewing">Reviewing</option>
                <option value="accepted">Accepted</option>
                <option value="rejected">Rejected</option>
              </select>
            </div>

            <!-- Job Filter -->
            <div>
              <label for="job" class="block text-sm font-medium text-gray-700">Job Posting</label>
              <select
                id="job"
                v-model="selectedJob"
                @change="filterApplications"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
              >
                <option value="">All Jobs</option>
                <option v-for="job in jobs" :key="job.id" :value="job.id">
                  {{ job.title }}
                </option>
              </select>
            </div>
          </div>
        </div>

        <!-- Applications List -->
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
          <ul v-if="applications.data.length > 0" role="list" class="divide-y divide-gray-200">
            <li v-for="application in applications.data" :key="application.id">
              <div class="px-4 py-4 sm:px-6">
                <div class="flex items-center justify-between">
                  <div class="flex-1">
                    <div class="flex items-center justify-between">
                      <div>
                        <p class="text-sm font-medium text-indigo-600 truncate">
                          {{ application.applicant_name }}
                        </p>
                        <p class="text-sm text-gray-500">
                          {{ application.applicant_email }}
                        </p>
                      </div>
                      <div class="ml-2 flex-shrink-0 flex">
                        <select
                          v-model="application.status"
                          @change="updateStatus(application)"
                          :class="[
                            statusClasses[application.status],
                            'text-sm font-medium rounded-full px-3 py-1'
                          ]"
                        >
                          <option value="pending">Pending</option>
                          <option value="reviewing">Reviewing</option>
                          <option value="accepted">Accepted</option>
                          <option value="rejected">Rejected</option>
                        </select>
                      </div>
                    </div>
                    <div class="mt-2">
                      <p class="text-sm text-gray-900">
                        Applied for: <span class="font-medium">{{ application.job_title }}</span>
                      </p>
                      <p class="text-sm text-gray-500">
                        Applied {{ application.applied_at }}
                      </p>
                    </div>
                  </div>
                </div>
                
                <div class="mt-4">
                  <button
                    @click="toggleDetails(application.id)"
                    class="text-sm text-indigo-600 hover:text-indigo-900"
                  >
                    {{ expandedApplications.includes(application.id) ? 'Hide Details' : 'View Details' }}
                  </button>
                </div>

                <!-- Expanded Details -->
                <div v-if="expandedApplications.includes(application.id)" class="mt-4">
                  <div class="border-t border-gray-200 pt-4">
                    <div class="mb-4">
                      <h4 class="text-sm font-medium text-gray-900">Cover Letter</h4>
                      <p class="mt-2 text-sm text-gray-500 whitespace-pre-line">{{ application.cover_letter }}</p>
                    </div>

                    <div class="mb-4">
                      <h4 class="text-sm font-medium text-gray-900">Documents</h4>
                      <ul class="mt-2 divide-y divide-gray-200">
                        <li v-for="doc in application.documents" :key="doc.path" class="py-3 flex justify-between items-center">
                          <div class="flex items-center">
                            <svg class="flex-shrink-0 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                              <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd" />
                            </svg>
                            <span class="ml-2 flex-1 w-0 truncate text-sm text-gray-500">
                              {{ doc.name }}
                            </span>
                          </div>
                          <div class="ml-4 flex-shrink-0">
                            <a :href="doc.path" target="_blank" class="font-medium text-indigo-600 hover:text-indigo-500">
                              Download
                            </a>
                          </div>
                        </li>
                      </ul>
                    </div>

                    <!-- Feedback Section -->
                    <div class="mt-4">
                      <label for="feedback" class="block text-sm font-medium text-gray-700">
                        Feedback to Applicant
                      </label>
                      <div class="mt-1">
                        <textarea
                          :id="'feedback-' + application.id"
                          v-model="application.feedback"
                          rows="3"
                          class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border border-gray-300 rounded-md"
                          placeholder="Add feedback for the applicant..."
                        ></textarea>
                      </div>
                      <div class="mt-2">
                        <button
                          @click="saveFeedback(application)"
                          class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-full shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                          Save Feedback
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </li>
          </ul>
          <div v-else class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No applications</h3>
            <p class="mt-1 text-sm text-gray-500">No applications have been submitted yet.</p>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="applications.data.length > 0" class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 mt-4">
          <div class="flex-1 flex justify-between sm:hidden">
            <Link
              v-if="applications.prev_page_url"
              :href="applications.prev_page_url"
              class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
            >
              Previous
            </Link>
            <Link
              v-if="applications.next_page_url"
              :href="applications.next_page_url"
              class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
            >
              Next
            </Link>
          </div>
          <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
            <div>
              <p class="text-sm text-gray-700">
                Showing
                <span class="font-medium">{{ applications.from }}</span>
                to
                <span class="font-medium">{{ applications.to }}</span>
                of
                <span class="font-medium">{{ applications.total }}</span>
                results
              </p>
            </div>
            <div>
              <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                <Link
                  v-for="(link, i) in applications.links"
                  :key="i"
                  :href="link.url"
                  :class="[
                    link.active ? 'bg-indigo-50 border-indigo-500 text-indigo-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50',
                    'relative inline-flex items-center px-4 py-2 border text-sm font-medium'
                  ]"
                  v-html="link.label"
                />
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import debounce from 'lodash/debounce';

const props = defineProps({
  applications: {
    type: Object,
    required: true,
  },
  jobs: {
    type: Array,
    required: true,
  },
  filters: {
    type: Object,
    required: true,
  },
});

const search = ref(props.filters.search);
const status = ref(props.filters.status);
const selectedJob = ref(props.filters.job_id);
const expandedApplications = ref([]);

const statusClasses = {
  pending: 'bg-yellow-100 text-yellow-800',
  reviewing: 'bg-blue-100 text-blue-800',
  accepted: 'bg-green-100 text-green-800',
  rejected: 'bg-red-100 text-red-800',
};

const debouncedSearch = debounce(() => {
  updateFilters();
}, 300);

const filterApplications = () => {
  updateFilters();
};

const updateFilters = () => {
  router.get('/company/applications', {
    search: search.value,
    status: status.value,
    job_id: selectedJob.value,
  }, {
    preserveState: true,
    preserveScroll: true,
    replace: true,
  });
};

const toggleDetails = (applicationId) => {
  const index = expandedApplications.value.indexOf(applicationId);
  if (index === -1) {
    expandedApplications.value.push(applicationId);
  } else {
    expandedApplications.value.splice(index, 1);
  }
};

const updateStatus = (application) => {
  router.put(`/company/applications/${application.id}/status`, {
    status: application.status,
  }, {
    preserveState: true,
  });
};

const saveFeedback = (application) => {
  router.put(`/company/applications/${application.id}/status`, {
    status: application.status,
    feedback: application.feedback,
  }, {
    preserveState: true,
  });
};

watch(() => props.filters, (newFilters) => {
  search.value = newFilters.search;
  status.value = newFilters.status;
  selectedJob.value = newFilters.job_id;
}, { deep: true });
</script>
