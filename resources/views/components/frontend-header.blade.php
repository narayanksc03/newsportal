<header class="  ">
    <div class=" container mx-auto flex justify-between item-center py-4">
        <div>
            <img class="h-14 md:h-[80px] " src="{{ asset('frontend/images/logo.png') }}" alt="logo">
        </div>
        <div>
            {{-- <span class="text-xl">बुधबार, २८ माघ २०८२</span> --}}
            <span class=" text:base md:text-xl text-[var(--text-color)]">
                {!! \Anuzpandey\LaravelNepaliDate\LaravelNepaliDate::from(now())->toNepaliDate(format: 'D, j F Y') !!}
            </span>
            <img class=" h-3 md:h-4" src="{{ asset('frontend/images/blue-line.png') }}" alt="">
        </div>
    </div>
    <nav class=" flex  bg-(--primary-color) text-white py-2">
        <div class="container md:flex justify-between items-center ">
            <div class="hidden xl:flex gap-6 text-xl  hover:text-(--secondary-color) ">
                <a href="#">गृहपृष्ठ</a>
                <a href="#">समाचार</a>
                <a href="">मनोरञ्जन</a>
                <a href="#">खेलकुद</a>
                <a href="#">विचार</a>
            </div>
            <div class="xl:hidden text-right ">
                <button class="text-xl  "
                        type="button" data-drawer-target="navbar-drawer" data-drawer-show="navbar-drawer"
                        aria-controls="navbar-drawer">
                        <i class="fa-solid fa-bars"></i>
                    </button>
            </div>
            <div class="fixed bottom-1 left-0 right-0  xl:static">
                <form class=" w-full  xl:max-w-md mx-auto">
                    <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only ">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                    d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                            </svg>
                        </div>
                        <input type="search" id="search"
                            class="block w-full p-3 ps-9 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body"
                            placeholder="Search" required />
                        <button type="button"
                            class="absolute end-1.5 bottom-1.5 text-white bg-(--primary-color) hover:bg-(--primary-color)/80 box-border border border-transparent focus:ring-4 focus:ring-(--primary-color) shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">Search</button>
                    </div>
                </form>

            </div>
        </div>

    </nav>
</header>
<div id="navbar-drawer" class="fixed top-0 left-0 z-40 h-screen p-4 overflow-y-auto transition-transform -translate-x-full bg-neutral-primary-soft w-96 border-e border-default" tabindex="-1" aria-labelledby="drawer-label">
   <div class="border-b border-default pb-4 mb-5 flex items-center">
      <h5 id="drawer-label" class="inline-flex items-center text-xl font-medium text-body">
         Menu
      </h5>
      <button type="button" data-drawer-hide="navbar-drawer" aria-controls="navbar-drawer" class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
         <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
         <span class="sr-only">Close menu</span>
      </button>
   </div>
   <div class="text-xl grid gap-6 text-color[black] hover:text-(--secondary-color)">
        <a href="#">गृहपृष्ठ</a>
        <a href="#">समाचार</a>
        <a href="#">मनोरञ्जन</a>
        <a href="#">खेलकुद</a>
        <a href="#">विचार</a>
   </div>
</div>






























{{-- <nav class=" bg-(--primary-color) text-white py-2">
                    <div class="hidden md:flex text-xl gap-6 container justify-between items-center ">

            </div>
            {{-- <div class="fixed bottom-1 w-full md:hidden">

                </div>

                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                    d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                            </svg>
                        </div>
                        <input type="search" id="search"
                            class="block w-full p-3 ps-9 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body"
                            placeholder="Search" required />
                        <button type="button"
                            class="absolute end-1.5 bottom-1.5 text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">Search</button>
                    </div>
                </form>
            </div>

        </div>
    </nav>

<div id="navar-dr" class="fixed top-0 left-0 z-40 h-screen p-4 overflow-y-auto transition-transform -translate-x-full bg-neutral-primary-soft w-96 border-e border-default" tabindex="-1" aria-labelledby="drawer-label">
   <div class="border-b border-default pb-4 mb-5 flex items-center">
      <h5 id="drawer-label" class="inline-flex items-center text-lg font-medium text-body">
         <svg class="w-5 h-5 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 11h2v5m-2 0h4m-2.592-8.5h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
         Drawer heading
      </h5>
      <button type="button" data-drawer-hide="navbar-drawer" aria-controls="drawer-example" class="text-body bg-transparent hover:text-heading hover:bg-neutral-tertiary rounded-base w-9 h-9 absolute top-2.5 end-2.5 flex items-center justify-center">
         <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
         <span class="sr-only">Close menu</span>
      </button>
   </div>
   <p class="mb-3 text-sm text-body">Upgrade your Figma toolkit with a design system built on top <a href="#" class="font-medium text-heading underline hover:no-underline">Flowbite CSS</a> featuring variants, style guide and auto layout.</p>
   <p class="mb-5 text-sm text-body">Recommended for professional developers and companies building enterprise-level.</p>
   <div class="flex items-center gap-4">
      <button type="button" class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Pricing & FAQ</button>
      <button type="button" class="inline-flex items-center justify-center text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
         Get access
         <svg class="rtl:rotate-180 w-4 h-4 ms-1.5 -me-0.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4"/></svg>
      </button>
   </div>
</div> --}}
