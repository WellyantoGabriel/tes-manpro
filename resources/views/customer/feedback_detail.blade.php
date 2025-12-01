<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body class="m-6">
    <div class="flex flex-col gap-6">
        <div class=" bg-white rounded-2xl p-5 border-2 shadow">
            <h1 class="text-2xl font-bold">{{ $feedback->subject }}</h1>
            <h3 class="text-md font-bold">{{ $feedback->user->name }}</h3>
            <h3 class="text-sm font-bold mb-6">{{ $feedback->created_at }}</h3>
            <p>{{ $feedback->details }}</p>

            <div class="mt-6">
                @if ($feedback->status == "batal")
                    <span class="text-sm font-semibold text-red-600">Feedback Dibatalkan</span>
                @elseif ($feedback->status == "selesai")
                    <span class="text-sm font-semibold text-green-600">Feedback Selesai</span>
                @elseif ($feedback->status == "sedang dirposes")
                    <span class="text-sm font-semibold text-orange-600">Sedang Diproses</span>
                @elseif ($feedback->status == "baru")
                    <span class="text-sm font-semibold text-blue-600">Baru</span>
                @endif
            </div>
        </div>
    @foreach ($replies as $reply)
        @if ($reply->user_id == 1)
        <div class= " bg-blue-100 rounded-2xl p-5 shadow">
            <h3 class="text-md font-bold">{{ $reply->user->name }}</h3>
            <h3 class="text-sm font-bold mb-6">{{ $reply->created_at }}</h3>
            <p>{{ $reply->reply_content }}</p>
        </div>
        @else
        <div class=" bg-white rounded-2xl p-5 border-2 shadow">
            <h3 class="text-md font-bold">{{ $reply->user->name }}</h3>
            <h3 class="text-sm font-bold mb-6">{{ $reply->created_at }}</h3>
            <p>{{ $reply->reply_content }}</p>
        </div>
        @endif
    @endforeach
    </div>
</div>

@if ($feedback->status == 'baru' || $feedback->status == 'sedang diproses')
    <form action="{{ route('admin.reply') }}" method="POST" class="">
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


</body>
</html>
