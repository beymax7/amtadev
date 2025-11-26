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
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400"></th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400"></th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400"></th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400"></th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400"></th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400"></th>

            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">PREVENCIÓN</th>
            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">OBSERVACIÓN</th>
            {{-- <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-200">OBSERVACIONES</th> --}}
            {{-- <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400"></th>
            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400"></th> --}}
        <tr>


            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400">CONTROL PRENATAL</th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400">PARTO EN ESTABLECIMIENTO</th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400">PARTO EN DOMICILIO</th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400">DESPUES DEL PARTO</th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400">MUERTE</th>
            <th class="py-2 px-4 border border-gray-200"></th>
            <th class="py-2 px-4 border border-gray-200"></th>
            <th class="py-2 px-4 border border-gray-200"></th>
            <th class="py-2 px-4 border border-gray-200"></th>
            <th class="py-2 px-4 border border-gray-200"></th>
            <th class="py-2 px-4 border border-gray-200"></th>
            <th class="py-2 px-4 border border-gray-200"></th>
            <th class="py-2 px-4 border border-gray-200"></th>
            <th class="py-2 px-4 border border-gray-200"></th>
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

        @foreach ($usuarios as $pacient)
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
                                {{ $prenatal->created_at->format('d/m/Y') }} <br>
                            </span>
                        @endforeach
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
                {{-- suma de  id de prenatals --}}
                <td class="px-6 py-4 border border-gray-400">
                    <div class="text-sm text-gray-900">
                        {{ $pacient->prenatals->count() }}
                    </div>
                </td>

                <td class="px-6 py-4 border border-gray-400">
                    <div class="text-sm text-gray-900">
                        {{ $calcularEdad($pacient->nacimiento) }} años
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

                <td class="px-6 py-4 border border-gray-400">
                    <div class="text-sm text-gray-900">
                        @foreach ($pacient->prenatals as $prenatal)
                            {{ $prenatal->observaciones }} <br>
                        @endforeach
                    </div>
                </td>
                
            </tr>
        @endforeach
    </tbody>
</table>
