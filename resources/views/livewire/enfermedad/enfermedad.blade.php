<div>
    {{-- boton para crear  y busqueda --}}
    <div class="px-6 py-4 flex items-center justify-between">
        <x-input class="w-1/4 mr-2" placeholder="Buscar" wire:model.live="search" />

        <x-wire.button wire:click="$set('openCrear', true)" sky label="Añadir Enfermedades" icon="plus"
            class="ml-2" />
    </div>

    {{-- table --}}
    @if ($enfermedades->count())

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
                @foreach ($enfermedades as $enfermedad)
                    <tr>

                        <td>
                            <x-wire.dropdown align="right" wire:key="enfermedades-{{ $enfermedad->id }}"
                                style="position: relative; z-index:50;">
                                <x-slot name="trigger">
                                    <x-wire.button outline sky label="Options" icon="chevron-down" />
                                </x-slot>

                                <x-wire.dropdown.item icon="pencil-alt" wire:click="edit( {{ $enfermedad->id }})"
                                    label="Editar" />
                                <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $enfermedad->id }})"
                                    label="Eliminar" />
                            </x-wire.dropdown>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $enfermedad->id }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $enfermedad->nombre }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $enfermedad->descripcion }}
                            </div>
                        </td>

                        <td class="px-6 py-4">

                            <div class="text-sm text-gray-900">
                                @if ($enfermedad->estado == 0)
                                    <x-wire.badge flat positive label="Activo" />
                                @else
                                    <x-wire.badge flat negative label="Inactivo" />
                                @endif
                            </div>

                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $enfermedad->registro }}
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
        <x-wire.modal wire:model.defer="openCrear" max-width="xl" blur="sm">
            <x-wire.card>

                <x-wire.badge rounded flat sky class="ml-12 flex justify-center">
                    <x-wire.icon name="beaker" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">REGISTRAR ENFERMEDADES</h1>
                </x-wire.badge>

                <div class="grid grid-cols-1 gap-4">

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="document-add" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Nombres</label>
                        </div>
                        <x-wire.input placeholder="enfermedad" wire:model="nombre" required />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="document-text" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Descripción</label>
                        </div>
                        <x-wire.textarea placeholder="Escribe la descripción" wire:model="descripcion" required />
                    </div>

                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" icon="x" flat label="Cancelar"
                                wire:click="resetForm" />
                            <x-wire.button class="font-bold dark:text-white" icon="save" primary type="submit"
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
        <x-wire.modal wire:model.defer="openEditar" max-width="xl" blur="sm">
            <x-wire.card>

                <x-wire.badge rounded flat lime class="ml-24 flex justify-center">
                    <x-wire.icon name="refresh" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">ENFERMEDADES</h1>
                </x-wire.badge>

                <div class="grid grid-cols-1 gap-4">

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="document-add" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Nombres</label>
                        </div>
                        <x-wire.input placeholder="enfermedad" wire:model="enfEdit.nombre" required />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="document-text" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Descripción</label>
                        </div>
                        <x-wire.textarea placeholder="Escribe la descripción" wire:model="enfEdit.descripcion"
                            required />
                    </div>

                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" icon="x" flat label="Cancelar"
                                wire:click="resetFormEdit" />
                            <x-wire.button class="font-bold dark:text-white" icon="save" primary type="submit"
                                label="Guardar" />
                        </div>
                    </div>
                </x-slot>
            </x-wire.card>
        </x-wire.modal>
    </form>
</div>
