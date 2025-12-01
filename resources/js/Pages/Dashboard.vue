<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <div class="flex-shrink-0 flex items-center">
              <Link href="/dashboard" class="text-2xl font-bold text-indigo-600">JobFinder</Link>
            </div>
            <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
              <Link
                href="/dashboard"
                class="border-indigo-500 text-gray-900 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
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
                class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
              >
                My Applications
              </Link>
            </div>
          </div>
          <div class="flex items-center">
            <button @click="logout" class="text-gray-500 hover:text-gray-700">
              Logout
            </button>
          </div>
        </div>
      </div>
    </nav>

    <div class="py-10">
      <header>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h1 class="text-3xl font-bold leading-tight text-gray-900">Welcome, {{ user.name }}!</h1>
        </div>
      </header>

      <main>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
          <!-- Quick Job Search -->
          <div class="bg-white overflow-visible shadow rounded-lg divide-y divide-gray-200">
            <div class="px-4 py-5 sm:px-6">
              <h2 class="text-lg font-medium text-gray-900">Quick Job Search</h2>
            </div>
            <div class="px-4 py-5 sm:p-6">
              <div class="relative" ref="searchContainer">
                <div class="flex rounded-md shadow-sm">
                  <div class="relative flex-grow">
                    <input
                      type="text"
                      v-model="searchQuery"
                      @focus="showSuggestions = true"
                      class="focus:ring-indigo-500 focus:border-indigo-500 block w-full rounded-l-md sm:text-sm border-gray-300"
                      placeholder="Search for jobs..."
                    >
                    <!-- Search Suggestions Dropdown -->
                    <Transition
                      enter-active-class="transition ease-out duration-200"
                      enter-from-class="transform opacity-0 scale-95"
                      enter-to-class="transform opacity-100 scale-100"
                      leave-active-class="transition ease-in duration-150"
                      leave-from-class="transform opacity-100 scale-100"
                      leave-to-class="transform opacity-0 scale-95"
                    >
                      <div v-show="showSuggestions" 
                           class="absolute left-0 right-0 mt-2 bg-white rounded-md shadow-2xl border border-gray-200 z-50 origin-top">
                        <!-- Common Search Terms -->
                        <div v-if="!searchQuery" class="p-3">
                          <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Search suggestions</h3>
                          <TransitionGroup
                            tag="ul"
                            class="space-y-3"
                            enter-active-class="transition-all duration-300 ease-out"
                            enter-from-class="opacity-0 -translate-x-4"
                            enter-to-class="opacity-100 translate-x-0"
                            leave-active-class="transition-all duration-300 ease-in"
                            leave-from-class="opacity-100 translate-x-0"
                            leave-to-class="opacity-0 translate-x-4"
                          >
                            <li v-for="(suggestion, index) in commonSearchTerms" 
                                :key="suggestion" 
                                :style="{ transitionDelay: `${index * 50}ms` }"
                                @mousedown.prevent="selectSuggestion(suggestion)"
                                class="flex items-center space-x-3 p-2 hover:bg-indigo-50 rounded-md cursor-pointer transition duration-150 ease-in-out">
                              <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                              </svg>
                              <span class="text-sm text-gray-700">{{ suggestion }}</span>
                            </li>
                          </TransitionGroup>
                        </div>
                        <!-- Job Results -->
                        <div v-else-if="filteredJobs.length > 0" class="py-3">
                          <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Matching Jobs</h3>
                          <TransitionGroup
                            tag="ul"
                            class="max-h-72 overflow-y-auto"
                            enter-active-class="transition-all duration-300 ease-out"
                            enter-from-class="opacity-0 -translate-y-4"
                            enter-to-class="opacity-100 translate-y-0"
                            leave-active-class="transition-all duration-300 ease-in"
                            leave-from-class="opacity-100 translate-y-0"
                            leave-to-class="opacity-0 -translate-y-4"
                          >
                            <li v-for="(job, index) in filteredJobs" 
                                :key="job.id" 
                                :style="{ transitionDelay: `${index * 50}ms` }"
                                @mousedown.prevent="goToJob(job.id)"
                                class="px-4 py-3 hover:bg-indigo-50 cursor-pointer transition-all duration-150 ease-in-out">
                              <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0">
                                  <p class="text-sm font-medium text-gray-900 truncate">{{ job.title }}</p>
                                  <p class="text-sm text-gray-500">{{ job.company }}</p>
                                  <p class="text-xs text-gray-400 mt-1">{{ job.location }}</p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 ml-2">
                                  {{ job.type }}
                                </span>
                              </div>
                            </li>
                          </TransitionGroup>
                        </div>
                        <!-- No Results -->
                        <Transition
                          enter-active-class="transition duration-200 ease-out"
                          enter-from-class="transform scale-95 opacity-0"
                          enter-to-class="transform scale-100 opacity-100"
                          leave-active-class="transition duration-150 ease-in"
                          leave-from-class="transform scale-100 opacity-100"
                          leave-to-class="transform scale-95 opacity-0"
                        >
                          <div v-if="searchQuery && !filteredJobs.length" class="p-4 text-center text-sm text-gray-500">
                            No jobs found matching "{{ searchQuery }}"
                          </div>
                        </Transition>
                      </div>
                    </Transition>
                  </div>
                  <button
                    @click="searchJobs"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-r-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                  >
                    Search
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2">
            <!-- Recent Applications -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
              <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Recent Applications</h3>
                <div class="mt-6 flow-root">
                  <ul v-if="recentApplications.length > 0" class="-my-5 divide-y divide-gray-200">
                    <li v-for="application in recentApplications" :key="application.id" class="py-4">
                      <div class="flex items-center space-x-4">
                        <div class="flex-1 min-w-0">
                          <p class="text-sm font-medium text-gray-900 truncate">
                            {{ application.job_title }}
                          </p>
                          <p class="text-sm text-gray-500">
                            {{ application.company }}
                          </p>
                          <p class="text-sm text-gray-500">
                            Status: <span :class="{
                              'text-yellow-600': application.status === 'pending',
                              'text-green-600': application.status === 'accepted',
                              'text-red-600': application.status === 'rejected'
                            }">{{ application.status }}</span>
                          </p>
                          <p class="text-sm text-gray-500 mt-1">
                            Applied {{ application.applied_at }}
                          </p>
                        </div>
                      </div>
                    </li>
                  </ul>
                  <div v-else class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No applications yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by applying to jobs that match your skills and interests.</p>
                    <div class="mt-6 space-y-4">
                      <div class="text-center">
                        <h3 class="text-lg font-medium text-gray-900">Start Your Career Journey</h3>
                        <div class="mt-3 flex flex-col space-y-3">
                          <Link
                            href="/jobs"
                            class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                          >
                            <svg class="-ml-1 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                              <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Start Applying
                          </Link>
                        </div>
                      </div>
                      <div class="flex flex-col space-y-3">
                        <Link
                          href="/profile"
                          class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                        >
                          <svg class="-ml-1 mr-2 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                          </svg>
                          Complete Your Profile
                        </Link>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mt-6">
                  <Link
                    href="/applications"
                    class="w-full flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
                  >
                    View All Applications
                  </Link>
                </div>
              </div>
            </div>

            <!-- Profile Summary -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
              <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Profile Summary</h3>
                <div class="mt-6 border-t border-gray-200">
                  <dl class="divide-y divide-gray-200">
                    <div class="py-4">
                      <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                      <dd class="mt-1 text-sm text-gray-900">{{ user.full_name }}</dd>
                    </div>
                    <div class="py-4">
                      <dt class="text-sm font-medium text-gray-500">Email</dt>
                      <dd class="mt-1 text-sm text-gray-900">{{ user.email }}</dd>
                    </div>
                    <div class="py-4">
                      <dt class="text-sm font-medium text-gray-500">Phone</dt>
                      <dd class="mt-1 text-sm text-gray-900">{{ user.phone }}</dd>
                    </div>
                  </dl>
                </div>
                <div class="mt-6">
                  <Link
                    href="/profile"
                    class="w-full flex justify-center items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
                  >
                    Edit Profile
                  </Link>
                </div>
              </div>
            </div>
          </div>

          <!-- Recommended Jobs -->
          <div class="mt-8 bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:px-6">
              <h3 class="text-lg font-medium leading-6 text-gray-900">Recommended Jobs</h3>
            </div>
            <div class="px-4 py-5 sm:p-6">
              <div v-if="recommendedJobs && recommendedJobs.length > 0" class="grid grid-cols-1 gap-4">
                <div v-for="job in recommendedJobs" :key="job.id" class="border rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                  <div class="flex justify-between items-start">
                    <div>
                      <h4 class="text-lg font-medium text-gray-900">{{ job.title }}</h4>
                      <p class="text-sm text-gray-500">{{ job.company }}</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                      {{ job.type }}
                    </span>
                  </div>
                  <div class="mt-2 text-sm text-gray-500">
                    <div class="flex items-center">
                      <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                      </svg>
                      {{ job.location }}
                    </div>
                    <div class="mt-1 flex items-center">
                      <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd" />
                      </svg>
                      ${{ job.salary_min }} - ${{ job.salary_max }}
                    </div>
                  </div>
                  <div class="mt-4 flex justify-end">
                    <Link
                      :href="`/jobs/${job.id}`"
                      class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm font-medium rounded text-indigo-700 bg-indigo-100 hover:bg-indigo-200"
                    >
                      View Details
                    </Link>
                  </div>
                </div>
              </div>
              <div v-else class="text-center py-4">
                <p class="text-sm text-gray-500">No recommended jobs available at the moment</p>
                <Link
                  href="/jobs"
                  class="mt-3 inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700"
                >
                  Browse All Jobs
                </Link>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { ref, watch, computed, onMounted, onUnmounted } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps({
  user: Object,
  recentApplications: {
    type: Array,
    default() {
      return [];
    }
  },
  recommendedJobs: {
    type: Array,
    default() {
      return [];
    }
  },
  filters: {
    type: Object,
    default() {
      return {
        search: ''
      };
    }
  }
});

