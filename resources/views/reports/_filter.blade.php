<form class="row g-2 mb-3 no-print">
    <div class="col-auto"><input type="date" name="dari" value="{{ $dari }}" class="form-control"></div>
    <div class="col-auto"><input type="date" name="sampai" value="{{ $sampai }}" class="form-control"></div>
    <div class="col-auto"><button class="btn btn-outline-primary">Tampilkan</button>
        <button type="button" onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Cetak</button></div>
</form>
