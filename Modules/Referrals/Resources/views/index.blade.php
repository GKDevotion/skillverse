@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Invite friends</h1>
    <div class="card mb-4"><div class="card-body">
        <p>Share your referral code with friends. Rewards are granted only after the referral meets the platform's qualification rules.</p>
        <label class="form-label">Your referral code</label>
        <div class="input-group">
            <input id="referralCode" class="form-control" readonly value="{{ $code->code }}">
            <button class="btn btn-outline-primary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('referralCode').value)">Copy</button>
        </div>
    </div></div>
    <h2 class="h5">Referral activity</h2>
    <div class="table-responsive"><table class="table">
        <thead><tr><th>Joined</th><th>Status</th><th>Reward points</th></tr></thead>
        <tbody>
        @forelse($referrals as $referral)
            <tr><td>{{ $referral->created_at->format('d M Y') }}</td><td>{{ ucfirst($referral->status) }}</td><td>{{ $referral->reward_points }}</td></tr>
        @empty <tr><td colspan="3">No referrals yet.</td></tr> @endforelse
        </tbody>
    </table></div>
    {{ $referrals->links() }}
</div>
@endsection
