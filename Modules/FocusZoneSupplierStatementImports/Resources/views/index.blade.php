@extends('layouts.app')
@section('content')
<div class="container py-4"><h1 class="h4">Import Supplier Statement CSV</h1><p class="text-muted">Upload a CSV containing statement rows. Imports are added as unmatched entries; this does not overwrite existing rows.</p>
@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<div class="card"><div class="card-body"><form method="POST" enctype="multipart/form-data" action="{{ route('focus-zone-supplier-statements.import.store') }}">@csrf
<label class="form-label">CSV file (maximum 5 MB)</label><input type="file" name="statement_file" accept=".csv,.txt,text/csv" class="form-control mb-3" required><button class="btn btn-primary">Import CSV</button></form></div></div>
<div class="card mt-3"><div class="card-header">Required CSV header and sample</div><div class="card-body"><code>statement_date,supplier_name,reference_number,entry_type,debit_amount,credit_amount,currency,description</code><p class="small text-muted mt-2 mb-0">Example: 2026-12-25,ABC Supplies,INV-100,invoice,1250.00,0,INR,December invoice</p></div></div></div>
@endsection
