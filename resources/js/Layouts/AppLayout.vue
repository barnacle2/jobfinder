<template>
  <div class="min-h-screen bg-gray-100">
    <nav class="bg-white border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex">
            <div class="flex-shrink-0 flex items-center">
              <Link :href="route('dashboard')" class="text-2xl font-bold text-indigo-600">JobFinder</Link>
            </div>
            <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
              <!-- Navigation Links -->
              <template v-if="$page.props.auth.user.type === 'company'">
                <Link
                  :href="route('company.dashboard')"
                  :class="[
                    route().current('company.dashboard')
                      ? 'border-indigo-500 text-gray-900'
                      : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium'
                  ]"
                >
                  Dashboard
                </Link>
                <Link
                  :href="route('company.jobs.create')"
                  :class="[
                    route().current('company.jobs.create')
                      ? 'border-indigo-500 text-gray-900'
                      : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium'
                  ]"
                >
                  Post Job
                </Link>
                <Link
                  :href="route('company.jobs.index')"
                  :class="[
                    route().current('company.jobs.index')
                      ? 'border-indigo-500 text-gray-900'
                      : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium'
                  ]"
                >
                  Manage Jobs
                </Link>
                <Link
                  :href="route('company.applications.index')"
                  :class="[
                    route().current('company.applications.index')
                      ? 'border-indigo-500 text-gray-900'
                      : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700',
                    'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium'
                  ]"
                >
                  Applications
                </Link>
              </template>
            </div>
          </div>
          <div class="hidden sm:ml-6 sm:flex sm:items-center">
            <div class="ml-3 relative">
              <div class="flex items-center">
                <span class="text-gray-700 text-sm mr-4">{{ $page.props.auth.user.name }}</span>
                <Link
                  :href="route('logout')"
                  method="post"
                  as="button"
                  class="text-gray-500 hover:text-gray-700"
                >
                  Logout
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </nav>

    <slot></slot>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>
