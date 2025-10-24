@props(['skill', 'level'])

<div class="skill-item mb-3">
    <div class="d-flex justify-content-between">
        <span>{{ $skill }}</span>
        <span>{{ $level }}%</span>
    </div>
    <div class="skill-bar">
        <div class="skill-level" style="width: {{ $level }}%"></div>
    </div>
</div>