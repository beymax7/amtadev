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
        <h2 class="text-2xl font-semibold text-gray-800">ATENCIÓN DE LA EMBARAZADA CON MEDICINA TRADICIONAL ANCESTRAL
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
                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">EDAD</th>
                    <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400">CONTROL PRENATAL</th>
                    <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400">PARTO EN ESTABLECIMIENTO</th>
                    <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400">PARTO EN DOMICILIO</th>
                    <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400">DESPUES DEL PARTO</th>
                    <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400">MUERTE</th>
                    <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400"></th>

                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">PREVENCIÓN</th>
                    {{-- <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-200">OBSERVACIONES</th> --}}
                    {{-- <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400"></th>
                    <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400"></th> --}}
                <tr>


                    {{-- <th class="py-2 px-4 border border-gray-200"></th>
                    <th class="py-2 px-4 border border-gray-200"></th>
                    <th class="py-2 px-4 border border-gray-200"></th>
                    <th class="py-2 px-4 border border-gray-200"></th>
                    <th class="py-2 px-4 border border-gray-200"></th>
                    <th class="py-2 px-4 border border-gray-200"></th>
                    <th class="py-2 px-4 border border-gray-200"></th>
                    <th class="py-2 px-4 border border-gray-200"></th>
                    <th class="py-2 px-4 border border-gray-200"></th>
                    <th class="py-2 px-4 border border-gray-200"></th> --}}
                </tr>
                <tr>
                    {{-- <th class="py-0.5 px-1 text-xs border border-gray-200"></th>
                    <th class="py-0.5 px-1 text-xs border border-gray-200"></th> --}}

                    <th class="py-0.5 px-1 text-xs border border-gray-400">Establecimiento</th>
                    <th class="py-0.5 px-1 text-xs border border-gray-400">Domicilio</th>

                    <th class="py-0.5 px-1 text-xs border border-gray-400">Nacido Vivo</th>
                    <th class="py-0.5 px-1 text-xs border border-gray-400">Nacido Muerto</th>

                    <th class="py-0.5 px-1 text-xs border border-gray-400">Nacido Vivo</th>
                    <th class="py-0.5 px-1 text-xs border border-gray-400">Nacido Muerto</th>

                    <th class="py-0.5 px-1 text-xs border border-gray-400">CONTROL DEL RECIÉN NACIDO </th>
                    <th class="py-0.5 px-1 text-xs border border-gray-400">CONTROL DE LA MADRE </th>

                    <th class="py-0.5 px-1 text-xs border border-gray-400">MADRE (HASTA 42 DIAS)</th>
                    <th class="py-0.5 px-1 text-xs border border-gray-400">RECIÉN NACIDO (HASTA 28 DIAS)</th>

                    <th class="py-0.5 px-1 text-xs border border-gray-400">REFERENCIA</th>
                    <th class="py-0.5 px-1 text-xs border border-gray-400">RETORNO </th>

                    {{-- <th rowspan="3" class="py-2 px-4 border border-gray-200">EDAD</th> --}}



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
                                @foreach ($pacient->prenatals as $prenatal)
                                    <span class="block">
                                        {{ $prenatal->created_at->format('d/m/Y') }}
                                    </span>
                                @endforeach
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->nombre }}
                                {{ $pacient->ap_paterno }}
                                {{-- {{ $pacient->ap_materno }} --}}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->procedencia }}
                            </div>
                        </td>
                        {{-- suma de  id de prenatals --}}
                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $this->calcularEdad($pacient->nacimiento) }}años
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('control_prenatal', 1)->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('control_prenatal', 0)->whereNotNull('control_prenatal')->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('parto_establecimiento', 1)->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('parto_establecimiento', 0)->whereNotNull('parto_establecimiento')->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('parto_domicilio', 1)->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('parto_domicilio', 0)->whereNotNull('parto_domicilio')->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('control_nacido', 1)->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('control_madre', 1)->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('deceso_nacido', 1)->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('deceso_madre', 1)->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('ref_cont', 1)->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('ref_cont', 0)->whereNotNull('ref_cont')->count() }}
                            </div>
                        </td>

                        <td class="px-6 py-4 border border-gray-400">
                            <div class="text-sm text-gray-900">
                                {{ $pacient->prenatals->where('prevencion', 1)->count() }}
                            </div>
                        </td>

                        {{-- @foreach ($paciente as $user)
                            @foreach ($user->prenatals as $prenatal)
                                <li>

                                    Usuario IDDDD:
                                    {{ $prenatal->registradoPor->usuarios_id }} <br>
                                    {{ $prenatal->registradoPor->id }} <br>
                                    {{ $prenatal->registradoPor->nombre }}
                                    <br>
                                    <h1>ladkjf</h1>
                                    {{ $prenatal->usuario->nombre }}
                                    {{ $prenatal->usuario->id }}
                                    {{ $prenatal->usuario->ap_paterno }}
                                    {{ $prenatal->usuario->ap_materno }}
                                    {{ $prenatal->usuario->ci }}
                                    {{ $prenatal->usuario->profesion }}
                                </li>
                            @endforeach
                        @endforeach --}}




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
