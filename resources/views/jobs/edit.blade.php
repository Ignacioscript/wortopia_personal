<x-layout>
    <x-slot:title>
        Edit Job
    </x-slot:title>

    <div class="bg-white mx-auto p-8 rounded-lg shadow-md w-full md:max-w-3xl">
        <h2 class="text-4xl text-center font-bold mb-4">Edit: {{$job->title}}</h2>
        <form method="POST" action="{{route('jobs.update', $job->id)}}" enctype="multipart/form-data">
            @csrf
            @method("PUT")

            <!-- Job Info -->
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">Job Info</h2>

            <x-label-input input="title" placeholder="Software Engineer" type="text" :value="$job->title" > Job Title</x-label-input>

            <x-text-box-input
                input="description"
                placeholder="We are seeking a skilled and motivated Software Developer to join our growing development team..."
                :value="$job->description"
            >Job Description
            </x-text-box-input>

            <x-label-input
                input="salary"
                type="number"
                :value="$job->salary"
                placeholder="90000" >Annual Salary
            </x-label-input>


            <x-text-box-input
                input="requirements"
                placeholder="Bachelor's degree in Computer Science"
                :value="$job->requirements"
                rows="2" > Requirements
            </x-text-box-input>


            <x-text-box-input
                input="benefits"
                placeholder="Health insurance, 401k, paid time off"
                :value="$job->benefits"
                rows="2" > Benefits
            </x-text-box-input>



            <x-text-box-input
                input="tags"
                placeholder="development,coding,java,python"
                type="text"
                :value="$job->tags"
                rows="1" > Tags (comma-separated)
            </x-text-box-input>


            <x-select-input subtitle="Job Type" input="job_type" :active="true">
                <x-option-value input="Full-Time" old_value="job_type">Full-Time</x-option-value>
                <x-option-value input="Part-Time" old_value="job_type">Part-Time</x-option-value>
                <x-option-value input="Contract" old_value="job_type">Contract</x-option-value>
                <x-option-value input="Temporary" old_value="job_type">Temporary</x-option-value>
                <x-option-value input="Internship" old_value="job_type">Internship</x-option-value>
                <x-option-value input="Volunteer" old_value="job_type">Volunteer</x-option-value>
                <x-option-value input="On-Call" old_value="job_type">On-Call</x-option-value>
            </x-select-input>


            <x-select-input subtitle="Remote" input="remote">
                <x-option-value :input="false" old_value="remote">No</x-option-value>
                <x-option-value :input="true" old_value="remote">Yes</x-option-value>
            </x-select-input>

            <x-label-input input="address" placeholder="123 Main St" :value="$job->address">Address</x-label-input>
            <x-label-input input="city" placeholder="Albany" :value="$job->city">City</x-label-input>
            <x-label-input input="state" placeholder="NY" :value="$job->state">State</x-label-input>
            <x-label-input input="zipcode" placeholder="12201" :value="$job->zipcode">Zip Code</x-label-input>

            <!-- Company Info -->
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">Company Info</h2>
            <x-label-input input="company_name" placeholder="Company name" :value="$job->company_name">Company Name</x-label-input>
            <x-text-box-input input="company_description" placeholder="Company Description" :value="$job->company_description" rows="2">Company Description</x-text-box-input>
            <x-label-input input="company_website" placeholder="Enter website" type="url" :value="$job->company_website">Company Website</x-label-input>
            <x-label-input input="contact_phone" placeholder="Enter phone" :value="$job->contact_phone">Contact Phone</x-label-input>
            <x-label-input input="contact_email" placeholder="Email where you want to receive applications" :value="$job->contact_email">Contact Email</x-label-input>
            <x-label-input input="company_logo" type="file">Company Logo</x-label-input>


            <button
                type="submit"
                class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 my-3 rounded focus:outline-none"
            >
                Update
            </button>
        </form>
    </div>
</x-layout>
