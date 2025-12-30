<div>

    <div class="flex ml-6 mt-2">
        <img src="{{ asset('img/patient.png') }}" alt="Imagen Administrador" class="w-9 h-9 mr-2">
        <h2 class="text-2xl font-semibold text-gray-800">PACIENTE</h2>
    </div>
    
    <div class="ml-5 mb-2 flex-col space-y-2">
        @if ($rol === 'ADMINISTRADOR' || $rol === 'RESPONSABLE')
            @if ($rol === 'ADMINISTRADOR')
                <x-nav-link href="{{ route('usuario') }}" :active="request()->routeIs('usuario')" wire:navigate>
                    <x-wire.badge md teal label="Administrador" right-icon="user-circle" />
                </x-nav-link>
            @endif
            <x-nav-link href="{{ route('responsable') }}" :active="request()->routeIs('responsable')" wire:navigate>

                <x-wire.badge md cyan label="Responsable" right-icon="user" />
            </x-nav-link>

            <x-nav-link href="{{ route('prestador') }}" :active="request()->routeIs('prestador')" wire:navigate>

                <x-wire.badge md blue label="Prestador" right-icon="users" />
            </x-nav-link>

            <x-nav-link href="{{ route('paciente') }}" :active="request()->routeIs('paciente')" wire:navigate>

                <x-wire.badge md sky label="Paciente" right-icon="user-add" />
            </x-nav-link>
        @endif
    </div>

    {{-- boton para crear  y busqueda --}}
    <div class="px-6 py-4 flex items-center">
        {{-- <x-wire.input icon="search-circle" class="w-1/4 mr-2" placeholder="Buscar ej. 9534439"
            wire:model.live="search" /> --}}

        <div class="relative flex items-center">
            <x-wire.input icon="search-circle" class="w-1/4 mr-2" placeholder="Buscar ej. 9534439"
                wire:model.live="search" />

            <!-- Botón para limpiar el buscador -->
            @if (strlen($search) > 0)
                <button wire:click="$set('search', '')"
                    class="absolute top-0 right-0 mt-2 mr-3 text-gray-400 focus:outline-none">
                    <x-wire.icon name="x-circle" class="w-5 h-5 text-red-500" solid />
                </button>
            @endif
        </div>


        {{-- <x-input class="w-1/4 mr-2" placeholder="Buscar" wire:model.live="search" /> --}}

        {{-- <x-wire.button class="ml-2 mr-2" outline green icon="document-download" label="Reporte Excel" />
        <x-wire.button class="ml-2 mr-2" outline green icon="document-report" label="Reporte PDF" /> --}}

        <x-wire.button outline sky label="Sky" wire:click="$set('openCrear', true)" sky label="Nuevo Paciente"
            icon="user-add" class="ml-2" />
    </div>

    {{-- @if ($rol === 'ADMINISTRADOR')
        <h1>admin</h1>
    @endif

    @if ($rol === 'PRESTADOR')
        <h1>PRESTADOR</h1>
    @endif

    @if ($rol === 'RESPONSABLE')
        <h1>RESPONSABLE</h1>
    @endif --}}

    {{-- <h1> {{ $user->rol }} </h1>
    {{-- table --}}
    @if ($pacientes->count())
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 overflow-x-auto table-fixed">
                <thead class="bg-gray-50">
                    <tr>

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Acciones</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                </svg>
                            </span>
                        </th>

                        {{-- <th scope="col"
                            class="px-6 py-2text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Acciones
                        </th> --}}

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Nª</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                <svg class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <i class="fas fa-sort float-right mt-1"></i>
                                </svg>
                            </span>
                        </th>

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            wire:click="order ('nombre')">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Nombre</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                <svg class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <i class="fas fa-sort float-right mt-1"></i>
                                </svg>
                            </span>
                        </th>

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Paterno</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                <svg class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <i class="fas fa-sort float-right mt-1"></i>
                                </svg>
                            </span>
                        </th>

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">CI</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                <svg class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <i class="fas fa-sort float-right mt-1"></i>
                                </svg>
                            </span>
                        </th>

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Registrado</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                <svg class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <i class="fas fa-sort float-right mt-1"></i><!-- Icono SVG -->
                                </svg>
                            </span>
                        </th>

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Estado</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                <svg class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <i class="fas fa-sort float-right mt-1"></i><!-- Icono SVG -->
                                </svg>
                            </span>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    {{-- NUMERO --}}
                    @php
                        $counter = 1;
                    @endphp
                    @foreach ($pacientes as $paciente)
                        <tr>

                            <td>
                                <div class="ml-6">

                                    <x-wire.dropdown align="right" wire:key="paciente-{{ $paciente->id }}"
                                        style="position: relative; z-index:50;">
                                        <x-slot name="trigger">
                                            <x-wire.button outline sky label="Opciones" icon="dots-vertical" />
                                        </x-slot>

                                        <x-wire.dropdown.item icon="clipboard-check"
                                            wire:click="OpenConsultaSet({{ $paciente->id }})" label="Servicio Medicina" />

                                        <x-wire.dropdown.item icon="clipboard"
                                            wire:click="OpenPrenatalSet({{ $paciente->id }})" label="Servicio Parto " />

                                        <x-wire.dropdown.item icon="document-report"
                                            href="{{ route('pdf', ['id' => $paciente->id]) }}">Descargar
                                            Regitro</x-wire.dropdown.item>

                                        @if ($rol === 'ADMINISTRADOR' || $rol === 'RESPONSABLE')
                                            <x-wire.dropdown.item icon="pencil-alt"
                                                wire:click="edit( {{ $paciente->id }})" label="Editar Paciente" />
                                            @if ($rol === 'ADMINISTRADOR')
                                                <x-wire.dropdown.item icon="trash"
                                                    wire:click="destroy({{ $paciente->id }})" label="Eliminar" />

                                                <x-wire.dropdown.item icon="refresh"
                                                    wire:click="reingresar({{ $paciente->id }})"
                                                    label="Reingresar" />
                                            @endif
                                        @endif
                                    </x-wire.dropdown>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="text-sm -gray-900 font-bold text-black">
                                    {{ $counter++ }}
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
                                    {{ $paciente->ci }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    {{ $paciente->registro }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    @if ($paciente->estado == 1)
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
        </div>
    @else
        <div class="flex items-center justify-center h-full">
            <div class="px-6 py-4">
                <x-wire.badge lg negative label="No existe Paciente" iconSize="lg" textSize="lg" />
            </div>
        </div>

    @endif
    {{-- end table --}}

    {{-- paginacion --}}
    <div class="mb-4 ml-6 mr-6">
        {{ $pacientes->links() }}
    </div>

    {{-- modal para crear usuario --}}
    <form wire:submit="save">
        {{-- modal --}}
        <x-wire.modal wire:model.defer="openCrear" max-width="3xl" blur="sm">
            <x-wire.card>

                <x-wire.badge rounded flat sky class="flex justify-center ">
                    <x-wire.icon name="database" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">DATOS DEL
                        PACIENTE</h1>
                </x-wire.badge>

                <div class="grid grid-cols-3 gap-4">

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Nombres Completo</label>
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
                            <label class="font-bold dark:text-white">CI</label>
                        </div>
                        <x-wire.input placeholder="Ej. 9845183" wire:model="ci" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Emision</label>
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
                            <label class="font-bold dark:text-white">Nacimiento</label>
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
                        <x-wire.select id="genero" placeholder="Masculino/Femenino" :options="['1' => 'MASCULINO', '0' => 'FEMENINO']"
                            wire:model="genero" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="home" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Dirección</label>
                        </div>
                        <x-wire.input id="procedencia" placeholder="Comunidad, zona, barrio, etc."
                            wire:model="procedencia" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="briefcase" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Profesión</label>
                        </div>
                        <x-wire.input id="profesion" placeholder="Escriba su ocupación" wire:model="profesion" />
                    </div>

                </div>


                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" negative label="Cancelar" icon="x"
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
                            <label class="font-bold dark:text-white">Nombres Completo</label>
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
                            <label class="font-bold dark:text-white">CI</label>
                        </div>
                        <x-wire.input placeholder="Ej. 9845183" wire:model="pacienteEdit.ci" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Emision</label>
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
                            <label class="font-bold dark:text-white">Nacimiento</label>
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
                        <x-wire.select placeholder="Masculino/Femenino" :options="['1' => 'MASCULINO', '0' => 'FEMENINO']"
                            wire:model="pacienteEdit.genero" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="home" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Dirección</label>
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
                            <x-wire.button class="font-bold dark:text-white" negative label="Cancelar" icon="x"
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

                {{-- Recuperar los datos del paciente con el ID especificado --}}
                @php
                    $paciente = $paciente10->firstWhere('id', $pacienteid);
                @endphp

                @if ($paciente)
                    <div class="flex justify-center">
                        <h1 class="text-3xl font-semibold text-gray-900 leading-tight">Datos del Paciente</h1>
                    </div>
                    <x-wire.card>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <div class="flex items-center">
                                    <div class="font-bold">Nombre: </div>
                                    <div class="ml-2">{{ $paciente->nombre }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Apellido Paterno: </div>
                                    <div class="ml-2">{{ $paciente->ap_paterno }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Apellido Materno: </div>
                                    <div class="ml-2">{{ $paciente->ap_materno }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Carnet de Identidad: </div>
                                    <div class="ml-2">{{ $paciente->ci }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Fecha de Nacimiento: </div>
                                    <div class="ml-2">{{ $paciente->nacimiento }}</div>
                                </div>

                            </div>
                            <div>

                                <div class="flex items-center">
                                    <div class="font-bold">Celular: </div>
                                    <div class="ml-2">{{ $paciente->celular }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Género: </div>
                                    <div class="ml-2">{{ $paciente->genero == 1 ? 'MASCULINO' : 'FEMENINO' }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Dirección: </div>
                                    <div class="ml-2">{{ $paciente->procedencia }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Profesión: </div>
                                    <div class="ml-2">{{ $paciente->profesion }}</div>
                                </div>

                            </div>
                        </div>
                    </x-wire.card>
                @endif

                <div class="flex justify-center">
                    <h1 class="mt-2 text-3xl font-semibold text-gray-900 leading-tight">Formulario</h1>
                </div>

                <div class="grid grid-cols-3 gap-4">

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="clipboard-check" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Control Prenatal</label>
                            <x-wire.icon id="ctrl" name="question-mark-circle"
                                class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                        </div>
                        <x-wire.select id="control_prenatal" placeholder="Selecione" :options="['1' => 'Establecimiento', '0' => 'Domicilio']"
                            wire:model="control_prenatal" />
                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="office-building" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Parto en Establecimiento</label>
                            <x-wire.icon id="opcional1" name="question-mark-circle"
                                class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                        </div>
                        <x-wire.select id="parto_establecimiento" placeholder="Ninguna opción" :options="['1' => 'nacido vivo', '0' => 'nacido muerto']"
                            wire:model="parto_establecimiento" />
                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="home" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Parto en Domicilio</label>
                            <x-wire.icon id="opcional2" name="question-mark-circle"
                                class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                        </div>
                        <x-wire.select id="parto_domicilio" placeholder="Ninguna opción" :options="['1' => 'nacido vivo', '0' => 'nacido muerto']"
                            wire:model="parto_domicilio" wire:model="parto_domicilio" />
                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="clock" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Después Parto</label>
                            <x-wire.icon id="opcional" name="question-mark-circle"
                                class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                        </div>
                        <x-wire.checkbox label="Control del recién nacido vivo" value="1"
                            wire:model.defer="control_nacido" />
                        <x-wire.checkbox label="Control del la madre" value="1"
                            wire:model.defer="control_madre" />
                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="document-add" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Deceso</label>
                            <x-wire.icon id="muerte" name="question-mark-circle"
                                class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                        </div>
                        <x-wire.checkbox label="Recién nacido (hasta 28 días)" value="1"
                            wire:model.defer="deceso_nacido" />
                        <x-wire.checkbox label="Madre (hasta 42 días)" value="1"
                            wire:model.defer="deceso_madre" />
                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="check-circle" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Referencia y Retorno</label>
                            <x-wire.icon id="ref" name="question-mark-circle"
                                class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                        </div>
                        <x-wire.select id="ref_cont" placeholder="Ninguna opción" :options="['1' => 'Referencia', '0' => 'Retorno']"
                            wire:model="ref_cont" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="information-circle" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Prevención</label>
                            <x-wire.icon id="prev" name="question-mark-circle"
                                class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                        </div>
                        <x-wire.select id="prevencion" placeholder="Ninguna opción" :options="['1' => 'Si', '0' => 'No']"
                            wire:model="prevencion" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="calendar" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Fecha Consulta</label>
                            <x-wire.icon id="fecha" name="question-mark-circle"
                                class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                        </div>
                        <x-wire.datetime-picker without-time placeholder="dd/mm/yyyy"
                            value="{{ now()->toDateString() }}" disabled />
                    </div>

                    {{-- llamar al usuario_id --}}

                    <div hidden>
                        {{-- seleciona automaticamente el id del paciente --}}
                        @if ($pacienteid)
                            <x-wire.input placeholder="Ej. Flores" value="{{ $pacienteid }}" hidden />
                        @endif

                    </div>
                </div>

                <div>
                    <div class="flex items-center mt-4">
                        <x-wire.icon name="document-text" class="w-5 h-5 mb-1" solid />
                        <label class="font-bold dark:text-white">Observaciones</label>
                        <x-wire.icon id="obs" name="question-mark-circle"
                            class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                    </div>
                    <x-wire.textarea id="observaciones"
                        placeholder="Escribir en caso que fuera a realizar alguna aclaración Ej. referencia u otro"
                        wire:model="observaciones" required />
                </div>
                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" negative label="Cancelar" icon="x"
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

            <x-wire.card>
                {{-- llenado de formulario de Consulta --}}

                <x-wire.badge rounded flat sky class="flex justify-center">
                    <x-wire.icon name="collection" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">SERVICIO DE MEDICINA TRADICIONAL
                    </h1>
                </x-wire.badge>

                @php
                    $paciente = $paciente10->firstWhere('id', $pacienteid);
                @endphp

                @if ($paciente)
                    <div class="flex justify-center">
                        <h1 class="text-3xl font-semibold text-gray-900 leading-tight">Datos del Paciente</h1>
                    </div>
                    <x-wire.card>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <div class="flex items-center">
                                    <div class="font-bold">Nombre: </div>
                                    <div class="ml-2">{{ $paciente->nombre }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Apellido Paterno: </div>
                                    <div class="ml-2">{{ $paciente->ap_paterno }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Apellido Materno: </div>
                                    <div class="ml-2">{{ $paciente->ap_materno }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Carnet de Identidad: </div>
                                    <div class="ml-2">{{ $paciente->ci }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Fecha de Nacimiento: </div>
                                    <div class="ml-2">{{ $paciente->nacimiento }}</div>
                                </div>

                            </div>
                            <div>

                                <div class="flex items-center">
                                    <div class="font-bold">Celular: </div>
                                    <div class="ml-2">{{ $paciente->celular }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Género: </div>
                                    <div class="ml-2">{{ $paciente->genero == 1 ? 'Masculino' : 'Femenino' }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Dirección: </div>
                                    <div class="ml-2">{{ $paciente->procedencia }}</div>
                                </div>
                                <div class="flex items-center">
                                    <div class="font-bold">Profesión: </div>
                                    <div class="ml-2">{{ $paciente->profesion }}</div>
                                </div>

                            </div>
                        </div>
                    </x-wire.card>
                @endif

                <div class="mt-2 flex justify-center">
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">Formulario</h1>
                </div>

                <div>
                    <div class="mt-0 flex items-center">
                        <x-wire.icon name="document-text" class="w-5 h-5 mb-1" solid />
                        <label class="font-bold dark:text-white">Tratamiento</label>
                        <x-wire.icon id="tra" name="question-mark-circle"
                            class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                    </div>
                    <x-wire.textarea placeholder="Escriba el tratamiento" wire:model="tratamiento" />
                </div>

                <div class="grid grid-cols-3 gap-4 mt-2">
                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="check-circle" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Referencia y Retorno</label>
                            <x-wire.icon id="ref" name="question-mark-circle"
                                class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                        </div>
                        <x-wire.select placeholder="Ninguna opción" :options="['1' => 'Referencia', '0' => 'Retorno']" wire:model="ref_cont" />
                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="calendar" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Fecha de Consulta</label>
                            <x-wire.icon id="fecha" name="question-mark-circle"
                                class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                        </div>
                        <x-wire.datetime-picker without-time label="" placeholder="Fecha"
                            value="{{ now()->toDateString() }}" disabled />
                    </div>

                    <div hidden>
                        {{-- seleciona automaticamente el id del paciente --}}
                        @if ($pacienteid)
                            <x-wire.input placeholder="Ej. Flores" value="{{ $pacienteid }}" />
                        @endif
                    </div>
                </div>

                <x-wire.badge rounded flat sky class="ml-30 flex justify-center mt-4">
                    <x-wire.icon name="collection" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">ENFERMEDADES</h1>
                </x-wire.badge>

                {{-- codigo bueno --}}
                <div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="document-text" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Enfermedades o Dolencia</label>
                            <x-wire.icon id="enf" name="question-mark-circle"
                                class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                        </div>
                        <div>
                            <x-wire.select wire:model="selectEnfermedades" name="selectEnfermedades[]" multiselect
                                placeholder="selecione Enfermedades" label="" :async-data="route('api.enfermedad.index')"
                                option-label="nombre" option-value="id" style="height: 50px;" />
                        </div>

                    </div>

                    <div>
                        <div class="flex items-center mt-4">
                            <x-wire.icon name="document-text" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Observaciones</label>
                            <x-wire.icon id="obs" name="question-mark-circle"
                                class="w-5 h-5 mb-1 ml-1 text-blue-500" />
                        </div>
                        <x-wire.textarea icon="document-text"
                            placeholder="Escribir en caso que fuera a realizar alguna aclaración Ej. referencia u otro"
                            wire:model="observacion" required />
                    </div>

                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" negative label="Cancelar" icon="x"
                                wire:click="resetFormConsulta" />
                            <x-wire.button class="font-bold dark:text-white" primary type="submit" icon="save"
                                label="Guardar" />
                        </div>
                    </div>
                </x-slot>

            </x-wire.card>
        </x-wire.modal>
    </form>

    {{-- toolptips --}}
    {{-- <script src="https://unpkg.com/@popperjs/core@2"></script>
    <script src="https://unpkg.com/tippy.js@6"></script> --}}
    <script src="{{ asset('core') }}"></script>
    <script src="{{ asset('tippy') }}"></script>

    {{-- tooltips --}}
    <script>
        tippy('#ref', {
            content: 'Opcional: Registro de pacientes remitidos entre establecimientos de salud.'
        });

        tippy('#fecha', {
            content: 'Fecha autocompletada automáticamente por el sistema.'
        });

        tippy('#obs', {
            content: 'Opcional: Aclaraciones adicionales, como detalles sobre referencias u otros'
        });

        tippy('#tra', {
            content: 'Registro del tratamiento o acciones terapéuticas recibidas por el paciente.'
        });

        tippy('#enf', {
            content: 'Opcional: Nombre de la enfermedad por la que el paciente busca atención médica.'
        });

        tippy('#ctrl', {
            content: 'Registro del control médico realizado a la embarazada en establecimientos de salud o domicilio.'
        });

        tippy('#opcional1', {
            content: 'Opcional: Marque si el parto fue atendido en un establecimiento de salud.'
        });

        tippy('#opcional2', {
            content: 'Opcional: Marque si el parto fue atendido en domicilio.'
        });

        tippy('#opcional', {
            content: 'Opcional: Marque si el primer control se recibió dentro de los 2 días.'
        });

        tippy('#muerte', {
            content: 'Opcional: Marque si hubo fallecimiento de la madre o del recién nacido.'
        });

        tippy('#prev', {
            content: 'Opcional: Registro de actividades individuales de prevención realizadas.'
        });
    </script>

</div>
