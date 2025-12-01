@extends('layouts.admin')
@section('content')
<div class="flex flex-col gap-6">
    <div class=" bg-white rounded-2xl p-5">
        <h1 class="text-2xl font-bold">{{ $feedback->subject }}</h1>
        <h3 class="text-md font-bold">{{ $feedback->user->name }}</h3>
        <h3 class="text-sm font-bold mb-6">{{ $feedback->created_at }}</h3>
        <p>{{ $feedback->details }}</p>

        <div class="mt-6">
            @if ($feedback->status == "baru")
                <form action="{{ route('updateProcessed') }}" method="post">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ $feedback->id }}">
                    <button type="submit" class=" px-4 py-2 block font-medium text-sm bg-blue-500 text-white rounded-md hover:bg-blue-600">Tandai Diproses</button>
                </form>
            @elseif ($feedback->status == "sedang diproses")
                <form action="{{ route('updateDone') }}" method="post">
                    @csrf
                    <input type="hidden" name="id" id="id" value="{{ $feedback->id }}">
                    <button type="submit" class=" px-4 py-2 block text-sm font-medium bg-green-500 text-white rounded-md hover:bg-green-600">Tandai Selesai</button>
                </form>
            @elseif ($feedback->status == "batal")
                <span class="text-sm font-semibold text-red-600">Feedback Dibatalkan</span>
            @elseif ($feedback->status == "selesai")
                <span class="text-sm font-semibold text-green-600">Feedback Selesai</span>
            @endif
        </div>
    </div>
    @foreach ($replies as $reply)
        @if ($reply->user_id == 1)
        <div class= " bg-blue-100 rounded-2xl p-5">
            <h3 class="text-md font-bold">{{ $reply->user->name }}</h3>
            <h3 class="text-sm font-bold mb-6">{{ $reply->created_at }}</h3>
            <p>{{ $reply->reply_content }}</p>
        </div>
        @else
        <div class=" bg-white rounded-2xl p-5">
            <h3 class="text-md font-bold">{{ $reply->user->name }}</h3>
            <h3 class="text-sm font-bold mb-6">{{ $reply->created_at }}</h3>
            <p>{{ $reply->reply_content }}</p>
        </div>
        @endif
    @endforeach
</div>

@if ($feedback->status == 'baru' || $feedback->status == 'sedang diproses')
<form action="{{ route('admin.reply') }}" method="POST">
    @csrf
    <div class="mt-6">
        <label for="reply_content" class="block text-sm font-medium text-gray-700">Balas Feedback</label>
        <div class="mt-1">
            <textarea id="reply_content" name="reply_content" rows="4" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 mt-1 block w-full sm:text-sm border border-gray-300 rounded-md" placeholder="Tulis balasan Anda di sini..."></textarea>
        </div>
    </div>
    <input type="hidden" name="user_id" id="user_id" value="{{ Auth::user()->id }}"> <!-- Ganti dengan ID admin yang sedang login -->

    <input type="hidden" name="feedback_id" value="{{ $feedback->id }}">
    <div class="mt-4 flex justify-between min-w-max">
        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            Kirim Balasan
        </button>
    </div>
</form>
@endif
@endsection
