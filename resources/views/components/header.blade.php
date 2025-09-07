<header class="mx-auto">
    <nav class="bg-gray-200 border-gray-700">

        <div class="max-w-screen-xl flex flex-wrap items-center justify-between md:mt-0 mx-auto p-4">
            <a href="#" class="flex items-center space-x-3">
                <img src="{{ URL::asset('images/FripyWhite.png') }}" class="h-10" alt="Logo" />
                <span class="self-center text-2xl font-semibold whitespace-nowrap text-black"></span>
            </a>


            <!--<div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
                <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <img src="{_{URL::asset('images/FripyWhite.png')}}" class="h-10" alt="Logo" />
                    <span class="self-center text-2xl font-semibold whitespace-nowrap text-black"></span>
                </a>-->

                <div class="w-40 md:ml-70 md:block md:w-auto">
                    <ul class="flex justify-around md:items-center font-medium p-4 md:p-0 sm:mb-6 md:space-x-8 md:flex-row md:mr-10 md:border-0 ">
                        <li>
                            <a href="{{ route('home') }}" class="hidden md:block py-2 px-3 text-gray-900  hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-pink-700 md:p-0" aria-current="page">Home</a>
                        </li>


                        @auth
                        @if (auth()->user()->is_admin)
                        <li>
                            <a href="{{ route('users.index') }}" class=" hidden md:block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-pink-700 md:p-0">Admin Panel</a>
                        </li>

                        <li>
                            <a href="{{ route('categories.index') }}" class=" hidden md:block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-pink-700 md:p-0">Categories</a>
                        </li>

                        <div class="flex gap-4 justify-around items-center md:hidden">
                        <li>
                            <a href="{{ route('users.index') }}" class=" hidden md:block py-2 px-3 md:text-sm text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-pink-700 md:p-0 sm:text-sm sm:mb-4 text-[13px] md: :hover:text-pink-500  :hover:bg-gray-700  :hover:text-black md: :hover:bg-transparent">Admin Panel</a>
                        </li>
                         <li>
                            <a href="{{ route('users.index') }}" class=" md:hidden md:py-2 md:px-3  text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-pink-700 md:p-0 sm:text-sm sm:mb-4 text-[13px] md:text-2xl :hover:text-pink-500  :hover:bg-gray-700  :hover:text-black md: :hover:bg-transparent"> Panel</a>
                        </li>
                             <li>

                                <a href="{{ route('categories.index') }}"
                                    class="block mt-0.5 md:py-2 md:px-3  text-gray-900 hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-pink-700 md:p-0 sm:text-sm sm:mb-4 text-[13px] md:text-sm  ">Categories</a>
                            </li>
                            </div>
                        @endif
                        @endauth


                    </ul>
                </div>


                <div class="ml-auto flex gap-5 text-center items-center justify-center">

            <!--<div class="flex w-full ml-90 self-center justify-center md:block md:w-auto">
                <ul
                    class="flex flex-col font-medium p-4 md:p-0 mt-4 border rounded-lg md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 ">
                    <li>
                        <a href="{_{route('home')}}"
                            class="block py-2 px-3 text-black bg-pink-700 rounded-sm md:bg-transparent md:text-pink-700 md:p-0 md: :text-pink-500  :bg-pink-600 md: :bg-transparent"
                            aria-current="page">Home</a>
                    </li>

                    @auth
                        @if (auth()->user()->is_admin)
                            <li>
                                <a href="{{ route('admin') }}"
                                    class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-pink-700 md:p-0  :text-black md: :hover:text-pink-500  :hover:bg-gray-700  :hover:text-black md: :hover:bg-transparent">Admin
                                    Panel</a>

                    <p class="font-medium  text-pink-900 text-shadow-300 shadow-pink-800"><a href="{{ url('/users/{user}/edit') }}">Welcome {{auth()->user()->name}}</a></p>
                            </li>


                            <li>

                                <a href="{_{ route('categories.index') }}"
                                    class="block py-2 px-3 text-gray-900 rounded-sm hover:bg-gray-100 md:hover:bg-transparent md:border-0 md:hover:text-pink-700 md:p-0  :text-black md: :hover:text-pink-500  :hover:bg-gray-700  :hover:text-black md: :hover:bg-transparent">Categories</a>
                            </li>-->
                        @endif

                    @endauth


                </ul>
            </div>



            <!--<form action=""  class="flex flex-row gap-2 md:gap-10 w-full md:w-[72%]">-->

            <div class="ml-auto flex gap-5 text-center items-center justify-around">


                @auth

                    <p class=" hidden md:block font-sm md:font-medium  text-pink-900 text-shadow-300 shadow-pink-800">Welcome <a href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>
                    </p>

                    <a class="md:block self-center md:self-start sm:flex h-6 md:h-10 shadow shadow-pink-600 gap-2 mr-1 lg:mr-5 w-12 md:w-30 text-[12px] md:text-lg text-center  p-1 rounded-lg text-black items-center justify-center "
                        href="{{ route('logout') }}"> Logout </a>
                @else
                    <a class="md:block self-center md:self-start sm:flex h-10 shadow shadow-pink-600 gap-2 mr-1 lg:mr-5 w-30 text-center p-1.5 scale-80 rounded-lg text-black items-center justify-center "
                        href="{{ route('login') }}"> Login </a>
                    <a class="md:block self-center md:self-start sm:flex h-10 shadow shadow-pink-600 gap-2 mr-1 lg:mr-5 w-30 text-center p-1.5 scale-80 rounded-lg text-black items-center justify-center "
                        href="{{ route('register') }}"> Register </a>

                @endauth
            </div>

        </div>

    </nav>
