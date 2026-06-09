@csrf
<div class="row g-3">
    <div class="col-12 col-md-4"><x-form.input name="number" label="Nomor Tagihan" :value="$invoice->number ?? 'INV-'.now()->format('Ymd-His')" required /></div>
    <div class="col-12 col-md-4"><x-form.select name="student_id" label="Siswa" :options="$students" :value="$invoice->student_id ?? null" required /></div>
    <div class="col-12 col-md-4"><x-form.select name="program_id" label="Program" :options="$programs" :value="$invoice->program_id ?? null" /></div>
    <div class="col-12 col-md-8"><x-form.input name="title" label="Judul Tagihan" :value="$invoice->title ?? null" placeholder="SPP Juli / Biaya Program" required /></div>
    <div class="col-12 col-md-4"><x-form.input name="amount" label="Nominal" type="number" min="1" :value="$invoice->amount ?? null" required /></div>
    <div class="col-12 col-md-4"><x-form.input name="issued_date" label="Tanggal Terbit" type="date" :value="isset($invoice) && $invoice->issued_date ? $invoice->issued_date->format('Y-m-d') : now()->toDateString()" required /></div>
    <div class="col-12 col-md-4"><x-form.input name="due_date" label="Jatuh Tempo" type="date" :value="isset($invoice) && $invoice->due_date ? $invoice->due_date->format('Y-m-d') : null" /></div>
    <div class="col-12 col-md-4"><x-form.select name="status" label="Status" :options="$statuses" :value="$invoice->status ?? 'unpaid'" required /></div>
    <div class="col-12"><x-form.textarea name="description" label="Keterangan" :value="$invoice->description ?? null" rows="3" /></div>
</div>
<div class="d-flex flex-wrap gap-2 mt-4"><button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i> Simpan</button><a class="btn btn-light" href="{{ route('billing.invoices.index') }}"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