const searchQuery = ref(props.filters.search || '');
const showSuggestions = ref(false);
const searchContainer = ref(null);

const commonSearchTerms = [
  'work from home',
  'urgent hiring',
  'office staff',
  'part time',
  'non voice work from home',
  'work from home no experience',
  'part time work from home',
  'fresh graduate',
  'encoder',
  'direct hiring'
];

const handleClickOutside = (event) => {
  if (searchContainer.value && !searchContainer.value.contains(event.target)) {
    showSuggestions.value = false;
  }
};

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
});

const filteredJobs = computed(() => {
  if (!searchQuery.value) return props.recommendedJobs;
  
  const query = searchQuery.value.toLowerCase();
  return props.recommendedJobs.filter(job => 
    job.title.toLowerCase().includes(query) ||
    job.company.toLowerCase().includes(query) ||
    job.location.toLowerCase().includes(query) ||
    job.type.toLowerCase().includes(query)
  );
});

const debouncedSearch = debounce(() => {
  router.get('/dashboard', { search: searchQuery.value }, {
    preserveState: true,
    preserveScroll: true,
    only: ['recommendedJobs', 'filters']
  });
}, 300);

watch(searchQuery, (value) => {
  debouncedSearch();
});

const selectSuggestion = (suggestion) => {
  searchQuery.value = suggestion;
  debouncedSearch();
  showSuggestions.value = false;
};

const goToJob = (jobId) => {
  router.visit(`/jobs/${jobId}`);
};

const searchJobs = () => {
  if (searchQuery.value.trim()) {
    router.visit('/jobs', {
      data: { search: searchQuery.value }
    });
  } else {
    router.visit('/jobs');
  }
  showSuggestions.value = false;
};

const logout = () => {
  router.post('/logout');
};
</script>
