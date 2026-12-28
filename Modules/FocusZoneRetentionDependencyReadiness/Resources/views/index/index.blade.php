<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Dependency Readiness</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><main class="container py-4"><h1 class="h3 mb-3">Retention Dependency Readiness</h1>
<div class="row g-3 mb-4">@foreach(['total'=>'Active dependencies','ready'=>'Ready prerequisites','waiting'=>'Waiting prerequisites'] as $key=>$label)<div class="col-md-4"><div class="card"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="display-6">{{ $summary[$key] }}</div></div></div></div>@endforeach</div>
<div class="alert alert-info">Readiness is calculated from the prerequisite action status. This page does not change action or dependency records.</div>
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Action</th><th>Prerequisite</th><th>Prerequisite status</th><th>Readiness</th><th>Note</th></tr></thead><tbody>
@forelse($rows as $row)<tr><td>{{ $row->action_title }}</td><td>{{ $row->prerequisite_title }}</td><td>{{ ucfirst($row->prerequisite_status) }}</td><td><span class="badge text-bg-{{ $row->readiness==='ready'?'success':'warning' }}">{{ ucfirst($row->readiness) }}</span></td><td>{{ $row->note }}</td></tr>@empty<tr><td colspan="5" class="text-center text-muted">No active dependencies found.</td></tr>@endforelse
</tbody></table></div></div></main></body></html>
