<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <div class="flex-shrink-0 flex items-center">
              <Link href="/" class="text-2xl font-bold text-indigo-600">JobFinder</Link>
            </div>
            <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
              <Link
                href="/dashboard"
                class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
              >
                Dashboard
              </Link>
              <Link
                href="/jobs"
                class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
              >
                Find Jobs
              </Link>
              <Link
                href="/applications"
                class="border-indigo-500 text-gray-900 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
              >
                My Applications
              </Link>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <div class="py-10">
      <header>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h1 class="text-3xl font-bold leading-tight text-gray-900">My Applications</h1>
        </div>
      </header>

      <main>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
          <!-- Filters -->
          <div class="bg-white shadow px-4 py-5 sm:rounded-lg sm:p-6 mb-6">
            <div class="md:flex md:items-center md:justify-between">
              <div class="flex-1 min-w-0">
                <div class="mt-1 flex rounded-md shadow-sm">
                  <div class="relative flex-grow focus-within:z-10">
                    <input
                      type="text"
                      v-model="search"
                      @input="debouncedSearch"
                      class="focus:ring-indigo-500 focus:border-indigo-500 block w-full rounded-none rounded-l-md sm:text-sm border-gray-300"
                      placeholder="Search by job title or company..."
                    >
                  </div>
                  <select
                    v-model="status"
                    @change="filterByStatus"
                    class="-ml-px relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-r-md text-gray-700 bg-gray-50 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500"
                  >
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="reviewing">Reviewing</option>
                    <option value="accepted">Accepted</option>
                    <option value="rejected">Rejected</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <!-- Applications List -->
          <div class="bg-white shadow overflow-hidden sm:rounded-md">
            <ul v-if="applications.data.length > 0" role="list" class="divide-y divide-gray-200">
              <li v-for="application in applications.data" :key="application.id">
                <div class="px-4 py-4 sm:px-6">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center">
                      <img
                        :src="application.company_logo"
                        :alt="application.company_name"
                        class="h-12 w-12 rounded-full"
                      >
                      <div class="ml-4">
                        <p class="text-sm font-medium text-indigo-600 truncate">
                          {{ application.job_title }}
                        </p>
                        <p class="text-sm text-gray-500">
                          {{ application.company_name }}
                        </p>
                      </div>
                    </div>
                    <div class="ml-2 flex-shrink-0 flex">
                      <p :class="[
                        statusClasses[application.status],
                        'px-2 inline-flex text-xs leading-5 font-semibold rounded-full'
                      ]">
                        {{ application.status.charAt(0).toUpperCase() + application.status.slice(1) }}
                      </p>
                    </div>
                  </div>
                  <div class="mt-4">
                    <div class="sm:flex sm:justify-between">
                      <div class="sm:flex">
                        <p class="flex items-center text-sm text-gray-500">
                          <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                          </svg>
                          Applied {{ application.applied_at }}
                        </p>
                      </div>
                      <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                        <button
                          @click="toggleDetails(application.id)"
                          class="text-indigo-600 hover:text-indigo-900"
                        >
                          {{ expandedApplications.includes(application.id) ? 'Hide Details' : 'View Details' }}
                        </button>
                      </div>
                    </div>
                  </div>
                  <!-- Expanded Details -->
                  <div v-if="expandedApplications.includes(application.id)" class="mt-4">
                    <div class="border-t border-gray-200 pt-4">
                      <h4 class="text-sm font-medium text-gray-900">Cover Letter</h4>
                      <p class="mt-2 text-sm text-gray-500 whitespace-pre-line">{{ application.cover_letter }}</p>
                      
                      <h4 class="mt-4 text-sm font-medium text-gray-900">Documents</h4>
                      <ul class="mt-2 divide-y divide-gray-200">
                        <li v-for="doc in application.documents" :key="doc.path" class="py-2">
                          <div class="flex items-center justify-between">
                            <div class="flex items-center">
                              <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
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
                          </div>
                        </li>
                      </ul>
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
              <p class="mt-1 text-sm text-gray-500">Get started by applying to some jobs.</p>
              <div class="mt-6">
                <Link
                  href="/jobs"
                  class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                  Find Jobs
                </Link>
              </div>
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
      </main>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import debounce from 'lodash/debounce';
import { router } from '@inertiajs/vue3';

const props = defineProps({
  applications: {
    type: Object,
    required: true
  },
  filters: {
    type: Object,
    required: true
  }
});

const search = ref(props.filters.search);
const status = ref(props.filters.status);
const expandedApplications = ref([]);

const statusClasses = {
  pending: 'bg-yellow-100 text-yellow-800',
  reviewing: 'bg-blue-100 text-blue-800',
  accepted: 'bg-green-100 text-green-800',
  rejected: 'bg-red-100 text-red-800'
};

const debouncedSearch = debounce(() => {
  router.get('/applications', { search: search.value, status: status.value }, {
    preserveState: true,
    preserveScroll: true,
    replace: true
  });
}, 300);

const filterByStatus = () => {
  router.get('/applications', { search: search.value, status: status.value }, {
    preserveState: true,
    preserveScroll: true,
    replace: true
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

watch(() => props.filters, (newFilters) => {
  search.value = newFilters.search;
  status.value = newFilters.status;
}, { deep: true });
</script>
