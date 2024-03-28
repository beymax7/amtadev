<div>
    {{-- boton para crear  y busqueda --}}
    <div class="px-6 py-4 flex items-center justify-between">
        <x-input class="w-1/4 mr-2" placeholder="Buscar" wire:model.live="search" />

        <x-wire.button wire:click="$set('openCrear', true)" info label="Añadir" icon="plus" class="ml-2" />
    </div>

    {{-- table --}}
    @if ($tipoinst->count())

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

                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>

                    <th scope="col"
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>

                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($tipoinst as $inst)
                    <tr>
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
                                {{ $inst->estado }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            {{-- <div class=" flex justify-between mb-4"
                            wire:key="post-{{ $post->id }} text-sm text-gray-900">
                            <div>
                                <x-button wire:click="edit( {{ $post->id }})">
                                    Editar
                                </x-button>

                                <x-danger-button wire:click="destroy({{ $post->id }})">
                                    Eliminar
                                </x-danger-button>
                            </div>
                        </div> --}}
                        </td>

                        <td>
                            <x-wire.dropdown align="right" wire:key="rol-{{ $inst->id }}">
                                <x-slot name="trigger">
                                    <x-wire.button outline sky label="Options" icon="chevron-down" />
                                </x-slot>

                                <x-wire.dropdown.item icon="pencil-alt" wire:click="edit( {{ $inst->id }})"
                                    label="Editar" />
                                <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $inst->id }})"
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
        <x-wire.modal wire:model="openCrear" max-width="xl" blur="sm">
            <x-wire.card title="Crear Tipo de Institución">
                <div class="grid grid-cols-1 gap-4">
                    <x-wire.input icon="library" label="Nombres" placeholder="Nombres" wire:model="nombre" />
                    <x-wire.textarea icon="document-text" label="Descripción" placeholder="Escribe tus descripción"
                        wire:model="descripcion" />
                    <x-wire.input icon="check-circle" label="Registrado" placeholder="" wire:model="registro" />
                    <x-wire.input icon="check" label="Estado" placeholder="" wire:model="estado" />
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

    {{-- modal para editar --}}
    <form wire:submit="update">
        {{-- modal --}}
        <x-wire.modal wire:model="openEditar" max-width="xl" blur="sm">
            <x-wire.card title="Crear Tipo de Institución">
                <div class="grid grid-cols-1 gap-4">
                    <x-wire.input icon="library" label="Nombres" placeholder="Nombres" wire:model="instEdit.nombre" />
                    <x-wire.textarea icon="document-text" label="Descripción" placeholder="Escribe tus descripción"
                        wire:model="instEdit.descripcion" />
                    <x-wire.input icon="check-circle" label="Registrado" placeholder="" wire:model="instEdit.registro" />
                    <x-wire.input icon="check" label="Estado" placeholder="" wire:model="instEdit.estado" />
                </div>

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

        {{-- paginacion --}}
        <div class="mb-4">
            {{ $tipoinst->links() }}
        </div>

</div>
