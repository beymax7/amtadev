<div>
    {{-- boton para crear  y busqueda --}}
    <div class="px-6 py-4 flex items-center justify-between">
        <x-input class="w-1/4 mr-2" placeholder="Buscar" wire:model.live="search" />

        <x-wire.button wire:click="$set('openCrear', true)" sky label="Añadir Tipo de Institución" icon="plus"
            class="ml-2" />
    </div>

    {{-- table --}}
    @if ($tipoinst->count())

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

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                        wire:click = "order ('descripcion')">
                        Descripción
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Registro
                        {{-- icono de tabla --}}
                        {{-- <i class="fas fa-sort float-right mt-1"></i> --}}
                    </th>

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Estado
                        {{-- icono de tabla --}}
                        {{-- <i class="fas fa-sort float-right mt-1"></i> --}}
                    </th>

                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($tipoinst as $inst)
                    <tr>

                        <td>
                            <x-wire.dropdown align="right" wire:key="rol-{{ $inst->id }}"
                                style="position: relative; z-index:50;">
                                <x-slot name="trigger">
                                    <x-wire.button outline sky label="Options" icon="chevron-down" />
                                </x-slot>

                                <x-wire.dropdown.item icon="pencil-alt" wire:click="edit( {{ $inst->id }})"
                                    label="Editar" />
                                <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $inst->id }})"
                                    label="Eliminar" />

                            </x-wire.dropdown>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $inst->id }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $inst->nombre }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $inst->descripcion }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $inst->registro }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                @if ($inst->estado == 0)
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


    {{-- modal para crear --}}
    <form wire:submit="save">
        {{-- modal --}}
        <x-wire.modal wire:model="openCrear" max-width="xl" blur="sm">
            <x-wire.card>

                <x-wire.badge rounded flat sky class="ml-10 flex justify-center">
                    <x-wire.icon name="office-building" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">REGISTRAR INSTITUCIÓN</h1>
                </x-wire.badge>

                </h1>
                <div class="grid grid-cols-1 gap-4">

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="library" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Nombre</label>
                        </div>
                        <x-wire.input placeholder="Nombre" wire:model="nombre" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="document-text" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Descripción</label>
                        </div>
                        <x-wire.textarea placeholder="Escribir aquí" wire:model="descripcion" />
                    </div>

                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" flat label="Cancelar" icon="x"
                                wire:click="resetForm" />
                            <x-wire.button class="font-bold dark:text-white" primary  type="submit" icon="save"
                                label="Guardar" />
                        </div>
                    </div>
                </x-slot>
            </x-wire.card>
        </x-wire.modal>
    </form>

    {{-- modal para editar --}}
    <form wire:submit="update">
        {{-- modal --}}
        <x-wire.modal wire:model="openEditar" max-width="xl" blur="sm">
            <x-wire.card>

                <x-wire.badge rounded flat sky class="ml-12 flex justify-center">
                    <x-wire.icon name="refresh" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">ACTULIZAR INSTITUCIÓN</h1>
                </x-wire.badge>

                <div class="grid grid-cols-1 gap-4">

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="library" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Nombre</label>
                        </div>
                        <x-wire.input placeholder="Nombre" wire:model="instEdit.nombre" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="document-text" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Descripción</label>
                        </div>
                        <x-wire.textarea placeholder="Escribir aquí" wire:model="instEdit.descripcion" />
                    </div>

                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" flat label="Cancelar" icon="x"
                                wire:click="resetMoldal" />
                            <x-wire.button class="font-bold dark:text-white" primary  type="submit" icon="save"
                                label="Guardar" />
                        </div>
                    </div>
                </x-slot>
            </x-wire.card>
        </x-wire.modal>
    </form>

    {{-- paginacion --}}
    <div class="mb-4">
        {{ $tipoinst->links() }}
    </div>

</div>
