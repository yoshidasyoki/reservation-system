@extends('default.layouts.page')

@section('sidebar')
    @include('default.parts.admin-sidebar')
@endsection

@section('content-title', 'メンテナンス（チェックリスト）')

@section('content')
    <div class="flex justify-center">
        <div class="my-12 space-y-6 w-5/6 xl:w-3/4">

            <div @class([
                'border-2',
                'rounded-lg',
                'p-8',
                'flex',
                'justify-between',
                'items-center',
                'bg-red-50' => $sumRunHours >= 1000,
                'border-red-400' => $sumRunHours >= 1000,
                'border-gray-300' => $sumRunHours < 1000,
            ])>
                <div>
                    @if ($sumRunHours >= 1000)
                        <div class="text-red-500 mb-1">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>交換時期を超過しています</span>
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
                    {{ $sumRunHours }} / 1000 時間
                </div>

                <form action="{{ route('admin.maintenance.checklist.store', ['resource' => 'nozzle-change']) }}" class="js-recode-confirm" method="POST">
                    @csrf
                    <button type="submit" class="exe-btn px-8">交換実施</button>
                </form>
            </div>

            <div @class([
                'border-2',
                'rounded-lg',
                'p-8',
                'border-red-400' => $maintenance['span'] > 30,
                'border-gray-300' => $maintenance['span'] <= 30,
                'bg-red-50' => $maintenance['span'] > 30,
            ])>
                @if ($maintenance['span'] > 30)
                    <div class="text-red-500 mb-1">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>点検時期を過ぎています</span>
                    </div>
                @endif

                <div class="flex items-center mb-4">
                    <h2 class="text-lg">1ヶ月定期点検</h2>

                    <span class="text-gray-600">
                        @if ($maintenance['isInitUse'])
                        （初回使用日は、{{ date('Y年m月d日', strtotime($maintenance['checkDate'])) }}）
                        @else
                        （前回実施日は、{{ date('Y年m月d日', strtotime($maintenance['checkDate'])) }}）
                        @endif
                    </span>
                </div>

                <div class="text-gray-700 space-y-2 mb-4">
                    <p>点検項目</p>
                    <p>・送りねじ部と支柱のグリス塗り</p>
                    <p>・センサーの水平垂直校正</p>
                </div>

                <div class="text-right">
                    <form action="{{ route('admin.maintenance.checklist.store', ['resource' => 'month-maintenance']) }}" class="js-recode-confirm" method="POST">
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
