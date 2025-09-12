<x-layout>
    <div class="space-y-10">
        <section class="text-center pt-6">
            <h1 class="font-bold text-4xl">Let's Find Your Next Job</h1>

            <form action="" method="post" class="mt-6">
                <input type="text" name="" placeholder="Web Developer..." id="" class="rounded-xl text-md px-5 py-3 border border-white/10 bg-white/5 w-full max-w-xl">
            </form>
        </section>
        <section class="pt-10">
            <x-section-heading class="mb-6">Featured Jobs</x-section-heading>

            <div class="grid lg:grid-cols-3 gap-8">
                <x-job-card />
                <x-job-card />
                <x-job-card />
            </div>
        </section>

        <section>
            <x-section-heading class="mb-6">Tags</x-section-heading>

            <div class="space-x-1">
                <x-tag size="large">Wordpress</x-tag>
                <x-tag size="large">Wix</x-tag>
                <x-tag size="large">Full Stack</x-tag>
                <x-tag size="large">Back End</x-tag>
                <x-tag size="large">Project Manager</x-tag>
                <x-tag size="large">Graphics Designer</x-tag>
                <x-tag size="large">Go Lang</x-tag>
            </div>
        </section>

        <section>
            <x-section-heading class="mb-6">Recent Jobs</x-section-heading>

            <div class="space-y-6">
                <x-job-card-wide />
                <x-job-card-wide />
                <x-job-card-wide />
            </div>
        </section>
    </div>
</x-layout>
