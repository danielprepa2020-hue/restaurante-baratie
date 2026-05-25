<nav x-data="{ open: false }" class="bg-blue-900 border-b border-blue-800 shadow-lg">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center">

                <div class="shrink-0 flex items-center">

                    <a href="{{ route('dashboard') }}"
                       class="text-2xl font-extrabold text-yellow-400 hover:text-yellow-300 transition">

                        ⚓ Baratie

                    </a>

                </div>

                <!-- Links -->
                <div class="hidden sm:flex sm:items-center sm:ms-10 space-x-6">

                    <!-- Panel -->
                    <a href="/dashboard"
                       class="text-white hover:text-yellow-400 font-medium transition">

                        Panel

                    </a>

                    <!-- Cliente/Admin -->
                    @if(Auth::user()->role == 'cliente' || Auth::user()->role == 'admin')

                        <a href="/menu"
                           class="text-white hover:text-yellow-400 font-medium transition">

                            Menú

                        </a>

                    @endif

                    <!-- Todos -->
                    <a href="/ordenes"
                       class="text-white hover:text-yellow-400 font-medium transition">

                        Órdenes

                    </a>

                    <!-- Cocinero/Admin -->
                    @if(Auth::user()->role == 'cocinero' || Auth::user()->role == 'admin')

                        <a href="/platillos"
                           class="text-white hover:text-yellow-400 font-medium transition">

                            Platillos

                        </a>

                    @endif

                </div>

            </div>

            <!-- Usuario -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button class="inline-flex items-center px-4 py-2 bg-blue-800 border border-blue-700 rounded-lg text-sm text-white hover:bg-blue-700 transition">

                            <div class="font-semibold">

                                {{ Auth::user()->name }}

                            </div>

                            <div class="ms-2">

                                <svg class="fill-current h-4 w-4"
                                     xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 20 20">

                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd" />

                                </svg>

                            </div>

                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">

                            Perfil

                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">

                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                this.closest('form').submit();">

                                Cerrar sesión

                            </x-dropdown-link>

                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

            <!-- Mobile -->
            <div class="-me-2 flex items-center sm:hidden">

                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-white hover:bg-blue-700 transition">

                    <svg class="h-6 w-6"
                         stroke="currentColor"
                         fill="none"
                         viewBox="0 0 24 24">

                        <path :class="{'hidden': open, 'inline-flex': ! open }"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{'hidden': ! open, 'inline-flex': open }"
                              class="hidden"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />

                    </svg>

                </button>

            </div>

        </div>

    </div>

</nav>