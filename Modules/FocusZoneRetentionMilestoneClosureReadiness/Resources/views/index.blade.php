@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>Retention Milestone Closure Readiness</h2>
<p class="text-muted">Read-only planning view. It does not provide compliance certification or automatic closure approval.</p>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>Milestone</th><th>Status</th><th>Open blockers</th><th>Checklist</th><th>Handover</th><th>Signal</th></tr></thead><tbody>
@forelse($milestones as $m)
@php
$b=$blockers->get($m->id,collect()); $open=$b->whereNotIn('status',['resolved','accepted'])->count();
$c=$checklists->get($m->id,collect()); $ct=$c->count(); $cc=$c->where('is_complete',1)->count();
$h=$handovers->get($m->id,collect()); $ack=$h->where('handover_status','acknowledged')->count();
$ready=$open===0 && ($ct===0 || $ct===$cc) && ($h->isEmpty() || $ack>0);
@endphp
<tr><td>{{ $m->milestone_title ?? ('Milestone '.$m->id) }}</td><td>{{ $m->status ?? '—' }}</td><td>{{ $open }}</td><td>{{ $ct ? $cc.'/'.$ct : 'No checklist' }}</td><td>{{ $h->isEmpty()?'No handover':$ack.' acknowledged' }}</td><td><span class="badge text-bg-{{ $ready?'success':'warning' }}">{{ $ready?'Review ready':'Needs attention' }}</span></td></tr>
@empty<tr><td colspan="6">No milestones found. Ensure the milestone module is installed.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
