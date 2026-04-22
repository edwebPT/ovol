<header class="flex flex-wrap lg:justify-start lg:flex-nowrap z-50 w-full py-7 bg-navbar">
    <nav class="relative max-w-7xl w-full flex flex-wrap lg:grid lg:grid-cols-12 basis-full items-center px-4 md:px-6 lg:px-8 mx-auto">
        <div class="lg:col-span-3 flex items-center">
            <!-- Logo -->
            <h1>{{ config('app.name') }}</h1>
            <!-- End Logo -->
        </div>

        <!-- Button Group -->
        <div class="flex items-center gap-x-1 lg:gap-x-2 ms-auto py-1 lg:ps-6 lg:order-3 lg:col-span-3">

            <a type="button" href="/cart" class="size-9.5 relative flex justify-center items-center rounded-xl bg-layer border border-layer-line text-layer-foreground hover:bg-muted-hover focus:outline-hidden focus:bg-muted-focus disabled:opacity-50 disabled:pointer-events-none">
                <span class="sr-only">Cart</span>
                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="8" cy="21" r="1" />
                    <circle cx="19" cy="21" r="1" />
                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12" />
                </svg>
            </a>

{{--            <button type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium text-nowrap rounded-xl bg-primary border border-primary-line text-primary-foreground hover:bg-primary-hover focus:outline-hidden focus:bg-primary-focus transition disabled:opacity-50 disabled:pointer-events-none">--}}
{{--                Sign in--}}
{{--            </button>--}}
{{--            <form method="POST" action="/logout" style="display:inline;">--}}
{{--                @csrf--}}
{{--                <button type="submit">Logout</button>--}}
{{--            </form>--}}

        </div>
        <!-- End Button Group -->

        <!-- Collapse -->
        <div id="hs-pro-hcail" class="hs-collapse hidden overflow-hidden transition-all duration-300 basis-full grow lg:block lg:w-auto lg:basis-auto lg:order-2 lg:col-span-6" aria-labelledby="hs-pro-hcail-collapse" role="region">
            <div class="flex flex-col gap-y-4 gap-x-0 mt-5 lg:flex-row lg:justify-center lg:items-center lg:gap-y-0 lg:gap-x-7 lg:mt-0">
                <div>
                    <a class="relative inline-block text-foreground focus:outline-hidden " href="{{route('shop')}}">Loja</a>
                </div>
                <div>
                    <a class="relative inline-block text-foreground focus:outline-hidden " href="{{route('orders')}}">Encomendas</a>
                </div>
{{--                <div>--}}
{{--                    <a class="relative inline-block text-foreground focus:outline-hidden " href="{{route('shop')}}">Clientes</a>--}}
{{--                </div>--}}
{{--                <div>--}}
{{--                    <a class="relative inline-block text-foreground focus:outline-hidden " href="{{route('shop')}}">My Profile</a>--}}
{{--                </div>--}}
            </div>
        </div>
        <!-- End Collapse -->
    </nav>
</header>
