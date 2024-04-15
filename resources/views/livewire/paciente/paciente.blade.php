<div>
    {{-- boton para crear  y busqueda --}}
    <div class="px-6 py-4 flex items-center">
        <x-input class="w-1/4 mr-1" placeholder="Buscar" wire:model.live="search" />
        <x-wire.button outline sky label="Sky" wire:click="$set('openCrear', true)" info label="Paciente" icon="user-add"
            class="ml-2" />
        <x-wire.button outline sky label="Sky" wire:click="$set('openConsulta', true)" info label="Consulta "
            icon="clipboard-list" class="ml-2" />
        {{-- <x-wire.button outline sky label="Sky" wire:click="$set('openCrear', true)" info label="Historial Clínico"
            icon="clipboard" class="ml-2" /> --}}
        <x-wire.button outline negative label="Negative" wire:click="$set('openDeceso', true)" info label="Deceso"
            icon="user-remove" class="ml-2" />
        {{-- <x-wire.button wire:click="$set('openCrear', true)" info label="Añadir Paciente" icon="user-add" class="ml-2" /> --}}
    </div>

    {{-- table --}}
    @if ($pacientes->count())

        <table class="min-w-full divide-y divide-gray-200 overflow-x-auto table-fixed">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col"
                        class=" w-24 cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                        wire:click="order ('id')">
                        ID
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>
                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                        wire:click="order ('nombre')">
                        Nombre
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                        wire:click = "order ('ap_paterno')">
                        Paterno
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                        wire:click = "order ('ap_materno')">
                        Materno
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Estado
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>

                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>

                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($paciente10 as $paciente)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $paciente->id }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $paciente->nombre }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $paciente->ap_paterno }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $paciente->ap_materno }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                @if ($paciente->estado == 0)
                                    <x-wire.badge flat positive label="Activo" />
                                @else
                                    <x-wire.badge flat negative label="Inactivo" />
                                @endif

                            </div>
                        </td>

                        <td>
                            <x-wire.dropdown align="right" wire:key="paciente-{{ $paciente->id }}"
                                style="position: relative; z-index:50;">
                                <x-slot name="trigger">
                                    <x-wire.button outline sky label="Options" icon="chevron-down" />
                                </x-slot>

                                <x-wire.dropdown.item icon="pencil-alt" wire:click="edit( {{ $paciente->id }})"
                                    label="Editar" />
                                <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $paciente->id }})"
                                    label="Eliminar" />
                            </x-wire.dropdown>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="px-6 py-4">
            No existe ningun Registro
        </div>
    @endif
    {{-- end table --}}

    {{-- paginacion --}}
    <div class="mb-4">
        {{ $pacientes->links() }}
    </div>

    {{-- modal para crear usuario --}}
    <form wire:submit="save">
        {{-- modal --}}
        <x-wire.modal wire:model.defer="openCrear" max-width="3xl" blur="sm">
            <x-wire.card title="">
                <h1 class="text-3xl font-semibold text-gray-900 leading-tight text-center">DATOS PERSONALES DEL PACIENTE
                </h1>
                <div class="grid grid-cols-3 gap-4">
                    <x-wire.input icon="user" label="Nombres" placeholder="Ej. Abad" wire:model="nombre" required />
                    <x-wire.input icon="user" label="Apellido Paterno" placeholder="Ej. Flores"
                        wire:model="ap_paterno" required />
                    <x-wire.input icon="user" label="Apellido Materno" placeholder="Ej. Mamani"
                        wire:model="ap_materno" required />
                    <x-wire.input icon="identification" label="Carnet de Identidad" placeholder="Ej. 9858623"
                        wire:model="ci" required />
                    <x-wire.select icon="identification" label="Expedido" placeholder="selecione" :options="['LP', 'CB', 'SC', 'BN', 'PD', 'OR', 'PT', 'CH', 'TJ']"
                        wire:model="complemento" required />
                    <x-wire.datetime-picker icon="cake" without-time label="Fecha de Nacimiento"
                        placeholder="dd/mm/aaaa" wire:model="nacimiento" required />
                    <x-wire.input icon="phone" label="Celular" placeholder="Ej. 78801384" wire:model="celular"
                        required />
                    <x-wire.select icon="check-circle" label="Género" placeholder="Masculino/Femenino"
                        :options="['0' => 'Masculino', '1' => 'Femenino']" wire:model="genero" required />
                    <x-wire.input icon="briefcase" label="Ocupación" placeholder="Ej. comerciante"
                        wire:model="profesion" required />
                    {{-- <x-wire.select icon="check-circle" label="Estado" placeholder="Activo/Inactivo" :options="['0' => 'Activo', '1' => 'Inactivo']"
                        wire:model="estado" /> --}}
                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button flat label="Cancelar" icon="x" wire:click="resetForm" />
                            <x-wire.button primary type="submit" icon="save" label="Guardar" />
                        </div>
                    </div>
                </x-slot>
            </x-wire.card>
        </x-wire.modal>
    </form>

    {{-- modal para editar usuario --}}
    <form wire:submit="update">
        {{-- modal --}}
        <x-wire.modal wire:model.defer="openEditarPaciente" max-width="3xl" blur="sm">
            <x-wire.card title="">
                <h1 class="text-3xl font-semibold text-gray-900 leading-tight text-center ">ACTULIZAR DATOS DEL
                    PACIENTE</h1>
                <div class="grid grid-cols-3 gap-4">
                    <x-wire.input icon="user" label="Nombres" placeholder="Ej. Abad"
                        wire:model="pacienteEdit.nombre" />
                    <x-wire.input icon="user" label="Apellido Paterno" placeholder="Ej. Flores"
                        wire:model="pacienteEdit.ap_paterno" />
                    <x-wire.input icon="user" label="Apellido Materno" placeholder="Ej. Mamani"
                        wire:model="pacienteEdit.ap_materno" />
                    <x-wire.input icon="identification" label="Carnet de Identidad" placeholder="Ej. 9858623"
                        wire:model="pacienteEdit.ci" />
                    <x-wire.select icon="identification" label="Expedido" placeholder="selecione" :options="['LP', 'CB', 'SC', 'BN', 'PD', 'OR', 'PT', 'CH', 'TJ']"
                        wire:model="pacienteEdit.complemento" />
                    <x-wire.datetime-picker icon="cake" without-time label="Fecha de Nacimiento"
                        placeholder="Fecha" wire:model="pacienteEdit.nacimiento" />
                    <x-wire.input icon="phone" label="Celular" placeholder="Ej. 78801384"
                        wire:model="pacienteEdit.celular" />
                    <x-wire.select icon="check-circle" label="Género" placeholder="Masculino/Femenino"
                        :options="['0' => 'Masculino', '1' => 'Femenino']" wire:model="pacienteEdit.genero" />
                    <x-wire.input icon="briefcase" label="Ocupación" placeholder="Ej. comerciante"
                        wire:model="pacienteEdit.profesion" />
                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button flat label="Cancelar"  icon="x"  wire:click="resetFormEditPaciente" />
                            <x-wire.button primary type="submit"  icon="save" label="Guardar" />
                        </div>
                    </div>
                </x-slot>
            </x-wire.card>
        </x-wire.modal>
    </form>

    {{-- modal para crear deceso --}}
    <form wire:submit="saveDeceso">
        {{-- modal --}}
        <x-wire.modal wire:model.defer="openDeceso" max-width="3xl" blur="sm">
            <x-wire.card>
                <div class="grid grid-cols-3 gap-4">
                    {{-- buscador --}}
                    <x-wire.input class="w-1/4 mr-1" icon="search-circle" placeholder="BUSCAR ej. 98452311"
                        wire:model.live="search" />
                </div>

                {{-- Resultado de busqueda --}}
                @if (!empty($search))
                    @foreach ($pacientes as $paciente1)
                        <x-wire.card>
                            <h1 class="text-3xl font-semibold text-gray-900 leading-tight text-center ">DATOS DEL
                                PACIENTE</h1>

                            <div class="grid grid-cols-3 gap-4">
                                <x-wire.input icon="user" label="Nombres" placeholder="{{ $paciente1->nombre }}"
                                    readonly />
                                <x-wire.input icon="user" label="Apellido Paterno"
                                    placeholder="{{ $paciente1->ap_paterno }}" readonly />
                                <x-wire.input icon="user" label="Apellido Materno"
                                    placeholder="{{ $paciente1->ap_materno }}" readonly />
                                {{-- <x-wire.input icon="identification" label="Carnet de Identidad"
                                    placeholder="{{ $paciente1->ci }}" readonly /> --}}
                                <x-wire.input icon="cake" label="Fecha de Nacimiento"
                                    placeholder="{{ \Carbon\Carbon::parse($paciente1->nacimiento)->format('d/m/Y') }}"
                                    readonly />

                                <x-wire.input icon="phone" label="Celular" placeholder="{{ $paciente1->celular }}"
                                    readonly />
                            </div>
                        </x-wire.card>

                        <div class="mt-4"></div> <!-- Agregamos un espacio entre los dos cards -->

                        {{-- Romper el bucle después de mostrar el primer resultado --}}
                    @break
                @endforeach
            @else
                {{-- Aquí muestra el formulario vacío --}}

            @endif
            {{-- llenado de formulario de deceso --}}
            <x-wire.card>
                <h1 class="text-3xl font-semibold text-gray-900 leading-tight text-center ">FORMULARIO DE DECESO</h1>

                <div class="grid grid-cols-3 gap-4">
                    {{-- <x-wire.input icon="user" label="Nombres Prestador" placeholder="Ej. Sergio"
                        wire:model="prestador" required /> --}}
                    <x-wire.datetime-picker icon="cake" without-time label="Fecha de Deceso"
                        placeholder="Fecha" value="{{ now()->toDateString() }}" disabled />

                    {{-- llamar al usuario_id --}}

                    <x-wire.select icon="identification" label="Carnet de Indetida" placeholder="CI Paciente"
                        wire:model.defer="usuario_id">
                        @foreach ($paciente10 as $us)
                            <x-wire.select.option label="{{ $us->ci }}" value="{{ $us->id }}" />
                        @endforeach
                    </x-wire.select>

                    {{-- End llamar al usuario_id --}}
                </div>
                <div class="mt-4">
                    <x-wire.textarea icon="document-text" label="Causa de Deceso" placeholder="Escriba el motivo"
                        wire:model="motivo" required />
                </div>
            </x-wire.card>
            {{-- End llenado de formulario de deceso --}}
            {{-- End Resultado de busqueda --}}
            <x-slot name="footer">
                <div class="flex justify-end gap-x-4">
                    <div>
                        <x-wire.button flat label="Cancelar"  icon="x" wire:click="resetFormDeceso" />
                        <x-wire.button primary type="submit"  icon="save" label="Guardar" />
                    </div>
                </div>
            </x-slot>
        </x-wire.card>
    </x-wire.modal>
