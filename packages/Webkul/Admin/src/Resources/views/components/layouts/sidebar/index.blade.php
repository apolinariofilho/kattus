<div
    ref="sidebar"
    id="mobile-navigation"
    class="app-sidebar duration-80 fixed top-[60px] z-[10002] h-full w-[200px] border-r border-gray-200 bg-white pt-4 transition-all group-[.sidebar-collapsed]/container:w-[70px] dark:border-gray-800 dark:bg-gray-900 max-lg:hidden"
    @mouseover="handleMouseOver"
    @mouseleave="handleMouseLeave"
>
    <div class="journal-scroll h-[calc(100vh-100px)] overflow-hidden group-[.sidebar-collapsed]/container:overflow-visible">
        <nav class="sidebar-rounded grid w-full gap-2">
            <!-- Navigation Menu -->
            @php
                $serviceItems = collect(menu()->getItems('admin'))
                    ->filter(fn ($item) => in_array($item->getKey(), ['activities', 'products', 'quotes']))
                    ->sortBy(fn ($item) => array_search($item->getKey(), ['activities', 'products', 'quotes']))
                    ->values();
                $servicesActive = $serviceItems->contains(fn ($item) => $item->isActive());
            @endphp
            @foreach (menu()->getItems('admin') as $menuItem)
                @continue(in_array($menuItem->getKey(), ['settings', 'configuration']))
                @if (in_array($menuItem->getKey(), ['activities', 'products', 'quotes']))
                    @if ($menuItem->getKey() === $serviceItems->first()?->getKey())
                        <details class="sidebar-services px-4 group/item" @if ($servicesActive) open @endif>
                            <summary class="flex cursor-pointer items-center gap-2 rounded-lg p-1.5 text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-950">
                                <span class="icon-product text-2xl" aria-hidden="true"></span>
                                <span class="flex-1 font-medium whitespace-nowrap group-[.sidebar-collapsed]/container:hidden">Serviços</span>
                                <svg class="services-chevron h-4 w-4 transition-transform group-[.sidebar-collapsed]/container:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6" /></svg>
                            </summary>
                            <div class="sidebar-services-options mt-1 grid gap-1 pl-5 group-[.sidebar-collapsed]/container:pl-0">
                                @foreach ($serviceItems as $serviceItem)
                                    <a href="{{ $serviceItem->getUrl() }}" class="flex items-center gap-2 rounded-lg p-2 text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-950 {{ $serviceItem->isActive() ? 'bg-brandColor !text-white' : '' }}">
                                        <span class="{{ $serviceItem->getIcon() }} text-xl" aria-hidden="true"></span>
                                        <span class="font-medium whitespace-nowrap group-[.sidebar-collapsed]/container:hidden">{{ $serviceItem->getName() }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </details>
                    @endif
                    @continue
                @endif
                <div class="px-4 group/item {{ $menuItem->isActive() ? 'active' : 'inactive' }}">
                    <a
                        class="flex gap-2 p-1.5 items-center cursor-pointer hover:rounded-lg {{ $menuItem->isActive() == 'active' ? 'bg-brandColor rounded-lg' : ' hover:bg-gray-100 hover:dark:bg-gray-950' }} peer"
                        href="{{ ! in_array($menuItem->getKey(), ['settings', 'configuration', 'mail']) && $menuItem->haveChildren() ? 'javascript:void(0)' : $menuItem->getUrl() }}"
                        @mouseleave="!isMenuActive ? hoveringMenu = '' : {}"
                        @mouseover="hoveringMenu='{{$menuItem->getKey()}}'"
                        @click="isMenuActive = !isMenuActive"
                    >
                        <span class="{{ $menuItem->getIcon() }} text-2xl {{ $menuItem->isActive() ? 'text-white' : ''}}"></span>
                        
                        <div class="flex-1 flex justify-between items-center text-gray-600 dark:text-gray-300 font-medium whitespace-nowrap group-[.sidebar-collapsed]/container:hidden {{ $menuItem->isActive() ? 'text-white' : ''}} group">
                            <p>{{ $menuItem->getName() }}</p>
                        
                            @if ( ! in_array($menuItem->getKey(), ['settings', 'configuration', 'mail']) && $menuItem->haveChildren())
                                <i class="icon-right-arrow rtl:icon-left-arrow invisible text-2xl group-hover/item:visible {{ $menuItem->isActive() ? 'text-white' : ''}}"></i>
                            @endif
                        </div>
                    </a>

                    <!-- Submenu -->
                    @if (
                        ! in_array($menuItem->getKey(), ['settings', 'configuration', 'mail'])
                        && $menuItem->haveChildren()
                    )
                        <div
                            class="sidebar-submenu absolute top-0 hidden flex-col bg-gray-100 ltr:left-[200px] rtl:right-[200px]"
                            :class="[isMenuActive && (hoveringMenu == '{{$menuItem->getKey()}}') ? '!flex' : 'hidden']"
                        >
                            <div class="sidebar-submenu-inner sidebar-rounded fixed z-[1000] h-full min-w-[140px] max-w-max border-r bg-white pt-4 after:-right-[30px] dark:border-gray-800 dark:bg-gray-900 max-lg:hidden">
                                <div class="journal-scroll h-[calc(100vh-100px)] overflow-hidden">
                                    <nav class="grid w-full gap-2">
                                        @foreach ($menuItem->getChildren() as $subMenuItem)
                                            <div class="px-4 group/item {{ $menuItem->isActive() ? 'active' : 'inactive' }}">
                                                <a
                                                    href="{{ $subMenuItem->getUrl() }}"
                                                    class="flex gap-2.5 p-2 items-center cursor-pointer hover:rounded-lg {{ $subMenuItem->isActive() == 'active' ? 'bg-brandColor rounded-lg' : ' hover:bg-gray-100 hover:dark:bg-gray-950' }} peer"
                                                >
                                                    <p class="text-gray-600 dark:text-gray-300 font-medium whitespace-nowrap {{ $subMenuItem->isActive() ? 'text-white' : ''}}">
                                                        {{ $subMenuItem->getName() }}
                                                    </p>
                                                </a>
                                            </div>
                                        @endforeach
                                    </nav>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </nav>
    </div>
</div>
