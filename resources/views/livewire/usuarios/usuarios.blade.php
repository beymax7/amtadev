<div>
    {{-- boton para crear  y busqueda --}}
    <div class="px-6 py-4 flex items-center justify-between">
        <x-input class="w-1/4 mr-2" placeholder="Buscar" wire:model.live="search" />

        <x-wire.button wire:click="$set('openCrear', true)" info label="Añadir Roles" icon="plus" class="ml-2" />
    </div>

    {{-- table --}}
    @if ($usuarios->count())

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

                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>

                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($usuarios as $usuario)
                    <tr>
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
                                @if ($usuario->genero == 1)
                                    <x-wire.badge squared label="Masculino" />
                                @else
                                    <x-wire.badge squared label="Femenino" />
                                @endif

                            </div>
                        </td>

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

                        <td>
                            <x-wire.dropdown align="right" wire:key="usuario-{{ $usuario->id }}" style="position: relative; z-index:50;">
                                <x-slot name="trigger">
                                    <x-wire.button outline sky label="Options" icon="chevron-down" />
                                </x-slot>

                                <x-wire.dropdown.item icon="pencil-alt" wire:click="edit( {{ $usuario->id }})"
                                    label="Editar" />
                                <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $usuario->id }})"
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

    {{-- modal para crear --}}
    <form wire:submit="save">
        {{-- modal --}}
        <x-wire.modal wire:model.defer="openCrear" max-width="3xl" blur="sm">
            <x-wire.card title="Crear Usuario">
                <div class="grid grid-cols-3 gap-4">
                    <x-wire.input icon="user" label="Nombres" placeholder="Nombres" wire:model="nombre" />
                    <x-wire.input icon="user" label="Apellido Paterno" placeholder="Apellido paterno"
                        wire:model="ap_paterno" />
                    <x-wire.input icon="user" label="Apellido Materno" placeholder="Apellido materno"
                        wire:model="ap_materno" />
                    <x-wire.input icon="identification" label="Carnet de Identidad"
                        placeholder="Número de cédula de identidad" wire:model="ci" />
                    <x-wire.select label="Expedido" placeholder="Seleccione una opción" :options="['LP', 'CB', 'SC', 'BN', 'PD', 'OR', 'PT', 'CH', 'TJ']"
                        wire:model="complemento" />
                    <x-wire.datetime-picker without-time label="Fecha de Nacimiento" placeholder="Fecha"
                        wire:model="nacimiento" />
                    <x-wire.input icon="phone" label="Celular" placeholder="Ingrese el número de celular"
                        wire:model="celular" />
                    <x-wire.select label="Género" placeholder="Seleccione una opción" :options="['1' => 'Masculino', '2' => 'Femenino']"
                        wire:model="genero" />
                    <x-wire.select label="Estado" placeholder="Selecione el estado" :options="['1' => 'Activo', '2' => 'Inactivo']"
                        wire:model="estado" />
                    <x-wire.input icon="briefcase" label="Ocupación" placeholder="Elija su ocupación"
                        wire:model="profesion" />
                    <x-wire.input icon="briefcase" label="Cargo" placeholder="Elija su cargo" wire:model="cargo" />

                    {{-- muestra institucion --}}
                    <x-wire.select label="Institución" placeholder="Seleccione" :options="$inst->map(function ($institucion) {
                        return ['name' => $institucion->nombre, 'id' => $institucion->id];
                    })" option-label="name"
                        option-value="id" wire:model.defer="institucions_id" />
                    {{-- End muestra institucion --}}


                    {{-- muestra roles --}}
                    <x-wire.select label="Selecione Rol" placeholder="Selecione Rol" :options="$rols->map(function ($role) {
                        return ['name' => $role->nombre, 'id' => $role->id];
                    })"
                        option-label="name" option-value="id" wire:model.defer="roles_id" />

                    {{-- End muestra roles  --}}

                    <x-wire.input icon="user" label="Nombres de Login" placeholder="Nombres" wire:model="name" />
                    <x-wire.input icon="mail" label="Correo Electronico" placeholder="correo gmail"
                        wire:model="email" />
                    <x-wire.inputs.password icon="key" label="Contraseña" placeholder="Escriba su contraseña"
                        wire:model="password" />
                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button flat label="Cancelar" wire:click="resetForm" />
                            <x-wire.button primary type="submit" label="Guardar" />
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
            <x-wire.card title="Editar Usuario">
                <div class="grid grid-cols-3 gap-4">
                    <x-wire.input icon="user" label="Nombres" placeholder="Nombres"
                        wire:model="usuEdit.nombre" />
                    <x-wire.input icon="user" label="Apellido Paterno" placeholder="Apellido paterno"
                        wire:model="usuEdit.ap_paterno" />
                    <x-wire.input icon="user" label="Apellido Materno" placeholder="Apellido materno"
                        wire:model="usuEdit.ap_materno" />
                    <x-wire.input icon="identification" label="Carnet de Identidad"
                        placeholder="Número de cédula de identidad" wire:model="usuEdit.ci" />
                    <x-wire.select label="Expedido" placeholder="Seleccione una opción" :options="['LP', 'CB', 'SC', 'BN', 'PD', 'OR', 'PT', 'CH', 'TJ']"
                        wire:model="usuEdit.complemento" />
                    <x-wire.datetime-picker without-time label="Fecha de Nacimiento" placeholder="Fecha"
                        wire:model="usuEdit.nacimiento" />
                    <x-wire.input icon="phone" label="Celular" placeholder="Ingrese el número de celular"
                        wire:model="usuEdit.celular" />
                    <x-wire.select label="Género" placeholder="Seleccione una opción" :options="['1' => 'Masculino', '2' => 'Femenino']"
                        wire:model="usuEdit.genero" />
                    <x-wire.select label="Estado" placeholder="Seleccione el estado" :options="['1' => 'Activo', '2' => 'Inactivo']"
                        wire:model="usuEdit.estado" />
                    <x-wire.input icon="briefcase" label="Ocupación" placeholder="Elija su ocupación"
                        wire:model="usuEdit.profesion" />
                    <x-wire.input icon="briefcase" label="Cargo" placeholder="Elija su cargo"
                        wire:model="usuEdit.cargo" />
                    {{-- muestra roles --}}
                    <div>
                        <x-label>
                            Selecione Rol
                        </x-label>
                        <x-select class="w-full" wire:model="usuEdit.roles_id">

                            @foreach ($rols as $rol)
                                <option value="{{ $rol->id }}">
                                    {{ $rol->nombre }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>
                    {{-- End muestra roles  --}}

                    {{-- muestra institucion --}}
                    <div>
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
                    </div>
                    {{-- End muestra institucion  --}}
                </div>

                <div class="mt-4"></div> <!-- Agregamos un espacio entre los dos cards -->

                <x-wire.card title="Registro de Usuario">
                    <div class="grid grid-cols-3 gap-4">
                        <x-wire.input icon="user" label="Nombres de Login" placeholder="Nombres"
                            wire:model="usuEdit.name" />
                        <x-wire.input icon="mail" label="Correo Electronico" placeholder="correo gmail"
                            wire:model="usuEdit.email" />
                        <x-wire.inputs.password icon="key" label="Contraseña" placeholder="Escriba su contraseña"
                            wire:model="usuEdit.password" />
                    </div>
                </x-wire.card>
                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button flat label="Cancelar" wire:click="$set('openEditar', false)" />
                            <x-wire.button primary type="submit" label="Guardar" />
                        </div>
                    </div>
                </x-slot>
            </x-wire.card>
        </x-wire.modal>

    </form>
</div>
