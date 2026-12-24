<form method="POST" action="{{ route('privacy.withdraw-optional-consent') }}"
      onsubmit="return confirm('Withdraw optional analytics, advertising and personalization consent for your account?')">
    @csrf
    <button type="submit" class="btn btn-outline-danger btn-sm">
        Withdraw optional account consent
    </button>
</form>
