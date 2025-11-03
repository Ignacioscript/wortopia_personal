<x-layout>
    <x-slot:title>Jobs Page</x-slot:title>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">



        {{--        RAW PHP--}}
        {{--        <?php foreach ($jobs as $job) :--}}
        {{--            echo "<li>$job</li>"; ?>--}}
        {{--        <?php endforeach; ?>--}}

        {{--        BLADE--}}

        @forelse($jobs as $job)
            <x-job-card :job="$job"/>
        @empty
            <li>No Jobs Available</li>
        @endforelse
    </div>

</x-layout>

