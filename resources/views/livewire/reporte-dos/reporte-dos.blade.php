<div>
    <div class="bg-white rounded ml-2 mr-2 mt-4 mb-6 shadow flex space-x-4 justify-center items-center">

        <div class="flex space-x-4 mb-2">
            <div>
                <div class="flex items-center">
                    <x-wire.icon name="calendar" class="w-5 h-5 mb-1" solid />
                    <label class="font-bold dark:text-white">Desde Fecha:</label>
                </div>
                <x-wire.datetime-picker without-time placeholder="dd/mm/aaaa"
                    wire:model.live="filters.fromDate" />
            </div>
            <div>
                <div class="flex items-center">
                    <x-wire.icon name="calendar" class="w-5 h-5 mb-1" solid />
                    <label class="font-bold dark:text-white">Hasta Fecha:</label>
                </div>
                <x-wire.datetime-picker without-time placeholder="dd/mm/aaaa"
                    wire:model.live="filters.toDate" />
            </div>

            <div class="mt-6 ml-2">
                <x-wire.button green icon="download" label="Generar Reporte" wire:click="generateReport" />
                {{-- <x-wire.button outline teal wire:click="generateReport" sky label="Generar Reporte" icon="download" /> --}}
            </div>
        </div>
    </div>

    <div class="flex justify-center items-center ml-2 mb-6 mt-4">
        <h2 class="text-2xl font-semibold text-gray-800">ATENCIÓN DE ENFERMEDADES CON MEDICINA TRADICIONAL ANCESTRAL
            BOLIVIANA</h2>

    </div>

    {{-- table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 overflow-x-auto table-fixed">
            <thead class="bg-gray-100 ">
                <tr>
                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">N°</th>
                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">FECHA DE CONSULTA</th>
                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">NOMBRE Y APELLIDOS</th>
                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">COMUNIDAD y/o LUGAR DE ORIGEN
                    </th>
                    {{-- <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-200">CONSULTA</th> --}}
                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">CONSULTA</th>
                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">SEXO</th>
                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">EDAD</th>
                    <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400">REFERENCIA/RETORNO</th>
                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">ENFERMEDAD</th>
                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">TRATAMIENTO</th>
                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">OBSERVACIONES</th>

                <tr>
                    <th class="py-0.5 px-1 text-xs border border-gray-400">REFERENCIA</th>
                    <th class="py-0.5 px-1 text-xs border border-gray-400">RETORNO </th>

                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">

                @php
                    $counter = 1;
                @endphp

                @foreach ($paciente as $pacient)
                    <tr>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $counter++ }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                <ul class="list-disc pl-5">
                                    @foreach ($pacient->consultas as $consulta)
                                        <li>{{ $consulta->created_at->format('d/m/Y') }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->nombre }}
                                {{ $pacient->ap_paterno }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->procedencia }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->consultas->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->genero == 1 ? 'Hombre' : 'Mujer' }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $this->calcularEdad($pacient->nacimiento) }}años
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->consultas->where('ref_cont', 1)->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->consultas->where('ref_cont', 0)->whereNotNull('ref_cont')->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                <ul class="list-disc pl-5">
                                    @foreach ($pacient->consultas as $consulta)
                                        @if ($consulta->enfermedades->isNotEmpty())
                                            @foreach ($consulta->enfermedades as $enfermedad)
                                                <li>{{ $enfermedad->nombre }}</li>
                                            @endforeach
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                <ul class="list-disc pl-5">
                                    @foreach ($pacient->consultas as $consulta)
                                        <li>{{ $consulta->tratamiento }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </td>
                        
                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                <ul class="list-disc pl-5">
                                    @foreach ($pacient->consultas as $consulta)
                                        <li>{{ $consulta->observacion }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </td>


                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{-- end table --}}
    {{-- paginacion --}}
    <div class="mb-4 ml-2 mr-2">
        {{ $paciente->links() }}
    </div>
</div>
