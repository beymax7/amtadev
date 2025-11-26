<x-admin-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="ml-2 mb-2 flex-col space-y-2">

                    <div class="flex justify-center items-center ml-2 mt-4">
                        <img src="{{ asset('img/excel.png') }}" alt="Imagen Administrador" class="w-8 h-7 mr-2">
                        <h2 class="text-2xl font-bold text-gray-800">GENERAR REPORTE</h2><br>
                    </div>
                    <div class="flex justify-center items-center">
                        <h2 class="text-2xl font-bold text-gray-800">SERVICIO DE PARTO</h2>
                    </div>
                    
                    <div class="flex justify-center items-center">
                        <x-nav-link href="{{ route('reporte.export') }}" :active="request()->routeIs('reporte.export')" wire:navigate>
                            <x-wire.badge md teal label="Servicio de Parto" right-icon="document-report" />
                        </x-nav-link>
                        
                        <x-nav-link href="{{ route('reporte.import') }}" :active="request()->routeIs('reporte.import')" wire:navigate>
                            
                            <x-wire.badge md cyan label="Servicio de Mediciana" right-icon="document-text" />
                        </x-nav-link>
                    </div>
                </div>

                @livewire('Reporte.reporte')

            </div>
        </div>
    </div>
</x-admin-layout>
