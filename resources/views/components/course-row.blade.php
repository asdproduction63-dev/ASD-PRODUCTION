@props(['course', 'heading' => 'h3', 'describe' => false])
{{-- Satu baris kelas (DESIGN.md bagian 6: baris daftar). $course dari MockCourses::present(); slot = tautan tindakan. --}}
<article {{ $attributes->class(['border-b border-asd-line-strong py-4']) }}>
    <div class="flex flex-wrap items-center gap-x-6 gap-y-1">
        <div class="min-w-0 flex-[2_1_260px]">
            <{{ $heading }} class="font-sans text-xl leading-[1.3] font-semibold tracking-normal text-asd-ink">{{ $course['title'] }}</{{ $heading }}>
            <p class="pt-0.5 text-base text-asd-muted">{{ $course['level'] }} · {{ $course['schedule_note'] }}@if ($describe) · {{ $course['session_duration_minutes'] }} menit @endif</p>
            @if ($describe)
                <p class="max-w-[36em] pt-1.5 text-[17px] leading-[1.55]">{{ $course['description'] }}</p>
            @endif
        </div>
        <x-course-price :price="$course['price']" :ask="$course['ask']" class="flex-[1_1_260px]" />
        <div class="flex flex-wrap items-center gap-x-6">{{ $slot }}</div>
    </div>
</article>
