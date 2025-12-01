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
                class="border-indigo-500 text-gray-900 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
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
        </div>
      </div>
    </nav>

    <div class="py-10">
      <main>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
          <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
              <!-- Job Header -->
              <div class="border-b border-gray-200 pb-5">
                <h1 class="text-3xl font-bold text-gray-900">{{ job.title }}</h1>
                <div class="mt-2 flex items-center text-sm text-gray-500">
                  <span>{{ job.company.name }}</span>
                  <span class="mx-2">•</span>
                  <span>{{ job.location }}</span>
                  <span class="mx-2">•</span>
                  <span>Posted {{ job.created_at }}</span>
                </div>
              </div>

              <!-- Job Details -->
              <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div class="col-span-2">
                  <h2 class="text-lg font-medium text-gray-900">Job Description</h2>
                  <p class="mt-2 text-sm text-gray-500 whitespace-pre-line">{{ job.description }}</p>
                </div>

                <div>
                  <h2 class="text-lg font-medium text-gray-900">Job Type</h2>
                  <p class="mt-2 text-sm text-gray-500">{{ job.type }}</p>
                </div>

                <div>
                  <h2 class="text-lg font-medium text-gray-900">Experience Level</h2>
                  <p class="mt-2 text-sm text-gray-500">{{ job.experience_level }}</p>
                </div>

                <div>
                  <h2 class="text-lg font-medium text-gray-900">Salary Range</h2>
                  <p class="mt-2 text-sm text-gray-500">${{ job.salary_min }} - ${{ job.salary_max }}</p>
                </div>

                <div>
                  <h2 class="text-lg font-medium text-gray-900">Required Skills</h2>
                  <div class="mt-2 flex flex-wrap gap-2">
                    <span
                      v-for="skill in job.required_skills"
                      :key="skill"
                      class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
                    >
                      {{ skill }}
                    </span>
                  </div>
                </div>

                <div class="col-span-2">
                  <h2 class="text-lg font-medium text-gray-900">Requirements</h2>
                  <div class="mt-2 prose prose-sm text-gray-500">
                    <ul class="list-disc pl-5 space-y-2">
                      <li>{{ job.experience_level.charAt(0).toUpperCase() + job.experience_level.slice(1) }} level position</li>
                      <li>Strong proficiency in required skills listed above</li>
                      <li>Excellent communication and teamwork abilities</li>
                      <li>Ability to work {{ job.type.toLowerCase() }}</li>
                      <li>Location: {{ job.location }}</li>
                    </ul>
                  </div>
                </div>

                <div class="col-span-2">
                  <h2 class="text-lg font-medium text-gray-900">Required Documents</h2>
                  <ul class="mt-2 list-disc list-inside text-sm text-gray-500">
                    <li v-for="document in job.required_documents" :key="document">{{ document }}</li>
                  </ul>
                </div>

                <div class="col-span-2">
                  <h2 class="text-lg font-medium text-gray-900">About the Company</h2>
                  <p class="mt-2 text-sm text-gray-500">{{ job.company.description }}</p>
                </div>
              </div>

              <!-- Apply Button -->
              <div class="mt-8">
                <div v-if="!showApplicationForm" class="flex justify-end">
                  <button
                    @click="showApplicationForm = true"
                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                  >
                    Apply for this Position
                  </button>
                </div>

                <!-- Application Form -->
                <div v-else class="mt-6 bg-gray-50 p-6 rounded-lg">
                  <h3 class="text-lg font-medium text-gray-900 mb-4">Submit Your Application</h3>
                  <form @submit.prevent="submitApplication" class="space-y-6">
                    <!-- Cover Letter -->
                    <div>
                      <label for="cover_letter" class="block text-sm font-medium text-gray-700">Cover Letter</label>
                      <div class="mt-1">
                        <textarea
                          id="cover_letter"
                          v-model="form.cover_letter"
                          rows="4"
                          class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md"
                          placeholder="Tell us why you're a great fit for this position..."
                        ></textarea>
                        <p v-if="form.errors.cover_letter" class="mt-1 text-sm text-red-600">{{ form.errors.cover_letter }}</p>
                      </div>
                    </div>

                    <!-- Document Upload -->
                    <div>
                      <label class="block text-sm font-medium text-gray-700">Required Documents</label>
                      <div class="mt-2 space-y-2">
                        <ul v-if="job.required_documents?.length > 0" class="text-sm text-gray-600 mb-4">
                          <li v-for="doc in job.required_documents" :key="doc" class="flex items-center">
                            <svg class="h-4 w-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ doc }}
                          </li>
                        </ul>
                        <div class="mt-1">
                          <input
                            type="file"
                            @change="handleFileUpload"
                            multiple
                            accept=".pdf,.doc,.docx"
                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                          />
                        </div>
                        <p class="text-sm text-gray-500">Upload your documents (PDF, DOC, DOCX, max 20MB each)</p>
                        
                        <!-- Upload Error Message -->
                        <p v-if="uploadError" class="text-sm text-red-600">{{ uploadError }}</p>
                        
                        <!-- Selected Files List -->
                        <div v-if="selectedFiles.length > 0" class="mt-4">
                          <h4 class="text-sm font-medium text-gray-700">Selected Files:</h4>
                          <ul class="mt-2 divide-y divide-gray-200">
                            <li v-for="(file, index) in selectedFiles" :key="index" class="py-2 flex justify-between items-center">
                              <div class="flex items-center">
                                <svg class="h-5 w-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                <div>
                                  <p class="text-sm text-gray-900">{{ file.name }}</p>
                                  <p class="text-xs text-gray-500">{{ (file.size / 1024 / 1024).toFixed(2) }} MB</p>
                                </div>
                              </div>
                              <button 
                                @click.prevent="removeFile(index)" 
                                type="button"
                                class="text-red-600 hover:text-red-800 text-sm font-medium focus:outline-none"
                              >
                                Remove
                              </button>
                            </li>
                          </ul>
                        </div>
                      </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-3">
                      <button
                        type="button"
                        @click="cancelApplication"
                        class="inline-flex items-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                      >
                        Cancel
                      </button>
                      <button
                        type="submit"
                        :disabled="isSubmitting || !hasRequiredDocuments"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
                      >
                        <svg v-if="isSubmitting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        {{ isSubmitting ? 'Submitting...' : 'Submit Application' }}
                      </button>
                    </div>
                  </form>
                </div>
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
import { router, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
  job: {
    type: Object,
    required: true
  },
  errors: Object,
  flash: Object
});

