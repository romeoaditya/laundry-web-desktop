<x-filament-widgets::widget>
    <x-filament::section>
        <div style="margin: 24px 0; gap: 16px;">
            <!-- Header dengan Heroicon -->
            <div style="margin-bottom: 24px; display: flex; align-items: center; gap: 8px;">
                <x-filament::icon icon="heroicon-o-clipboard-document-list" style="color: #1f2937; width: 24px; height: 24px;" />
                <h2 style="font-size: 1.5rem; font-weight: bold; color: #1f2937; margin: 0;">
                    Generate Laporan
                </h2>
            </div>

            <p style="font-size: 0.875rem; color: #4b5563; margin-bottom: 24px;">
                Pilih jenis laporan dan parameter yang diinginkan
            </p>

            <form wire:submit="generateLaporan">
                {{ $this->form }}

                <div style="margin-top: 24px;">
                    <x-filament::button type="submit" size="lg" icon="heroicon-o-document-chart-bar">
                        Generate Laporan
                    </x-filament::button>
                </div>
            </form>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
