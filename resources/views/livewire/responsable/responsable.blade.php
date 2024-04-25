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
            <x-input class="w-1/4 mr-2" placeholder="Buscar" wire:model.live="search" />
    
            <x-wire.button wire:click="$set('openCrear', true)" sky label="Añadir Nuevo" icon="plus" class="ml-2" />
        </div>
        {{-- table --}}
        @if ($responsable->count())
    
            <table class="min-w-full divide-y divide-gray-200 overflow-x-auto table-fixed">
                <thead class="bg-gray-50">
                    <tr>
    
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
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
    
                        {{-- <th scope="col"
                            class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            wire:click = "order ('descripcion')">
                            Paterno --}}
                        {{-- icono de tabla --}}
                        {{-- <i class="fas fa-sort float-right mt-1"></i>
                        </th> --}}
    
                        {{-- <th scope="col"
                            class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Materno --}}
                        {{-- icono de tabla --}}
                        {{-- <i class="fas fa-sort float-right mt-1"></i> --}}
                        {{-- </th> --}}
    
                        <th scope="col"
                            class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Ci
                            {{-- icono de tabla --}}
                            {{-- <i class="fas fa-sort float-right mt-1"></i> --}}
                        </th>
    
                        <th scope="col"
                            class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Genero
                            {{-- icono de tabla --}}
                            {{-- <i class="fas fa-sort float-right mt-1"></i> --}}
                        </th>
    
                        <th scope="col"
                            class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Estado
                            {{-- icono de tabla --}}
                            {{-- <i class="fas fa-sort float-right mt-1"></i> --}}
                        </th>
    
                        <th scope="col"
                            class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Registrado
                            {{-- icono de tabla --}}
                            {{-- <i class="fas fa-sort float-right mt-1"></i> --}}
                        </th>
    
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($reps as $usuario)
                        <tr>
    
                            <td>
                                <x-wire.dropdown align="right" wire:key="usuario-{{ $usuario->id }}"
                                    style="position: relative; z-index:50;">
                                    <x-slot name="trigger">
                                        <x-wire.button outline sky label="Options" icon="chevron-down" />
                                    </x-slot>
    
                                    <x-wire.dropdown.item icon="pencil-alt" wire:click="edit( {{ $usuario->id }})"
                                        label="Editar" />
                                    <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $usuario->id }})"
                                        label="Eliminar" />
                                </x-wire.dropdown>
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
    
                            {{-- <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    {{ $usuario->ap_paterno }}
                                </div>
                            </td>
    
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    {{ $usuario->ap_materno }}
                                </div>
                            </td> --}}
    
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    {{ $usuario->ci }}
                                </div>
                            </td>
    
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    @if ($usuario->genero == 0)
                                        <x-wire.badge squared label="Masculino" />
                                    @else
                                        <x-wire.badge squared label="Femenino" />
                                    @endif
    
                                </div>
                            </td>
    
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    @if ($usuario->estado == 0)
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
        @else
            <div class="px-6 py-4">
                No existe ningun Registro
            </div>
        @endif
        {{-- end table --}}
    
        {{-- modal para crear --}}
        <form wire:submit="save">
            {{-- modal --}}
            <x-wire.modal wire:model.defer="openCrear" max-width="3xl" blur="sm">
                <x-wire.card>
    
                    <x-wire.badge rounded flat sky class="ml-48 flex justify-center">
                        <x-wire.icon name="user-group" class="w-8 h-8" />
                        <h1 class="text-3xl font-semibold text-gray-900 leading-tight">CREAR RESPONSABLE</h1>
                    </x-wire.badge>
    
                    {{-- <h1 class="text-3xl font-semibold text-gray-900 leading-tight text-center ">CREAR USUARIOS</h1> --}}
                    <div class="grid grid-cols-3 gap-4">
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                                <label>Nombres</label>
                            </div>
                            <x-wire.input placeholder="Ej. Sergio" wire:model="nombre" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                                <label>Apellido Paterno</label>
                            </div>
                            <x-wire.input placeholder="Ej. Flores" wire:model="ap_paterno" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                                <label>Apellido Materno</label>
                            </div>
                            <x-wire.input placeholder="Ej. Flores" wire:model="ap_materno" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                                <label>Carnet de Identidad</label>
                            </div>
                            <x-wire.input placeholder="Ej. 9845183" wire:model="ci" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                                <label>Lugar Emision</label>
                            </div>
                            <x-wire.select placeholder="selecione" :options="['LP', 'CB', 'SC', 'BN', 'PD', 'OR', 'PT', 'CH', 'TJ']" wire:model="emitido" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                                <label>Complemento</label>
                            </div>
                            <x-wire.input placeholder="Ej. 2B" wire:model="complemento" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="cake" class="w-5 h-5 mb-1" solid />
                                <label>Fecha de Nacimiento</label>
                            </div>
                            <x-wire.datetime-picker without-time placeholder="dd/mm/aaaa" wire:model="nacimiento" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="phone" class="w-5 h-5 mb-1" solid />
                                <label>Celular</label>
                            </div>
                            <x-wire.input placeholder="Ingrese el número de celular" wire:model="celular" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="badge-check" class="w-5 h-5 mb-1" solid />
                                <label>Género</label>
                            </div>
                            <x-wire.select placeholder="Masculino/Femenino" :options="['0' => 'Masculino', '1' => 'Femenino']" wire:model="genero" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="briefcase" class="w-5 h-5 mb-1" solid />
                                <label>Profesión</label>
                            </div>
                            <x-wire.input placeholder="Escriba su ocupación" wire:model="profesion" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="briefcase" class="w-5 h-5 mb-1" solid />
                                <label>Cargo</label>
                            </div>
                            <x-wire.input placeholder="Escriba su cargo" wire:model="cargo" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="library" class="w-5 h-5 mb-1" solid />
                                <label>Institución</label>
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
                                <label>Selecione Rol</label>
                            </div>
                            {{-- muestra roles --}}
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
                                    <label>Nombres de Login</label>
                                </div>
                                <x-wire.input placeholder="Nombre" wire:model="name" />
                            </div>
    
                            <div>
                                <div class="flex items-center">
                                    <x-wire.icon name="mail" class="w-5 h-5 mb-1" solid />
                                    <label>Correo Electronico</label>
                                </div>
                                <x-wire.input placeholder="correo gmail" wire:model="email" />
                            </div>
    
                            <div>
                                <div class="flex items-center">
                                    <x-wire.icon name="key" class="w-5 h-5 mb-1" solid />
                                    <label>Contraseña</label>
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
                        <h1 class="text-3xl font-semibold text-gray-900 leading-tight">ACTUALIZAR RESPONSABLE</h1>
                    </x-wire.badge>
    
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                                <label>Nombres</label>
                            </div>
                            <x-wire.input placeholder="Ej. Sergio" wire:model="usuEdit.nombre" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                                <label>Apellido Paterno</label>
                            </div>
                            <x-wire.input placeholder="Ej. Flores" wire:model="usuEdit.ap_paterno" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="user" class="w-5 h-5 mb-1" solid />
                                <label>Apellido Materno</label>
                            </div>
                            <x-wire.input placeholder="Ej. Flores" wire:model="usuEdit.ap_materno" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                                <label>Carnet de Identidad</label>
                            </div>
                            <x-wire.input placeholder="Ej. 9845183" wire:model="usuEdit.ci" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                                <label>Lugar Emision</label>
                            </div>
                            <x-wire.select placeholder="Seleccione" :options="['LP', 'CB', 'SC', 'BN', 'PD', 'OR', 'PT', 'CH', 'TJ']" wire:model="usuEdit.emitido" />
                        </div>
    
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="identification" class="w-5 h-5 mb-1" solid />
                                <label>Complemento</label>
                            </div>
                            <x-wire.input placeholder="Ej. 2B" wire:model="usuEdit.complemento" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="cake" class="w-5 h-5 mb-1" solid />
                                <label>Fecha de Nacimiento</label>
                            </div>
                            <x-wire.datetime-picker without-time placeholder="dd/mm/aaaa"
                                wire:model="usuEdit.nacimiento" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="phone" class="w-5 h-5 mb-1" solid />
                                <label>Celular</label>
                            </div>
                            <x-wire.input placeholder="Ingrese el número de celular" wire:model="usuEdit.celular" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="badge-check" class="w-5 h-5 mb-1" solid />
                                <label>Género</label>
                            </div>
                            <x-wire.select placeholder="Masculino/Femenino" :options="['0' => 'Masculino', '1' => 'Femenino']"
                                wire:model="usuEdit.genero" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="briefcase" class="w-5 h-5 mb-1" solid />
                                <label>Profesión</label>
                            </div>
                            <x-wire.input placeholder="Escriba su ocupación" wire:model="usuEdit.profesion" />
                        </div>
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="briefcase" class="w-5 h-5 mb-1" solid />
                                <label>Cargo</label>
                            </div>
                            <x-wire.input placeholder="Escriba su cargo" wire:model="usuEdit.cargo" />
                        </div>
    
    
                        {{-- muestra roles --}}
    
                        <div>
                            <div class="flex items-center">
                                <x-wire.icon name="library" class="w-5 h-5 mb-1" solid />
                                <label> Institución</label>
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
                                <label>Rol</label>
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
                                    <label>Nombres de Login</label>
                                </div>
                                <x-wire.input placeholder="Nombre" wire:model="usuEdit.name" />
                            </div>
    
                            <div>
                                <div class="flex items-center">
                                    <x-wire.icon name="mail" class="w-5 h-5 mb-1" solid />
                                    <label>Correo Electronico</label>
                                </div>
                                <x-wire.input placeholder="correo gmail" wire:model="usuEdit.email" />
                            </div>
    
                            <div>
                                <div class="flex items-center">
                                    <x-wire.icon name="key" class="w-5 h-5 mb-1" solid />
                                    <label>Contraseña</label>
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
                                <x-wire.button primary  type="submit" icon="save" label="Guardar" />
                            </div>
                        </div>
                    </x-slot>
                </x-wire.card>
            </x-wire.modal>
    
        </form>
    
</div>
