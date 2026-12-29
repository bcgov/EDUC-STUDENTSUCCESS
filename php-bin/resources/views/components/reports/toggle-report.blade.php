{{-- ===== Toggle report: iframe sections with toggle buttons (reports listed in TOGGLE_REPORTS) =====
     Expects $sections and $baseEmbedUrl. Each section is a list of pages shown in one iframe:
     two or more pages get toggle buttons, a single page gets no toggle.
     The first section is always visible; the rest sit behind the Show More button.

     Included by: resources/views/pages/report-detail.blade.php
     Iframe URLs: EMBED_URLS in app/Http/Controllers/ReportsController.php (passed in as $baseEmbedUrl)
     Page labels and IDs: REPORT_PAGES in the same controller
     Pages per section: TOGGLE_REPORTS in the same controller (passed in as $sections)
     Styles: www/css/report-detail-new.css --}}
@foreach($sections as $index => $sectionPages)
    @if($index === 1)
        {{-- Show More / Hide toggle --}}
        <div class="text-center mb-4">
            <button type="button" id="report-show-more-btn" class="btn btn-report-show-more">
                <span id="report-show-more-text">Show More</span>
                <span id="report-show-more-icon" class="report-chevron-icon">&#9660;</span>
            </button>
        </div>

        {{-- Collapsible container for the remaining sections (closed after the loop) --}}
        <div id="report-extra-iframes" class="report-collapsible">
    @endif

    <div class="report-iframe-section mb-5">
        @if(count($sectionPages) > 1)
            {{-- data-iframe-target = ID of the iframe these buttons control; data-page = Power BI page ID to load --}}
            <div class="report-toggle-buttons mb-3" data-iframe-target="report-iframe-{{ $index + 1 }}">
                @foreach($sectionPages as $pageIndex => $page)
                    <button type="button"
                            class="btn btn-report-toggle{{ $pageIndex === 0 ? ' active' : '' }}"
                            data-page="{{ $page['pageName'] }}">
                        {{ $page['label'] }}
                    </button>
                @endforeach
            </div>
        @endif
        {{-- Starts on the first page of the section; the script below changes src when a button is clicked --}}
        <iframe id="report-iframe-{{ $index + 1 }}"
                title="{{ $sectionPages[0]['label'] }}"
                class="report-iframe"
                src="{{ $baseEmbedUrl }}&pageName={{ $sectionPages[0]['pageName'] }}"
                frameborder="0"
                allowFullScreen="true"></iframe>
    </div>
@endforeach
@if(count($sections) > 1)
        {{-- Closes #report-extra-iframes, opened inside the loop --}}
        </div>
@endif
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var baseUrl = {!! json_encode($baseEmbedUrl, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};

        // Connect each button group to its own iframe
        document.querySelectorAll('.report-toggle-buttons').forEach(function (group) {
            var iframeId = group.getAttribute('data-iframe-target');
            var iframe   = document.getElementById(iframeId);
            var buttons  = group.querySelectorAll('.btn-report-toggle');

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    // Update active state within this button group
                    buttons.forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');

                    // Switch the iframe src
                    iframe.src = baseUrl + '&pageName=' + btn.getAttribute('data-page');
                    iframe.title = btn.textContent.trim();
                });
            });
        });

        // Show More / Hide toggle
        var showMoreBtn  = document.getElementById('report-show-more-btn');
        var extraIframes = document.getElementById('report-extra-iframes');
        var showMoreText = document.getElementById('report-show-more-text');
        var showMoreIcon = document.getElementById('report-show-more-icon');

        // The button is only on the page when there is more than one section
        if (showMoreBtn) {
            showMoreBtn.addEventListener('click', function () {
                var isExpanded = extraIframes.classList.toggle('expanded');
                showMoreText.textContent = isExpanded ? 'Hide' : 'Show More';
                showMoreIcon.classList.toggle('rotated', isExpanded);
            });
        }
    });
</script>