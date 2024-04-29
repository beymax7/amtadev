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
    <div class="px-6 py-4 flex items-center justify-between">
        <x-wire.input right-icon="search-circle" class="w-1/4 mr-2" placeholder="Buscar ej. 9534439"
            wire:model.live="search"/>

        <x-wire.button wire:click="$set('openCrear', true)" sky label="Añadir Nuevo" icon="plus" class="ml-2" />
    </div>
    {{-- table --}}
    @if ($usuarios->count())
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

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">ID</span>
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

                        {{-- <th scope="col"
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
                                <span class="font-bold  text-black">Género</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                <svg class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <i class="fas fa-sort float-right mt-1"></i>
                                </svg>
                            </span>
                        </th> --}}

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Estado</span>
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
                                    <i class="fas fa-sort float-right mt-1"></i>
                                </svg>
                            </span>
                        </th>

                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($usuarios as $usuario)
                        <tr>

                            <td>
                                <div class="ml-6">
                                    <x-wire.dropdown align="right" wire:key="usuario-{{ $usuario->id }}"
                                        style="position: relative; z-index:50;">
                                        <x-slot name="trigger">
                                            <x-wire.button outline sky label="Options" icon="chevron-down" />
                                        </x-slot>

                                        <x-wire.dropdown.item icon="pencil-alt"
                                            wire:click="edit( {{ $usuario->id }})" label="Editar" />
                                        <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $usuario->id }})"
                                            label="Eliminar" />
                                        <x-wire.dropdown.item icon="refresh"
                                            wire:click="reingresar({{ $usuario->id }})" label="Reingresar" />
                                    </x-wire.dropdown>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    {{ $usuario->id }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    {{ $usuario->nombre }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    {{ $usuario->ap_paterno }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    {{ $usuario->ci }}
                                </div>
                            </td>

                            {{-- <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    {{ $usuario->ci }}
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    @if ($usuario->genero == 1)
                                        <x-wire.badge squared label="Masculino" />
                                    @else
                                        <x-wire.badge squared label="Femenino" />
                                    @endif

                                </div>
                            </td> --}}

                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    @if ($usuario->estado == 1)
                                        <x-wire.badge flat positive label="Activo" />
                                    @else
                                        <x-wire.badge flat negative label="Inactivo" />
                                    @endif

                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    {{ $usuario->registro }}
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
                <x-wire.badge lg icon="x" negative label="No existe Registro" iconSize="lg" textSize="lg" />
            </div>
        </div>
    @endif
    {{-- end table --}}

    {{-- paginacion --}}
    <div class="mb-4 ml-6 mr-6">
        {{ $usuarios->links() }}
    </div>

    {{-- modal para crear --}}
    <form wire:submit="save">
        {{-- modal --}}
        <x-wire.modal wire:model.defer="openCrear" max-width="3xl" blur="sm">
            <x-wire.card>

                <x-wire.badge rounded flat sky class="ml-48 flex justify-center">
                    <x-wire.icon name="user-group" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">CREAR ADMINISTRADOR</h1>
                </x-wire.badge>

                {{-- <h1 class="text-3xl font-semibold text-gray-900 leading-tight text-center ">CREAR USUARIOS</h1> --}}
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
                        <x-wire.select placeholder="Masculino/Femenino" :options="['1' => 'Masculino', '0' => 'Femenino']" wire:model="genero" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="briefcase" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Profesión</label>
                        </div>
                        <x-wire.input placeholder="Escriba su ocupación" wire:model="profesion" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="briefcase" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Cargo</label>
                        </div>
                        <x-wire.input placeholder="Escriba su cargo" wire:model="cargo" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="library" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Institución</label>
                        </div>
                        <x-wire.select placeholder="Institución" wire:model="institucions_id">
                            @foreach ($inst as $insty)
                                <x-wire.select.option :label="$insty->nombre" :value="$insty->id" />
                            @endforeach
                        </x-wire.select>

                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="user-group" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Selecione Rol</label>
                        </div>

                        <x-wire.select placeholder="Selecione un Rol" wire:model="roles_id">
                            @foreach ($rols as $rol)
                                <x-wire.select.option :label="$rol->nombre" :value="$rol->id" />
                            @endforeach
                        </x-wire.select>
                    </div>

                </div>
                {{-- <div class="mt-4"></div> <!-- Agregamos un espacio entre los dos cards --> --}}
                <x-wire.card>

                    <x-wire.badge rounded flat sky class="ml-64 flex justify-center">
                        <x-wire.icon name="finger-print" class="w-8 h-8" />
                        <h1 class="text-3xl font-semibold text-gray-900 leading-tight">LOGIN</h1>
                    </x-wire.badge>

                    <div class="grid grid-cols-3 gap-4">

                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="user-circle" class="w-5 h-5 mb-1" solid />
                                <label class="font-bold dark:text-white">Nombres de Login</label>
                            </div>
                            <x-wire.input placeholder="Nombre" wire:model="name" />
                        </div>

                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="mail" class="w-5 h-5 mb-1" solid />
                                <label class="font-bold dark:text-white">Correo Electronico</label>
                            </div>
                            <x-wire.input placeholder="correo gmail" wire:model="email" />
                        </div>

                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="key" class="w-5 h-5 mb-1" solid />
                                <label class="font-bold dark:text-white">Contraseña</label>
                            </div>
                            <x-wire.inputs.password placeholder="Escriba su contraseña" wire:model="password" />
                        </div>
                    </div>
                </x-wire.card>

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

    {{-- modal para Editar --}}
    <form wire:submit.prevent="update">
        {{-- modal --}}
        <x-wire.modal wire:model.defer="openEditar" max-width="3xl" blur="sm">
            <x-wire.card>

                <x-wire.badge rounded flat sky class="ml-48 flex justify-center">
                    <x-wire.icon name="refresh" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">ACTUALIZAR ADMINISTRADOR</h1>
                </x-wire.badge>

                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Nombres</label>
                        </div>
                        <x-wire.input placeholder="Ej. Sergio" wire:model="usuEdit.nombre" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Apellido Paterno</label>
                        </div>
                        <x-wire.input placeholder="Ej. Flores" wire:model="usuEdit.ap_paterno" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Apellido Materno</label>
                        </div>
                        <x-wire.input placeholder="Ej. Flores" wire:model="usuEdit.ap_materno" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Carnet de Identidad</label>
                        </div>
                        <x-wire.input placeholder="Ej. 9845183" wire:model="usuEdit.ci" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Lugar Emision</label>
                        </div>
                        <x-wire.select placeholder="Seleccione" :options="['LP', 'CB', 'SC', 'BN', 'PD', 'OR', 'PT', 'CH', 'TJ']" wire:model="usuEdit.emitido" />
                    </div>


                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Complemento</label>
                        </div>
                        <x-wire.input placeholder="Ej. 2B" wire:model="usuEdit.complemento" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="cake" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Fecha de Nacimiento</label>
                        </div>
                        <x-wire.datetime-picker without-time placeholder="dd/mm/aaaa"
                            wire:model="usuEdit.nacimiento" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="phone" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Celular</label>
                        </div>
                        <x-wire.input placeholder="Ingrese el número de celular" wire:model="usuEdit.celular" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="badge-check" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Género</label>
                        </div>
                        <x-wire.select placeholder="Masculino/Femenino" :options="['1' => 'Masculino', '0' => 'Femenino']"
                            wire:model="usuEdit.genero" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="briefcase" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Profesión</label>
                        </div>
                        <x-wire.input placeholder="Escriba su ocupación" wire:model="usuEdit.profesion" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="briefcase" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Cargo</label>
                        </div>
                        <x-wire.input placeholder="Escriba su cargo" wire:model="usuEdit.cargo" />
                    </div>


                    {{-- muestra roles --}}

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="library" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white"> Institución</label>
                        </div>
                        {{-- muestra tipo de institución --}}
                        <x-select class="w-full" wire:model="usuEdit.institucions_id">

                            @foreach ($inst as $ins)
                                <option value="{{ $ins->id }}">
                                    {{ $ins->nombre }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>

                    {{-- muestra institucion --}}

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="user-group" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Rol</label>
                        </div>

                        {{-- muestra institucion --}}
                        <x-select class="w-full" wire:model="usuEdit.roles_id">

                            @foreach ($rols as $rol)
                                <option value="{{ $rol->id }}">
                                    {{ $rol->nombre }}
                                </option>
                            @endforeach
                        </x-select>
                        {{-- End muestra institucion --}}
                    </div>

                    {{-- <div>
                        <x-label>
                            Institución
                        </x-label>
                        <x-select class="w-full" wire:model="usuEdit.institucions_id">

                            @foreach ($inst as $ins)
                                <option value="{{ $ins->id }}">
                                    {{ $ins->nombre }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>  --}}
                    {{-- End muestra institucion --}}

                </div>

                <div class="mt-4"></div> <!-- Agregamos un espacio entre los dos cards -->

                <x-wire.card>

                    <x-wire.badge rounded flat sky class="ml-64 flex justify-center">
                        <x-wire.icon name="finger-print" class="w-8 h-8" />
                        <h1 class="text-3xl font-semibold text-gray-900 leading-tight">LOGIN</h1>
                    </x-wire.badge>

                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="user-circle" class="w-5 h-5 mb-1" solid />
                                <label class="font-bold dark:text-white">Nombres de Login</label>
                            </div>
                            <x-wire.input placeholder="Nombre" wire:model="usuEdit.name" />
                        </div>

                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="mail" class="w-5 h-5 mb-1" solid />
                                <label class="font-bold dark:text-white">Correo Electronico</label>
                            </div>
                            <x-wire.input placeholder="correo gmail" wire:model="usuEdit.email" />
                        </div>

                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="key" class="w-5 h-5 mb-1" solid />
                                <label class="font-bold dark:text-white">Contraseña</label>
                            </div>
                            <x-wire.inputs.password placeholder="Escriba su contraseña"
                                wire:model="usuEdit.password" />
                        </div>
                    </div>
                </x-wire.card>
                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button flat label="Cancelar" icon="x"
                                wire:click="$set('openEditar', false)" />
                            <x-wire.button primary type="submit" icon="save" label="Guardar" />
                        </div>
                    </div>
                </x-slot>
            </x-wire.card>
        </x-wire.modal>

    </form>
</div>