const showApplicationForm = ref(false);
const selectedFiles = ref([]);
const isSubmitting = ref(false);
const uploadError = ref('');

const form = useForm({
  cover_letter: '',
  documents: []
});

const hasRequiredDocuments = computed(() => {
  if (!props.job.required_documents || props.job.required_documents.length === 0) {
    return selectedFiles.value.length > 0;
  }
  return selectedFiles.value.length >= props.job.required_documents.length;
});

const submitApplication = async () => {
  if (!hasRequiredDocuments.value) {
    uploadError.value = 'Please upload all required documents.';
    return;
  }

  if (form.cover_letter.length < 50) {
    form.errors.cover_letter = 'Please write a cover letter of at least 50 characters.';
    return;
  }

  isSubmitting.value = true;
  uploadError.value = '';

  try {
    // Create FormData object
    const formData = new FormData();
    formData.append('cover_letter', form.cover_letter);
    
    // Calculate total size
    let totalSize = 0;
    selectedFiles.value.forEach(file => {
      totalSize += file.size;
    });

    // Check total size
    if (totalSize > 40 * 1024 * 1024) { // 40MB max total
      uploadError.value = 'Total file size must not exceed 40MB.';
      isSubmitting.value = false;
      return;
    }

    // Append files
    selectedFiles.value.forEach((file, index) => {
      console.log(`Appending file ${index}:`, file.name, file.size, file.type);
      formData.append(`documents[]`, file);
    });

    console.log('FormData contents:');
    for (let [key, value] of formData.entries()) {
      if (value instanceof File) {
        console.log(key, value.name, value.size, value.type);
      } else {
        console.log(key, value);
      }
    }

    // Submit the form
    const response = await router.post(`/jobs/${props.job.id}/apply`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
        'Accept': 'application/json',
      },
      forceFormData: true,
      onBefore: () => {
        console.log('Starting submission...');
        isSubmitting.value = true;
        return true;
      },
      onSuccess: () => {
        console.log('Submission successful');
        isSubmitting.value = false;
        showApplicationForm.value = false;
        form.reset();
        selectedFiles.value = [];
      },
      onError: (errors) => {
        console.error('Submission errors:', errors);
        isSubmitting.value = false;
        if (errors.documents) {
          uploadError.value = Array.isArray(errors.documents) 
            ? errors.documents[0] 
            : errors.documents;
        } else if (errors.message) {
          uploadError.value = errors.message;
        } else {
          uploadError.value = 'An error occurred while submitting your application. Please try again.';
        }
      },
      onFinish: () => {
        console.log('Submission finished');
        isSubmitting.value = false;
      },
      preserveScroll: true,
      preserveState: true
    });

    console.log('Response:', response);
  } catch (error) {
    console.error('Error submitting application:', error);
    isSubmitting.value = false;
    uploadError.value = 'Failed to submit application. Please try again.';
  }
};

const removeFile = (index) => {
  console.log('Removing file at index:', index);
  selectedFiles.value.splice(index, 1);
};

const handleFileUpload = (event) => {
  const files = Array.from(event.target.files);
  console.log('Files selected:', files.map(f => ({ name: f.name, size: f.size, type: f.type })));
  
  // Validate file types
  const validTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
  const invalidFiles = files.filter(file => !validTypes.includes(file.type));

  if (invalidFiles.length > 0) {
    uploadError.value = 'Please only upload PDF or Word documents.';
    event.target.value = '';
    return;
  }

  // Calculate total size including existing files
  let totalSize = selectedFiles.value.reduce((sum, file) => sum + file.size, 0);
  const newFilesSize = files.reduce((sum, file) => sum + file.size, 0);
  totalSize += newFilesSize;

  // Check total size (40MB limit)
  if (totalSize > 40 * 1024 * 1024) {
    uploadError.value = 'Total size of all files must not exceed 40MB.';
    event.target.value = '';
    return;
  }

  // Validate individual file sizes (20MB limit per file)
  const oversizedFiles = files.filter(file => file.size > 20 * 1024 * 1024);
  if (oversizedFiles.length > 0) {
    uploadError.value = 'Each file must be less than 20MB in size.';
    event.target.value = '';
    return;
  }

  console.log('Files validated successfully');
  selectedFiles.value = [...selectedFiles.value, ...files];
  uploadError.value = '';
};

const cancelApplication = () => {
  showApplicationForm.value = false;
  form.reset();
  selectedFiles.value = [];
  uploadError.value = '';
};
</script>
