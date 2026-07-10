@if ($paginator->hasPages())

<nav class="flex flex-col md:flex-row items-center justify-between gap-4">

    {{-- Mobile --}}
    <div class="flex justify-between w-full md:hidden">

        @if ($paginator->onFirstPage())
            <span class="tf-page-disabled">Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="tf-page-link">
                Previous
            </a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="tf-page-link">
                Next
            </a>
        @else
            <span class="tf-page-disabled">Next</span>
        @endif

    </div>

    {{-- Desktop --}}
    <div class="hidden md:flex items-center gap-2">

        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="tf-page-disabled">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    viewBox="0 0 24 24">
                    <path fill="currentColor" d="m14 7l-5 5l5 5z"/>
                </svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="tf-page-link">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    viewBox="0 0 24 24">
                    <path fill="currentColor" d="m14 7l-5 5l5 5z"/>
                </svg>
            </a>
        @endif


        {{-- Pages --}}
        @foreach ($elements as $element)

            {{-- ... --}}
            @if (is_string($element))

                <span class="tf-page-disabled">
                    {{ $element }}
                </span>

            @endif


            {{-- Links --}}
            @if (is_array($element))

                @foreach ($element as $page => $url)

                    @if ($page == $paginator->currentPage())

                        <span class="tf-page-active">
                            {{ $page }}
                        </span>

                    @else

                        <a href="{{ $url }}"
                            class="tf-page-link">
                            {{ $page }}
                        </a>

                    @endif

                @endforeach

            @endif

        @endforeach


        {{-- Next --}}
        @if ($paginator->hasMorePages())

            <a href="{{ $paginator->nextPageUrl() }}"
                class="tf-page-link">

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    viewBox="0 0 24 24">
                    <path fill="currentColor" d="m10 17l5-5l-5-5z"/>
                </svg>

            </a>

        @else

            <span class="tf-page-disabled">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="w-5 h-5"
                    viewBox="0 0 24 24">
                    <path fill="currentColor" d="m10 17l5-5l-5-5z"/>
                </svg>
            </span>

        @endif

    </div>

</nav>

@endif