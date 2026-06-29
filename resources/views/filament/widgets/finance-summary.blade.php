<x-filament-widgets::widget>
    <x-filament::card>
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2 style="font-size: 1.25rem; font-weight: bold;">Ringkasan Keuangan</h2>
            <div style="width: 200px;">
                {{ $this->form }}
            </div>
        </div>

        @php $data = $this->getData(); @endphp

        <div style="width: 100%; display: flex; justify-content: space-between; margin-top: 1rem; font-size: 1.7rem;">
            <strong style="color: green;">Rp {{ number_format($data['income'], 0, ',', '.') }}</strong>
            <strong style="color: red;">Rp {{ number_format($data['expense'], 0, ',', '.') }}</strong>
            <strong style="color: blue;">Rp {{ number_format($data['balance'], 0, ',', '.') }}</strong>
        </div>
    </x-filament::card>
</x-filament-widgets::widget>
