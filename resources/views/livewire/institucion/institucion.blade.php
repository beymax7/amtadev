<div>
    <div class="flex ml-6 mt-2">
        <img src="{{ asset('img/org.png') }}" alt="Imagen Administrador" class="w-8 h-8 mr-2">
        <h2 class="text-2xl font-semibold text-gray-800">Institución</h2>
    </div>
    {{-- boton para crear  y busqueda --}}
    <div class="px-6 py-4 flex items-center justify-between">
        <x-wire.input right-icon="search-circle" class="w-1/4 mr-2" placeholder="Buscar " wire:model.live="search" />

        <x-wire.button wire:click="$set('openCrear', true)" sky label="Añadir Institución" icon="plus" class="ml-2" />
    </div>

    {{-- table --}}
    @if ($inst->count())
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
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            wire:click="order ('nombre')">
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
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            wire:click="order ('nombre')">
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
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            wire:click="order ('nombre')">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Dirección</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                <svg class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <i class="fas fa-sort float-right mt-1"></i>
                                </svg>
                            </span>
                        </th>

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            wire:click="order ('nombre')">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Teléfono</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                <svg class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <i class="fas fa-sort float-right mt-1"></i>
                                </svg>
                            </span>
                        </th>

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            wire:click="order ('nombre')">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Registro</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                <svg class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <i class="fas fa-sort float-right mt-1"></i>
                                </svg>
                            </span>
                        </th>

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            wire:click="order ('nombre')">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Estado</span>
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
                    @foreach ($inst as $ins)
                        <tr>

                            <td>
                                <div class="ml-6">
                                    <x-wire.dropdown align="right" wire:key="insticion-{{ $ins->id }}"
                                        style="position: relative; z-index:50;">
                                        <x-slot name="trigger">
                                            <x-wire.button outline sky label="Options" icon="chevron-down" />
                                        </x-slot>

                                        <x-wire.dropdown.item icon="pencil-alt" wire:click="edit( {{ $ins->id }})"
                                            label="Editar" />
                                        <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $ins->id }})"
                                            label="Eliminar" />
                                        <x-wire.dropdown.item icon="refresh"
                                            wire:click="reingresar({{ $ins->id }})" label="Reingresar" />
                                    </x-wire.dropdown>
                                </div>
                            </td>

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

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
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
                    <x-wire.icon name="office-building" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">REGISTRAR INSTITUCIÓN</h1>
                </x-wire.badge>

                <div class="grid grid-cols-1 gap-4">

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="library" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Nombres</label>
                        </div>
                        <x-wire.input placeholder="Nombres" wire:model="nombre" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="home" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Dirección</label>
                        </div>
                        <x-wire.input placeholder="Escriba su dirección" wire:model="direccion" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="phone-missed-call" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Télefono</label>
                        </div>
                        <x-wire.input placeholder="télefono" wire:model="telefono" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="map" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Red de Salud</label>
                        </div>
                        <x-wire.select placeholder="Seleccione una Red" :options="['HOLANDES', 'LOTES Y SERVICIOS', 'SENKATA', 'COREA', 'LOS ANDES']" wire:model.defer="red" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="check-circle" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Tipo de Institución</label>
                        </div>
                        {{-- muestra tipo de institución --}}
                        <x-wire.select placeholder="Tipo de institución" wire:model="tipos_institucions_id">
                            @foreach ($tipo as $tip)
                                <x-wire.select.option :label="$tip->nombre" :value="$tip->id" />
                            @endforeach
                        </x-wire.select>
                    </div>

                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" negative label="Cancelar" icon="x"
                                wire:click="resetForm" />
                            <x-wire.button class="font-bold dark:text-white" primary type="submit" icon="save"
                                label="Guardar" />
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
            <x-wire.card>

                <x-wire.badge rounded flat sky class="ml-12 flex justify-center">
                    <x-wire.icon name="refresh" class="w-8 h-8" />
                    <h1 class="text-3xl font-semibold text-gray-900 leading-tight">ACTUALIZAR INSTITUCIÓN</h1>
                </x-wire.badge>

                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="library" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Nombres</label>
                        </div>
                        <x-wire.input placeholder="Nombres" wire:model="instEdit.nombre" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="home" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Dirección</label>
                        </div>
                        <x-wire.input placeholder="Escriba su dirección" wire:model="instEdit.direccion" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="phone-missed-call" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Télefono</label>
                        </div>
                        <x-wire.input placeholder="télefono" wire:model="instEdit.telefono" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="map" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white">Red de Salud</label>
                        </div>
                        <x-wire.select placeholder="Seleccione una Red" :options="['HOLANDES', 'LOTES Y SERVICIOS', 'SENKATA', 'COREA', 'LOS ANDES']"
                            wire:model.defer="instEdit.red" />
                    </div>

                    <div>
                        <div class="flex items-center">
                            <x-wire.icon name="check-circle" class="w-5 h-5 mb-1" solid />
                            <label class="font-bold dark:text-white"> Institución</label>
                        </div>
                        {{-- muestra tipo de institución --}}
                        <x-select class="w-full" wire:model="instEdit.tipos_institucions_id">

                            @foreach ($tipo as $tip)
                                <option value="{{ $tip->id }}">
                                    {{ $tip->nombre }}
                                </option>
                            @endforeach
                        </x-select>
                    </div>

                </div>

                <x-slot name="footer">
                    <div class="flex justify-end gap-x-4">
                        <div>
                            <x-wire.button class="font-bold dark:text-white" negative label="Cancelar" icon="x"
                                wire:click="resetMoldal" />
                            <x-wire.button class="font-bold dark:text-white" primary type="submit" icon="save"
                                label="Guardar" />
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
