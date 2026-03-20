@extends('default.layouts.page')
@section('title', '予約履歴')
@section('content-title', '予約履歴')

@section('content')
    <div class="flex flex-wrap justify-center items-center h-full">
        @if (count($reservations) > 0)
            <table class="text-center">
                <tr>
                    <th class="w-32 py-4">承認ステータス</th>
                    <th class="w-36 py-4">利用開始日時</th>
                    <th class="w-36 py-4">利用終了日時</th>
                    <th class="w-48 py-4">タイトル</th>
                    <th class="w-48 py-4">操作</th>
                </tr>

                @foreach ($reservations as $reservation)
                    <tr>
                        @switch($reservation->status)
                            @case('pending')
                                <td class="my-1 flex justify-center">
                                    <p class="w-3/4 py-0.5 flex items-center justify-center gap-1 rounded bg-amber-400 text-white">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                        <span>対応待</span>
                                    </p>
                                </td>
                            @break

                            @case('approved')
                                <td class="my-1 flex justify-center">
                                    <p class="w-3/4 py-0.5 flex items-center justify-center gap-1 rounded bg-sky-400 text-white">
                                        <i class="fa-regular fa-circle-check"></i>
                                        <span>承認済</span>
                                    </p>
                                </td>
                            @break

                            @case('rejected')
                                <td class="my-1 flex justify-center">
                                    <p class="w-3/4 py-0.5 flex items-center justify-center gap-1 rounded bg-red-400 text-white">
                                        <i class="fa-solid fa-circle-exclamation"></i>
                                        <span>非承認</span>
                                    </p>
                                </td>
                            @break
                        @endswitch
                        <td class="py-1.5">{{ substr($reservation->start, 0, -3) }}</td>
                        <td class="py-1.5">{{ substr($reservation->end, 0, -3) }}</td>
                        <td class="py-1.5 pl-5 flex justify-start">{{ $reservation->title }}</td>
                        @if ($reservation->start > now())
                            <td>
                                <a href="{{ route('reservation.edit', ['reservation' => $reservation->id]) }}"
                                    class="bg-gray-300 rounded px-3">変更</a>
                                <form action="{{ route('reservation.destroy', ['reservation' => $reservation->id])}}" method="POST" class="inline js-cancel-confirm">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class=" bg-gray-300 rounded px-3 cursor-pointer">取消</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endforeach

                @for ($i = count($reservations); $i < 10; $i++)
                    <tr>
                        <td class="my-1">
                            <p class="py-0.5">&nbsp;</p>
                        </td>
                        <td class="py-1.5">&nbsp;</td>
                        <td class="py-1.5">&nbsp;</td>
                        <td class="py-1.5">&nbsp;</td>
                    </tr>
                @endfor
            </table>

            <div class="mb-8">
                {{ $reservations->links() }}
            </div>
        @else
            <p class="text-xl text-gray-600">現在、予約は存在していません</p>
        @endif
    </div>
@endsection
