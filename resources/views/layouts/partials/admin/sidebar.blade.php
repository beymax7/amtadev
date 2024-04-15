@php
    $links = [
        [
            'icon' => 'fa-solid fa-gauge',
            'name' => 'Inicio',
            'route' => route('dashboard'),
            'active' => request()->routeIs('dashboard'),
        ],
        [
            'icon' => 'fa-solid fa-shield-halved',
            'name' => 'Roles',
            'route' => route('roles'),
            'active' => request()->routeIs('roles'),
        ],
        [
            'icon' => 'fa-solid fa-user-shield',
            'name' => 'Usuario',
            'route' => route('usuario'),
            'active' => request()->routeIs('usuario'),
        ],
        [
            'icon' => 'fa-solid fa-arrow-right-to-city',
            'name' => 'Tipo de Institución',
            'route' => route('tipoinstitucion'),
            'active' => request()->routeIs('tipoinstitucion'),
        ],
        [
            'icon' => 'fa-solid fa-arrow-right-to-city',
            'name' => 'Institución',
            'route' => route('institucion'),
            'active' => request()->routeIs('institucion'),
        ],
        [
            'icon' => 'fa-solid fa-user-plus',
            'name' => 'Paciente',
            'route' => route('paciente'),
            'active' => request()->routeIs('paciente'),
        ],
        [
            'icon' => 'fa-solid fa-square-virus',
            'name' => 'Enfermedad',
            'route' => route('enfermedad'),
            'active' => request()->routeIs('enfermedad'),
        ],
    ];
@endphp

<aside id="logo-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-[100dvh] pt-20 transition-transform -translate-x-full bg-black bg-opacity-10 border-r border-gray-200 sm:translate-x-0 dark:bg-gray-800 dark:border-gray-700"
    :class="{
        'translate-x-0 ease-out': sidebarOpen,
        'translate-x-full ease-in': !sidebarOpen
    }"
    aria-label="Sidebar">
    <div class="h-full px-3 pb-4 overflow-y-auto bg-black bg-opacity-10 dark:bg-gray-800">
        <ul class="space-y-2 font-medium">
            @foreach ($links as $link)
                <li>
                    <a href="{{ $link['route'] }}"
                        class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700 group {{ $link['active']?'bg-gray-100':'' }}">
                        <span class="inline-flex w-6 h-6 justify-center items-center ">
                            <i class="{{$link['icon']}} text-gray-500"></i>
                        </span>

                        <span class="ms-2">
                            {{ $link['name'] }}
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</aside>
