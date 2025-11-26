<div>
    <div class="flex ml-6 mt-2">
        <img src="{{ asset('img/virus.png') }}" alt="Imagen Administrador" class="w-8 h-8 mr-2">
        <h2 class="text-2xl font-semibold text-gray-800">Enfermedad</h2>
    </div>
    {{-- boton para crear  y busqueda --}}
    <div class="px-6 py-4 flex items-center justify-between">
        <x-wire.input right-icon="search-circle" class="w-1/4 mr-2" placeholder="Buscar" wire:model.live="search" />


        <x-wire.button wire:click="$set('openCrear', true)" sky label="Añadir Enfermedades" icon="plus" class="ml-2" />
    </div>

    {{-- table --}}
    @if ($enfermedades->count())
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
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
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
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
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
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Descripción</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                <svg class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <i class="fas fa-sort float-right mt-1"></i>
                                </svg>
                            </span>
                        </th>

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Estado</span>
                                <!-- Ajusta las clases del icono según el icono que estés utilizando -->
                                <svg class="h-4 w-4 ml-1 text-gray-400" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <i class="fas fa-sort float-right mt-1"></i>
                                </svg>
                            </span>
                        </th>

                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <span class="flex items-center">
                                <span class="font-bold  text-black">Registrado</span>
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
                    @foreach ($enfermedades as $enfermedad)
                        <tr>
                            <td>
                                <div class="ml-6">
                                    <x-wire.dropdown align="right" wire:key="enfermedades-{{ $enfermedad->id }}"
                                        style="position: relative; z-index:50;">
                                        <x-slot name="trigger">
                                            <x-wire.button outline sky label="Options" icon="chevron-down" />
                                        </x-slot>

                                        <x-wire.dropdown.item icon="pencil-alt"
                                            wire:click="edit( {{ $enfermedad->id }})" label="Editar" />
                                        <x-wire.dropdown.item icon="trash" wire:click="destroy({{ $enfermedad->id }})"
                                            label="Eliminar" />
                                        <x-wire.dropdown.item icon="refresh"
                                            wire:click="reingresar({{ $enfermedad->id }})" label="Reingresar" />
                                    </x-wire.dropdown>
                                </div>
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
                                    @if ($enfermedad->estado == 1)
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
                            <x-wire.button class="font-bold dark:text-white" icon="x" negative label="Cancelar"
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

                <x-wire.badge rounded flat sky class="ml-24 flex justify-center">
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
                            <x-wire.button class="font-bold dark:text-white" icon="x" negative label="Cancelar"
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
