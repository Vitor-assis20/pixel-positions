@php
    $jobs = App\Models\Job::with(['employer', 'tags'])->get();
    $tags = App\Models\Tag::all();
@endphp

<x-layout>
    <div class="space-y-10">
        <section class="text-center">
            <h1 class="font-bold text-4xl pt-6">Lets find you next job</h1>

            <form action="" class="mt-6">
                <input type ='text' placeholder="Your next job..." class="rounded-xl bg-white/5 border-white/10 w-full max-w-xl px-5 py-4">
            </form>
        </section>
        <section class="pt-10">
            <x-section-heading>Featured Jobs</x-section-heading>
            <div class="grid lg:grid-cols-3 gap-8 mt-6">
                @foreach($jobs->take(3) as $job)
                    <x-job-card :job="$job"></x-job-card>
                @endforeach
            </div>
        </section>
        <section>
            <x-section-heading>Tags</x-section-heading>
            <div class="mt-3 space-x-1">
                @foreach ($tags as $tag)
                    <x-tag :tag="$tag"/>
                @endforeach

            </div>
        </section>    
        
        <section>
            <x-section-heading>Recent Jobs</x-section-heading>
            <div class="space-y-6">
                @foreach ($tags as $tag)
                    <x-tag :tag="$tag"/>
                @endforeach
            </div>
        </section>
    </div>
</x-layout>