<x-layout>
    <div class="space-y-10">
        <section class="text-center pt-6">
            <h1 class="font-bold text-4xl">Let's Find Your Next Job</h1>

            {{-- <form action="" method="post" class="mt-6">
                <input type="text" name="" placeholder="Web Developer..." id=""
                    class="rounded-xl text-md px-5 py-3 border border-white/10 bg-white/5 w-full max-w-xl">
            </form> --}}

            <x-forms.form action="/search">
                <x-forms.input :label="false" name="q" placeholder="Web Developer..." class="rounded-xl text-md px-5 py-3 border border-white/10 bg-white/5 w-full max-w-xl"></x-forms.input>

            </x-forms.form>
        </section>
        <section class="pt-10">
            <x-section-heading class="mb-6">Featured Jobs</x-section-heading>

            <div class="grid lg:grid-cols-3 gap-8">
                @foreach ($featuredJobs as $job)
                    <x-job-card :job="$job" />
                @endforeach
            </div>
        </section>

        <section>
            <x-section-heading class="mb-6">Tags</x-section-heading>

            <div class="space-x-1">
                @foreach ($tags as $tag)
                    <x-tag size="large" :tag="$tag" />
                @endforeach
            </div>
        </section>

        <section>
            <x-section-heading class="mb-6">Recent Jobs</x-section-heading>

            <div class="space-y-6">
                @foreach ($jobs as $job)
                    <x-job-card-wide :job="$job" />
                @endforeach
            </div>
        </section>
    </div>
</x-layout>
