<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-sm">
      <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center">
          <Link href="/" class="text-2xl font-bold text-indigo-600">JobFinder</Link>
        </div>
        
        <div class="flex items-center space-x-4">
          <Link v-if="canLogin" 
                :href="route('login')" 
                class="text-gray-600 hover:text-gray-900">
            Sign In
          </Link>
          <Link v-if="canRegister" 
                :href="route('register')" 
                class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
            Register
          </Link>
        </div>
      </nav>
    </header>

    <!-- Hero Section -->
    <section class="bg-indigo-700 text-white py-20">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Find Your Dream IT Job Today</h1>
        <p class="text-xl mb-8">Connect with top tech companies and discover exciting opportunities</p>
        <div class="max-w-3xl mx-auto">
          <div class="flex gap-4 bg-white rounded-lg p-2">
            <input type="text" placeholder="Search jobs..." class="flex-1 px-4 py-2 rounded-md text-gray-900">
            <button class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
              Search
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Companies Section -->
    <section class="py-16 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Top Companies Hiring Now</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <div v-for="company in featuredCompanies" 
               :key="company.id" 
               class="bg-white rounded-lg shadow p-6 flex flex-col items-center">
            <img :src="company.logo" :alt="company.name" class="w-20 h-20 object-contain mb-4">
            <h3 class="text-lg font-semibold text-gray-900">{{ company.name }}</h3>
            <p class="text-sm text-gray-500">{{ company.openPositions }} open positions</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Jobs Section -->
    <section class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-8">Featured Jobs</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div v-for="job in featuredJobs" 
               :key="job.id" 
               class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ job.title }}</h3>
            <p class="text-gray-600 mb-4">{{ job.company }}</p>
            <div class="flex items-center text-sm text-gray-500 mb-4">
              <span class="mr-4"> {{ job.location }}</span>
              <span> {{ job.salary }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-sm bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full">
                {{ job.type }}
              </span>
              <button class="text-indigo-600 hover:text-indigo-800">
                Apply Now →
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <div>
            <h3 class="text-lg font-semibold mb-4">JobFinder</h3>
            <p class="text-gray-400">Connecting talent with opportunities in the tech industry.</p>
          </div>
          <div>
            <h4 class="text-lg font-semibold mb-4">For Job Seekers</h4>
            <ul class="space-y-2 text-gray-400">
              <li><a href="#" class="hover:text-white">Browse Jobs</a></li>
              <li><a href="#" class="hover:text-white">Create Resume</a></li>
              <li><a href="#" class="hover:text-white">Job Alerts</a></li>
            </ul>
          </div>
          <div>
            <h4 class="text-lg font-semibold mb-4">For Employers</h4>
            <ul class="space-y-2 text-gray-400">
              <li><a href="#" class="hover:text-white">Post a Job</a></li>
              <li><a href="#" class="hover:text-white">Browse Resumes</a></li>
              <li><a href="#" class="hover:text-white">Recruiting Solutions</a></li>
            </ul>
          </div>
          <div>
            <h4 class="text-lg font-semibold mb-4">Contact</h4>
            <ul class="space-y-2 text-gray-400">
              <li>support@jobfinder.com</li>
              <li>1-800-JOBS</li>
            </ul>
          </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
          <p>&copy; 2025 JobFinder. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
  canLogin: Boolean,
  canRegister: Boolean,
  featuredCompanies: {
    type: Array,
    default: () => ([
      { id: 1, name: 'Tech Corp', logo: '/company-logos/1.png', openPositions: 5 },
      { id: 2, name: 'Digital Solutions', logo: '/company-logos/2.png', openPositions: 3 },
      { id: 3, name: 'Innovation Labs', logo: '/company-logos/3.png', openPositions: 7 },
      { id: 4, name: 'Future Systems', logo: '/company-logos/4.png', openPositions: 4 },
    ])
  },
  featuredJobs: {
    type: Array,
    default: () => ([
      { id: 1, title: 'Senior Software Engineer', company: 'Tech Corp', location: 'Remote', salary: '$120k - $150k', type: 'Full-time' },
      { id: 2, title: 'Product Designer', company: 'Digital Solutions', location: 'New York', salary: '$90k - $120k', type: 'Full-time' },
      { id: 3, title: 'DevOps Engineer', company: 'Innovation Labs', location: 'San Francisco', salary: '$130k - $160k', type: 'Full-time' },
      { id: 4, title: 'Frontend Developer', company: 'Future Systems', location: 'Remote', salary: '$80k - $100k', type: 'Contract' },
      { id: 5, title: 'Backend Developer', company: 'Tech Corp', location: 'Boston', salary: '$100k - $130k', type: 'Full-time' },
      { id: 6, title: 'UI/UX Designer', company: 'Digital Solutions', location: 'Remote', salary: '$85k - $110k', type: 'Full-time' },
    ])
  }
});
</script>
