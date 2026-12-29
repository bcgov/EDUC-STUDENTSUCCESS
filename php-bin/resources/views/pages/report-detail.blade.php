@extends('layout') @section('content')
{{-- Report detail page. Data comes from ReportsController@show (app/Http/Controllers/ReportsController.php):
     - Iframe URLs:           EMBED_URLS
     - Page labels and IDs:   REPORT_PAGES
     - Toggle-layout reports: TOGGLE_REPORTS
     Styles: www/css/report-detail-new.css (increase ?v= below after editing it so browsers load the new version) --}}
<link href="/css/report-detail-new.css?v=1" rel="stylesheet" type="text/css">
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/#reports">Available Reports</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ ucwords($reportTitle) }}</li>
        </ol>
    </nav>
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="reports-heading text-teal fw-bold">{{ ucwords($reportTitle) }}</h1>
            <hr>

            {{-- $isToggleReport is set in the controller: true for reports in TOGGLE_REPORTS that have pages --}}
            @if($isToggleReport)
                @include('components.reports.toggle-report')
            @else
                {{-- ===== Default: dropdown page selector + single iframe ===== --}}
                @if(!empty($pages) && count($pages) > 1)
                    <div class="mb-3">
                        <label for="page-selector" class="form-label fw-semibold">Select Page</label>
                        <select id="page-selector" class="form-select">
                            @foreach($pages as $page)
                                <option value="{{ $page['pageName'] }}">{{ $page['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                @if($embedUrl)
                    <div id="report-iframe-wrapper">
                        <iframe id="report-iframe"
                                title="{{ ucwords($reportTitle) }}"
                                src="{{ $embedUrl }}"
                                frameborder="0"
                                allowFullScreen="true"></iframe>
                    </div>
                @else
                    <p>No report available yet.</p>
                @endif
            @endif
        </div>
    </div>
</div>

{{-- ===== Default dropdown script ===== --}}
@if(!$isToggleReport && !empty($pages) && count($pages) > 1)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var selector = document.getElementById('page-selector');
        var iframe   = document.getElementById('report-iframe');
        var baseUrl  = {!! json_encode($baseEmbedUrl, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};

        // Load the selected Power BI page in the iframe
        selector.addEventListener('change', function () {
            iframe.src = baseUrl + '&pageName=' + this.value;
        });
    });
</script>
@endif
@endsection