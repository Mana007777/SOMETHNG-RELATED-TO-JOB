<x-layout>

  <x-slot:heading>Job</x-slot:heading>

  <h2 class="font-bold text-lg">{{ $job['title'] }}</h2>

  <p>
    <strong>Salary:</strong> {{ $job['Salary'] }}
  </p>

  @can('edit', $job)
    <p class="mt-6">
      <a 
        href="/jobs/{{ $job->id }}/edit" 
        class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white 
               border border-gray-300 rounded-md shadow-sm transition duration-150 ease-in-out 
               hover:text-gray-500 hover:bg-gray-50 focus:outline-none focus:ring focus:ring-gray-300 
               dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700 
               dark:focus:border-blue-700 dark:active:bg-gray-700 dark:active:text-gray-300"
      >
        Edit Job
      </a>
    </p>
  @endcan

</x-layout>
