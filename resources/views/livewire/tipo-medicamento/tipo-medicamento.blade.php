<div>
    {{-- boton para crear  y busqueda --}}
    <div class="px-6 py-4 flex items-center justify-between">
        <x-input class="w-1/4 mr-2" placeholder="Buscar" wire:model.live="search" />

        <x-wire.button wire:click="$set('openCrear', true)" info label="Añadir Tipo Medicamento" icon="plus"
            class="ml-2" />
    </div>

    {{-- table --}}
    @if ($tipoMedics->count())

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
                @foreach ($tipoMedics as $tipoMedic)
                    <tr>

                        <td>
                            <x-wire.dropdown align="right" wire:key="tipomedicamento-{{ $tipoMedic->id }}"
                                style="position: relative; z-index:50;">
                                <x-slot name="trigger">
                                    <x-wire.button outline sky label="Options" icon="chevron-down" />
                                </x-slot>

                                <x-wire.dropdown.item icon="pencil-alt" wire:click="edit( {{ $tipoMedic->id }})"
                                    label="Editar" />
                                <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $tipoMedic->id }})"
                                    label="Eliminar" />
                            </x-wire.dropdown>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $tipoMedic->id }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $tipoMedic->nombre }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $tipoMedic->descripcion }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                @if ($tipoMedic->estado == 1)
                                    <x-wire.badge flat positive label="Activo" />
                                @else
                                    <x-wire.badge flat negative label="Inactivo" />
                                @endif

                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $tipoMedic->registro }}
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

    {{-- modal para crear --}}
    <form wire:submit="save">
        {{-- modal --}}
        <x-wire.modal wire:model.defer="openCrear" max-width="xl" blur="sm">
            <x-wire.card title="Crear Tipo de Medicamento">
                <div class="grid grid-cols-1 gap-4">
                    <x-wire.input class="w-full" icon="archive" label="Nombre del medicamento" placeholder="nombre"
                        wire:model="nombre" />
                    <x-wire.textarea icon="document-text" label="Descripción" placeholder="Escribe tus anotaciones"
                        wire:model="descripcion" />

                    {{-- select para estado activo o inactivo --}}
                    <x-wire.select icon="check-circle" label="Estado" placeholder="Estado" wire:model.defer="estado">
                        <x-wire.select.option label="activo" value="1" />
                        <x-wire.select.option label="inactivo" value="0" />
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


    {{-- modal para Editar --}}
    <form wire:submit="update">
        {{-- modal --}}
        <x-wire.modal wire:model.defer="openEditar" max-width="xl" blur="sm">
            <x-wire.card title="Editar Tipo de Medicamento">
                <div class="grid grid-cols-1 gap-4">
                    <x-wire.input class="w-full" icon="archive" label="Nombre del medicamento" placeholder="nombre"
                        wire:model="medEdit.nombre" />
                    <x-wire.textarea icon="document-text" label="Descripción" placeholder="Escribe tus anotaciones"
                        wire:model="medEdit.descripcion" />

                    {{-- select para estado activo o inactivo --}}
                    <x-wire.select icon="check-circle" label="Estado" placeholder="Seleccione el Estado"
                        :options="['1' => 'Activo', '2' => 'Inactivo']" wire:model="medEdit.estado" />
                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button flat label="Cancelar" wire:click="resetMoldal" />
                            <x-wire.button primary type="submit" label="Guardar" />
                        </div>
                    </div>
                </x-slot>
            </x-wire.card>
        </x-wire.modal>
    </form>

    {{-- paginacion --}}
    <div class="mb-4">
        {{ $tipoMedics->links() }}
    </div>
</div>
