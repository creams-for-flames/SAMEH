<div class="m--margin-top-20">
    <ul class="custom-pagination">
        @if ($paginator->onFirstPage())
            <li><a title="الاولى"
                   class="m-datatable__pager-link m-datatable__pager-link--first m-datatable__pager-link--disabled"
                   disabled="disabled">
                    <i class="la la-angle-double-right"></i></a></li>
        @else
            <li><a href="{{ $paginator->url(1) }}" title="الاولى"
                   class="m-datatable__pager-link m-datatable__pager-link--first"><i
                        class="la la-angle-double-right"></i></a></li>
        @endif

        @if ($paginator->onFirstPage())
            <li><a title="السابق"
                   class="m-datatable__pager-link m-datatable__pager-link--prev m-datatable__pager-link--disabled"
                   disabled="disabled"><i class="la la-angle-right"></i></a></li>
        @else
            <li><a href="{{ $paginator->previousPageUrl() }}" title="السابق"
                   class="m-datatable__pager-link m-datatable__pager-link--prev"><i
                        class="la la-angle-right"></i></a></li>
        @endif

        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <li><a title="المزيد" class="m-datatable__pager-link m-datatable__pager-link--more-next"><i
                            class="la la-ellipsis-h"></i></a></li>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li>
                            <a class="m-datatable__pager-link m-datatable__pager-link-number m-datatable__pager-link--active"
                               title="{{ $page }}">{{ $page }}</a></li>
                    @else
                        <li><a href="{{ $url }}" class="m-datatable__pager-link m-datatable__pager-link-number"
                               title="{{ $page }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <li><a href="{{ $paginator->nextPageUrl() }}" title="التالي"
                   class="m-datatable__pager-link m-datatable__pager-link--next"><i class="la la-angle-left"></i></a>
            </li>
        @else
            <li><a title="التالي"
                   class="m-datatable__pager-link m-datatable__pager-link--next m-datatable__pager-link--disabled"
                   disabled="disabled"><i class="la la-angle-left"></i></a></li>
        @endif
        @if ($paginator->hasMorePages())
            <li><a href="{{ $paginator->url($paginator->lastPage()) }}" title="الأخيرة"
                   class="m-datatable__pager-link m-datatable__pager-link--last"><i
                        class="la la-angle-double-left"></i></a></li>
        @else
            <li><a title="الأخيرة"
                   class="m-datatable__pager-link m-datatable__pager-link--last m-datatable__pager-link--disabled"
                   disabled="disabled"><i class="la la-angle-double-left"></i></a></li>
        @endif
    </ul>
    @if($paginator->count())
        <?php $class = @class_basename(@get_class($paginator->first()));
        $per_page = $paginator->perPage();
        ?>
        <div class="m-pager-info" style="float: left;">
            <select name="perpage" class="perpage" data-style="btn-metal"
                    data-model="{{ $class }}">
                <option value="10" {{ $per_page==10?'selected':'' }}>10</option>
                <option value="20" {{ $per_page==20?'selected':'' }}>20</option>
                <option value="30" {{ $per_page==30?'selected':'' }}>30</option>
                <option value="50" {{ $per_page==50?'selected':'' }}>50</option>
                <option value="100" {{ $per_page==100?'selected':'' }}>100</option>
            </select>
            <span class="m-datatable__pager-detail">عرض {{ $paginator->firstItem() }}
                - {{ $paginator->lastItem() }} من {{ $paginator->total() }} سجل</span>
        </div>
    @endif
</div>
