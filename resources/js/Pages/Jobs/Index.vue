<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow">
      <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
          <h1 class="text-3xl font-bold text-gray-900">
            {{ userType === 'company' ? 'Manage Your Job Posts' : 'Find Your Next Opportunity' }}
          </h1>
          <div class="flex items-center space-x-4">
            <button
              @click="viewType = 'grid'"
              :class="[
                viewType === 'grid' ? 'text-indigo-600' : 'text-gray-400',
                'p-2 hover:text-indigo-600 transition-colors duration-150'
              ]"
            >
              <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
              </svg>
            </button>
            <button
              @click="viewType = 'list'"
              :class="[
                viewType === 'list' ? 'text-indigo-600' : 'text-gray-400',
                'p-2 hover:text-indigo-600 transition-colors duration-150'
              ]"
            >
              <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </header>

    <main class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Search and Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
          <div class="grid grid-cols-1 gap-6 md:grid-cols-4">
            <!-- Search Input -->
            <div class="col-span-2">
              <label for="search" class="block text-sm font-medium text-gray-700">Search Jobs</label>
              <div class="mt-1 relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                </div>
                <input
                  type="text"
                  name="search"
                  id="search"
                  v-model="filters.search"
                  class="focus:ring-indigo-500 focus:border-indigo-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md"
                  placeholder="Search by job title, company, or skills..."
                  @input="debouncedSearch"
                />
              </div>
            </div>

            <!-- Location Filter -->
            <div>
              <label for="location" class="block text-sm font-medium text-gray-700">Location</label>
              <select
                id="location"
                v-model="filters.location"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
              >
                <option value="">Any Location</option>
                <option v-for="location in locations" :key="location" :value="location">
                  {{ location }}
                </option>
              </select>
            </div>

            <!-- Job Type Filter -->
            <div>
              <label for="type" class="block text-sm font-medium text-gray-700">Job Type</label>
              <select
                id="type"
                v-model="filters.type"
                class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md"
              >
                <option value="">Any Type</option>
                <option value="full-time">Full-time</option>
                <option value="part-time">Part-time</option>
                <option value="contract">Contract</option>
                <option value="internship">Internship</option>
              </select>
            </div>
          </div>

          <!-- Additional Filters -->
          <div class="mt-4 flex flex-wrap gap-2">
            <button
              v-for="filter in additionalFilters"
              :key="filter.name"
              @click="toggleFilter(filter.name)"
              :class="[
                filters.additional.includes(filter.name)
                  ? 'bg-indigo-100 text-indigo-800'
                  : 'bg-gray-100 text-gray-800',
                'inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium hover:bg-indigo-50 transition-colors duration-150'
              ]"
            >
              {{ filter.label }}
            </button>
          </div>
        </div>

        <!-- Job Listings -->
        <div
          :class="{
            'grid gap-6': true,
            'grid-cols-1': viewType === 'list',
            'grid-cols-1 md:grid-cols-2 lg:grid-cols-3': viewType === 'grid'
          }"
        >
          <div
            v-for="job in filteredJobs"
            :key="job.id"
            class="bg-white rounded-lg shadow overflow-hidden hover:shadow-md transition-shadow duration-150"
          >
            <div class="p-6">
              <div class="flex items-start justify-between">
                <div>
                  <h3 class="text-lg font-medium text-gray-900">
                    <Link :href="`/jobs/${job.id}`" class="hover:text-indigo-600">
                      {{ job.title }}
                    </Link>
                  </h3>
                  <p class="mt-1 text-sm text-gray-500">{{ job.company }}</p>
                </div>
              </div>
              <div class="mt-4">
                <div class="text-sm text-gray-900">{{ job.location }}</div>
                <div class="mt-2 flex items-center text-sm text-gray-500">
                  <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd" />
                  </svg>
                  {{ job.type }}
                </div>
                <div class="mt-2 flex items-center text-sm text-gray-500">
                  <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd" />
                  </svg>
                  ${{ job.salary_min }} - ${{ job.salary_max }}
                </div>
              </div>
              <div class="mt-4">
                <div class="flex flex-wrap gap-2">
                  <span
                    v-for="skill in job.required_skills"
                    :key="skill"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800"
                  >
                    {{ skill }}
                  </span>
                </div>
              </div>
              <div class="mt-6 flex justify-end">
                <Link
                  :href="`/jobs/${job.id}`"
                  class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                  View Details
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import debounce from 'lodash/debounce';

const props = defineProps({
  jobs: {
    type: Array,
    required: true
  },
  filters: {
    type: Object,
    required: true
  },
  locations: {
    type: Array,
    required: true
  },
  userType: {
    type: String,
    required: true
  }
});

const viewType = ref('grid');
const filters = ref({ ...props.filters });

const additionalFilters = [
  { name: 'remote', label: ' Remote' },
  { name: 'entry', label: ' Entry Level' },
  { name: 'urgent', label: ' Urgent' },
  { name: 'experienced', label: ' Experienced' },
  { name: 'benefits', label: ' Great Benefits' }
];

const toggleFilter = (filter) => {
  const index = filters.value.additional.indexOf(filter);
  if (index === -1) {
    filters.value.additional.push(filter);
  } else {
    filters.value.additional.splice(index, 1);
  }
};

const debouncedSearch = debounce(() => {
  router.get('/jobs', { search: filters.value.search }, { preserveState: true });
}, 300);

const filteredJobs = computed(() => {
  return props.jobs.filter(job => {
    // Search filter
    if (filters.value.search && !job.title.toLowerCase().includes(filters.value.search.toLowerCase()) &&
        !job.company.toLowerCase().includes(filters.value.search.toLowerCase())) {
      return false;
    }

    // Location filter
    if (filters.value.location && job.location !== filters.value.location) {
      return false;
    }

    // Type filter
    if (filters.value.type && job.type !== filters.value.type) {
      return false;
    }

    // Additional filters
    if (filters.value.additional.length > 0) {
      return filters.value.additional.every(filter => job.tags?.includes(filter));
    }

    return true;
  });
});
</script>
