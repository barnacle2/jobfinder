<template>
  <AppLayout>
    <!-- Header Section -->
    <section class="py-12">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Post a New Job</h1>
        
        <!-- Job Form -->
        <div class="bg-white shadow rounded-lg">
          <form @submit.prevent="submit" class="space-y-8 divide-y divide-gray-200 p-8">
            <div class="space-y-6">
              <!-- Basic Information -->
              <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">Basic Information</h3>
                <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                  <div class="sm:col-span-4">
                    <label for="title" class="block text-sm font-medium text-gray-700">Job Title</label>
                    <div class="mt-1">
                      <input
                        type="text"
                        id="title"
                        v-model="form.title"
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        required
                      >
                    </div>
                    <p v-if="form.errors.title" class="mt-2 text-sm text-red-600">{{ form.errors.title }}</p>
                  </div>

                  <div class="sm:col-span-6">
                    <label for="description" class="block text-sm font-medium text-gray-700">Job Description</label>
                    <div class="mt-1">
                      <textarea
                        id="description"
                        v-model="form.description"
                        rows="4"
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        required
                      ></textarea>
                    </div>
                    <p v-if="form.errors.description" class="mt-2 text-sm text-red-600">{{ form.errors.description }}</p>
                  </div>
                </div>
              </div>

              <!-- Job Details -->
              <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">Job Details</h3>
                <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                  <div class="sm:col-span-3">
                    <label for="location" class="block text-sm font-medium text-gray-700">Location</label>
                    <div class="mt-1">
                      <input
                        type="text"
                        id="location"
                        v-model="form.location"
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        required
                      >
                    </div>
                    <p v-if="form.errors.location" class="mt-2 text-sm text-red-600">{{ form.errors.location }}</p>
                  </div>

                  <div class="sm:col-span-3">
                    <label for="type" class="block text-sm font-medium text-gray-700">Job Type</label>
                    <div class="mt-1">
                      <select
                        id="type"
                        v-model="form.type"
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        required
                      >
                        <option value="">Select Type</option>
                        <option value="full-time">Full Time</option>
                        <option value="part-time">Part Time</option>
                        <option value="contract">Contract</option>
                        <option value="internship">Internship</option>
                      </select>
                    </div>
                    <p v-if="form.errors.type" class="mt-2 text-sm text-red-600">{{ form.errors.type }}</p>
                  </div>

                  <div class="sm:col-span-3">
                    <label for="experience_level" class="block text-sm font-medium text-gray-700">Experience Level</label>
                    <div class="mt-1">
                      <select
                        id="experience_level"
                        v-model="form.experience_level"
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        required
                      >
                        <option value="">Select Level</option>
                        <option value="entry">Entry Level</option>
                        <option value="mid">Mid Level</option>
                        <option value="senior">Senior Level</option>
                        <option value="lead">Lead Level</option>
                      </select>
                    </div>
                    <p v-if="form.errors.experience_level" class="mt-2 text-sm text-red-600">{{ form.errors.experience_level }}</p>
                  </div>
                </div>
              </div>

              <!-- Salary Range -->
              <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">Salary Range</h3>
                <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                  <div class="sm:col-span-3">
                    <label for="salary_min" class="block text-sm font-medium text-gray-700">Minimum Salary</label>
                    <div class="mt-1">
                      <input
                        type="number"
                        id="salary_min"
                        v-model="form.salary_min"
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                      >
                    </div>
                    <p v-if="form.errors.salary_min" class="mt-2 text-sm text-red-600">{{ form.errors.salary_min }}</p>
                  </div>

                  <div class="sm:col-span-3">
                    <label for="salary_max" class="block text-sm font-medium text-gray-700">Maximum Salary</label>
                    <div class="mt-1">
                      <input
                        type="number"
                        id="salary_max"
                        v-model="form.salary_max"
                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                      >
                    </div>
                    <p v-if="form.errors.salary_max" class="mt-2 text-sm text-red-600">{{ form.errors.salary_max }}</p>
                  </div>
                </div>
              </div>

              <!-- Required Skills -->
              <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">Required Skills</h3>
                <div class="mt-6">
                  <div class="flex space-x-2">
                    <input
                      type="text"
                      v-model="newSkill"
                      @keyup.enter.prevent="addSkill"
                      placeholder="Add a required skill"
                      class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                    <button
                      type="button"
                      @click="addSkill"
                      class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    >
                      Add
                    </button>
                  </div>
                  <div class="mt-4 flex flex-wrap gap-2">
                    <div
                      v-for="(skill, index) in form.required_skills"
                      :key="index"
                      class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800"
                    >
                      {{ skill }}
                      <button
                        type="button"
                        @click="removeSkill(index)"
                        class="ml-2 inline-flex items-center p-0.5 rounded-full text-indigo-600 hover:text-indigo-800 focus:outline-none"
                      >
                        <span class="sr-only">Remove skill</span>
                        ×
                      </button>
                    </div>
                  </div>
                  <p v-if="form.errors.required_skills" class="mt-2 text-sm text-red-600">{{ form.errors.required_skills }}</p>
                </div>
              </div>

              <!-- Required Documents -->
              <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">Required Documents</h3>
                <div class="mt-6">
                  <div class="flex space-x-2">
                    <input
                      type="text"
                      v-model="newDocument"
                      @keyup.enter.prevent="addDocument"
                      placeholder="Add a required document"
                      class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                    >
                    <button
                      type="button"
                      @click="addDocument"
                      class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    >
                      Add
                    </button>
                  </div>
                  <div class="mt-4 flex flex-wrap gap-2">
                    <div
                      v-for="(doc, index) in form.required_documents"
                      :key="index"
                      class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800"
                    >
                      {{ doc }}
                      <button
                        type="button"
                        @click="removeDocument(index)"
                        class="ml-2 inline-flex items-center p-0.5 rounded-full text-green-600 hover:text-green-800 focus:outline-none"
                      >
                        <span class="sr-only">Remove document</span>
                        ×
                      </button>
                    </div>
                  </div>
                  <p v-if="form.errors.required_documents" class="mt-2 text-sm text-red-600">{{ form.errors.required_documents }}</p>
                </div>
              </div>
            </div>

            <div class="pt-8">
              <div class="flex justify-end">
                <Link
                  :href="route('company.jobs.index')"
                  class="mr-3 inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                  Cancel
                </Link>
                <button
                  type="submit"
                  :disabled="processing"
                  class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                >
                  <span v-if="processing">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Posting...
                  </span>
                  <span v-else>Post Job</span>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </section>
  </AppLayout>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';

const newSkill = ref('');
const newDocument = ref('');
const processing = ref(false);

const form = useForm({
  title: '',
  description: '',
  location: '',
  type: '',
  experience_level: '',
  salary_min: '',
  salary_max: '',
  required_skills: [],
  required_documents: [],
});

const addSkill = () => {
  if (newSkill.value.trim()) {
    form.required_skills.push(newSkill.value.trim());
    newSkill.value = '';
  }
};

const removeSkill = (index) => {
  form.required_skills.splice(index, 1);
};

const addDocument = () => {
  if (newDocument.value.trim()) {
    form.required_documents.push(newDocument.value.trim());
    newDocument.value = '';
  }
};

const removeDocument = (index) => {
  form.required_documents.splice(index, 1);
};

const submit = () => {
  if (processing.value) return;
  
  processing.value = true;
  form.post(route('company.jobs.store'), {
    onSuccess: () => {
      processing.value = false;
      window.location.href = route('company.jobs.index');
    },
    onError: () => {
      processing.value = false;
    }
  });
};
</script>
