@props([
    'students' => [],
    'selectedStudents' => [],
    'emptyText' => 'Belum ada data siswa. Tambahkan siswa terlebih dahulu.',
])

@php
    $selectedStudents = collect($selectedStudents)->map(fn ($id) => (string) $id)->all();
    $pickerId = 'studentPicker'.str()->random(8);
@endphp

<div class="student-picker app-card-muted p-3 @error('student_ids') border border-danger @enderror" id="{{ $pickerId }}">
    <div class="input-group mb-3">
        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
        <input class="form-control border-start-0" type="search" placeholder="Cari nama siswa" data-student-search>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <span class="badge text-bg-primary" data-selected-count>0 dipilih</span>
        <button class="btn btn-sm btn-light" type="button" data-clear-selection><i class="bi bi-x-lg me-1"></i> Bersihkan</button>
    </div>

    <div class="student-picker-selected mb-3" data-selected-preview></div>

    <div class="student-picker-list">
        @forelse ($students as $studentId => $studentName)
            <label class="student-picker-option" data-student-option data-student-name="{{ str($studentName)->lower() }}">
                <input class="form-check-input" name="student_ids[]" type="checkbox" value="{{ $studentId }}" @checked(in_array((string) $studentId, $selectedStudents, true))>
                <span>{{ $studentName }}</span>
            </label>
        @empty
            <div class="text-secondary small">{{ $emptyText }}</div>
        @endforelse
        <div class="text-secondary small d-none" data-empty-search>Tidak ada siswa yang cocok.</div>
    </div>
</div>
<small class="text-secondary d-block mt-2">Siswa yang dipilih akan melihat sesi kelas ini di Presensi Saya.</small>
@error('student_ids')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
@error('student_ids.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('.student-picker').forEach((picker) => {
                    const search = picker.querySelector('[data-student-search]');
                    const options = [...picker.querySelectorAll('[data-student-option]')];
                    const emptySearch = picker.querySelector('[data-empty-search]');
                    const selectedCount = picker.querySelector('[data-selected-count]');
                    const selectedPreview = picker.querySelector('[data-selected-preview]');
                    const clearButton = picker.querySelector('[data-clear-selection]');

                    const refresh = () => {
                        const selected = options.filter((option) => option.querySelector('input').checked);
                        selectedCount.textContent = `${selected.length} dipilih`;
                        selectedPreview.innerHTML = '';

                        selected.slice(0, 8).forEach((option) => {
                            const chip = document.createElement('span');
                            chip.className = 'badge text-bg-light border me-1 mb-1';
                            chip.textContent = option.querySelector('span').textContent;
                            selectedPreview.appendChild(chip);
                        });

                        if (selected.length > 8) {
                            const more = document.createElement('span');
                            more.className = 'badge text-bg-light border mb-1';
                            more.textContent = `+${selected.length - 8} lainnya`;
                            selectedPreview.appendChild(more);
                        }

                        if (selected.length === 0) {
                            selectedPreview.innerHTML = '<small class="text-secondary">Belum ada siswa dipilih.</small>';
                        }
                    };

                    const filter = () => {
                        const keyword = search.value.trim().toLowerCase();
                        let visible = 0;

                        options.forEach((option) => {
                            const match = option.dataset.studentName.includes(keyword);
                            option.classList.toggle('d-none', !match);
                            visible += match ? 1 : 0;
                        });

                        emptySearch?.classList.toggle('d-none', visible > 0 || options.length === 0);
                    };

                    options.forEach((option) => option.querySelector('input').addEventListener('change', refresh));
                    search?.addEventListener('input', filter);
                    clearButton?.addEventListener('click', () => {
                        options.forEach((option) => {
                            option.querySelector('input').checked = false;
                        });
                        refresh();
                    });

                    refresh();
                    filter();
                });
            });
        </script>
    @endpush
@endonce
