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
                @foreach ($tipoMedics as $tipoMedic)
                    <tr>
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
                                {{ $tipoMedic->estado }}
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">
                                {{ $tipoMedic->registro }}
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
                            <x-wire.dropdown wire:key="tipomedicamento-{{ $tipoMedic->id }}">
                                <x-slot name="trigger">
                                    <x-wire.button outline sky label="Options" icon="chevron-down" />
                                </x-slot>

                                <x-wire.dropdown.item wire:click="edit( {{ $tipoMedic->id }})" label="Editar"/>
                                <x-wire.dropdown.item wire:click="destroy({{ $tipoMedic->id }})" label="Eliminar" />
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
        <x-dialog-modal wire:model="openCrear">
            <x-slot name="title">
                Tipo de Medicamento
            </x-slot>

            <x-slot name="content">

                <div class="mb-4">
                    <x-wire.input class="w-full" icon="archive" right-icon="pencil" label="Nombre del medicamento"
                        placeholder="nombre" wire:model="nombre" />
                </div>

                <div class="mb-4">
                    <x-wire.textarea label="Descripción" placeholder="Descripcion..." icon="document-text"
                        right-icon="pencil" wire:model="descripcion" />
                </div>

            </x-slot>

            <x-slot name="footer">
                {{-- boton --}}
                <div class="flex justify-end">
                    <x-danger-button class="mr-1" wire:click="resetForm">
                        Cancelar
                    </x-danger-button>


                    <x-button model:click="crear">
                        Crear
                    </x-button>
                </div>
            </x-slot>
        </x-dialog-modal>
    </form>

    {{-- modal para Editar --}}
    <form wire:submit="update">
        {{-- modal --}}
        <x-dialog-modal wire:model="openEditar">
            <x-slot name="title">
                Editar Tipo de Medicamento
            </x-slot>

            <x-slot name="content">

                <div class="mb-4">
                    <x-wire.input class="w-full" icon="archive" right-icon="pencil" label="Nombre del medicamento"
                        placeholder="nombre" wire:model="medEdit.nombre" />
                </div>

                <div class="mb-4">
                    <x-wire.textarea label="Descripción" placeholder="Descripcion..." icon="document-text"
                        right-icon="pencil" wire:model="medEdit.descripcion" />
                </div>

            </x-slot>

            <x-slot name="footer">
                {{-- boton --}}
                <div class="flex justify-end">
                    <x-danger-button class="mr-1" wire:click="$set('openEditar', false)">
                        Cancelar
                    </x-danger-button>


                    <x-button model:click="actulizar">
                        Actualizar
                    </x-button>
                </div>
            </x-slot>
        </x-dialog-modal>
    </form>


    {{-- paginacion --}}
    <div class="mb-4">
        {{ $tipoMedics->links() }}
    </div>
</div>
