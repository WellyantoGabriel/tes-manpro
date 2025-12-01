@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Feedback dan Keluhan</h1>
    <div id="admin_feedback" class="admin-content">
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">Feedback & Keluhan Masuk</h3>
                <div class="space-y-4 flex flex-col gap-1">

                    @foreach ($feedbacks as $feedback)
                    <a href="{{ route('admin.feedbackDetail', ['feedback' => $feedback]) }}">
                        <div class="border rounded-lg p-4 bg-gray-50" >
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $feedback->subject }}</p>
                                    <p class="text-sm text-gray-500">{{ $feedback->user->name }}</p>
                                    <p class="text-sm text-gray-500"> {{ $feedback->created_at }}</p>
                                    @if ( $feedback->category == 'generic')
                                        <p class="text-sm text-gray-500 font-bold"> FEEDBACK UMUM</p>
                                    @elseif ( $feedback->category == 'service')
                                        <p class="text-sm text-gray-500 font-bold"> KELUHAN PELAYANAN</p>
                                    @elseif ( $feedback->category == 'complaint')
                                        <p class="text-sm text-gray-500 font-bold"> KOMPLAIN</p>
                                    @elseif ( $feedback->category == 'product issue')
                                        <p class="text-sm text-gray-500 font-bold"> MASALAH PRODUK</p>
                                    @elseif ( $feedback->category == 'sugestion')
                                        <p class="text-sm text-gray-500 font-bold"> SARAN</p>
                                    @endif
                                </div>
                                @if ($feedback->status == "baru")
                                    <span class="text-xs font-semibold px-2 py-1 rounded-full bg-blue-100 text-blue-800">{{ Str::upper($feedback->status)  }}</span>
                                @elseif ($feedback->status == "sedang diproses")
                                    <span class="text-xs font-semibold px-2 py-1 rounded-full bg-yellow-100 text-yellow-800">{{ Str::upper($feedback->status) }}</span>
                                @elseif ($feedback->status == "batal")
                                    <span class="text-xs font-semibold px-2 py-1 rounded-full bg-red-100 text-red-800">{{ Str::upper($feedback->status) }}</span>
                                @elseif ($feedback->status == "selesai")
                                    <span class="text-xs font-semibold px-2 py-1 rounded-full bg-green-100 text-green-800">{{ Str::upper($feedback->status) }}</span>
                                @endif
                            </div>
                            <p class="mt-2 text-gray-600 text-sm">"{{ $feedback->details }}"</p>
                            <div class="mt-3 text-right">
                                @if ($feedback->status == "baru")
                                    <form action="{{ route('updateProcessed') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="id" id="id" value="{{ $feedback->id }}">
                                        <button type="submit" class="text-sm bg-blue-500 text-white px-3 py-1 rounded-md hover:bg-blue-600">Tandai Diproses</button>
                                    </form>

                                @elseif ($feedback->status == "sedang diproses")
                                    <form action="{{ route('updateDone') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="id" id="id" value="{{ $feedback->id }}">
                                        <button type="submit" class="text-sm bg-green-500 text-white px-3 py-1 rounded-md hover:bg-green-600">Tandai Selesai</button>
                                    </form>


                                @elseif ($feedback->status == "batal")
                                    <span class="text-sm font-semibold text-red-600">Feedback Dibatalkan</span>


                                @elseif ($feedback->status == "selesai")
                                    <span class="text-sm font-semibold text-green-600">Feedback Selesai</span>

                                @endif
                            </div>
                        </div>
                    </a>


                    @endforeach

                    <div class="mt-6 mb-6">
                        {{ $feedbacks->links() }}
                    </div>
            </div>
        </div>
    </div>

@endsection
