<div>
    {{-- boton para crear  y busqueda --}}
    <div class="px-6 py-4 flex items-center justify-between">
        <x-input class="w-1/4 mr-2" placeholder="Buscar" wire:model.live="search" />

        <x-wire.button wire:click="$set('openCrear', true)" info label="Añadir Roles" icon="plus" class="ml-2" />
    </div>

    {{-- table --}}
    @if ($medicaments->count())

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
                        Ingreso
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Vencimiento
                        {{-- icono de tabla --}}
                        {{-- <i class="fas fa-sort float-right mt-1"></i> --}}
                    </th>

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Cantidad
                        {{-- icono de tabla --}}
                        {{-- <i class="fas fa-sort float-right mt-1"></i> --}}
                    </th>

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Fabricante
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
                @foreach ($medicaments as $medicament)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $medicament->id }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $medicament->nombre }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $medicament->fecha_ingreso }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $medicament->fecha_vencimiento }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $medicament->cantidad_inicial }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $medicament->fabricante }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                @if ($medicament->estado == 1)
                                    <x-wire.badge flat positive label="Activo" />
                                @else
                                    <x-wire.badge flat negative label="Inactivo" />
                                @endif
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $medicament->registro }}
                            </div>
                        </td>


                        <td>
                            <x-wire.dropdown align="right" wire:key="medicamento-{{ $medicament->id }}" style="position: relative; z-index:50;">
                                <x-slot name="trigger">
                                    <x-wire.button outline sky label="Options" icon="chevron-down" />
                                </x-slot>

                                <x-wire.dropdown.item icon="pencil-alt" wire:click="edit( {{ $medicament->id }})"
                                    label="Editar" />
                                <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $medicament->id }})"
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
        <x-wire.modal wire:model.defer="openCrear" max-width="xl" blur="sm">
            <x-wire.card title="Crear Medicamento">

                <div class="grid grid-cols-3 gap-4">
                    <x-wire.input icon="beaker" label="Nombres" placeholder="Nombres" wire:model="nombre" />
                    <x-wire.datetime-picker without-time label="Fecha Ingreso" placeholder="Fecha"
                        wire:model="fecha_ingreso" />
                    <x-wire.datetime-picker without-time label="Fecha Vencimiento" placeholder="Fecha"
                        wire:model="fecha_vencimiento" />
                    <x-wire.input icon="plus-sm" label="Cantidad" placeholder="cantidad"
                        wire:model="cantidad_inicial" />
                    <x-wire.input icon="archive" label="Lote" placeholder="introdusca" wire:model="lote" />
                    <x-wire.input icon="folder-add" label="Fabricante" placeholder="fabricante"
                        wire:model="fabricante" />
                    {{-- select para estado activo o inactivo --}}
                    <x-wire.select icon="check-circle" label="Estado" placeholder="Estado" wire:model.defer="estado">
                        <x-wire.select.option label="activo" value="1" />
                        <x-wire.select.option label="inactivo" value="0" />
                    </x-wire.select>

                    {{-- muestra tipo medicamento --}}
                    <x-wire.select label="Tipo Medicamento" placeholder="Seleccione" :options="$tipomeds->map(function ($tipomeds) {
                        return ['name' => $tipomeds->nombre, 'id' => $tipomeds->id];
                    })" option-label="name" option-value="id" wire:model.defer="tipo_medicamento_id" />
                    
                    {{-- End muestra tipo medicamento --}}

                    <x-wire.select label="Usuario" placeholder="Seleccione" :options="$usuario->map(function ($usuario) {
                        return ['name' => $usuario->ci, 'id' => $usuario->id];
                    })" option-label="name"
                        option-value="id" wire:model.defer="usuario_id" />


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
</div>
