<form method="GET" action="{{ route('focus-zone.dispute-archive.export') }}" class="row g-2 align-items-end">
    <div class="col-md-3">
        <label class="form-label" for="archiveStatus">Archive state</label>
        <select class="form-select" name="status" id="archiveStatus">
            <option value="all">All</option><option value="archived">Currently archived</option><option value="restored">Restored</option>
        </select>
    </div>
    <div class="col-md-3"><label class="form-label">From</label><input class="form-control" type="date" name="from"></div>
    <div class="col-md-3"><label class="form-label">To</label><input class="form-control" type="date" name="to"></div>
    <div class="col-md-3"><button class="btn btn-outline-primary w-100">Export CSV</button></div>
</form>
