<x-layout>
    <x-slot:title>
        Create Job
    </x-slot:title>

    <div class="bg-white mx-auto p-8 rounded-lg shadow-md w-full md:max-w-3xl">
        <h2 class="text-4xl text-center font-bold mb-4">Create New Job</h2>
        <form method="POST" action="/jobs" enctype="multipart/form-data">
            @csrf

            <!-- Job Info -->
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">Job Info</h2>

            <x-label-input input="title" placeholder="Software Engineer" type="text"> Job Title</x-label-input>

            <x-text-box-input
                input="description"
                placeholder="We are seeking a skilled and motivated Software Developer to join our growing development team..."
            >Job Description
            </x-text-box-input>

            <x-label-input
                input="salary"
                type="number"
                placeholder="90000" >Annual Salary
            </x-label-input>


            <x-text-box-input
                input="requirements"
                placeholder="Bachelor's degree in Computer Science"
                rows="2" > Requirements
            </x-text-box-input>


            <x-text-box-input
                input="benefits"
                placeholder="Health insurance, 401k, paid time off"
                rows="2" > Benefits
            </x-text-box-input>



            <x-text-box-input
                input="tags"
                placeholder="development,coding,java,python"
                type="text"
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

            <x-label-input input="address" placeholder="123 Main St">Address</x-label-input>
            <x-label-input input="city" placeholder="Albany">City</x-label-input>
            <x-label-input input="state" placeholder="NY">State</x-label-input>
            <x-label-input input="zipcode" placeholder="12201">Zip Code</x-label-input>

            <!-- Company Info -->
            <h2 class="text-2xl font-bold mb-6 text-center text-gray-500">Company Info</h2>
            <x-label-input input="company_name" placeholder="Company name">Company Name</x-label-input>
            <x-text-box-input input="company_description" placeholder="Company Description" rows="2">Company Description</x-text-box-input>
            <x-label-input input="company_website" placeholder="Enter website" type="url">Company Website</x-label-input>
            <x-label-input input="contact_phone" placeholder="Enter phone">Contact Phone</x-label-input>
            <x-label-input input="contact_email" placeholder="Email where you want to receive applications">Contact Email</x-label-input>
            <x-label-input input="company_logo" type="file">Company Logo</x-label-input>


            <button
                type="submit"
                class="w-full bg-green-500 hover:bg-green-600 text-white px-4 py-2 my-3 rounded focus:outline-none"
            >
                Save
            </button>
        </form>
    </div>
</x-layout>
