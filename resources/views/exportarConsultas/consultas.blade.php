<table class="min-w-full divide-y divide-gray-200 overflow-x-auto table-fixed">
    <thead class="bg-gray-100 ">
        <tr>
            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">N°</th>
            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">FECHA DE CONSULTA</th>
            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">NOMBRE Y APELLIDOS</th>
            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">COMUNIDAD y/o LUGAR DE ORIGEN</th>
            {{-- <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-200">CONSULTA</th> --}}
            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">CONSULTA</th>
            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">SEXO</th>
            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">EDAD</th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400"></th>

            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">ENFERMEDADES</th>
            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">TRATAMIENTO</th>
            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400">OBSERVACIONES</th>
            {{-- <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-200">OBSERVACIONES</th> --}}
            {{-- <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400"></th>
            <th rowspan="3" class="py-0.5 px-1 text-xs border border-gray-400"></th> --}}
        <tr>


            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400">REFERENCIA/RETORNO</th>
            {{-- <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400"></th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400"></th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400"></th>
            <th colspan="2" class="py-0.5 px-1 text-xs border border-gray-400"></th>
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
            <th class="py-0.5 px-1 text-xs border border-gray-400">REFERENCIA</th>
            <th class="py-0.5 px-1 text-xs border border-gray-400">RETORNO</th>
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
                        {{ $calcularEdad($pacient->nacimiento) }} años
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
