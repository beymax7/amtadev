<div>
    {{-- boton para crear  y busqueda --}}
    <div class="px-6 py-4 flex items-center justify-between">
        <x-input class="w-1/4 mr-2" placeholder="Buscar" wire:model.live="search" />

        <x-wire.button wire:click="$set('openCrear', true)" info label="Añadir Institución" icon="plus" class="ml-2" />
    </div>

    {{-- table --}}
    @if ($inst->count())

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
                        Dirección
                        {{-- icono de tabla --}}
                        <i class="fas fa-sort float-right mt-1"></i>
                    </th>

                    <th scope="col"
                        class="cursor-pointer px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Teléfono
                        {{-- icono de tabla --}}
                        {{-- <i class="fas fa-sort float-right mt-1"></i> --}}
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

                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($inst as $ins)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $ins->id }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $ins->nombre }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $ins->direccion }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $ins->telefono }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $ins->registro }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">

                                <div class="text-sm text-gray-900">
                                    @if ($ins->estado == 1)
                                        <x-wire.badge flat positive label="Activo" />
                                    @else
                                        <x-wire.badge flat negative label="Inactivo" />
                                    @endif

                                </div>
                            </div>
                        </td>

                        <td>
                            <x-wire.dropdown align="right" wire:key="insticion-{{ $ins->id }}" style="position: relative; z-index:50;">
                                <x-slot name="trigger">
                                    <x-wire.button outline sky label="Options" icon="chevron-down" />
                                </x-slot>

                                <x-wire.dropdown.item icon="pencil-alt" wire:click="edit( {{ $ins->id }})"
                                    label="Editar" />
                                <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $ins->id }})"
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
            <x-wire.card title="Crear Institución">
                <div class="grid grid-cols-1 gap-4">
                    <x-wire.input icon="library" label="Nombre" placeholder="Nombre" wire:model="nombre" />
                    <x-wire.input icon="home" label="Dirección" placeholder="Escriba su dirección"
                        wire:model="direccion" />
                    <x-wire.input icon="phone-missed-call" label="Télefono" placeholder="Número de referencia"
                        wire:model="telefono" />
                    {{-- select para estado activo o inactivo --}}
                    <x-wire.select icon="check-circle" label="Estado" placeholder="Selecione el estado" :options="['1' => 'Activo', '2' => 'Inactivo']"
                        wire:model="estado" />

                    {{-- muestra tipo de institución --}}
                    <x-wire.select icon="check-circle" label="Tipo de Institución" placeholder="Tipo de institución"
                        wire:model="tipos_institucions_id">
                        @foreach ($tipo as $tip)
                            <x-wire.select.option :label="$tip->nombre" :value="$tip->id" />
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


    {{-- modal para Editat --}}
    <form wire:submit="update">
        {{-- modal --}}
        <x-wire.modal wire:model.defer="openEditar" max-width="xl" blur="sm">
            <x-wire.card title="Editar Institución">
                <div class="grid grid-cols-1 gap-4">
                    <x-wire.input icon="library" label="Nombre" placeholder="Nombre" wire:model="instEdit.nombre" />
                    <x-wire.input icon="home" label="Dirección" placeholder="Escriba su dirección"
                        wire:model="instEdit.direccion" />
                    <x-wire.input icon="phone-missed-call" label="Télefono" placeholder="Número de referencia"
                        wire:model="instEdit.telefono" />
                    {{-- select para estado activo o inactivo --}}
                    <x-wire.select icon="check" label="Estado" placeholder="Selecione el estado" :options="['1' => 'Activo', '2' => 'Inactivo']"
                        wire:model="instEdit.estado" />

                    {{-- muestra tipo de institución --}}
                    <div>
                        <x-label>
                            Tipo de Institución
                        </x-label>
                        <x-select class="w-full" wire:model="instEdit.tipos_institucions_id">

                            @foreach ($tipo as $tip)
                                <option value="{{ $tip->id }}">
                                    {{ $tip->nombre }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>
                    {{-- End muestra roles  --}}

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
        {{ $inst->links() }}
    </div>
</div>