</form>

{{-- modal para crear CONSULTA --}}
<form wire:submit="saveConsulta">
    {{-- modal --}}
    <x-wire.modal wire:model.defer="openConsulta" max-width="3xl" blur="sm">
        <x-wire.card>
            <div class="grid grid-cols-3 gap-4">
                {{-- buscador --}}
                <x-wire.input class="w-1/4 mr-1" icon="search-circle" placeholder="BUSCAR ej. 98452311"
                    wire:model.live="search" />
            </div>

            {{-- Resultado de busqueda --}}
            @if (!empty($search))
                @foreach ($pacientes as $paciente1)
                    <x-wire.card>
                        <h1 class="text-3xl font-semibold text-gray-900 leading-tight text-center ">DATOS DEL
                            PACIENTE</h1>

                        <div class="grid grid-cols-3 gap-4">
                            <x-wire.input icon="user" label="Nombres" placeholder="{{ $paciente1->nombre }}"
                                readonly />
                            <x-wire.input icon="user" label="Apellido Paterno"
                                placeholder="{{ $paciente1->ap_paterno }}" readonly />
                            <x-wire.input icon="user" label="Apellido Materno"
                                placeholder="{{ $paciente1->ap_materno }}" readonly />
                            <x-wire.input icon="identification" label="Carnet de Identidad"
                                placeholder="{{ $paciente1->ci }}" readonly />
                            <x-wire.input icon="cake" label="Fecha de Nacimiento"
                                placeholder="{{ \Carbon\Carbon::parse($paciente1->nacimiento)->format('d/m/Y') }}"
                                readonly />

                            <x-wire.input icon="phone" label="Celular" placeholder="{{ $paciente1->celular }}"
                                readonly />
                            {{-- <x-wire.input icon="phone" label="Celular" placeholder="{{ $paciente1->genero }}"
                                readonly /> --}}
                        </div>
                    </x-wire.card>

                    <div class="mt-4"></div> <!-- Agregamos un espacio entre los dos cards -->

                    {{-- Romper el bucle después de mostrar el primer resultado --}}
                @break
            @endforeach
        @else
            {{-- Aquí muestra el formulario vacío --}}

        @endif
        {{-- llenado de formulario de Consulta --}}
        <x-wire.card>
            <h1 class="text-3xl font-semibold text-gray-900 leading-tight text-center ">FORMULARIO DE CONSULTA</h1>
            <div class="mt-4">
                <x-wire.textarea icon="document-text" label="Descripción de la Consulta"
                    placeholder="Escriba el motivo" wire:model="descripcion" required />
            </div>
            <div class="mt-4">
                <x-wire.textarea icon="document-text" label="Síntomas" placeholder="Escriba los síntomas"
                    wire:model="sintomas" required />
            </div>
            <div class="mt-4">
                <x-wire.textarea icon="document-text" label="Diagnóstico"
                    placeholder="Escriba el diagnóstico" wire:model="diagnostico" required />
            </div>
            <div class="mt-4">
                <x-wire.textarea icon="document-text" label="Tratamiento"
                    placeholder="Escriba el Tratamiento" wire:model="tratamiento" required />
            </div>
            <div class="mt-4">
                <x-wire.textarea icon="document-text" label="Receta" placeholder="Escriba la receta"
                    wire:model="receta" required />
            </div>

            <div class="grid grid-cols-3 gap-4 mt-2">
                <x-wire.datetime-picker icon="cake" without-time label="Fecha de Consulta"
                    placeholder="Fecha" value="{{ now()->toDateString() }}" disabled />
                {{-- <x-wire.select icon="check-circle" label="Conulta" placeholder="Nuevo/Repetido"
                    :options="['0' => 'Nuevo', '1' => 'Repetido']" wire:model="repetida" required /> --}}
                <x-wire.select label="Tipo de Consulta" placeholder="Selecione" :options="['Active', 'Pending', 'Stuck', 'Done']"
                    wire:model.defer="tipo_consulta" />

                {{-- llamar al usuario_id --}}

                <x-wire.select icon="identification" label="Carnet de Indetida" placeholder="CI Paciente"
                    wire:model.defer="usuario_id">
                    @foreach ($paciente10 as $paciente)
                        <x-wire.select.option label="{{ $paciente->ci }}" value="{{ $paciente->id }}" />
                    @endforeach
                </x-wire.select>

                {{-- End llamar al usuario_id --}}
            </div>

        </x-wire.card>
        {{-- End llenado de formulario de deceso --}}
        {{-- End Resultado de busqueda --}}
        <div class="mt-4"></div> <!-- Agregamos un espacio entre los dos cards -->

        <x-wire.card>
            <h1 class="text-3xl font-semibold text-gray-900 leading-tight text-center ">ENFERMEDADES</h1>
            {{-- codigo bueno --}}
            <div>


                {{-- muestra enfermedad ================================ --}}
                <div class="mb-4">
                    {{-- index muestra el indice --}}
                    {{-- @foreach ($selectEnfermedades as $index => $enfermedadId)
                        <li wire:key = "enfemedad-{{ $index }}">
                            {{ $enfermedadId }}
                            <x-wire.button class="mb-4" icon="x" negative label="Eliminar"
                                size="2xs" wire:click="eliminar({{ $index }})" />
                        </li>
                    @endforeach --}}
                </div>
                {{-- muestra enfermedad ===================================== --}}
                {{-- recupera las enfermedades --}}
                {{-- <form>
                    <div class="mb-4">
                        <x-wire.select label="Enfermedades" placeholder="Selecionar Enfermedades"
                            wire:model.defer="select">
                            @foreach ($enfermedades as $enfer)
                                <x-wire.select.option label="{{ $enfer->nombre }}"
                                    value="{{ $enfer->id }}" />
                            @endforeach
                        </x-wire.select>
                    </div>
                    <x-wire.button lime label="Enfermedades" wire:click="guardarEnfermedad" />
                </form> --}}
                {{-- muestra los enfermedades --}}
                {{-- multi select par tagç --}}

                {{-- mustra enfermedades --}}
                <div class="mb">
                    <x-wire.select
                    wire:model="selectEnfermedades"
                    name="selectEnfermedades[]"
                    multiselect
                    placeholder="selecione Enfermedades" 
                    label="Enfermedades" 
                    :async-data="route('api.enfermedad.index')" option-label="nombre" option-value="id" />
                </div>
                {{-- muestra enfermedades --}}

            </div>
            {{-- codigo bueno --}}

        </x-wire.card>
        <x-slot name="footer">
            <div class="flex justify-end gap-x-4">
                <div>
                    <x-wire.button flat label="Cancelar"  icon="x" wire:click="resetFormConsulta" />
                    <x-wire.button primary type="submit"  icon="save" label="Guardar" />
                </div>
            </div>
        </x-slot>
    </x-wire.card>
</x-wire.modal>
</form>


</div>
