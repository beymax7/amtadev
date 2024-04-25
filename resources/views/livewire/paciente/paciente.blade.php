<div>
    <div class="flex">

        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
            <x-nav-link href="{{ route('usuario') }}" :active="request()->routeIs('usuario')" wire:navigate>
                Administrador
            </x-nav-link>
        </div>

        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
            <x-nav-link href="{{ route('responsable') }}" :active="request()->routeIs('responsable')" wire:navigate>
                Responsable
            </x-nav-link>
        </div>

        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
            <x-nav-link href="{{ route('prestador') }}" :active="request()->routeIs('prestador')" wire:navigate>
                Prestador
            </x-nav-link>
        </div>

        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
            <x-nav-link href="{{ route('paciente') }}" :active="request()->routeIs('paciente')" wire:navigate>
                Paciente
            </x-nav-link>
        </div>

    </div>
    {{-- boton para crear  y busqueda --}}
    <div class="px-6 py-4 flex items-center">
        <x-input class="w-1/4 mr-1" placeholder="Buscar" wire:model.live="search" />
        <x-wire.button outline sky label="Sky" wire:click="$set('openCrear', true)" sky label="Nuevo Paciente"
            icon="user-add" class="ml-2" />
        {{-- <x-wire.button outline sky label="Sky" wire:click="$set('openConsulta', true) info label="Consulta "
            icon="clipboard-list" class="ml-2" /> --}}
        {{-- <x-wire.button outline sky label="Sky" wire:click="$set('openCrear', true)" info label="Historial Clínico"
            icon="clipboard" class="ml-2" /> --}}
        {{-- <x-wire.button outline negative label="Negative" wire:click="$set('openDeceso', true)" info label="Deceso"
            icon="user-remove" class="ml-2" /> --}}
        {{-- <x-wire.button wire:click="$set('openCrear', true)" info label="Añadir Paciente" icon="user-add" class="ml-2" /> --}}
    </div>

    {{-- table --}}
    @if ($pacientes->count())

        <table class="min-w-full divide-y divide-gray-200 overflow-x-auto table-fixed">
            <thead class="bg-gray-50">
                <tr>

                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Acciones
                    </th>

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
                        Registrado
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Estado
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>

                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($paciente10 as $paciente)
                    <tr>

                        <td>
                            <x-wire.dropdown align="right" wire:key="paciente-{{ $paciente->id }}"
                                style="position: relative; z-index:50;">
                                <x-slot name="trigger">
                                    <x-wire.button outline sky label="Opciones" icon="chevron-down" />
                                </x-slot>

                                <x-wire.dropdown.item icon="clipboard-check"
                                    wire:click="$set('openConsulta', true, {{ $paciente->id }} )" label="Registro 1" />
                                    <h1>{{ $paciente->id }}</h1>
                                <x-wire.dropdown.item icon="clipboard"
                                    wire:click="$set('openPrenatal', true, {{ $paciente->id }} )" label="Registro 2" />
                                <x-wire.dropdown.item icon="pencil-alt" wire:click="edit( {{ $paciente->id }})"
                                    label="Editar Paciente" />
                                <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $paciente->id }})"
                                    label="Eliminar" />
                            </x-wire.dropdown>
                        </td>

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
                                {{ $paciente->registro }}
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
            <x-wire.card>

                <x-wire.badge rounded flat sky class="ml-48 flex justify-center">
                    <x-wire.icon name="database" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">DATOS DEL
                        PACIENTE</h1>
                </x-wire.badge>

                <div class="grid grid-cols-3 gap-4">

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Nombres</label>
                        </div>
                        <x-wire.input placeholder="Ej. Sergio" wire:model="nombre" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Apellido Paterno</label>
                        </div>
                        <x-wire.input placeholder="Ej. Flores" wire:model="ap_paterno" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Apellido Materno</label>
                        </div>
                        <x-wire.input placeholder="Ej. Flores" wire:model="ap_materno" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Carnet de Identidad</label>
                        </div>
                        <x-wire.input placeholder="Ej. 9845183" wire:model="ci" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Lugar Emision</label>
                        </div>
                        <x-wire.select placeholder="selecione" :options="['LP', 'CB', 'SC', 'BN', 'PD', 'OR', 'PT', 'CH', 'TJ']" wire:model="emitido" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Complemento</label>
                        </div>
                        <x-wire.input placeholder="Ej. 2B" wire:model="complemento" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="cake" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Fecha de Nacimiento</label>
                        </div>
                        <x-wire.datetime-picker without-time placeholder="dd/mm/aaaa" wire:model="nacimiento" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="phone" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Celular</label>
                        </div>
                        <x-wire.input placeholder="Ingrese el número de celular" wire:model="celular" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="badge-check" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Género</label>
                        </div>
                        <x-wire.select placeholder="Masculino/Femenino" :options="['0' => 'Masculino', '1' => 'Femenino']" wire:model="genero" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="home" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Comunidad/lugar de origen</label>
                        </div>
                        <x-wire.input placeholder="Comunidad, zona, barrio, etc." wire:model="procedencia" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="briefcase" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Profesión</label>
                        </div>
                        <x-wire.input placeholder="Escriba su ocupación" wire:model="profesion" />
                    </div>

                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" flat label="Cancelar" icon="x"
                                wire:click="resetForm" />
                            <x-wire.button class="font-bold dark:text-white" primary type="submit" icon="save"
                                label="Guardar" />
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
            <x-wire.card>

                <x-wire.badge rounded flat sky class="ml-48 flex justify-center">
                    <x-wire.icon name="refresh" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">ACTULIZAR DATOS</h1>
                </x-wire.badge>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Nombres</label>
                        </div>
                        <x-wire.input placeholder="Ej. Sergio" wire:model="pacienteEdit.nombre" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Apellido Paterno</label>
                        </div>
                        <x-wire.input placeholder="Ej. Flores" wire:model="pacienteEdit.ap_paterno" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Apellido Materno</label>
                        </div>
                        <x-wire.input placeholder="Ej. Flores" wire:model="pacienteEdit.ap_materno" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Carnet de Identidad</label>
                        </div>
                        <x-wire.input placeholder="Ej. 9845183" wire:model="pacienteEdit.ci" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Lugar Emision</label>
                        </div>
                        <x-wire.select placeholder="selecione" :options="['LP', 'CB', 'SC', 'BN', 'PD', 'OR', 'PT', 'CH', 'TJ']" wire:model="pacienteEdit.emitido" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Complemento</label>
                        </div>
                        <x-wire.input placeholder="Ej. 2B" wire:model="pacienteEdit.complemento" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="cake" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Fecha de Nacimiento</label>
                        </div>
                        <x-wire.datetime-picker without-time placeholder="dd/mm/aaaa"
                            wire:model="pacienteEdit.nacimiento" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="phone" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Celular</label>
                        </div>
                        <x-wire.input placeholder="Ingrese el número de celular" wire:model="pacienteEdit.celular" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="badge-check" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Género</label>
                        </div>
                        <x-wire.select placeholder="Masculino/Femenino" :options="['0' => 'Masculino', '1' => 'Femenino']"
                            wire:model="pacienteEdit.genero" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="home" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Comunidad/lugar de origen</label>
                        </div>
                        <x-wire.input placeholder="Comunidad, zona, barrio, etc."
                            wire:model="pacienteEdit.procedencia" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="briefcase" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Profesión</label>
                        </div>
                        <x-wire.input placeholder="Escriba su ocupación" wire:model="pacienteEdit.profesion" />
                    </div>
                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" flat label="Cancelar" icon="x"
                                wire:click="resetFormEditPaciente" />
                            <x-wire.button class="font-bold dark:text-white" primary type="submit" icon="save"
                                label="Guardar" />
                        </div>
                    </div>
                </x-slot>
            </x-wire.card>
        </x-wire.modal>
    </form>

    {{-- modal para crear Prenatal --}}
    <form wire:submit="savePrenatal">
        {{-- modal --}}
        <x-wire.modal wire:model.defer="openPrenatal" max-width="3xl" blur="sm">
            <x-wire.card>
                {{-- llenado de formulario de prenatla --}}
                <x-wire.badge rounded flat sky class="flex justify-center">
                    <x-wire.icon name="clipboard-check" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">REGISTRO DE EMBARAZO Y NACIMIENTO
                    </h1>
                </x-wire.badge>

                <div class="grid grid-cols-3 gap-4">

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="clipboard-check" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Control Prenatal</label>
                        </div>
                        <x-wire.select placeholder="Selecione" :options="['0' => 'Establecimiento', '1' => 'Domicilio']" wire:model="control_prenatal"
                            required />
                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="office-building" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Parto en Establecimiento</label>
                        </div>
                        <x-wire.select placeholder="Ninguna opción" :options="['0' => 'nacido vivo', '1' => 'nacido muerto']"
                            wire:model="parto_establecimiento" />
                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="home" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Parto en Domicilio</label>
                        </div>
                        <x-wire.select placeholder="Ninguna opción" :options="['0' => 'nacido vivo', '1' => 'nacido muerto']" wire:model="parto_domicilio"
                            wire:model="parto_domicilio" />
                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="clock" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Después Parto</label>
                        </div>
                        <x-wire.checkbox label="Control del recién nacido vivo" value="0"
                            wire:model.defer="control_nacido" />
                        <x-wire.checkbox label="Control del la madre" value="0"
                            wire:model.defer="control_madre" />
                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="document-add" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Deceso</label>
                        </div>
                        <x-wire.checkbox label="Recién nacido" value="0" wire:model.defer="deceso_nacido" />
                        <x-wire.checkbox label="Madre" value="0" wire:model.defer="deceso_madre" />
                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="check-circle" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Referncia y Retorno</label>
                        </div>
                        <x-wire.select placeholder="Ninguna opción" :options="['0' => 'Referencia', '1' => 'Retorno']" wire:model="ref_cont" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="information-circle" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Prevención</label>
                        </div>
                        <x-wire.select placeholder="Ninguna opción" :options="['0' => 'Si', '1' => 'No']" wire:model="prevencion" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="calendar" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Fecha Consulta</label>
                        </div>
                        <x-wire.datetime-picker without-time placeholder="dd/mm/yyyy"
                            value="{{ now()->toDateString() }}" disabled />
                    </div>

                    {{-- llamar al usuario_id --}}

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Carnet de Indetida</label>
                        </div>
                        <x-wire.select placeholder="CI Paciente" wire:model.defer="usuario_id">
                            @foreach ($paciente10 as $us)
                                <x-wire.select.option label="{{ $us->ci }}" value="{{ $us->id }}" />
                            @endforeach
                        </x-wire.select>
                    </div>
                </div>

                <div>
                    <div class="flex items-center mt-4">
                        <x-wire.icon name="document-text" class="w-5 h-5 mb-1" solid />
                        <label class="font-bold dark:text-white">Observaciones</label>
                    </div>
                    <x-wire.textarea
                        placeholder="Escribir en caso que fuera a realizar alguna aclaración Ej. referencia u otro"
                        wire:model="observaciones" />
                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" flat label="Cancelar" icon="x"
                                wire:click="resetFormPrenatal" />
                            <x-wire.button class="font-bold dark:text-white" primary type="submit" icon="save"
                                label="Guardar" />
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
            <h1>{{ $paciente->id }}</h1>
            <x-wire.card>
                {{-- llenado de formulario de Consulta --}}

                <x-wire.badge rounded flat sky class="flex justify-center">
                    <x-wire.icon name="collection" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">SERVICIO DE MEDICINA TRADICIONAL
                    </h1>
                </x-wire.badge>

                <div>
                    <div class="flex items-center mt-4">
                        <x-wire.icon name="document-text" class="w-5 h-5 mb-1" solid />
                        <label class="font-bold dark:text-white">Tratamiento</label>
                    </div>
                    <x-wire.textarea icon="document-text" placeholder="Escriba el tratamiento"
                        wire:model="tratamiento" required />
                </div>

                <div class="grid grid-cols-3 gap-4 mt-2">
                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="check-circle" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Referncia y Retorno</label>
                        </div>
                        <x-wire.select placeholder="Ninguna opción" :options="['0' => 'Referencia', '1' => 'Retorno']" wire:model="ref_cont" />
                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="calendar" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Fecha de Consulta</label>
                        </div>
                        <x-wire.datetime-picker without-time label="" placeholder="Fecha"
                            value="{{ now()->toDateString() }}" disabled />
                    </div>
                    {{-- llam  ci de pociente --}}
                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Carnet de Identidad</label>
                        </div>
                        {{-- <x-wire.select placeholder="CI Paciente" wire:model.defer="usuario_id" >
                            @foreach ($paciente10 as $paciente)
                            <x-wire.select.option label="{{ $paciente->id }}" value="{{ $paciente->id }}" />
                            @endforeach
                        </x-wire.select> --}}
                        
                            @if ($paciente->id)
                                <x-wire.input placeholder="Ej. Flores" value="{{ $paciente->id }}" />
                            @endif
                        

                    </div>
                </div>

                <div>
                    <div class="flex items-center mt-4">
                        <x-wire.icon name="document-text" class="w-5 h-5 mb-1" solid />
                        <label class="font-bold dark:text-white">Observaciónes</label>
                    </div>
                    <x-wire.textarea icon="document-text"
                        placeholder="Escribir en caso que fuera a realizar alguna aclaración Ej. referencia u otro"
                        wire:model="observaciones" />
                </div>

                <div class="mt-4"></div> <!-- Agregamos un espacio entre los dos cards -->

                <x-wire.badge rounded flat sky class="ml-30 flex justify-center">
                    <x-wire.icon name="collection" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">ENFERMEDADES</h1>
                </x-wire.badge>

                {{-- codigo bueno --}}
                <div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="document-text" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Enfermedades o Dolencia</label>
                        </div>
                        <div>
                            <x-wire.select wire:model="selectEnfermedades" name="selectEnfermedades[]" multiselect
                                placeholder="selecione Enfermedades" label="" :async-data="route('api.enfermedad.index')"
                                option-label="nombre" option-value="id" required />
                        </div>
                    </div>
                    {{-- muestra enfermedades --}}

                </div>
                {{-- codigo bueno --}}

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" flat label="Cancelar" icon="x"
                                wire:click="resetFormConsulta" />
                            <x-wire.button class="font-bold dark:text-white" primary type="submit" icon="save"
                                label="Guardar" />
                        </div>
                    </div>
                </x-slot>
            </x-wire.card>
        </x-wire.modal>
    </form>


</div>
