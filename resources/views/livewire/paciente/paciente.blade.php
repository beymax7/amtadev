<div>

    <div class="px-4 py-1 flex items-center justify-between">
        <x-input class="w-1/4 mr-2" placeholder="Buscar" wire:model.live="search" />
    </div>

    <div class="mb-4">
        <x-wire.card title="DATOS PERSONALES DEL PACIENTE">
            <div class="grid grid-cols-3 gap-4">
                <x-wire.input icon="user" label="Nombres" placeholder="Nombres" wire:model="nombre" />
                <x-wire.input icon="user" label="Apellido Paterno" placeholder="Apellido paterno"
                    wire:model="ap_paterno" />
                <x-wire.input icon="user" label="Apellido Materno" placeholder="Apellido materno"
                    wire:model="ap_materno" />
                <x-wire.input icon="identification" label="Carnet de Identidad"
                    placeholder="Número de cédula de identidad" wire:model="ci" />
                <x-wire.select icon="identification" label="Expedido" placeholder="Seleccione una opción" :options="['LP', 'CB', 'SC', 'BN', 'PD', 'OR', 'PT', 'CH', 'TJ']"
                    wire:model="complemento" />
                <x-wire.datetime-picker icon="cake" without-time label="Fecha de Nacimiento" placeholder="Fecha"
                    wire:model="nacimiento" />
                <x-wire.input icon="phone" label="Celular" placeholder="Ingrese el número de celular"
                    wire:model="celular" />
                <x-wire.select icon="check-circle" label="Género" placeholder="Seleccione una opción" :options="['1' => 'Masculino', '2' => 'Femenino']"
                    wire:model="genero" />
                <x-wire.input icon="briefcase" label="Ocupación" placeholder="Elija su ocupación"
                    wire:model="profesion" />
                <x-wire.input icon="briefcase" label="Cargo" placeholder="Elija su cargo" wire:model="cargo" />
            </div>
        </x-wire.card>
    </div>

    <div class="mb-4">
        <x-wire.card title="CONSULTA">
            usuario
        </x-wire.card>
    </div>
</div>
