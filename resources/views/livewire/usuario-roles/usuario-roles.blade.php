<div>
    {{-- boton para crear --}}
    <div class="px-6 py-4 flex items-center">
        <x-input class="flex-1 mr-4" placeholder="Busqueda" type="text" wire:model.live="search" />

        <x-wire.button wire:click="$set('openCrear', true)" info label="Añadir Usuario Rol" icon="plus" class="ml-2" />
    </div>
    {{-- table --}}
    @if ($rols->count())
        <table class="min-w-full divide-y divide-gray-200 overflow-x-auto ">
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
                        wire:click="order ('title')">
                        Usuario
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>
                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                        wire:click="order ('content')">
                        Cargo
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                        wire:click="order ('content')">
                        Registrado
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                        wire:click="order ('content')">
                        estado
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
                @foreach ($rols as $rol)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $rol->id }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $rol->usuario }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $rol->cargo }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $rol->registro }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $rol->estado }}
                            </div>
                        </td>

                        <td>

                            <x-wire.dropdown style="position: relative; z-index:50;">
                                <x-wire.dropdown.header label="Opciones" wire:key="usuarioRol-{{ $rol->id }}">
                                    <x-wire.dropdown.item icon="cog" wire:click="edit( {{ $rol->id }})" label="Editar" />
                                    <x-wire.dropdown.item icon="user" wire:click="destroy({{ $rol->id }})" label="Eliminar" />
                                </x-wire.dropdown.header>

                            </x-wire.dropdown>

                            {{-- <x-wire.dropdown wire:key="usuarioRol-{{ $rol->id }}">
                                <x-slot name="trigger">
                                    <x-wire.button outline sky label="Options" icon="chevron-down" />
                                </x-slot>

                                <x-wire.dropdown.item wire:click="edit( {{ $rol->id }})" label="Editar" />
                                <x-wire.dropdown.item wire:click="destroy({{ $rol->id }})" label="Eliminar" />
                            </x-wire.dropdown> --}}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{-- end table --}}
    @else
        <div class="px-6 py-4">
            No existe ningun Registro
        </div>
    @endif


    {{-- modal para crear --}}
    <form wire:submit="save">
        {{-- modal --}}
        <x-wire.modal wire:model.defer="openCrear" max-width="xl" blur="sm">
            <x-wire.card title="Crear Usuario Roles">
                <div class="grid grid-cols-1 gap-4">
                    <x-wire.input icon="user" label="Usuario" placeholder="usuario" wire:model="usuario" />
                    <x-wire.inputs.password icon="key" label="Contraseña"  wire:model="password" />
                    <x-wire.input icon="briefcase" label="cargo" placeholder="Elija su cargo" wire:model="cargo" />

                    {{-- muestra roles --}}
                    <x-wire.select label="Selecione el Rol" placeholder="Select one role" wire:model="roles_id">
                        @foreach ($rolesList as $rol)
                            <x-wire.select.option :label="$rol->nombre" :value="$rol->id" />
                        @endforeach
                    </x-wire.select>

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

    {{-- paginacion --}}
    <div class="mb-4">
        {{ $rols->links() }}
    </div>
</div>
