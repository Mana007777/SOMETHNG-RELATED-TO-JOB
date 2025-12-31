<x-layout>

@props(['id'])

<x-slot name="heading">Jobs page</x-slot>

<div class="space-y-4">
@foreach ($jobs as $job)

   <a 
  href="/jobs/{{ $job['id'] }}" 
  class="group block px-4 py-6 border border-gray-200 rounded-lg transition duration-300 
         hover:bg-[#1e293b] hover:shadow-[0_0_12px_#FFD700] hover:text-white"
>
    <div class="text-sm text-gray-500 group-hover:text-white">
        <strong>Employer:</strong> {{ $job->employer->name }}
    </div>
    <div class="group-hover:text-white">
        <strong>{{ $job['title'] }}</strong>: pays {{ $job['Salary'] }} per year
    </div>
</a>


@endforeach

    <div>
        {{ $jobs->links() }}
    </div>
</div>

</x-layout>
