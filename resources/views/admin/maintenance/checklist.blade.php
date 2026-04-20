@extends('default.layouts.page')

@section('sidebar')
    <x-sidebars.admin-sidebar></x-sidebars.admin-sidebar>
@endsection

@section('title', 'メンテナンスページ')
@section('content-title', 'メンテナンス（チェックリスト）')

@section('content')
    <div class="flex justify-center">
        <div class="my-12 space-y-6 w-5/6 xl:w-3/4 max-w-5xl">

            <div @class([
                'border-2',
                'rounded-lg',
                'p-8',
                'flex',
                'justify-between',
                'items-center',
                'border-gray-300' => $nozzleReplace['status'] === 'ok',
                'border-amber-400' => $nozzleReplace['status'] === 'near',
                'border-red-400' => $nozzleReplace['status'] === 'over',
                'bg-amber-50' => $nozzleReplace['status'] === 'near',
                'bg-red-50' => $nozzleReplace['status'] === 'over',
            ])>
                <div>
                    @if ($nozzleReplace['status'] === 'over')
                        <div class="text-red-500 mb-1">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>交換時期を超過しています</span>
                        </div>
                    @elseif ($nozzleReplace['status'] === 'near')
                        <div class="text-amber-500 mb-1">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>交換時期が近づいています</span>
                        </div>
                    @endif

                    <h2 class="text-lg">
                        ノズル累計使用時間
                    </h2>

                    <p class="text-gray-500 text-sm">
                        ※ 前回交換時からの使用時間
                    </p>
                </div>

                <div class="text-xl">
                    {{ $nozzleReplace['hours'] }} / 1000 時間
                </div>

                <form action="{{ route('admin.maintenance.checklist.store', ['resource' => 'nozzle-replace']) }}"
                    class="js-recode-confirm" method="POST">
                    @csrf
                    <button type="submit" class="exe-btn px-8">交換実施</button>
                </form>
            </div>

            <div @class([
                'p-8',
                'border-2',
                'rounded-lg',
                'border-gray-300' => $regularCheck['status'] === 'ok',
                'border-amber-400' => $regularCheck['status'] === 'near',
                'border-red-400' => $regularCheck['status'] === 'over',
                'bg-amber-50' => $regularCheck['status'] === 'near',
                'bg-red-50' => $regularCheck['status'] === 'over',
            ])>
                @if ($regularCheck['status'] === 'over')
                    <div class="text-red-500 mb-1">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>点検時期を過ぎています</span>
                    </div>
                @elseif ($regularCheck['status'] === 'near')
                    <div class="text-amber-500 mb-1">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>点検時期が近づいています</span>
                    </div>
                @endif

                <div class="flex items-center mb-4">
                    <h2 class="text-lg">1ヶ月定期点検</h2>

                    <span class="text-gray-600">
                        @if ($regularCheck['isInitUse'] && is_null($regularCheck['checkDate']))
                            （まだ一度も使用されていません）
                        @elseif ($regularCheck['isInitUse'])
                            （初回使用日は、{{ $regularCheck['checkDate']->format('Y年m月d日') }}）
                        @else
                            （前回実施日は、{{ $regularCheck['checkDate']->format('Y年m月d日') }}）
                        @endif
                    </span>
                </div>

                <div class="text-gray-700 space-y-2 mb-4">
                    <p>点検項目</p>
                    <p>・送りねじ部と支柱のグリス塗り</p>
                    <p>・センサーの水平垂直校正</p>
                </div>

                <div class="text-right">
                    <form action="{{ route('admin.maintenance.checklist.store', ['resource' => 'regular-check']) }}" method="POST"
                        class="js-recode-confirm">
                        @csrf
                        <button type="submit" class="exe-btn px-8">点検実施</button>
                    </form>
                </div>
            </div>

            <div class="flex justify-between items-center border-2 border-gray-300 rounded p-8">
                <p>その他の点検・交換記録の登録はこちら</p>
                <a href="{{ route('admin.maintenance.create') }}" class="exe-btn px-8">点検・交換記録</a>
            </div>

        </div>
    </div>
@endsection
