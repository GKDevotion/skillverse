<form method="GET" action="{{ route('focus-zone-supplier-statements.export') }}" class="d-flex flex-wrap gap-2 align-items-end">
 <div><label class="form-label small">From</label><input type="date" name="from" class="form-control form-control-sm" value="{{ request('from') }}"></div>
 <div><label class="form-label small">To</label><input type="date" name="to" class="form-control form-control-sm" value="{{ request('to') }}"></div>
 <div><label class="form-label small">Status</label><select name="match_status" class="form-select form-select-sm"><option value="">All statuses</option>@foreach(['unmatched','matched','review'] as $s)<option value="{{ $s }}" @selected(request('match_status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
 <div><label class="form-label small">Currency</label><input name="currency" maxlength="3" class="form-control form-control-sm" value="{{ request('currency') }}" placeholder="INR"></div>
 <button class="btn btn-sm btn-outline-primary">Export CSV</button>
</form>
