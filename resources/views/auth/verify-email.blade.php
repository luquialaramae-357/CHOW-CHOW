<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        Thanks for signing up! Please verify your email address by clicking the link we sent to your inbox.
    </div>

    @if (session('message'))
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ session('message') }}
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">
            Resend Verification Email
        </button>
    </form>
</x-guest-layout>
