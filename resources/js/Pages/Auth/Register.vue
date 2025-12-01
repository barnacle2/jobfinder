<template>
  <div class="min-h-screen bg-gray-100 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
      <h2 class="text-center text-3xl font-extrabold text-gray-900">Create your account</h2>
      <div class="mt-4 flex justify-center space-x-4">
        <button 
          @click="userType = 'company'"
          :class="[
            'px-4 py-2 rounded-md',
            userType === 'company' 
              ? 'bg-indigo-600 text-white' 
              : 'bg-white text-gray-700 border border-gray-300'
          ]"
        >
          Company
        </button>
        <button 
          @click="userType = 'applicant'"
          :class="[
            'px-4 py-2 rounded-md',
            userType === 'applicant' 
              ? 'bg-indigo-600 text-white' 
              : 'bg-white text-gray-700 border border-gray-300'
          ]"
        >
          Job Seeker
        </button>
      </div>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
      <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
        <form class="space-y-6" @submit.prevent="submit">
          <!-- Common Fields -->
          <div>
            <label for="email" class="block text-sm font-medium text-gray-700">
              Email address
            </label>
            <div class="mt-1">
              <input 
                id="email" 
                v-model="form.email" 
                type="email" 
                required 
                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              >
            </div>
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-gray-700">
              Password
            </label>
            <div class="mt-1">
              <input 
                id="password" 
                v-model="form.password" 
                type="password" 
                required 
                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              >
            </div>
          </div>

          <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
              Confirm Password
            </label>
            <div class="mt-1">
              <input 
                id="password_confirmation" 
                v-model="form.password_confirmation" 
                type="password" 
                required 
                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
              >
            </div>
          </div>

          <!-- Company-specific fields -->
          <template v-if="userType === 'company'">
            <div>
              <label for="company_name" class="block text-sm font-medium text-gray-700">
                Company Name
              </label>
              <div class="mt-1">
                <input 
                  id="company_name" 
                  v-model="form.company_name" 
                  type="text" 
                  required 
                  class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                >
              </div>
            </div>

            <div>
              <label for="industry" class="block text-sm font-medium text-gray-700">
                Industry
              </label>
              <div class="mt-1">
                <select 
                  id="industry" 
                  v-model="form.industry" 
                  required 
                  class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                >
                  <option value="">Select Industry</option>
                  <option value="technology">Technology</option>
                  <option value="finance">Finance</option>
                  <option value="healthcare">Healthcare</option>
                  <option value="education">Education</option>
                  <option value="other">Other</option>
                </select>
              </div>
            </div>
          </template>

          <!-- Job Seeker-specific fields -->
          <template v-if="userType === 'applicant'">
            <div>
              <label for="full_name" class="block text-sm font-medium text-gray-700">
                Full Name
              </label>
              <div class="mt-1">
                <input 
                  id="full_name" 
                  v-model="form.full_name" 
                  type="text" 
                  required 
                  class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                >
              </div>
            </div>

            <div>
              <label for="phone" class="block text-sm font-medium text-gray-700">
                Phone Number
              </label>
              <div class="mt-1">
                <input 
                  id="phone" 
                  v-model="form.phone" 
                  type="tel" 
                  required 
                  class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                >
              </div>
            </div>
          </template>

          <div>
            <button 
              type="submit" 
              class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
              :disabled="processing"
            >
              Create Account
            </button>
          </div>
        </form>

        <div class="mt-6 text-center">
          <p class="text-sm text-gray-600">
            Already have an account?
            <Link 
              :href="route('login')" 
              class="font-medium text-indigo-600 hover:text-indigo-500"
            >
              Sign in
            </Link>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const userType = ref('company');
const processing = ref(false);

const form = useForm({
  email: '',
  password: '',
  password_confirmation: '',
  type: userType.value,
  // Company fields
  company_name: '',
  industry: '',
  // Applicant fields
  full_name: '',
  phone: '',
});

// Reset form when user type changes
watch(userType, (newType) => {
  form.reset();
  form.type = newType;
  if (newType === 'company') {
    form.full_name = '';
    form.phone = '';
  } else {
    form.company_name = '';
    form.industry = '';
  }
});

const submit = () => {
  if (processing.value) return;
  
  processing.value = true;
  form.post(route('register'), {
    preserveScroll: true,
    onSuccess: () => {
      processing.value = false;
      window.location.href = route('dashboard');
    },
    onError: () => {
      processing.value = false;
    },
  });
};
</script>
